<?php

namespace App\Mikrotik\Contracts;

/**
 * Low-level RouterOS operations. One instance is bound to one router's
 * connection. $type is always "pppoe" or "hotspot".
 */
interface MikrotikDriver
{
    /** @return array{identity:?string, version:?string, board:?string} */
    public function testConnection(): array;

    /** Create the user if missing, otherwise update it. */
    public function upsertUser(string $type, array $data): void;

    public function setUserEnabled(string $type, string $username, bool $enabled): void;

    public function removeUser(string $type, string $username): void;

    /** @return array<int, array<string, mixed>> */
    public function listProfiles(string $type): array;

    /** @return array<int, array<string, mixed>> */
    public function listActive(string $type): array;
}
