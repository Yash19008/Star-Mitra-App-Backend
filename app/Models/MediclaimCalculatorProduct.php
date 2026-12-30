<?php

namespace App\Models;

use App\Services\MediclaimCalculatorCacheService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MediclaimCalculatorProduct extends Model
{
    use HasFactory;

    protected $table = 'mediclaim_calculator_products';

    protected $fillable = [
        'category_id',
        'name',
        'product_id',
        'url',
        'is_upcoming',
        'is_active',
        'sort_order',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'category_id' => 'integer',
        'is_upcoming' => 'boolean',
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

    public function category(): BelongsTo
    {
        return $this->belongsTo(MediclaimCalculatorCategory::class, 'category_id');
    }

    /**
     * Return product URL when present, otherwise fall back to its loaded category URL, or null.
     */
    public function getEffectiveUrlAttribute(): ?string
    {
        $productUrl = is_string($this->url) ? trim($this->url) : '';
        if ($productUrl !== '') {
            return $productUrl;
        }

        if ($this->relationLoaded('category')) {
            $categoryUrl = is_string(optional($this->category)->url) ? trim($this->category->url) : '';
            return $categoryUrl !== '' ? $categoryUrl : null;
        }

        return null;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('is_upcoming', true);
    }

    public function scopeLive(Builder $query): Builder
    {
        return $query->where('is_upcoming', false);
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
                ->orWhere('product_id', 'LIKE', $like)
                ->orWhere('url', 'LIKE', $like)
                ->orWhereHas('category', function (Builder $catQuery) use ($like) {
                    $catQuery->where('name', 'LIKE', $like);
                });
        });
    }
}
