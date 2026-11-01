<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MarketingVideo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'marketing_videos';

    protected $guarded = [
        'id'
    ];

    public function marketing_video_category()
    {
        return $this->belongsTo(MarketingVideoCategory::class, 'marketing_video_category_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 'yes');
    }

    public function scopeFree($query)
    {
        return $query->where('is_paid', 'free');
    }

    public function scopePaid($query)
    {
        return $query->where('is_paid', 'paid');
    }

    public function getIsNewStatusAttribute()
    {
        if ($this->is_new === 'true' && $this->is_new_expiry) {
            return Carbon::parse($this->is_new_expiry)->gt(Carbon::now());
        }
        return false;
    }

    /**
     * Extract YouTube Video ID from various URL patterns.
     */
    public function getYoutubeVideoIdAttribute()
    {
        if (empty($this->youtube_link)) {
            return null;
        }

        $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/|youtube\.com\/shorts\/)([^"&?\/ ]{11})/i';
        if (preg_match($pattern, $this->youtube_link, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Extract Vimeo Video ID from URL.
     */
    public function getVimeoVideoIdAttribute()
    {
        if (empty($this->vimeo_link)) {
            return null;
        }

        if (preg_match('/vimeo\.com\/(?:channels\/(?:\w+\/)?|groups\/([^\/]*)\/videos\/|album\/(\d+)\/video\/|video\/|)(\d+)/', $this->vimeo_link, $matches)) {
            return end($matches);
        }

        return null;
    }

    public function getYoutubeEmbedUrlAttribute()
    {
        $id = $this->youtube_video_id;
        return $id ? "https://www.youtube.com/embed/{$id}" : null;
    }

    public function getVimeoEmbedUrlAttribute()
    {
        $id = $this->vimeo_video_id;
        return $id ? "https://player.vimeo.com/video/{$id}" : null;
    }
}

