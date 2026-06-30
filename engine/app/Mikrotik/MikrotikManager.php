<?php

namespace App\Mikrotik;

use App\Mikrotik\Contracts\MikrotikDriver;
use App\Models\Customer;
use App\Models\MikrotikLog;
use App\Models\Router;

/**
 * High-level entry point used by controllers/jobs. Picks a driver, performs an
 * operation, records it in mikrotik_logs, and returns a uniform result array:
 * ['ok' => bool, 'message' => string, 'data' => mixed].
 */
class MikrotikManager
{
    public function driverFor(Router $router): MikrotikDriver
    {
        if (config('mikrotik.driver') === 'fake') {
            return new FakeDriver();
        }

        return new ApiDriver([
            'host' => $router->host,
            'user' => $router->username,
            'pass' => (string) $router->password, // decrypted by the model cast
            'port' => $router->api_port,
            'ssl' => $router->use_ssl,
            'timeout' => config('mikrotik.timeout'),
            'attempts' => config('mikrotik.attempts'),
        ]);
    }

    public function test(Router $router): array
    {
        try {
            $info = $this->driverFor($router)->testConnection();
            $router->update([
                'status' => 'online',
                'identity' => $info['identity'],
                'os_version' => $info['version'],
                'last_seen_at' => now(),
            ]);
            $this->log('router.test', $router, null, [], $info, 'success');

            return ['ok' => true, 'message' => 'Koneksi ke RouterOS berhasil.', 'data' => $info];
        } catch (\Throwable $e) {
            $router->update(['status' => 'offline']);
            $this->log('router.test', $router, null, [], ['error' => $e->getMessage()], 'failed');

            return ['ok' => false, 'message' => 'Gagal terhubung: '.$e->getMessage()];
        }
    }

    public function syncProfiles(Router $router, string $type): array
    {
        try {
            $profiles = $this->driverFor($router)->listProfiles($type);
            $this->log("profiles.{$type}", $router, null, [], ['count' => count($profiles)], 'success');

            return ['ok' => true, 'data' => $profiles];
        } catch (\Throwable $e) {
            $this->log("profiles.{$type}", $router, null, [], ['error' => $e->getMessage()], 'failed');

            return ['ok' => false, 'message' => $e->getMessage(), 'data' => []];
        }
    }

    public function activeUsers(Router $router, string $type): array
    {
        try {
            return ['ok' => true, 'data' => $this->driverFor($router)->listActive($type)];
        } catch (\Throwable $e) {
            $this->log("active.{$type}", $router, null, [], ['error' => $e->getMessage()], 'failed');

            return ['ok' => false, 'message' => $e->getMessage(), 'data' => []];
        }
    }

    public function provision(Customer $customer): array
    {
        if (! $customer->router) {
            return ['ok' => false, 'message' => 'Pelanggan belum terhubung ke router.'];
        }

        $data = $this->userData($customer);

        try {
            $this->driverFor($customer->router)->upsertUser($customer->type, $data);
            $this->log("{$customer->type}.upsert", $customer->router, $customer, $this->safe($data), ['ok' => true], 'success');

            return ['ok' => true, 'message' => 'Provisioning ke router berhasil.'];
        } catch (\Throwable $e) {
            $this->log("{$customer->type}.upsert", $customer->router, $customer, $this->safe($data), ['error' => $e->getMessage()], 'failed');

            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }

    public function setEnabled(Customer $customer, bool $enabled): array
    {
        if (! $customer->router || ! $customer->pppoe_username) {
            return ['ok' => false, 'message' => 'Data router/username tidak lengkap.'];
        }

        $action = "{$customer->type}.".($enabled ? 'enable' : 'disable');

        try {
            $this->driverFor($customer->router)->setUserEnabled($customer->type, $customer->pppoe_username, $enabled);
            $this->log($action, $customer->router, $customer, ['username' => $customer->pppoe_username], ['ok' => true], 'success');

            return ['ok' => true];
        } catch (\Throwable $e) {
            $this->log($action, $customer->router, $customer, ['username' => $customer->pppoe_username], ['error' => $e->getMessage()], 'failed');

            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }

    public function remove(Customer $customer): array
    {
        if (! $customer->router || ! $customer->pppoe_username) {
            return ['ok' => false, 'message' => 'Data router/username tidak lengkap.'];
        }

        try {
            $this->driverFor($customer->router)->removeUser($customer->type, $customer->pppoe_username);
            $this->log("{$customer->type}.remove", $customer->router, $customer, ['username' => $customer->pppoe_username], ['ok' => true], 'success');

            return ['ok' => true];
        } catch (\Throwable $e) {
            $this->log("{$customer->type}.remove", $customer->router, $customer, ['username' => $customer->pppoe_username], ['error' => $e->getMessage()], 'failed');

            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }

    private function userData(Customer $customer): array
    {
        return [
            'username' => $customer->pppoe_username,
            'password' => (string) $customer->pppoe_password,
            'profile' => optional($customer->package)->mikrotik_profile ?: 'default',
            'comment' => trim($customer->customer_no.' '.$customer->name),
            'remote_address' => $customer->ip_address,
            'disabled' => $customer->status !== Customer::STATUS_ACTIVE,
        ];
    }

    private function safe(array $data): array
    {
        $data['password'] = '***';

        return $data;
    }

    private function log(string $action, ?Router $router, ?Customer $customer, array $request, $response, string $status): void
    {
        MikrotikLog::create([
            'router_id' => $router?->id,
            'customer_id' => $customer?->id,
            'action' => $action,
            'request' => json_encode($request),
            'response' => json_encode($response),
            'status' => $status,
        ]);
    }
}
