<?php

namespace App\Models;

use Carbon\Carbon;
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


    public function getIsNewStatusAttribute()
    {
        return $this->servicingTools()->where('is_new', "true")->where('is_new_expiry', '<', Carbon::now()->toDateTimeString() )->exists();
    }

    public function servicingTools()
    {
        return $this->hasMany(ServicingTool::class, 'servicing_tools_category_id', 'id');
    }
}
