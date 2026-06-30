<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MikrotikLog extends Model
{
    protected $fillable = [
        'router_id', 'customer_id', 'action', 'request', 'response', 'status',
    ];

    public function router(): BelongsTo
    {
        return $this->belongsTo(Router::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public static function record(string $action, array $data = []): self
    {
        return static::create(array_merge([
            'action' => $action,
            'status' => 'success',
        ], $data));
    }
}
