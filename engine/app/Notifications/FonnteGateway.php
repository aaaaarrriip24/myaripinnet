<?php

namespace App\Notifications;

use App\Models\Setting;
use App\Notifications\Contracts\WhatsappGateway;

class FonnteGateway implements WhatsappGateway
{
    public function name(): string
    {
        return 'fonnte';
    }

    public function send(string $to, string $message): array
    {
        $token = Setting::get('wa_fonnte_token') ?: config('services.fonnte.token');

        if (empty($token)) {
            return ['ok' => false, 'response' => 'WA_FONNTE_TOKEN belum diisi.'];
        }

        $ch = curl_init(config('services.fonnte.endpoint', 'https://api.fonnte.com/send'));
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Authorization: '.$token],
            CURLOPT_POSTFIELDS => http_build_query(['target' => $to, 'message' => $message]),
            CURLOPT_TIMEOUT => 20,
        ]);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false) {
            return ['ok' => false, 'response' => $error];
        }

        // Fonnte returns HTTP 200 even on failure; the real result is in "status".
        $decoded = json_decode($response, true);
        $ok = $code >= 200 && $code < 300
            && (! is_array($decoded) || ($decoded['status'] ?? true) !== false);

        return ['ok' => $ok, 'response' => $response];
    }
}
