@extends('layouts.app')
@section('title', 'Detail Tagihan')

@php
    $paid = collect($invoice['payments'] ?? [])->where('status', 'success')->sum('amount');
    $remaining = max(0, (float) $invoice['total'] - (float) $paid);
@endphp

@section('content')
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i></a>
        @if ($remaining > 0 && $invoice['status'] !== 'cancelled')
            <form action="{{ route('invoices.paylink', $invoice['id']) }}" method="POST">
                @csrf
                <button class="btn btn-sm btn-primary"><i class="bi bi-credit-card me-1"></i> Bayar via Midtrans</button>
            </form>
        @endif
        @if ($invoice['status'] !== 'paid' && $invoice['status'] !== 'cancelled')
            <form action="{{ route('invoices.cancel', $invoice['id']) }}" method="POST" onsubmit="return confirm('Batalkan tagihan ini?')">
                @csrf
                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-circle me-1"></i> Batalkan</button>
            </form>
        @endif
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-receipt me-1"></i> {{ $invoice['invoice_no'] }}</span>
                    {!! status_badge($invoice['status']) !!}
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6"><div class="small text-muted">Pelanggan</div><div class="fw-semibold">{{ $invoice['customer']['name'] ?? '-' }} <span class="text-muted">({{ $invoice['customer']['customer_no'] ?? '' }})</span></div></div>
                        <div class="col-md-6"><div class="small text-muted">Paket</div><div class="fw-semibold">{{ $invoice['package']['name'] ?? '-' }}</div></div>
                        <div class="col-md-6"><div class="small text-muted">Periode</div><div>{{ tanggal($invoice['period_start'] ?? null) }} – {{ tanggal($invoice['period_end'] ?? null) }}</div></div>
                        <div class="col-md-6"><div class="small text-muted">Jatuh Tempo</div><div>{{ tanggal($invoice['due_date'] ?? null) }}</div></div>
                    </div>
                    <hr>
                    <table class="table table-sm mb-0">
                        <tr><td>Subtotal</td><td class="text-end">{{ rupiah($invoice['amount']) }}</td></tr>
                        <tr><td>Pajak</td><td class="text-end">{{ rupiah($invoice['tax']) }}</td></tr>
                        <tr class="fw-bold"><td>Total</td><td class="text-end">{{ rupiah($invoice['total']) }}</td></tr>
                        <tr><td>Terbayar</td><td class="text-end text-success">{{ rupiah($paid) }}</td></tr>
                        <tr class="fw-bold"><td>Sisa</td><td class="text-end text-danger">{{ rupiah($remaining) }}</td></tr>
                    </table>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header"><i class="bi bi-cash-stack me-1"></i> Riwayat Pembayaran</div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0 align-middle">
                        <thead class="table-light"><tr><th>No</th><th>Tanggal</th><th>Metode</th><th>Status</th><th class="text-end">Nominal</th></tr></thead>
                        <tbody>
                            @forelse ($invoice['payments'] ?? [] as $p)
                                <tr>
                                    <td><a href="{{ route('payments.show', $p['id']) }}" class="text-decoration-none"><code>{{ $p['payment_no'] }}</code></a></td>
                                    <td>{{ tanggal($p['paid_at'] ?? $p['created_at'], true) }}</td>
                                    <td class="text-capitalize">{{ $p['method'] }}</td>
                                    <td>{!! status_badge($p['status']) !!}</td>
                                    <td class="text-end">{{ rupiah($p['amount']) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-3">Belum ada pembayaran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            @if ($remaining > 0 && $invoice['status'] !== 'cancelled')
                <div class="card">
                    <div class="card-header"><i class="bi bi-cash-coin me-1"></i> Catat Pembayaran</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('payments.store') }}">
                            @csrf
                            <input type="hidden" name="customer_id" value="{{ $invoice['customer_id'] }}">
                            <input type="hidden" name="invoice_id" value="{{ $invoice['id'] }}">
                            <input type="hidden" name="redirect_to" value="{{ route('invoices.show', $invoice['id']) }}">
                            <div class="mb-3">
                                <label class="form-label">Nominal</label>
                                <input type="number" step="0.01" name="amount" class="form-control" value="{{ $remaining }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Metode</label>
                                <select name="method" class="form-select">
                                    <option value="cash">Tunai</option>
                                    <option value="transfer">Transfer</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Catatan</label>
                                <input type="text" name="notes" class="form-control">
                            </div>
                            <button class="btn btn-success w-100"><i class="bi bi-check-lg me-1"></i> Simpan Pembayaran</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
