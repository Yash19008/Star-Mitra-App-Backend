<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SumAssuredMaster extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'sum_assured_masters';
    protected $guarded = [
        'id'
    ];
}
