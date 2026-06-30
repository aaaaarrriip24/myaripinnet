<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Payments\PaymentGatewayManager;
use App\Services\BillingService;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function __construct(
        private BillingService $billing,
        private PaymentGatewayManager $gateways
    ) {}

    /**
     * Public endpoint hit by Midtrans. Signature-verified; idempotent.
     */
    public function midtrans(Request $request)
    {
        $payload = $request->all();

        try {
            $result = $this->gateways->driver('midtrans')->parseNotification($payload);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 403);
        }

        $payment = Payment::where('payment_no', $result['order_id'])
            ->orWhere('gateway_ref', $result['order_id'])
            ->first();

        if (! $payment) {
            return response()->json(['message' => 'Pembayaran tidak ditemukan.'], 404);
        }

        if ($result['status'] === 'success') {
            $this->billing->finalizeGatewayPayment($payment, $result['gateway_ref']);
        } elseif ($result['status'] === 'failed') {
            $this->billing->failGatewayPayment($payment);
        }

        return response()->json(['message' => 'OK']);
    }
}
