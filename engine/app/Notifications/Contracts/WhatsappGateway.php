<?php

namespace App\Notifications\Contracts;

interface WhatsappGateway
{
    public function name(): string;

    /**
     * @return array{ok: bool, response: mixed}
     */
    public function send(string $to, string $message): array;
}
