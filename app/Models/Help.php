<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Help extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'helps';
    protected $guarded = [
        'id'
    ];
    public function help_category(){
        return $this->belongsTo('App\Models\HelpCategory', 'help_category_id');
    }
}
