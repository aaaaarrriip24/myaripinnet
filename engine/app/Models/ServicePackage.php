<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class ServicePackage extends Model
{
    protected $fillable = [
        'name', 'type', 'price', 'duration_value', 'duration_unit',
        'mikrotik_profile', 'rate_limit', 'router_id', 'is_active', 'description',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'duration_value' => 'integer',
        'is_active' => 'boolean',
    ];

    public function router(): BelongsTo
    {
        return $this->belongsTo(Router::class);
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class, 'package_id');
    }

    /**
     * Compute the end of a billing period starting at $start.
     *
     * unit=month follows the calendar (e.g. 15 Jan -> 15 Feb; 31 Jan -> 28/29 Feb
     * via addMonthsNoOverflow), so a "1 month" cycle is never a flat 30 days.
     * unit=day adds a fixed number of days (used for hotspot day vouchers).
     */
    public function periodEndFrom(Carbon $start): Carbon
    {
        return $this->duration_unit === 'day'
            ? $start->copy()->addDays((int) $this->duration_value)
            : $start->copy()->addMonthsNoOverflow((int) $this->duration_value);
    }

    public function durationLabel(): string
    {
        $unit = $this->duration_unit === 'day' ? 'hari' : 'bulan';

        return $this->duration_value.' '.$unit;
    }
}
