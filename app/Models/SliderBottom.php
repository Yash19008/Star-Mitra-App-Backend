<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SliderBottom extends Model
{
    use HasFactory;
    protected $table = 'slider_bottoms';
    protected $guarded = [
        'id'
    ];
}
