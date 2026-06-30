<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use App\Services\BillingService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private BillingService $billing) {}

    public function index(Request $request)
    {
        $query = Payment::query()->with(['customer:id,name,customer_no', 'invoice:id,invoice_no']);

        if ($search = $request->query('search')) {
            $query->where('payment_no', 'like', "%{$search}%")
                ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$search}%"));
        }
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        if ($method = $request->query('method')) {
            $query->where('method', $method);
        }

        return $this->paginated($query->latest()->paginate($this->perPage($request)));
    }

    public function show($id)
    {
        return $this->ok(Payment::with(['customer', 'invoice', 'receiver:id,name'])->findOrFail($id));
    }

    public function store(Request $request)
    {
        $data = $this->validate($request, [
            'customer_id' => 'required|integer|exists:customers,id',
            'invoice_id' => 'nullable|integer|exists:invoices,id',
            'amount' => 'nullable|numeric|min:0',
            'method' => 'required|in:cash,transfer,gateway',
            'notes' => 'nullable|string|max:500',
        ]);

        $customer = Customer::findOrFail($data['customer_id']);

        $payment = $this->billing->recordPayment($customer, $data, $request->user());

        $this->activity($request, 'payment.create', $payment, "Pembayaran {$payment->payment_no}");

        return $this->created($payment->load(['customer:id,name,customer_no', 'invoice:id,invoice_no']), 'Pembayaran berhasil dicatat.');
    }
}
