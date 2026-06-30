@extends('layouts.app')
@section('title', $package ? 'Edit Paket' : 'Tambah Paket')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ $package ? route('packages.update', $package['id']) : route('packages.store') }}">
                @csrf
                @if ($package) @method('PUT') @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Paket <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $package['name'] ?? '') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tipe <span class="text-danger">*</span></label>
                        <select name="type" class="form-select @error('type') is-invalid @enderror">
                            @foreach (['pppoe' => 'PPPoE', 'hotspot' => 'Hotspot'] as $val => $label)
                                <option value="{{ $val }}" {{ old('type', $package['type'] ?? 'pppoe') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror"
                               value="{{ old('price', $package['price'] ?? 0) }}" required>
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Durasi <span class="text-danger">*</span></label>
                        <input type="number" name="duration_value" min="1" class="form-control @error('duration_value') is-invalid @enderror"
                               value="{{ old('duration_value', $package['duration_value'] ?? 1) }}" required>
                        @error('duration_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Satuan <span class="text-danger">*</span></label>
                        <select name="duration_unit" class="form-select">
                            <option value="month" {{ old('duration_unit', $package['duration_unit'] ?? 'month') === 'month' ? 'selected' : '' }}>Bulan (ikut kalender)</option>
                            <option value="day" {{ old('duration_unit', $package['duration_unit'] ?? '') === 'day' ? 'selected' : '' }}>Hari</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Profil Mikrotik</label>
                        <input type="text" name="mikrotik_profile" class="form-control"
                               value="{{ old('mikrotik_profile', $package['mikrotik_profile'] ?? '') }}" placeholder="mis. pppoe-10mbps">
                        <div class="form-text">Nama profil PPP/Hotspot di RouterOS.</div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Rate Limit</label>
                        <input type="text" name="rate_limit" class="form-control"
                               value="{{ old('rate_limit', $package['rate_limit'] ?? '') }}" placeholder="10M/10M">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Router</label>
                        <select name="router_id" class="form-select">
                            <option value="">— Semua / Tidak terikat —</option>
                            @foreach ($routers as $r)
                                <option value="{{ $r['id'] }}" {{ (string) old('router_id', $package['router_id'] ?? '') === (string) $r['id'] ? 'selected' : '' }}>{{ $r['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Keterangan</label>
                        <textarea name="description" class="form-control" rows="2">{{ old('description', $package['description'] ?? '') }}</textarea>
                    </div>
                    <div class="col-12">
                        <input type="hidden" name="is_active" value="0">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
                                   {{ old('is_active', $package['is_active'] ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Paket aktif</label>
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
                    <a href="{{ route('packages.index') }}" class="btn btn-light">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
