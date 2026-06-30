<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiException;
use App\Services\EngineApi;
use Illuminate\Http\Request;

class RouterController extends Controller
{
    public function __construct(private EngineApi $api) {}

    public function index(Request $request)
    {
        $res = $this->api->get('/routers', $request->only(['search', 'page', 'per_page']));

        return view('routers.index', [
            'routers' => $res['data'] ?? [],
            'meta' => $res['meta'] ?? [],
            'filters' => $request->only('search'),
        ]);
    }

    public function create()
    {
        return view('routers.form', ['router' => null]);
    }

    public function store(Request $request)
    {
        try {
            $this->api->post('/routers', $request->except(['_token', '_method']));
        } catch (ApiException $e) {
            return $this->apiBack($e);
        }

        return redirect()->route('routers.index')->with('success', 'Router berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        return view('routers.show', [
            'router' => $this->api->get("/routers/{$id}")['data'],
            'pppProfiles' => $this->api->get("/routers/{$id}/profiles", ['type' => 'pppoe'])['data'] ?? [],
            'hsProfiles' => $this->api->get("/routers/{$id}/profiles", ['type' => 'hotspot'])['data'] ?? [],
            'pppActive' => $this->api->get("/routers/{$id}/active", ['type' => 'pppoe'])['data'] ?? [],
            'hsActive' => $this->api->get("/routers/{$id}/active", ['type' => 'hotspot'])['data'] ?? [],
        ]);
    }

    public function edit(string $id)
    {
        return view('routers.form', ['router' => $this->api->get("/routers/{$id}")['data']]);
    }

    public function update(Request $request, string $id)
    {
        try {
            $this->api->put("/routers/{$id}", $request->except(['_token', '_method']));
        } catch (ApiException $e) {
            return $this->apiBack($e);
        }

        return redirect()->route('routers.index')->with('success', 'Router berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        try {
            $this->api->delete("/routers/{$id}");
        } catch (ApiException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('routers.index')->with('success', 'Router berhasil dihapus.');
    }

    public function test(string $id)
    {
        try {
            $res = $this->api->post("/routers/{$id}/test");
        } catch (ApiException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', $res['message'] ?? 'Koneksi berhasil.');
    }
}
