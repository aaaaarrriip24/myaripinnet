@extends('layouts.app')
@section('title', 'Log')

@section('content')
    <ul class="nav nav-pills mb-3">
        @foreach (['mikrotik' => 'Mikrotik', 'notifications' => 'Notifikasi', 'activity' => 'Aktivitas'] as $key => $label)
            <li class="nav-item">
                <a class="nav-link {{ $tab === $key ? 'active' : '' }}" href="{{ route('logs.index', ['tab' => $key]) }}">{{ $label }}</a>
            </li>
        @endforeach
    </ul>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover table-sm align-middle mb-0">
                @if ($tab === 'mikrotik')
                    <thead class="table-light"><tr><th>Waktu</th><th>Router</th><th>Pelanggan</th><th>Aksi</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($logs as $l)
                            <tr>
                                <td class="small">{{ tanggal($l['created_at'], true) }}</td>
                                <td>{{ $l['router']['name'] ?? '-' }}</td>
                                <td>{{ $l['customer']['name'] ?? '-' }}</td>
                                <td><code>{{ $l['action'] }}</code></td>
                                <td>{!! status_badge($l['status']) !!}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada log.</td></tr>
                        @endforelse
                    </tbody>
                @elseif ($tab === 'notifications')
                    <thead class="table-light"><tr><th>Waktu</th><th>Channel</th><th>Penerima</th><th>Template</th><th>Status</th><th>Error</th></tr></thead>
                    <tbody>
                        @forelse ($logs as $l)
                            <tr>
                                <td class="small">{{ tanggal($l['created_at'], true) }}</td>
                                <td class="text-uppercase">{{ $l['channel'] }}</td>
                                <td>{{ $l['recipient'] }}</td>
                                <td>{{ $l['template'] }}</td>
                                <td>{!! status_badge($l['status']) !!}</td>
                                <td class="small text-danger">{{ \Illuminate\Support\Str::limit($l['error'] ?? '', 40) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada log.</td></tr>
                        @endforelse
                    </tbody>
                @else
                    <thead class="table-light"><tr><th>Waktu</th><th>User</th><th>Aksi</th><th>Keterangan</th><th>IP</th></tr></thead>
                    <tbody>
                        @forelse ($logs as $l)
                            <tr>
                                <td class="small">{{ tanggal($l['created_at'], true) }}</td>
                                <td>{{ $l['user']['name'] ?? '-' }}</td>
                                <td><code>{{ $l['action'] }}</code></td>
                                <td>{{ $l['description'] ?? '-' }}</td>
                                <td class="small">{{ $l['ip'] ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada log.</td></tr>
                        @endforelse
                    </tbody>
                @endif
            </table>
        </div>
    </div>
    @include('partials.pagination')
@endsection
