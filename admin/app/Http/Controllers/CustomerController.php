<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiException;
use App\Services\EngineApi;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(private EngineApi $api) {}

    public function index(Request $request)
    {
        $res = $this->api->get('/customers', $request->only(['search', 'status', 'type', 'page', 'per_page']));

        return view('customers.index', [
            'customers' => $res['data'] ?? [],
            'meta' => $res['meta'] ?? [],
            'filters' => $request->only(['search', 'status', 'type']),
        ]);
    }

    public function create()
    {
        return view('customers.form', array_merge(['customer' => null], $this->formData()));
    }

    public function store(Request $request)
    {
        try {
            $this->api->post('/customers', $request->except(['_token', '_method']));
        } catch (ApiException $e) {
            return $this->apiBack($e);
        }

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil didaftarkan.');
    }

    public function show(string $id)
    {
        return view('customers.show', [
            'customer' => $this->api->get("/customers/{$id}")['data'],
        ]);
    }

    public function edit(string $id)
    {
        return view('customers.form', array_merge(
            ['customer' => $this->api->get("/customers/{$id}")['data']],
            $this->formData()
        ));
    }

    public function update(Request $request, string $id)
    {
        try {
            $this->api->put("/customers/{$id}", $request->except(['_token', '_method']));
        } catch (ApiException $e) {
            return $this->apiBack($e);
        }

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        try {
            $this->api->delete("/customers/{$id}");
        } catch (ApiException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil dihapus.');
    }

    public function provision(string $id)
    {
        try {
            $res = $this->api->post("/customers/{$id}/provision");
        } catch (ApiException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', $res['message'] ?? 'Provisioning berhasil.');
    }

    public function isolate(string $id)
    {
        try {
            $res = $this->api->post("/customers/{$id}/isolate");
        } catch (ApiException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', $res['message'] ?? 'Pelanggan diisolir.');
    }

    public function activate(string $id)
    {
        try {
            $res = $this->api->post("/customers/{$id}/activate");
        } catch (ApiException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', $res['message'] ?? 'Pelanggan diaktifkan.');
    }

    private function formData(): array
    {
        return [
            'packages' => $this->api->get('/packages', ['per_page' => 100])['data'] ?? [],
            'routers' => $this->api->get('/routers', ['per_page' => 100])['data'] ?? [],
        ];
    }
}
