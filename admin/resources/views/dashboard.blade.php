@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $cards = [
            ['label' => 'Total Pelanggan', 'value' => number_format($stats['customers']), 'icon' => 'bi-people', 'bg' => 'primary'],
            ['label' => 'Pelanggan Aktif', 'value' => number_format($stats['active']), 'icon' => 'bi-person-check', 'bg' => 'success'],
            ['label' => 'Terisolir', 'value' => number_format($stats['isolated']), 'icon' => 'bi-person-x', 'bg' => 'danger'],
            ['label' => 'Tagihan Belum Bayar', 'value' => number_format($stats['unpaid_invoices']), 'icon' => 'bi-receipt', 'bg' => 'warning'],
            ['label' => 'Pendapatan Bulan Ini', 'value' => 'Rp ' . number_format($stats['revenue_month'], 0, ',', '.'), 'icon' => 'bi-cash-stack', 'bg' => 'info'],
            ['label' => 'Router Online', 'value' => number_format($stats['routers_online']), 'icon' => 'bi-router', 'bg' => 'secondary'],
        ];
    @endphp

    <div class="row g-3">
        @foreach ($cards as $c)
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon bg-{{ $c['bg'] }} bg-opacity-10 text-{{ $c['bg'] }}">
                            <i class="bi {{ $c['icon'] }}"></i>
                        </div>
                        <div>
                            <div class="stat-value">{{ $c['value'] }}</div>
                            <div class="stat-label">{{ $c['label'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mt-1">
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-graph-up me-1"></i> Pendapatan 6 Bulan Terakhir</div>
                <div class="card-body"><canvas id="revenueChart" height="120"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-pie-chart me-1"></i> Ringkasan Layanan</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between py-1 border-bottom"><span>PPPoE</span><strong>{{ number_format($stats['pppoe'] ?? 0) }}</strong></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span>Hotspot</span><strong>{{ number_format($stats['hotspot'] ?? 0) }}</strong></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span>Total Router</span><strong>{{ number_format($stats['routers_total'] ?? 0) }}</strong></div>
                    <div class="d-flex justify-content-between py-1"><span>Router Online</span><strong class="text-success">{{ number_format($stats['routers_online'] ?? 0) }}</strong></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
    <script>
        new Chart(document.getElementById('revenueChart'), {
            type: 'bar',
            data: {
                labels: @json($revenue['labels'] ?? []),
                datasets: [{ label: 'Pendapatan', data: @json($revenue['data'] ?? []), backgroundColor: '#2563eb', borderRadius: 4 }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: { y: { ticks: { callback: v => 'Rp ' + Number(v).toLocaleString('id-ID') } } }
            }
        });
    </script>
@endpush
