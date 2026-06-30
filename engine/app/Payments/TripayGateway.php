<?php

namespace App\Payments;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Payments\Contracts\PaymentGateway;

/**
 * Stub. Implement Tripay's create-transaction + callback signature here and set
 * PAYMENT_GATEWAY=tripay to activate.
 */
class TripayGateway implements PaymentGateway
{
    public function name(): string
    {
        return 'tripay';
    }

    public function createCheckout(Payment $payment, Invoice $invoice, Customer $customer): array
    {
        throw new \RuntimeException('Integrasi Tripay belum diaktifkan.');
    }

    public function parseNotification(array $payload): array
    {
        throw new \RuntimeException('Integrasi Tripay belum diaktifkan.');
    }
}
