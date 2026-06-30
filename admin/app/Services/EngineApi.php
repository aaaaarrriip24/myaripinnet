<?php

namespace App\Services;

use App\Exceptions\ApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * Thin client for the Lumen backend REST API. The admin panel never touches
 * the business database directly — every read/write goes through here, carrying
 * the bearer token stored server-side in the session.
 */
class EngineApi
{
    protected function base(bool $auth = true): PendingRequest
    {
        $request = Http::baseUrl(config('engine.url'))
            ->acceptJson()
            ->asJson()
            ->timeout(config('engine.timeout'));

        if ($auth && session()->has('api_token')) {
            $request = $request->withToken(session('api_token'));
        }

        return $request;
    }

    // --- Auth ---

    public function login(string $email, string $password): array
    {
        $payload = ['email' => $email, 'password' => $password];

        return $this->handle(fn () => $this->base(false)->post('/auth/login', $payload));
    }

    public function me(): array
    {
        return $this->handle(fn () => $this->base()->get('/auth/me'));
    }

    public function logout(): void
    {
        try {
            $this->base()->post('/auth/logout');
        } catch (\Throwable $e) {
            // Logging out locally must succeed even if the engine is unreachable.
        }
    }

    // --- Generic verbs (used by resource controllers in P1+) ---

    public function get(string $path, array $query = []): array
    {
        return $this->handle(fn () => $this->base()->get($path, $query));
    }

    public function post(string $path, array $data = []): array
    {
        return $this->handle(fn () => $this->base()->post($path, $data));
    }

    public function put(string $path, array $data = []): array
    {
        return $this->handle(fn () => $this->base()->put($path, $data));
    }

    public function delete(string $path, array $data = []): array
    {
        return $this->handle(fn () => $this->base()->delete($path, $data));
    }

    /**
     * Execute a request and normalise success/failure into array|exception.
     */
    protected function handle(callable $call): array
    {
        try {
            /** @var Response $response */
            $response = $call();
        } catch (ConnectionException $e) {
            throw new ApiException('Tidak dapat terhubung ke server backend (engine). Pastikan service Lumen berjalan.', 503);
        }

        $body = $response->json() ?? [];

        if ($response->successful()) {
            return $body;
        }

        throw new ApiException(
            $body['message'] ?? 'Terjadi kesalahan pada server.',
            $response->status(),
            is_array($body['errors'] ?? null) ? $body['errors'] : []
        );
    }
}
