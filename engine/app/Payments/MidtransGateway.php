<?php

namespace App\Payments;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Setting;
use App\Payments\Contracts\PaymentGateway;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransGateway implements PaymentGateway
{
    public function __construct()
    {
        Config::$serverKey = Setting::get('midtrans_server_key') ?: config('services.midtrans.server_key');
        Config::$isProduction = (bool) (Setting::get('midtrans_is_production') ?? config('services.midtrans.is_production', false));
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function name(): string
    {
        return 'midtrans';
    }

    public function createCheckout(Payment $payment, Invoice $invoice, Customer $customer): array
    {
        if (empty(Config::$serverKey)) {
            throw new \RuntimeException('Server Key Midtrans belum diisi di Pengaturan.');
        }

        $amount = (int) round((float) $payment->amount);
        $orderId = $payment->payment_no;

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => $customer->name,
                'email' => $customer->email ?: 'noemail@example.com',
                'phone' => $customer->phone ?: '',
            ],
            'item_details' => [[
                'id' => $invoice->invoice_no,
                'price' => $amount,
                'quantity' => 1,
                'name' => 'Tagihan '.$invoice->invoice_no,
            ]],
        ];

        $snap = Snap::createTransaction($params);

        return [
            'order_id' => $orderId,
            'token' => $snap->token ?? null,
            'redirect_url' => $snap->redirect_url ?? null,
        ];
    }

    public function parseNotification(array $payload): array
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $serverKey = (string) (Setting::get('midtrans_server_key') ?: config('services.midtrans.server_key'));

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        if (! hash_equals($expected, (string) ($payload['signature_key'] ?? ''))) {
            throw new \RuntimeException('Signature Midtrans tidak valid.');
        }

        $trx = $payload['transaction_status'] ?? '';
        $fraud = $payload['fraud_status'] ?? 'accept';

        $status = match (true) {
            in_array($trx, ['settlement', 'capture'], true) && $fraud === 'accept' => 'success',
            $trx === 'pending' => 'pending',
            default => 'failed',
        };

        return [
            'order_id' => $orderId,
            'status' => $status,
            'gateway_ref' => $payload['transaction_id'] ?? null,
        ];
    }
}
