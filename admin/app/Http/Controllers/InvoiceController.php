<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiException;
use App\Services\EngineApi;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct(private EngineApi $api) {}

    public function index(Request $request)
    {
        $res = $this->api->get('/invoices', $request->only(['search', 'status', 'page', 'per_page']));

        return view('invoices.index', [
            'invoices' => $res['data'] ?? [],
            'meta' => $res['meta'] ?? [],
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    public function create(Request $request)
    {
        return view('invoices.form', [
            'customers' => $this->api->get('/customers', ['per_page' => 100])['data'] ?? [],
            'packages' => $this->api->get('/packages', ['per_page' => 100])['data'] ?? [],
            'selectedCustomer' => $request->query('customer_id'),
        ]);
    }

    public function store(Request $request)
    {
        try {
            $this->api->post('/invoices', $request->except(['_token', '_method']));
        } catch (ApiException $e) {
            return $this->apiBack($e);
        }

        return redirect()->route('invoices.index')->with('success', 'Tagihan berhasil dibuat.');
    }

    public function show(string $id)
    {
        return view('invoices.show', [
            'invoice' => $this->api->get("/invoices/{$id}")['data'],
        ]);
    }

    public function payLink(string $id)
    {
        try {
            $res = $this->api->post("/invoices/{$id}/pay-link");
        } catch (ApiException $e) {
            return back()->with('error', $e->getMessage());
        }

        $url = $res['data']['redirect_url'] ?? null;

        return $url
            ? redirect()->away($url)
            : back()->with('error', 'Gagal mendapatkan link pembayaran.');
    }

    public function cancel(string $id)
    {
        try {
            $this->api->post("/invoices/{$id}/cancel");
        } catch (ApiException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Tagihan dibatalkan.');
    }
}
