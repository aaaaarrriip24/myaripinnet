<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\ServicePackage;
use App\Payments\PaymentGatewayManager;
use App\Services\BillingService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct(
        private BillingService $billing,
        private PaymentGatewayManager $gateways
    ) {}

    public function index(Request $request)
    {
        $query = Invoice::query()->with('customer:id,name,customer_no');

        if ($search = $request->query('search')) {
            $query->where('invoice_no', 'like', "%{$search}%")
                ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$search}%"));
        }
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        if ($customerId = $request->query('customer_id')) {
            $query->where('customer_id', $customerId);
        }

        return $this->paginated($query->latest()->paginate($this->perPage($request)));
    }

    public function show($id)
    {
        return $this->ok(Invoice::with(['customer', 'package:id,name', 'payments'])->findOrFail($id));
    }

    public function store(Request $request)
    {
        $data = $this->validate($request, [
            'customer_id' => 'required|integer|exists:customers,id',
            'package_id' => 'nullable|integer|exists:service_packages,id',
            'period_start' => 'nullable|date',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string|max:500',
        ]);

        $customer = Customer::findOrFail($data['customer_id']);
        $package = isset($data['package_id']) ? ServicePackage::find($data['package_id']) : null;

        $invoice = $this->billing->createInvoice($customer, [
            'package' => $package,
            'period_start' => $data['period_start'] ?? null,
            'due_date' => $data['due_date'] ?? null,
            'notes' => $data['notes'] ?? null,
            'created_by' => optional($request->user())->id,
        ]);

        $this->activity($request, 'invoice.create', $invoice, "Membuat tagihan {$invoice->invoice_no}");

        return $this->created($invoice->load('customer:id,name,customer_no'), 'Tagihan berhasil dibuat.');
    }

    public function payLink(Request $request, $id)
    {
        $invoice = Invoice::with('customer')->findOrFail($id);

        if ($invoice->status === Invoice::STATUS_PAID) {
            return $this->fail('Tagihan sudah lunas.', 422);
        }

        $gateway = $this->gateways->driver();
        $payment = $this->billing->createPendingGatewayPayment($invoice, $gateway->name());

        try {
            $checkout = $gateway->createCheckout($payment, $invoice, $invoice->customer);
            $payment->update(['gateway_ref' => $checkout['order_id']]);
            $this->activity($request, 'invoice.paylink', $invoice, "Link bayar {$gateway->name()} {$invoice->invoice_no}");

            return $this->ok($checkout, 'Link pembayaran dibuat.');
        } catch (\Throwable $e) {
            $this->billing->failGatewayPayment($payment);

            return $this->fail('Gagal membuat transaksi: '.$e->getMessage(), 422);
        }
    }

    public function cancel(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);

        if ($invoice->status === Invoice::STATUS_PAID) {
            return $this->fail('Tagihan yang sudah lunas tidak dapat dibatalkan.', 422);
        }

        $invoice->update(['status' => Invoice::STATUS_CANCELLED]);
        $this->activity($request, 'invoice.cancel', $invoice, "Membatalkan tagihan {$invoice->invoice_no}");

        return $this->ok($invoice->fresh(), 'Tagihan dibatalkan.');
    }
}
