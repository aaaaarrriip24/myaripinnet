@extends('layouts.app')
@section('title', 'Tagihan')

@section('content')
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <form class="d-flex gap-2" method="GET">
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari no tagihan / nama...">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua status</option>
                @foreach (['unpaid' => 'Belum bayar', 'paid' => 'Lunas', 'overdue' => 'Terlambat', 'cancelled' => 'Batal'] as $v => $l)
                    <option value="{{ $v }}" {{ ($filters['status'] ?? '') === $v ? 'selected' : '' }}>{{ $l }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('invoices.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Buat Tagihan</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>No. Tagihan</th><th>Pelanggan</th><th>Periode</th><th>Total</th><th>Status</th><th>Jatuh Tempo</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($invoices as $i)
                        <tr>
                            <td><a href="{{ route('invoices.show', $i['id']) }}" class="text-decoration-none"><code>{{ $i['invoice_no'] }}</code></a></td>
                            <td>{{ $i['customer']['name'] ?? '-' }}</td>
                            <td class="small">{{ tanggal($i['period_start'] ?? null) }} – {{ tanggal($i['period_end'] ?? null) }}</td>
                            <td>{{ rupiah($i['total']) }}</td>
                            <td>{!! status_badge($i['status']) !!}</td>
                            <td>{{ tanggal($i['due_date'] ?? null) }}</td>
                            <td class="text-end">
                                <a href="{{ route('invoices.show', $i['id']) }}" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada tagihan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @include('partials.pagination')
@endsection
