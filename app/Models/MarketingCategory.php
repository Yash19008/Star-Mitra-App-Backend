<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MarketingCategory extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'marketing_categories';
    protected $guarded = [
        'id'
    ];


    public function getIsNewStatusAttribute()
    {
        return $this->marketingCategory()->where('is_new', "true")->where('is_new_expiry', '>', Carbon::now()->toDateTimeString() )->exists();
    }

    public function marketingCategory()
    {
        return $this->hasMany(MarketingPoster::class, 'marketing_category_id', 'id');
    }
}
