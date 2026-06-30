<?php

namespace App\Http\Controllers;

use App\Mikrotik\MikrotikManager;
use App\Models\Router;
use Illuminate\Http\Request;

class RouterController extends Controller
{
    public function __construct(private MikrotikManager $mikrotik) {}

    public function index(Request $request)
    {
        $query = Router::query()->withCount('customers');

        if ($search = $request->query('search')) {
            $query->where(function ($w) use ($search) {
                $w->where('name', 'like', "%{$search}%")->orWhere('host', 'like', "%{$search}%");
            });
        }

        return $this->paginated($query->orderBy('name')->paginate($this->perPage($request)));
    }

    public function show($id)
    {
        return $this->ok(Router::withCount('customers')->findOrFail($id));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $router = Router::create($data);
        $this->activity($request, 'router.create', $router, "Membuat router {$router->name}");

        return $this->created($router, 'Router berhasil dibuat.');
    }

    public function update(Request $request, $id)
    {
        $router = Router::findOrFail($id);
        $data = $this->validateData($request);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $router->update($data);
        $this->activity($request, 'router.update', $router, "Mengubah router {$router->name}");

        return $this->ok($router->fresh(), 'Router berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $router = Router::findOrFail($id);
        $router->delete();
        $this->activity($request, 'router.delete', $router, "Menghapus router {$router->name}");

        return $this->ok(null, 'Router berhasil dihapus.');
    }

    // --- Mikrotik operations ---

    public function test(Request $request, $id)
    {
        $router = Router::findOrFail($id);
        $result = $this->mikrotik->test($router);

        return $result['ok']
            ? $this->ok($result['data'] ?? null, $result['message'])
            : $this->fail($result['message'], 422);
    }

    public function profiles(Request $request, $id)
    {
        $router = Router::findOrFail($id);
        $type = $request->query('type', 'pppoe') === 'hotspot' ? 'hotspot' : 'pppoe';
        $result = $this->mikrotik->syncProfiles($router, $type);

        return $this->ok($result['data'], $result['ok'] ? 'OK' : ($result['message'] ?? 'Gagal sinkron profil.'));
    }

    public function active(Request $request, $id)
    {
        $router = Router::findOrFail($id);
        $type = $request->query('type', 'pppoe') === 'hotspot' ? 'hotspot' : 'pppoe';
        $result = $this->mikrotik->activeUsers($router, $type);

        return $this->ok($result['data'], $result['ok'] ? 'OK' : ($result['message'] ?? 'Gagal mengambil user aktif.'));
    }

    private function validateData(Request $request): array
    {
        return $this->validate($request, [
            'name' => 'required|string|max:100',
            'host' => 'required|string|max:150',
            'api_port' => 'required|integer|min:1|max:65535',
            'username' => 'required|string|max:100',
            'password' => 'nullable|string|max:200',
            'use_ssl' => 'boolean',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);
    }
}
