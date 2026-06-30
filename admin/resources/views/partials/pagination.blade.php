@php $cur = $meta['current_page'] ?? 1; $last = $meta['last_page'] ?? 1; @endphp
@if ($last > 1)
    <nav class="d-flex flex-wrap justify-content-between align-items-center mt-3 gap-2">
        <small class="text-muted">Menampilkan {{ $meta['from'] ?? 0 }}–{{ $meta['to'] ?? 0 }} dari {{ $meta['total'] ?? 0 }} data</small>
        <ul class="pagination pagination-sm mb-0">
            <li class="page-item {{ $cur <= 1 ? 'disabled' : '' }}">
                <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => $cur - 1]) }}">&laquo;</a>
            </li>
            @for ($i = max(1, $cur - 2); $i <= min($last, $cur + 2); $i++)
                <li class="page-item {{ $i == $cur ? 'active' : '' }}">
                    <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => $i]) }}">{{ $i }}</a>
                </li>
            @endfor
            <li class="page-item {{ $cur >= $last ? 'disabled' : '' }}">
                <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => $cur + 1]) }}">&raquo;</a>
            </li>
        </ul>
    </nav>
@endif
