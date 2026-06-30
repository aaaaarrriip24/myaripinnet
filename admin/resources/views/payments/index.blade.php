@extends('layouts.app')
@section('title', 'Pembayaran')

@section('content')
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <form class="d-flex gap-2" method="GET">
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari no / nama...">
            <select name="method" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua metode</option>
                @foreach (['cash' => 'Tunai', 'transfer' => 'Transfer', 'gateway' => 'Gateway'] as $v => $l)
                    <option value="{{ $v }}" {{ ($filters['method'] ?? '') === $v ? 'selected' : '' }}>{{ $l }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('payments.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Catat Pembayaran</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>No. Pembayaran</th><th>Pelanggan</th><th>Tagihan</th><th>Metode</th><th>Status</th><th>Tanggal</th><th class="text-end">Nominal</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse ($payments as $p)
                        <tr>
                            <td><code>{{ $p['payment_no'] }}</code></td>
                            <td>{{ $p['customer']['name'] ?? '-' }}</td>
                            <td>{{ $p['invoice']['invoice_no'] ?? '-' }}</td>
                            <td class="text-capitalize">{{ $p['method'] }}</td>
                            <td>{!! status_badge($p['status']) !!}</td>
                            <td>{{ tanggal($p['paid_at'] ?? $p['created_at'], true) }}</td>
                            <td class="text-end fw-semibold">{{ rupiah($p['amount']) }}</td>
                            <td class="text-end"><a href="{{ route('payments.show', $p['id']) }}" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @include('partials.pagination')
@endsection
