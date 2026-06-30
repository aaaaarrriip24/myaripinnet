@extends('layouts.app')
@section('title', $router ? 'Edit Router' : 'Tambah Router')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ $router ? route('routers.update', $router['id']) : route('routers.store') }}">
                @csrf
                @if ($router) @method('PUT') @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Router <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $router['name'] ?? '') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Host / IP <span class="text-danger">*</span></label>
                        <input type="text" name="host" class="form-control @error('host') is-invalid @enderror"
                               value="{{ old('host', $router['host'] ?? '') }}" placeholder="192.168.88.1" required>
                        @error('host')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Port API <span class="text-danger">*</span></label>
                        <input type="number" name="api_port" class="form-control @error('api_port') is-invalid @enderror"
                               value="{{ old('api_port', $router['api_port'] ?? 8728) }}" required>
                        @error('api_port')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                               value="{{ old('username', $router['username'] ?? '') }}" required>
                        @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                               placeholder="{{ $router ? 'Kosongkan jika tidak diubah' : '' }}" autocomplete="new-password">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Keterangan</label>
                        <textarea name="description" class="form-control" rows="2">{{ old('description', $router['description'] ?? '') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <input type="hidden" name="use_ssl" value="0">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="use_ssl" value="1" class="form-check-input" id="use_ssl"
                                   {{ old('use_ssl', $router['use_ssl'] ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="use_ssl">Gunakan SSL (api-ssl / port 8729)</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <input type="hidden" name="is_active" value="0">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
                                   {{ old('is_active', $router['is_active'] ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Router aktif</label>
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
                    <a href="{{ route('routers.index') }}" class="btn btn-light">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
