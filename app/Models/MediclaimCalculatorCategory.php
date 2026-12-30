<?php

namespace App\Models;

use App\Services\MediclaimCalculatorCacheService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MediclaimCalculatorCategory extends Model
{
    use HasFactory;

    protected $table = 'mediclaim_calculator_categories';

    protected $fillable = [
        'name',
        'url',
        'is_active',
        'sort_order',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'created_by' => 'integer',
        'updated_by' => 'integer',
    ];

    protected static function booted(): void
    {
        $flush = static fn () => app(MediclaimCalculatorCacheService::class)->flush();

        static::saved($flush);
        static::deleted($flush);
    }

    public function products(): HasMany
    {
        return $this->hasMany(MediclaimCalculatorProduct::class, 'category_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('name', 'asc')->orderBy('id', 'asc');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $trimmed = trim((string) $term);
        if ($trimmed === '') {
            return $query;
        }

        $escaped = addcslashes($trimmed, '\\%_');
        $like = '%' . $escaped . '%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('name', 'LIKE', $like)
                ->orWhere('url', 'LIKE', $like);
        });
    }
}
