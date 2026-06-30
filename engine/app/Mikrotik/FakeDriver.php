<?php

namespace App\Mikrotik;

use App\Mikrotik\Contracts\MikrotikDriver;

/**
 * In-memory driver for tests and for running the panel without a live router.
 * It records calls and returns canned data so lifecycle logic can be exercised.
 */
class FakeDriver implements MikrotikDriver
{
    /** @var array<int, array<string, mixed>> */
    public static array $calls = [];

    public function __construct(private array $config = []) {}

    public function testConnection(): array
    {
        $this->record('test', []);

        return ['identity' => 'FakeRouter', 'version' => '7.0-fake', 'board' => 'x86'];
    }

    public function upsertUser(string $type, array $data): void
    {
        $this->record("{$type}.upsert", $data);
    }

    public function setUserEnabled(string $type, string $username, bool $enabled): void
    {
        $this->record("{$type}.".($enabled ? 'enable' : 'disable'), ['username' => $username]);
    }

    public function removeUser(string $type, string $username): void
    {
        $this->record("{$type}.remove", ['username' => $username]);
    }

    public function listProfiles(string $type): array
    {
        $this->record("{$type}.profiles", []);

        return $type === 'hotspot'
            ? [['name' => 'default'], ['name' => 'hotspot-1day']]
            : [['name' => 'default'], ['name' => 'pppoe-10mbps']];
    }

    public function listActive(string $type): array
    {
        $this->record("{$type}.active", []);

        return [];
    }

    private function record(string $action, array $data): void
    {
        self::$calls[] = ['action' => $action, 'data' => $data];
    }
}
