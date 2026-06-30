@extends('layouts.app')
@section('title', 'Paket Layanan')

@section('content')
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <form class="d-flex gap-2" method="GET">
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari paket...">
            <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua tipe</option>
                <option value="pppoe" {{ ($filters['type'] ?? '') === 'pppoe' ? 'selected' : '' }}>PPPoE</option>
                <option value="hotspot" {{ ($filters['type'] ?? '') === 'hotspot' ? 'selected' : '' }}>Hotspot</option>
            </select>
            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('packages.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Paket</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Nama</th><th>Tipe</th><th>Harga</th><th>Durasi</th><th>Profil Mikrotik</th><th>Rate</th><th>Pelanggan</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($packages as $p)
                        <tr>
                            <td class="fw-semibold">{{ $p['name'] }}</td>
                            <td><span class="badge bg-info-subtle text-info text-uppercase">{{ $p['type'] }}</span></td>
                            <td>{{ rupiah($p['price']) }}</td>
                            <td>{{ $p['duration_value'] }} {{ $p['duration_unit'] === 'day' ? 'hari' : 'bulan' }}</td>
                            <td><code>{{ $p['mikrotik_profile'] ?? '-' }}</code></td>
                            <td>{{ $p['rate_limit'] ?? '-' }}</td>
                            <td>{{ $p['customers_count'] ?? 0 }}</td>
                            <td class="text-end">
                                <a href="{{ route('packages.edit', $p['id']) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('packages.destroy', $p['id']) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus paket ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada paket.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @include('partials.pagination')
@endsection
