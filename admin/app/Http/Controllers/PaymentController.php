<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiException;
use App\Services\EngineApi;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private EngineApi $api) {}

    public function index(Request $request)
    {
        $res = $this->api->get('/payments', $request->only(['search', 'status', 'method', 'page', 'per_page']));

        return view('payments.index', [
            'payments' => $res['data'] ?? [],
            'meta' => $res['meta'] ?? [],
            'filters' => $request->only(['search', 'status', 'method']),
        ]);
    }

    public function create(Request $request)
    {
        return view('payments.form', [
            'customers' => $this->api->get('/customers', ['per_page' => 100])['data'] ?? [],
        ]);
    }

    public function store(Request $request)
    {
        try {
            $this->api->post('/payments', $request->except(['_token', '_method']));
        } catch (ApiException $e) {
            return back()->withInput()->with('error', $e->getMessage())
                ->withErrors($e->errors ?: ['general' => [$e->getMessage()]]);
        }

        $redirect = $request->input('redirect_to');

        return ($redirect ? redirect($redirect) : redirect()->route('payments.index'))
            ->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function show(string $id)
    {
        return view('payments.show', [
            'payment' => $this->api->get("/payments/{$id}")['data'],
        ]);
    }
}
