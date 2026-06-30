<?php

namespace App\Payments\Contracts;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;

interface PaymentGateway
{
    public function name(): string;

    /**
     * Start a checkout. Returns ['order_id' => string, 'token' => ?string, 'redirect_url' => string].
     */
    public function createCheckout(Payment $payment, Invoice $invoice, Customer $customer): array;

    /**
     * Verify and normalise an incoming webhook notification.
     * Returns ['order_id' => string, 'status' => 'success'|'pending'|'failed', 'gateway_ref' => ?string].
     * Throws when the signature is invalid.
     */
    public function parseNotification(array $payload): array;
}
