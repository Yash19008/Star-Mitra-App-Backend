<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppActivityLog extends Model
{
    use HasFactory;

    protected $table = 'app_activity_logs';

    /**
     * Disable default Laravel updated_at timestamps.
     * Logs are immutable once created.
     */
    public $timestamps = false;

    protected $guarded = [
        'id',
    ];

    protected $casts = [
        'logged_at'  => 'datetime',
        'created_at' => 'datetime',
    ];

    /**
     * Get the user that performed the activity.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope to filter logs by date range.
     */
    public function scopeDateRange($query, ?string $from = null, ?string $to = null)
    {
        if ($from && $to) {
            return $query->whereBetween('logged_at', [
                $from . ' 00:00:00',
                $to . ' 23:59:59',
            ]);
        }

        if ($from) {
            return $query->where('logged_at', '>=', $from . ' 00:00:00');
        }

        if ($to) {
            return $query->where('logged_at', '<=', $to . ' 23:59:59');
        }

        return $query;
    }

    /**
     * Scope to filter logs by module name.
     */
    public function scopeModule($query, ?string $module = null)
    {
        if (!empty($module)) {
            return $query->where('module_name', $module);
        }

        return $query;
    }

    /**
     * Scope to filter logs by user ID.
     */
    public function scopeByUser($query, ?int $userId = null)
    {
        if (!empty($userId)) {
            return $query->where('user_id', $userId);
        }

        return $query;
    }
}
