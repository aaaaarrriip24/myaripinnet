<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_ISOLATED = 'isolated';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_SUSPENDED = 'suspended';

    protected $fillable = [
        'customer_no', 'name', 'phone', 'email', 'address', 'identity_no',
        'type', 'package_id', 'router_id', 'pppoe_username', 'pppoe_password',
        'ip_address', 'status', 'due_day', 'registered_at', 'activated_at',
        'next_due_date', 'balance', 'notes',
    ];

    protected $hidden = ['pppoe_password'];

    protected $casts = [
        'pppoe_password' => 'encrypted',
        'due_day' => 'integer',
        'balance' => 'decimal:2',
        'registered_at' => 'date:Y-m-d',
        'activated_at' => 'datetime',
        'next_due_date' => 'date:Y-m-d',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(ServicePackage::class, 'package_id');
    }

    public function router(): BelongsTo
    {
        return $this->belongsTo(Router::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isHotspot(): bool
    {
        return $this->type === 'hotspot';
    }

    public function isPppoe(): bool
    {
        return $this->type === 'pppoe';
    }
}
