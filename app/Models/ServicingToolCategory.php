<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServicingToolCategory extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'servicing_tool_categories';
    protected $guarded = [
        'id'
    ];
}
