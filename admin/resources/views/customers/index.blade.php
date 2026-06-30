@extends('layouts.app')
@section('title', 'Pelanggan')

@section('content')
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <form class="d-flex flex-wrap gap-2" method="GET">
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari nama / no / username...">
            <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua tipe</option>
                <option value="pppoe" {{ ($filters['type'] ?? '') === 'pppoe' ? 'selected' : '' }}>PPPoE</option>
                <option value="hotspot" {{ ($filters['type'] ?? '') === 'hotspot' ? 'selected' : '' }}>Hotspot</option>
            </select>
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua status</option>
                @foreach (['active' => 'Aktif', 'isolated' => 'Isolir', 'suspended' => 'Suspend', 'inactive' => 'Nonaktif'] as $v => $l)
                    <option value="{{ $v }}" {{ ($filters['status'] ?? '') === $v ? 'selected' : '' }}>{{ $l }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('customers.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Pelanggan</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>No. Pelanggan</th><th>Nama</th><th>Tipe</th><th>Paket</th><th>Status</th><th>Jatuh Tempo</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($customers as $c)
                        <tr>
                            <td><code>{{ $c['customer_no'] }}</code></td>
                            <td>
                                <a href="{{ route('customers.show', $c['id']) }}" class="fw-semibold text-decoration-none">{{ $c['name'] }}</a>
                                @if($c['phone'])<div class="small text-muted">{{ $c['phone'] }}</div>@endif
                            </td>
                            <td><span class="badge bg-info-subtle text-info text-uppercase">{{ $c['type'] }}</span></td>
                            <td>{{ $c['package']['name'] ?? '-' }}</td>
                            <td>{!! status_badge($c['status']) !!}</td>
                            <td>{{ tanggal($c['next_due_date'] ?? null) }}</td>
                            <td class="text-end">
                                <a href="{{ route('customers.show', $c['id']) }}" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('customers.edit', $c['id']) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('customers.destroy', $c['id']) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pelanggan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @include('partials.pagination')
@endsection
