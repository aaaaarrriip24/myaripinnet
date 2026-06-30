<?php

namespace App\Http\Controllers;

use App\Mikrotik\MikrotikManager;
use App\Models\Customer;
use App\Models\ServicePackage;
use App\Support\Number;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CustomerController extends Controller
{
    public function __construct(private MikrotikManager $mikrotik) {}

    public function index(Request $request)
    {
        $query = Customer::query()->with(['package:id,name,price,type', 'router:id,name']);

        if ($search = $request->query('search')) {
            $query->where(function ($w) use ($search) {
                $w->where('name', 'like', "%{$search}%")
                    ->orWhere('customer_no', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('pppoe_username', 'like', "%{$search}%");
            });
        }
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        return $this->paginated($query->latest()->paginate($this->perPage($request)));
    }

    public function show($id)
    {
        $customer = Customer::with(['package', 'router:id,name'])->findOrFail($id);
        // Expose the decrypted PPPoE secret only on the single-customer view.
        $customer->makeVisible('pppoe_password');
        $customer->pppoe_password_plain = $customer->pppoe_password;

        return $this->ok($customer);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $registeredAt = isset($data['registered_at']) ? Carbon::parse($data['registered_at']) : now();
        $data['registered_at'] = $registeredAt->toDateString();
        $data['activated_at'] = now();
        $data['status'] = $data['status'] ?? Customer::STATUS_ACTIVE;
        $data['next_due_date'] = $registeredAt->toDateString();
        $data['customer_no'] = 'TMP';

        $customer = Customer::create($data);
        $customer->update([
            'customer_no' => Number::format(config('billing.customer_prefix', 'CST'), $customer->id, 5),
        ]);

        $this->activity($request, 'customer.create', $customer, "Mendaftar pelanggan {$customer->name}");

        // NOTE: P2 dispatches router provisioning here.
        return $this->created($customer->fresh()->load('package:id,name'), 'Pelanggan berhasil didaftarkan.');
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $data = $this->validateData($request, $customer);

        if (empty($data['pppoe_password'])) {
            unset($data['pppoe_password']);
        }

        $customer->update($data);
        $this->activity($request, 'customer.update', $customer, "Mengubah pelanggan {$customer->name}");

        return $this->ok($customer->fresh()->load('package:id,name'), 'Pelanggan berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();
        $this->activity($request, 'customer.delete', $customer, "Menghapus pelanggan {$customer->name}");

        return $this->ok(null, 'Pelanggan berhasil dihapus.');
    }

    // --- Mikrotik lifecycle actions ---

    public function provision(Request $request, $id)
    {
        $customer = Customer::with(['package', 'router'])->findOrFail($id);
        $result = $this->mikrotik->provision($customer);
        $this->activity($request, 'customer.provision', $customer, $result['ok'] ? 'Provision ke router' : 'Provision gagal');

        return $result['ok'] ? $this->ok(null, $result['message']) : $this->fail($result['message'], 422);
    }

    public function isolate(Request $request, $id)
    {
        $customer = Customer::with(['package', 'router'])->findOrFail($id);
        $customer->update(['status' => Customer::STATUS_ISOLATED]);
        $result = $this->mikrotik->setEnabled($customer, false);
        $this->activity($request, 'customer.isolate', $customer, 'Isolir pelanggan');

        $msg = $result['ok'] ? 'Pelanggan diisolir & diputus di router.' : 'Status diisolir (router: '.$result['message'].')';

        return $this->ok($customer->fresh(), $msg);
    }

    public function activate(Request $request, $id)
    {
        $customer = Customer::with(['package', 'router'])->findOrFail($id);
        $customer->update(['status' => Customer::STATUS_ACTIVE]);
        $result = $this->mikrotik->setEnabled($customer, true);
        $this->activity($request, 'customer.activate', $customer, 'Aktivasi pelanggan');

        $msg = $result['ok'] ? 'Pelanggan diaktifkan & disambung di router.' : 'Status aktif (router: '.$result['message'].')';

        return $this->ok($customer->fresh(), $msg);
    }

    private function validateData(Request $request, ?Customer $customer = null): array
    {
        $unique = 'unique:customers,pppoe_username'.($customer ? ','.$customer->id : '');

        return $this->validate($request, [
            'name' => 'required|string|max:120',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:120',
            'address' => 'nullable|string|max:500',
            'identity_no' => 'nullable|string|max:50',
            'type' => 'required|in:pppoe,hotspot',
            'package_id' => 'nullable|integer|exists:service_packages,id',
            'router_id' => 'nullable|integer|exists:routers,id',
            'pppoe_username' => "required_if:type,pppoe|nullable|string|max:80|{$unique}",
            'pppoe_password' => ($customer ? 'nullable' : 'required_if:type,pppoe').'|nullable|string|max:80',
            'ip_address' => 'nullable|ip',
            'status' => 'nullable|in:active,isolated,inactive,suspended',
            'due_day' => 'nullable|integer|min:1|max:28',
            'registered_at' => 'nullable|date',
            'notes' => 'nullable|string|max:500',
        ]);
    }
}
