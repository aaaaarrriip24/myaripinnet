@extends('layouts.app')
@section('title', $customer ? 'Edit Pelanggan' : 'Tambah Pelanggan')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ $customer ? route('customers.update', $customer['id']) : route('customers.store') }}">
                @csrf
                @if ($customer) @method('PUT') @endif

                <h6 class="text-muted mb-3"><i class="bi bi-person me-1"></i> Data Pelanggan</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $customer['name'] ?? '') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">No. HP</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $customer['phone'] ?? '') }}" placeholder="0812...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $customer['email'] ?? '') }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address', $customer['address'] ?? '') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">No. Identitas (KTP)</label>
                        <input type="text" name="identity_no" class="form-control" value="{{ old('identity_no', $customer['identity_no'] ?? '') }}">
                    </div>
                </div>

                <hr class="my-4">
                <h6 class="text-muted mb-3"><i class="bi bi-hdd-network me-1"></i> Layanan</h6>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Tipe <span class="text-danger">*</span></label>
                        <select name="type" class="form-select">
                            <option value="pppoe" {{ old('type', $customer['type'] ?? 'pppoe') === 'pppoe' ? 'selected' : '' }}>PPPoE</option>
                            <option value="hotspot" {{ old('type', $customer['type'] ?? '') === 'hotspot' ? 'selected' : '' }}>Hotspot</option>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Paket</label>
                        <select name="package_id" class="form-select">
                            <option value="">— Pilih paket —</option>
                            @foreach ($packages as $p)
                                <option value="{{ $p['id'] }}" {{ (string) old('package_id', $customer['package_id'] ?? '') === (string) $p['id'] ? 'selected' : '' }}>
                                    {{ $p['name'] }} ({{ strtoupper($p['type']) }}) — {{ rupiah($p['price']) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Router</label>
                        <select name="router_id" class="form-select">
                            <option value="">— Pilih router —</option>
                            @foreach ($routers as $r)
                                <option value="{{ $r['id'] }}" {{ (string) old('router_id', $customer['router_id'] ?? '') === (string) $r['id'] ? 'selected' : '' }}>{{ $r['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Username Layanan</label>
                        <input type="text" name="pppoe_username" class="form-control @error('pppoe_username') is-invalid @enderror"
                               value="{{ old('pppoe_username', $customer['pppoe_username'] ?? '') }}">
                        @error('pppoe_username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Wajib untuk PPPoE. Dipakai sebagai secret/hotspot user.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Password Layanan</label>
                        <input type="text" name="pppoe_password" class="form-control @error('pppoe_password') is-invalid @enderror"
                               placeholder="{{ $customer ? 'Kosongkan jika tidak diubah' : '' }}">
                        @error('pppoe_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">IP Statis (opsional)</label>
                        <input type="text" name="ip_address" class="form-control @error('ip_address') is-invalid @enderror" value="{{ old('ip_address', $customer['ip_address'] ?? '') }}">
                        @error('ip_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tgl. Tagih (1-28)</label>
                        <input type="number" name="due_day" min="1" max="28" class="form-control" value="{{ old('due_day', $customer['due_day'] ?? 1) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tgl. Daftar</label>
                        <input type="date" name="registered_at" class="form-control" value="{{ old('registered_at', $customer['registered_at'] ?? '') }}">
                    </div>
                    @if ($customer)
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                @foreach (['active' => 'Aktif', 'isolated' => 'Isolir', 'suspended' => 'Suspend', 'inactive' => 'Nonaktif'] as $v => $l)
                                    <option value="{{ $v }}" {{ old('status', $customer['status'] ?? 'active') === $v ? 'selected' : '' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="col-12">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control" rows="2">{{ old('notes', $customer['notes'] ?? '') }}</textarea>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
                    <a href="{{ route('customers.index') }}" class="btn btn-light">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
