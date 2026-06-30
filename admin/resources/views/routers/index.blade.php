@extends('layouts.app')
@section('title', 'Router')

@section('content')
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <form class="d-flex gap-2" method="GET">
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari nama / host...">
            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('routers.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Router</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th><th>Host</th><th>Status</th><th>Pelanggan</th><th>SSL</th><th>Aktif</th><th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($routers as $r)
                        <tr>
                            <td class="fw-semibold">
                                <a href="{{ route('routers.show', $r['id']) }}" class="text-decoration-none">{{ $r['name'] }}</a>
                                @if($r['identity'])<div class="small text-muted">{{ $r['identity'] }}</div>@endif
                            </td>
                            <td>{{ $r['host'] }}:{{ $r['api_port'] }}</td>
                            <td>{!! status_badge($r['status']) !!}</td>
                            <td>{{ $r['customers_count'] ?? 0 }}</td>
                            <td>@if($r['use_ssl'])<i class="bi bi-shield-check text-success"></i>@else<span class="text-muted">—</span>@endif</td>
                            <td>@if($r['is_active'])<i class="bi bi-check-circle text-success"></i>@else<i class="bi bi-x-circle text-muted"></i>@endif</td>
                            <td class="text-end">
                                <a href="{{ route('routers.show', $r['id']) }}" class="btn btn-sm btn-light" title="Kelola"><i class="bi bi-gear"></i></a>
                                <a href="{{ route('routers.edit', $r['id']) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('routers.destroy', $r['id']) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus router ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada router.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @include('partials.pagination')
@endsection
