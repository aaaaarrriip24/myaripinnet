@extends('layouts.app')
@section('title', 'Kelola Router')

@section('content')
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('routers.index') }}" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i></a>
        <form action="{{ route('routers.test', $router['id']) }}" method="POST">
            @csrf
            <button class="btn btn-sm btn-primary"><i class="bi bi-plug me-1"></i> Test Koneksi</button>
        </form>
        <a href="{{ route('routers.edit', $router['id']) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil me-1"></i> Edit</a>
    </div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-router me-1"></i> {{ $router['name'] }}</span>
            {!! status_badge($router['status']) !!}
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3"><div class="small text-muted">Host</div><div class="fw-semibold">{{ $router['host'] }}:{{ $router['api_port'] }}</div></div>
                <div class="col-md-3"><div class="small text-muted">Identity</div><div class="fw-semibold">{{ $router['identity'] ?? '-' }}</div></div>
                <div class="col-md-3"><div class="small text-muted">RouterOS</div><div class="fw-semibold">{{ $router['os_version'] ?? '-' }}</div></div>
                <div class="col-md-3"><div class="small text-muted">Terakhir Online</div><div class="fw-semibold">{{ tanggal($router['last_seen_at'] ?? null, true) }}</div></div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        @foreach ([['PPP / PPPoE', $pppProfiles, $pppActive, 'pppoe'], ['Hotspot', $hsProfiles, $hsActive, 'hotspot']] as [$label, $profiles, $active, $type])
            <div class="col-lg-6">
                <div class="card mb-3">
                    <div class="card-header"><i class="bi bi-list-task me-1"></i> Profil {{ $label }} <span class="badge bg-secondary ms-1">{{ count($profiles) }}</span></div>
                    <div class="card-body">
                        @forelse ($profiles as $p)
                            <span class="badge bg-light text-dark border me-1 mb-1">{{ $p['name'] ?? '-' }}</span>
                        @empty
                            <span class="text-muted small">Tidak ada profil (router offline / kosong).</span>
                        @endforelse
                    </div>
                </div>
                <div class="card">
                    <div class="card-header"><i class="bi bi-broadcast me-1"></i> User Aktif {{ $label }} <span class="badge bg-success ms-1">{{ count($active) }}</span></div>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0 align-middle">
                            <thead class="table-light"><tr><th>User</th><th>Address</th><th>Uptime</th></tr></thead>
                            <tbody>
                                @forelse ($active as $a)
                                    <tr>
                                        <td>{{ $a['name'] ?? ($a['user'] ?? '-') }}</td>
                                        <td>{{ $a['address'] ?? '-' }}</td>
                                        <td>{{ $a['uptime'] ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada user aktif.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
