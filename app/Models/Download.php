<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Download extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'downloads';
    protected $guarded = [
        'id'
    ];
    public function download_category(){
        return $this->belongsTo('App\Models\DownloadCategory', 'download_category_id');
    }
}
