<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServicingTool extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'servicing_tools';
    protected $guarded = [
        'id'
    ];
    public function servicing_category(){
        return $this->belongsTo('App\Models\ServicingToolCategory', 'servicing_tools_category_id');
    }
}
