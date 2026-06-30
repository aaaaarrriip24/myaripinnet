@extends('layouts.app')
@section('title', 'Detail Pelanggan')

@section('content')
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('customers.index') }}" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i></a>
        <a href="{{ route('customers.edit', $customer['id']) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil me-1"></i> Edit</a>
        <a href="{{ route('invoices.create', ['customer_id' => $customer['id']]) }}" class="btn btn-sm btn-outline-success"><i class="bi bi-receipt me-1"></i> Buat Tagihan</a>
        <a href="{{ route('payments.create', ['customer_id' => $customer['id']]) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-cash-coin me-1"></i> Catat Pembayaran</a>

        <span class="vr mx-1"></span>
        <form action="{{ route('customers.provision', $customer['id']) }}" method="POST">
            @csrf
            <button class="btn btn-sm btn-outline-info"><i class="bi bi-arrow-repeat me-1"></i> Provision ke Router</button>
        </form>
        @if (($customer['status'] ?? '') === 'active')
            <form action="{{ route('customers.isolate', $customer['id']) }}" method="POST" onsubmit="return confirm('Isolir (putus) pelanggan ini di router?')">
                @csrf
                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-slash-circle me-1"></i> Isolir</button>
            </form>
        @else
            <form action="{{ route('customers.activate', $customer['id']) }}" method="POST">
                @csrf
                <button class="btn btn-sm btn-outline-success"><i class="bi bi-check-circle me-1"></i> Aktifkan</button>
            </form>
        @endif
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-person-vcard me-1"></i> {{ $customer['name'] }}</span>
                    {!! status_badge($customer['status']) !!}
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @php
                            $rows = [
                                'No. Pelanggan' => $customer['customer_no'],
                                'Tipe' => strtoupper($customer['type']),
                                'No. HP' => $customer['phone'] ?? '-',
                                'Email' => $customer['email'] ?? '-',
                                'Alamat' => $customer['address'] ?? '-',
                                'No. Identitas' => $customer['identity_no'] ?? '-',
                                'Paket' => $customer['package']['name'] ?? '-',
                                'Router' => $customer['router']['name'] ?? '-',
                                'IP Address' => $customer['ip_address'] ?? '-',
                                'Tgl. Tagih' => $customer['due_day'],
                                'Jatuh Tempo Berikutnya' => tanggal($customer['next_due_date'] ?? null),
                                'Tgl. Daftar' => tanggal($customer['registered_at'] ?? null),
                            ];
                        @endphp
                        @foreach ($rows as $label => $value)
                            <div class="col-md-6">
                                <div class="small text-muted">{{ $label }}</div>
                                <div class="fw-semibold">{{ $value }}</div>
                            </div>
                        @endforeach
                        @if ($customer['notes'])
                            <div class="col-12"><div class="small text-muted">Catatan</div><div>{{ $customer['notes'] }}</div></div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-body text-center">
                    <div class="small text-muted">Saldo Tagihan (outstanding)</div>
                    <div class="h3 mb-0 {{ ($customer['balance'] ?? 0) > 0 ? 'text-danger' : 'text-success' }}">{{ rupiah($customer['balance'] ?? 0) }}</div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><i class="bi bi-key me-1"></i> Kredensial Layanan</div>
                <div class="card-body">
                    <div class="small text-muted">Username</div>
                    <div class="fw-semibold mb-2"><code>{{ $customer['pppoe_username'] ?? '-' }}</code></div>
                    <div class="small text-muted">Password</div>
                    <div class="fw-semibold"><code>{{ $customer['pppoe_password_plain'] ?? ($customer['pppoe_password'] ?? '-') }}</code></div>
                </div>
            </div>
        </div>
    </div>
@endsection
