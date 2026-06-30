<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Router extends Model
{
    protected $fillable = [
        'name', 'host', 'api_port', 'username', 'password', 'use_ssl',
        'status', 'last_seen_at', 'identity', 'os_version', 'description', 'is_active',
    ];

    // Never expose the stored credentials in API responses.
    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'encrypted',
        'use_ssl' => 'boolean',
        'is_active' => 'boolean',
        'api_port' => 'integer',
        'last_seen_at' => 'datetime',
    ];

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function packages(): HasMany
    {
        return $this->hasMany(ServicePackage::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(MikrotikLog::class);
    }
}
