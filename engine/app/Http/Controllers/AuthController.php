<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\PersonalAccessToken;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->input('email'))->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            return $this->fail('Email atau password salah.', 401);
        }

        if (! $user->is_active) {
            return $this->fail('Akun ini dinonaktifkan.', 403);
        }

        $user->forceFill(['last_login_at' => now()])->save();

        [$token, $plain] = PersonalAccessToken::issue(
            $user,
            'admin-panel',
            config('billing.token_ttl') ?: null
        );

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'auth.login',
            'description' => 'Login berhasil',
            'ip' => $request->ip(),
        ]);

        return $this->ok([
            'token' => $plain,
            'token_type' => 'Bearer',
            'user' => $user->only(['id', 'name', 'email', 'role', 'phone']),
        ], 'Login berhasil.');
    }

    public function me(Request $request)
    {
        return $this->ok($request->user()->only(['id', 'name', 'email', 'role', 'phone', 'last_login_at']));
    }

    public function logout(Request $request)
    {
        $tokenId = $request->attributes->get('access_token_id');

        if ($tokenId) {
            PersonalAccessToken::where('id', $tokenId)->delete();
        }

        return $this->ok(null, 'Logout berhasil.');
    }
}
