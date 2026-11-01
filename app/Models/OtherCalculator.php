<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OtherCalculator extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'other_calculators';

    protected $guarded = [
        'id'
    ];

    public function other_category()
    {
        return $this->belongsTo(OtherCalculatorCategory::class, 'other_calculator_category_id');
    }

    public function content_type()
    {
        return $this->belongsTo(ContentType::class, 'content_type_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 'yes');
    }
}
