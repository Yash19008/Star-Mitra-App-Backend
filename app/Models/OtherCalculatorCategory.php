<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OtherCalculatorCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'other_calculator_categories';

    protected $guarded = [
        'id'
    ];

    public function getIsNewStatusAttribute()
    {
        return $this->otherCalculators()
            ->where('is_new', 'true')
            ->where('is_new_expiry', '>', Carbon::now()->toDateTimeString())
            ->exists();
    }

    public function otherCalculators()
    {
        return $this->hasMany(OtherCalculator::class, 'other_calculator_category_id', 'id');
    }
}
