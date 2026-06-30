<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiException;
use App\Services\EngineApi;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private EngineApi $api) {}

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        try {
            $res = $this->api->login($data['email'], $data['password']);
            $payload = $res['data'] ?? [];

            session([
                'api_token' => $payload['token'] ?? null,
                'user' => $payload['user'] ?? null,
            ]);
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        } catch (ApiException $e) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', $e->getMessage());
        }
    }

    public function logout(Request $request)
    {
        $this->api->logout();

        $request->session()->flush();
        $request->session()->regenerate();

        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }
}
