<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContentType extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'content_types';

    protected $guarded = [
        'id'
    ];

    public function other_calculators()
    {
        return $this->hasMany(OtherCalculator::class, 'content_type_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 'yes');
    }
}

