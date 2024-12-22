<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MarketingPoster extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'marketing_posters';
    protected $guarded = [
        'id'
    ];

    public function marketing_category()
    {
        return $this->belongsTo('App\Models\MarketingCategory', 'marketing_category_id');
    }
}
