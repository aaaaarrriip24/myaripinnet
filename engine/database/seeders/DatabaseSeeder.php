<?php

namespace Database\Seeders;

use App\Models\Router;
use App\Models\ServicePackage;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Admin & operator accounts ---
        User::updateOrCreate(
            ['email' => 'admin@billing.test'],
            [
                'name' => 'Administrator',
                'password' => 'password',   // auto-hashed via the 'hashed' cast
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'operator@billing.test'],
            [
                'name' => 'Operator',
                'password' => 'password',
                'role' => 'operator',
                'is_active' => true,
            ]
        );

        // --- Base settings ---
        $settings = [
            ['key' => 'company_name', 'value' => 'My ISP', 'group' => 'company'],
            ['key' => 'company_address', 'value' => 'Jl. Contoh No. 1', 'group' => 'company'],
            ['key' => 'company_phone', 'value' => '0800-0000-0000', 'group' => 'company'],
            ['key' => 'company_email', 'value' => 'billing@example.com', 'group' => 'company'],
            ['key' => 'currency', 'value' => 'IDR', 'group' => 'general'],
            ['key' => 'tax_percent', 'value' => '0', 'group' => 'billing'],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], $s);
        }

        // --- Sample router (inactive placeholder; edit with real credentials) ---
        $router = Router::updateOrCreate(
            ['name' => 'Router Utama'],
            [
                'host' => '192.168.88.1',
                'api_port' => 8728,
                'username' => 'admin',
                'password' => '',          // set the real password from the panel
                'use_ssl' => false,
                'status' => 'unknown',
                'is_active' => true,
                'description' => 'Contoh router — ganti host/kredensial dengan RouterOS Anda.',
            ]
        );

        // --- Sample packages ---
        ServicePackage::updateOrCreate(
            ['name' => 'PPPoE 10 Mbps'],
            [
                'type' => 'pppoe',
                'price' => 150000,
                'duration_value' => 1,
                'duration_unit' => 'month',
                'mikrotik_profile' => 'pppoe-10mbps',
                'rate_limit' => '10M/10M',
                'router_id' => $router->id,
                'is_active' => true,
                'description' => 'Langganan bulanan 10 Mbps',
            ]
        );

        ServicePackage::updateOrCreate(
            ['name' => 'Hotspot Voucher 1 Hari'],
            [
                'type' => 'hotspot',
                'price' => 5000,
                'duration_value' => 1,
                'duration_unit' => 'day',
                'mikrotik_profile' => 'hotspot-1day',
                'rate_limit' => '2M/2M',
                'router_id' => $router->id,
                'is_active' => true,
                'description' => 'Voucher hotspot harian',
            ]
        );
    }
}
