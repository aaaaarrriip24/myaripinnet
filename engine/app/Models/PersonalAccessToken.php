<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class PersonalAccessToken extends Model
{
    protected $fillable = [
        'user_id', 'name', 'token', 'abilities', 'last_used_at', 'expires_at',
    ];

    protected $hidden = ['token'];

    protected $casts = [
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Issue a new token for the given user. Returns [model, plainTextToken].
     */
    public static function issue(User $user, ?string $name = null, ?int $ttlMinutes = null): array
    {
        $plain = Str::random(64);

        $token = static::create([
            'user_id' => $user->id,
            'name' => $name ?? 'admin-panel',
            'token' => hash('sha256', $plain),
            'last_used_at' => now(),
            'expires_at' => $ttlMinutes ? now()->addMinutes($ttlMinutes) : null,
        ]);

        return [$token, $plain];
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }
}
