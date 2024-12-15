<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalesToolCategory extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'sales_tool_categories';
    protected $guarded = [
        'id'
    ];

    public function getIsNewAttribute()
    {
        return $this->salesTools()->where('is_new', "true")->exists();
    }

    public function salesTools()
    {
        return $this->hasMany(SalesTools::class, 'sales_tools_category_id', 'id');
    }
}
