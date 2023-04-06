<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bugs extends Model
{
    use HasFactory;
    protected $table = 'bugs';
    protected $guarded = [
        'id'
    ];
    public function user(){
        return $this->belongsTo('App\Models\User', 'user_id');
    }
}
