@php
    $menu = [
        ['route' => 'dashboard',        'match' => 'dashboard',   'label' => 'Dashboard',   'icon' => 'bi-speedometer2'],
        ['route' => 'customers.index',  'match' => 'customers.*',  'label' => 'Pelanggan',   'icon' => 'bi-people'],
        ['route' => 'packages.index',   'match' => 'packages.*',   'label' => 'Paket',       'icon' => 'bi-box-seam'],
        ['route' => 'routers.index',    'match' => 'routers.*',    'label' => 'Router',      'icon' => 'bi-router'],
        ['route' => 'invoices.index',   'match' => 'invoices.*',   'label' => 'Tagihan',     'icon' => 'bi-receipt'],
        ['route' => 'payments.index',   'match' => 'payments.*',   'label' => 'Pembayaran',  'icon' => 'bi-cash-coin'],
        ['route' => 'logs.index',       'match' => 'logs.*',       'label' => 'Log',         'icon' => 'bi-journal-text'],
        ['route' => 'settings.index',   'match' => 'settings.*',   'label' => 'Pengaturan',  'icon' => 'bi-gear'],
    ];
@endphp
<aside class="sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-hdd-network"></i> <span>Mikrotik Billing</span>
    </div>
    <nav class="sidebar-nav">
        @foreach ($menu as $item)
            @php $exists = \Illuminate\Support\Facades\Route::has($item['route']); @endphp
            <a class="nav-link {{ $exists && request()->routeIs($item['match']) ? 'active' : '' }} {{ $exists ? '' : 'disabled' }}"
               href="{{ $exists ? route($item['route']) : '#' }}">
                <i class="bi {{ $item['icon'] }}"></i>
                <span>{{ $item['label'] }}</span>
                @unless ($exists)
                    <span class="badge bg-secondary ms-auto" style="font-size:.6rem;">soon</span>
                @endunless
            </a>
        @endforeach
    </nav>
    <div class="sidebar-footer small text-center">v0.1 — phase P0</div>
</aside>
