<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiException;
use App\Services\EngineApi;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function __construct(private EngineApi $api) {}

    public function index(Request $request)
    {
        $res = $this->api->get('/packages', $request->only(['search', 'type', 'page', 'per_page']));

        return view('packages.index', [
            'packages' => $res['data'] ?? [],
            'meta' => $res['meta'] ?? [],
            'filters' => $request->only(['search', 'type']),
        ]);
    }

    public function create()
    {
        return view('packages.form', ['package' => null, 'routers' => $this->routers()]);
    }

    public function store(Request $request)
    {
        try {
            $this->api->post('/packages', $request->except(['_token', '_method']));
        } catch (ApiException $e) {
            return $this->apiBack($e);
        }

        return redirect()->route('packages.index')->with('success', 'Paket berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        return view('packages.form', [
            'package' => $this->api->get("/packages/{$id}")['data'],
            'routers' => $this->routers(),
        ]);
    }

    public function update(Request $request, string $id)
    {
        try {
            $this->api->put("/packages/{$id}", $request->except(['_token', '_method']));
        } catch (ApiException $e) {
            return $this->apiBack($e);
        }

        return redirect()->route('packages.index')->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        try {
            $this->api->delete("/packages/{$id}");
        } catch (ApiException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('packages.index')->with('success', 'Paket berhasil dihapus.');
    }

    private function routers(): array
    {
        return $this->api->get('/routers', ['per_page' => 100])['data'] ?? [];
    }
}
