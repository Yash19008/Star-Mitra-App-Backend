<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MarketingVideoCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'marketing_video_categories';

    protected $guarded = [
        'id'
    ];

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function subcategories()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function getIsNewStatusAttribute()
    {
        return $this->marketingVideos()
            ->where('is_new', 'true')
            ->where('is_new_expiry', '>', Carbon::now()->toDateTimeString())
            ->exists();
    }

    public function marketingVideos()
    {
        return $this->hasMany(MarketingVideo::class, 'marketing_video_category_id', 'id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 'yes');
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }
}
