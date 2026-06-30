@extends('layouts.app')
@section('title', 'Detail Pembayaran')

@section('content')
    <div class="mb-3"><a href="{{ route('payments.index') }}" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i></a></div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-cash-coin me-1"></i> {{ $payment['payment_no'] }}</span>
            {!! status_badge($payment['status']) !!}
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6"><div class="small text-muted">Pelanggan</div><div class="fw-semibold">{{ $payment['customer']['name'] ?? '-' }}</div></div>
                <div class="col-md-6"><div class="small text-muted">Tagihan</div><div class="fw-semibold">{{ $payment['invoice']['invoice_no'] ?? '-' }}</div></div>
                <div class="col-md-4"><div class="small text-muted">Nominal</div><div class="h5 mb-0">{{ rupiah($payment['amount']) }}</div></div>
                <div class="col-md-4"><div class="small text-muted">Metode</div><div class="fw-semibold text-capitalize">{{ $payment['method'] }}{{ $payment['gateway'] ? ' / '.$payment['gateway'] : '' }}</div></div>
                <div class="col-md-4"><div class="small text-muted">Tanggal Bayar</div><div class="fw-semibold">{{ tanggal($payment['paid_at'] ?? null, true) }}</div></div>
                <div class="col-md-6"><div class="small text-muted">Diterima oleh</div><div>{{ $payment['receiver']['name'] ?? '-' }}</div></div>
                @if ($payment['gateway_ref'])<div class="col-md-6"><div class="small text-muted">Ref Gateway</div><div><code>{{ $payment['gateway_ref'] }}</code></div></div>@endif
                @if ($payment['notes'])<div class="col-12"><div class="small text-muted">Catatan</div><div>{{ $payment['notes'] }}</div></div>@endif
            </div>
        </div>
    </div>
@endsection
