<?php

namespace App\Services;

use App\Mikrotik\MikrotikManager;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\ServicePackage;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use App\Support\Number;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * The single authority for money mutations. Every charge/payment runs in a DB
 * transaction, recomputes amounts server-side, and writes the immutable ledger
 * — so "all transactions are server-side" is enforced here. Also hosts the
 * batch billing routines and the payment-gateway lifecycle.
 */
class BillingService
{
    public function __construct(
        private MikrotikManager $mikrotik,
        private NotificationService $notifications
    ) {}

    public function taxPercent(): float
    {
        return (float) (Setting::get('tax_percent') ?? config('billing.tax_percent', 0));
    }

    public function createInvoice(Customer $customer, array $opts = []): Invoice
    {
        /** @var ServicePackage|null $package */
        $package = $opts['package'] ?? $customer->package;

        if (! $package) {
            throw new \RuntimeException('Pelanggan belum memiliki paket layanan.');
        }

        $periodStart = isset($opts['period_start'])
            ? Carbon::parse($opts['period_start'])
            : ($customer->next_due_date ? Carbon::parse($customer->next_due_date) : now()->startOfDay());

        $periodEnd = $package->periodEndFrom($periodStart->copy());

        $amount = (float) $package->price;
        $tax = round($amount * $this->taxPercent() / 100, 2);
        $total = round($amount + $tax, 2);

        $dueDate = isset($opts['due_date']) ? Carbon::parse($opts['due_date']) : $periodStart->copy();

        $invoice = DB::transaction(function () use ($customer, $package, $periodStart, $periodEnd, $amount, $tax, $total, $dueDate, $opts) {
            $invoice = Invoice::create([
                'invoice_no' => 'TMP',
                'customer_id' => $customer->id,
                'package_id' => $package->id,
                'period_start' => $periodStart->toDateString(),
                'period_end' => $periodEnd->toDateString(),
                'amount' => $amount,
                'tax' => $tax,
                'total' => $total,
                'status' => Invoice::STATUS_UNPAID,
                'due_date' => $dueDate->toDateString(),
                'created_by' => $opts['created_by'] ?? null,
                'notes' => $opts['notes'] ?? null,
            ]);

            $invoice->update([
                'invoice_no' => Number::format(config('billing.invoice_prefix', 'INV'), $invoice->id, 5, true),
            ]);

            $customer->increment('balance', $total);
            $this->ledger($customer, Transaction::TYPE_INVOICE, $invoice, $total, 0, "Tagihan {$invoice->invoice_no}", $opts['created_by'] ?? null);

            return $invoice->fresh();
        });

        $this->notifications->notify($customer, 'invoice_created', [
            'invoice_no' => $invoice->invoice_no,
            'total' => $this->money($invoice->total),
            'due_date' => optional($invoice->due_date)->format('d M Y'),
        ], ['wa', 'email']);

        return $invoice;
    }

    /**
     * Record a manual (cash/transfer) payment.
     */
    public function recordPayment(Customer $customer, array $data, ?User $user = null): Payment
    {
        $reactivated = false;

        $payment = DB::transaction(function () use ($customer, $data, $user, &$reactivated) {
            $invoice = isset($data['invoice_id']) ? Invoice::lockForUpdate()->find($data['invoice_id']) : null;

            $amount = isset($data['amount'])
                ? round((float) $data['amount'], 2)
                : ($invoice ? (float) $invoice->total : 0);

            if ($amount <= 0) {
                throw new \RuntimeException('Nominal pembayaran tidak valid.');
            }

            $status = $data['status'] ?? Payment::STATUS_SUCCESS;

            $payment = $this->newPayment([
                'invoice_id' => $invoice?->id,
                'customer_id' => $customer->id,
                'amount' => $amount,
                'method' => $data['method'] ?? 'cash',
                'gateway' => $data['gateway'] ?? null,
                'gateway_ref' => $data['gateway_ref'] ?? null,
                'status' => $status,
                'paid_at' => $status === Payment::STATUS_SUCCESS ? now() : null,
                'received_by' => $user?->id,
                'notes' => $data['notes'] ?? null,
            ]);

            if ($status === Payment::STATUS_SUCCESS) {
                $reactivated = $this->applyPaymentEffects($payment, $customer, $invoice);
            }

            return $payment->fresh();
        });

        if ($reactivated) {
            $this->mikrotik->setEnabled($customer->fresh()->load('router', 'package'), true);
        }

        if ($payment->status === Payment::STATUS_SUCCESS) {
            $this->notifications->notify($customer, 'payment_received', [
                'amount' => $this->money($payment->amount),
                'invoice_no' => $payment->invoice_id ? (optional(Invoice::find($payment->invoice_id))->invoice_no ?? '-') : '-',
            ]);
        }

        return $payment;
    }

    /**
     * Create a PENDING payment for an online gateway checkout.
     */
    public function createPendingGatewayPayment(Invoice $invoice, string $gateway): Payment
    {
        $paid = (float) $invoice->payments()->where('status', Payment::STATUS_SUCCESS)->sum('amount');
        $remaining = max(0, round((float) $invoice->total - $paid, 2));

        if ($remaining <= 0) {
            throw new \RuntimeException('Tagihan sudah lunas.');
        }

        return $this->newPayment([
            'invoice_id' => $invoice->id,
            'customer_id' => $invoice->customer_id,
            'amount' => $remaining,
            'method' => 'gateway',
            'gateway' => $gateway,
            'status' => Payment::STATUS_PENDING,
        ]);
    }

    /**
     * Settle a previously-pending gateway payment (called from the webhook).
     * Idempotent: a duplicate notification is a no-op.
     */
    public function finalizeGatewayPayment(Payment $payment, ?string $gatewayRef = null): Payment
    {
        if ($payment->status === Payment::STATUS_SUCCESS) {
            return $payment;
        }

        $reactivated = false;

        DB::transaction(function () use ($payment, $gatewayRef, &$reactivated) {
            $payment->update([
                'status' => Payment::STATUS_SUCCESS,
                'paid_at' => now(),
                'gateway_ref' => $gatewayRef ?? $payment->gateway_ref,
            ]);

            $customer = Customer::lockForUpdate()->find($payment->customer_id);
            $invoice = $payment->invoice_id ? Invoice::lockForUpdate()->find($payment->invoice_id) : null;

            $reactivated = $this->applyPaymentEffects($payment->fresh(), $customer, $invoice);
        });

        if ($reactivated) {
            $this->mikrotik->setEnabled(Customer::with('router', 'package')->find($payment->customer_id), true);
        }

        $this->notifications->notify(Customer::find($payment->customer_id), 'payment_received', [
            'amount' => $this->money($payment->amount),
            'invoice_no' => $payment->invoice_id ? (optional(Invoice::find($payment->invoice_id))->invoice_no ?? '-') : '-',
        ]);

        return $payment->fresh();
    }

    public function failGatewayPayment(Payment $payment): void
    {
        if ($payment->status === Payment::STATUS_PENDING) {
            $payment->update(['status' => Payment::STATUS_FAILED]);
        }
    }

    // --- Batch routines (scheduler) ---

    public function generateDueInvoices(?Carbon $asOf = null): array
    {
        $asOf = $asOf ?? now();
        $threshold = $asOf->copy()->addDays(config('billing.generate_days_before', 5))->toDateString();
        $created = [];

        Customer::with('package')
            ->where('status', '!=', Customer::STATUS_INACTIVE)
            ->whereNotNull('package_id')
            ->whereNotNull('next_due_date')
            ->whereDate('next_due_date', '<=', $threshold)
            ->chunkById(100, function ($customers) use (&$created) {
                foreach ($customers as $customer) {
                    $periodStart = $customer->next_due_date->toDateString();

                    $exists = Invoice::where('customer_id', $customer->id)
                        ->whereDate('period_start', $periodStart)
                        ->whereIn('status', [Invoice::STATUS_UNPAID, Invoice::STATUS_OVERDUE, Invoice::STATUS_PAID])
                        ->exists();

                    if ($exists) {
                        continue;
                    }

                    $created[] = $this->createInvoice($customer, ['period_start' => $periodStart])->invoice_no;
                }
            });

        return $created;
    }

    public function markOverdue(?Carbon $asOf = null): int
    {
        $asOf = $asOf ?? now();

        return Invoice::where('status', Invoice::STATUS_UNPAID)
            ->whereDate('due_date', '<', $asOf->toDateString())
            ->update(['status' => Invoice::STATUS_OVERDUE]);
    }

    public function autoIsolir(?Carbon $asOf = null): array
    {
        $asOf = $asOf ?? now();
        $graceDate = $asOf->copy()->subDays(config('billing.grace_days', 3))->toDateString();
        $isolated = [];

        Customer::where('status', Customer::STATUS_ACTIVE)
            ->whereHas('invoices', function ($q) use ($graceDate) {
                $q->whereIn('status', [Invoice::STATUS_UNPAID, Invoice::STATUS_OVERDUE])
                    ->whereDate('due_date', '<', $graceDate);
            })
            ->with(['router', 'package'])
            ->chunkById(100, function ($customers) use (&$isolated) {
                foreach ($customers as $customer) {
                    $customer->update(['status' => Customer::STATUS_ISOLATED]);
                    $this->mikrotik->setEnabled($customer, false);
                    $this->notifications->notify($customer, 'isolated');
                    $isolated[] = $customer->customer_no;
                }
            });

        return $isolated;
    }

    // --- internals ---

    private function money($amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }

    protected function newPayment(array $attrs): Payment
    {
        $payment = Payment::create(array_merge(['payment_no' => 'TMP'], $attrs));
        $payment->update(['payment_no' => Number::format(config('billing.payment_prefix', 'PAY'), $payment->id, 5, true)]);

        return $payment;
    }

    /**
     * Apply the side effects of a successful payment: ledger, invoice settle,
     * cycle advance. Returns whether the customer should be reactivated.
     * Must run inside a DB transaction.
     */
    protected function applyPaymentEffects(Payment $payment, Customer $customer, ?Invoice $invoice): bool
    {
        $customer->decrement('balance', $payment->amount);
        $this->ledger($customer, Transaction::TYPE_PAYMENT, $payment, 0, (float) $payment->amount, "Pembayaran {$payment->payment_no}", $payment->received_by);

        if (! $invoice) {
            return false;
        }

        $paidTotal = (float) $invoice->payments()->where('status', Payment::STATUS_SUCCESS)->sum('amount');

        if ($paidTotal + 0.001 < (float) $invoice->total) {
            return false;
        }

        $invoice->update(['status' => Invoice::STATUS_PAID, 'paid_at' => now()]);
        $this->advanceCustomerCycle($customer, $invoice);

        if ($customer->status === Customer::STATUS_ISOLATED) {
            $customer->update(['status' => Customer::STATUS_ACTIVE]);

            return true;
        }

        return false;
    }

    protected function advanceCustomerCycle(Customer $customer, Invoice $invoice): void
    {
        $next = $invoice->period_end
            ? Carbon::parse($invoice->period_end)
            : ($customer->package ? $customer->package->periodEndFrom(now()) : now()->addMonthNoOverflow());

        $customer->update(['next_due_date' => $next->toDateString()]);
    }

    protected function ledger(Customer $customer, string $type, $ref, float $debit, float $credit, string $description, ?int $userId): Transaction
    {
        $trx = Transaction::create([
            'trx_no' => 'TMP',
            'type' => $type,
            'ref_type' => $ref ? get_class($ref) : null,
            'ref_id' => $ref->id ?? null,
            'customer_id' => $customer->id,
            'debit' => $debit,
            'credit' => $credit,
            'balance_after' => $customer->fresh()->balance,
            'description' => $description,
            'created_by' => $userId,
        ]);

        $trx->update(['trx_no' => Number::format('TRX', $trx->id, 6, true)]);

        return $trx;
    }
}
