<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /** key => group mapping for known settings. */
    private array $groups = [
        'company_name' => 'company', 'company_address' => 'company',
        'company_phone' => 'company', 'company_email' => 'company',
        'currency' => 'general',
        'tax_percent' => 'billing', 'billing_generate_days_before' => 'billing', 'billing_grace_days' => 'billing',
        'payment_gateway' => 'payment', 'midtrans_server_key' => 'payment',
        'midtrans_client_key' => 'payment', 'midtrans_is_production' => 'payment',
        'wa_gateway' => 'notification', 'wa_fonnte_token' => 'notification',
    ];

    public function index()
    {
        $all = Setting::all()->pluck('value', 'key');

        return $this->ok($all);
    }

    public function update(Request $request)
    {
        $data = $request->input('settings', []);

        foreach ($data as $key => $value) {
            Setting::put($key, $value, $this->groups[$key] ?? 'general');
        }

        $this->activity($request, 'settings.update', null, 'Memperbarui pengaturan');

        return $this->ok(null, 'Pengaturan berhasil disimpan.');
    }
}
