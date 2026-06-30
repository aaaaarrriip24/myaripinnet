<?php

namespace App\Mikrotik;

use App\Mikrotik\Contracts\MikrotikDriver;
use RouterOS\Client;
use RouterOS\Query;

class ApiDriver implements MikrotikDriver
{
    private ?Client $client = null;

    public function __construct(private array $config) {}

    private function client(): Client
    {
        if ($this->client === null) {
            $this->client = new Client([
                'host' => $this->config['host'],
                'user' => $this->config['user'],
                'pass' => (string) ($this->config['pass'] ?? ''),
                'port' => (int) ($this->config['port'] ?? 8728),
                'ssl' => (bool) ($this->config['ssl'] ?? false),
                'timeout' => (int) ($this->config['timeout'] ?? 5),
                'attempts' => (int) ($this->config['attempts'] ?? 1),
            ]);
        }

        return $this->client;
    }

    private function paths(string $type): array
    {
        return $type === 'hotspot'
            ? ['base' => '/ip/hotspot/user', 'active' => '/ip/hotspot/active/print', 'profile' => '/ip/hotspot/user/profile/print', 'service' => null]
            : ['base' => '/ppp/secret', 'active' => '/ppp/active/print', 'profile' => '/ppp/profile/print', 'service' => 'pppoe'];
    }

    public function testConnection(): array
    {
        $identity = $this->client()->query(new Query('/system/identity/print'))->read();
        $resource = $this->client()->query(new Query('/system/resource/print'))->read();

        return [
            'identity' => $identity[0]['name'] ?? null,
            'version' => $resource[0]['version'] ?? null,
            'board' => $resource[0]['board-name'] ?? null,
        ];
    }

    public function upsertUser(string $type, array $data): void
    {
        $p = $this->paths($type);
        $existingId = $this->findId($p['base'], $data['username']);

        $query = new Query($p['base'].($existingId ? '/set' : '/add'));

        if ($existingId) {
            $query->equal('numbers', $existingId);
        } else {
            $query->equal('name', $data['username']);
        }

        $query->equal('password', $data['password'] ?? '');

        if (! empty($data['profile'])) {
            $query->equal('profile', $data['profile']);
        }
        if ($p['service']) {
            $query->equal('service', $p['service']);
        }
        if (! empty($data['comment'])) {
            $query->equal('comment', $data['comment']);
        }
        if ($type === 'pppoe' && ! empty($data['remote_address'])) {
            $query->equal('remote-address', $data['remote_address']);
        }
        $query->equal('disabled', ! empty($data['disabled']) ? 'yes' : 'no');

        $this->client()->query($query)->read();
    }

    public function setUserEnabled(string $type, string $username, bool $enabled): void
    {
        $p = $this->paths($type);
        $id = $this->findId($p['base'], $username);
        if ($id === null) {
            return;
        }

        $query = (new Query($p['base'].'/set'))
            ->equal('numbers', $id)
            ->equal('disabled', $enabled ? 'no' : 'yes');

        $this->client()->query($query)->read();
    }

    public function removeUser(string $type, string $username): void
    {
        $p = $this->paths($type);
        $id = $this->findId($p['base'], $username);
        if ($id === null) {
            return;
        }

        $this->client()->query((new Query($p['base'].'/remove'))->equal('numbers', $id))->read();
    }

    public function listProfiles(string $type): array
    {
        return $this->client()->query(new Query($this->paths($type)['profile']))->read();
    }

    public function listActive(string $type): array
    {
        return $this->client()->query(new Query($this->paths($type)['active']))->read();
    }

    private function findId(string $base, string $username): ?string
    {
        $query = (new Query($base.'/print'))->where('name', '=', $username);
        $res = $this->client()->query($query)->read();

        return $res[0]['.id'] ?? null;
    }
}
