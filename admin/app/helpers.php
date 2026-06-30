<?php

use Illuminate\Support\Carbon;

if (! function_exists('rupiah')) {
    function rupiah($amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('tanggal')) {
    function tanggal($date, bool $withTime = false): string
    {
        if (empty($date)) {
            return '-';
        }

        try {
            $carbon = $date instanceof Carbon ? $date : Carbon::parse($date);
        } catch (\Throwable $e) {
            return (string) $date;
        }

        return $carbon->format($withTime ? 'd M Y H:i' : 'd M Y');
    }
}

if (! function_exists('status_badge')) {
    function status_badge(?string $status): string
    {
        $status = $status ?? '-';
        $map = [
            'active' => 'success', 'paid' => 'success', 'success' => 'success', 'online' => 'success',
            'isolated' => 'danger', 'overdue' => 'danger', 'failed' => 'danger', 'offline' => 'danger',
            'unpaid' => 'warning', 'pending' => 'warning', 'suspended' => 'warning',
            'inactive' => 'secondary', 'cancelled' => 'secondary', 'unknown' => 'secondary',
        ];
        $color = $map[$status] ?? 'secondary';

        return '<span class="badge bg-' . $color . '-subtle text-' . $color
            . ' border border-' . $color . '-subtle text-capitalize">' . e($status) . '</span>';
    }
}
