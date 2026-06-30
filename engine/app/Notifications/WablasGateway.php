<?php

namespace App\Notifications;

use App\Notifications\Contracts\WhatsappGateway;

/**
 * Stub. Implement Wablas send-message here and set WA_GATEWAY=wablas to use it.
 */
class WablasGateway implements WhatsappGateway
{
    public function name(): string
    {
        return 'wablas';
    }

    public function send(string $to, string $message): array
    {
        $token = config('services.wablas.token');

        if (empty($token)) {
            return ['ok' => false, 'response' => 'WA_WABLAS_TOKEN belum diisi.'];
        }

        $ch = curl_init(rtrim(config('services.wablas.domain'), '/').'/api/send-message');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Authorization: '.$token],
            CURLOPT_POSTFIELDS => http_build_query(['phone' => $to, 'message' => $message]),
            CURLOPT_TIMEOUT => 20,
        ]);
        $response = curl_exec($ch);
        $error = curl_error($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false) {
            return ['ok' => false, 'response' => $error];
        }

        return ['ok' => $code >= 200 && $code < 300, 'response' => $response];
    }
}
