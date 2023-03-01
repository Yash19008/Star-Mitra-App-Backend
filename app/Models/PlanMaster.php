<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlanMaster extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'plan_masters';
    protected $guarded = [
        'id'
    ];
}
