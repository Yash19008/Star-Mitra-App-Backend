<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalesTools extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'sales_tools';
    protected $guarded = [
        'id'
    ];
    public function sales_category(){
        return $this->belongsTo('App\Models\SalesToolCategory', 'sales_tools_category_id');
    }
}
