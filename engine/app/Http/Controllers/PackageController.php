<?php

namespace App\Http\Controllers;

use App\Models\ServicePackage;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $query = ServicePackage::query()->with('router:id,name')->withCount('customers');

        if ($search = $request->query('search')) {
            $query->where('name', 'like', "%{$search}%");
        }
        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        return $this->paginated($query->orderBy('name')->paginate($this->perPage($request)));
    }

    public function show($id)
    {
        return $this->ok(ServicePackage::with('router:id,name')->findOrFail($id));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $package = ServicePackage::create($data);
        $this->activity($request, 'package.create', $package, "Membuat paket {$package->name}");

        return $this->created($package, 'Paket berhasil dibuat.');
    }

    public function update(Request $request, $id)
    {
        $package = ServicePackage::findOrFail($id);
        $package->update($this->validateData($request));
        $this->activity($request, 'package.update', $package, "Mengubah paket {$package->name}");

        return $this->ok($package->fresh(), 'Paket berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $package = ServicePackage::findOrFail($id);
        $package->delete();
        $this->activity($request, 'package.delete', $package, "Menghapus paket {$package->name}");

        return $this->ok(null, 'Paket berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $this->validate($request, [
            'name' => 'required|string|max:120',
            'type' => 'required|in:pppoe,hotspot',
            'price' => 'required|numeric|min:0',
            'duration_value' => 'required|integer|min:1',
            'duration_unit' => 'required|in:month,day',
            'mikrotik_profile' => 'nullable|string|max:100',
            'rate_limit' => 'nullable|string|max:50',
            'router_id' => 'nullable|integer|exists:routers,id',
            'is_active' => 'boolean',
            'description' => 'nullable|string|max:500',
        ]);
    }
}
