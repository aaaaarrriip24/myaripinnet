<?php

namespace App\Support;

class Number
{
    /**
     * Build a zero-padded document number, optionally prefixed with year-month.
     * e.g. format('INV', 12, 5, true) => "INV-202607-00012".
     */
    public static function format(string $prefix, int $id, int $pad = 5, bool $withYearMonth = false): string
    {
        $ym = $withYearMonth ? now()->format('Ym').'-' : '';

        return $prefix.'-'.$ym.str_pad((string) $id, $pad, '0', STR_PAD_LEFT);
    }
}
