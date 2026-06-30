<?php

namespace App\Notifications;

use App\Models\Setting;
use App\Notifications\Contracts\WhatsappGateway;

class WhatsappManager
{
    public function driver(?string $name = null): WhatsappGateway
    {
        $name = $name ?: (Setting::get('wa_gateway') ?: config('services.wa_gateway', 'fonnte'));

        return match ($name) {
            'wablas' => new WablasGateway(),
            default => new FonnteGateway(),
        };
    }
}
