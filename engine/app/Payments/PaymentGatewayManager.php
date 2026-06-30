<?php

namespace App\Payments;

use App\Models\Setting;
use App\Payments\Contracts\PaymentGateway;

class PaymentGatewayManager
{
    public function driver(?string $name = null): PaymentGateway
    {
        $name = $name ?: (Setting::get('payment_gateway') ?: config('services.payment_gateway', 'midtrans'));

        return match ($name) {
            'tripay' => new TripayGateway(),
            default => new MidtransGateway(),
        };
    }
}
