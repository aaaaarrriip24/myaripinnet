<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiException;
use App\Services\EngineApi;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function __construct(private EngineApi $api) {}

    public function index()
    {
        return view('settings.index', [
            'settings' => $this->api->get('/settings')['data'] ?? [],
        ]);
    }

    public function update(Request $request)
    {
        try {
            $this->api->put('/settings', ['settings' => $request->except(['_token', '_method'])]);
        } catch (ApiException $e) {
            return $this->apiBack($e);
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
