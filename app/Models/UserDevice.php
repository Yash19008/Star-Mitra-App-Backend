<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDevice extends Model
{
    use HasFactory;

    protected $table = 'user_devices';

    protected $fillable = [
        'user_id',
        'fcm_token',
        'platform',
        'device_name',
        'last_seen_at',
    ];

    protected function casts(): array
    {
        return [
            'last_seen_at' => 'datetime',
        ];
    }

    /**
     * Get the user that owns the device.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope a query to only include active devices seen within $days.
     */
    public function scopeActive($query, int $days = 90)
    {
        return $query->where(function ($q) use ($days) {
            $q->where('last_seen_at', '>=', now()->subDays($days))
              ->orWhereNull('last_seen_at');
        });
    }

    /**
     * Scope a query to only include stale devices older than $days.
     */
    public function scopeStale($query, int $days = 90)
    {
        return $query->whereNotNull('last_seen_at')
            ->where('last_seen_at', '<', now()->subDays($days));
    }
}
