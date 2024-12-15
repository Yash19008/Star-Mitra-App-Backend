<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DownloadCategory extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'download_categories';
    protected $guarded = [
        'id'
    ];

    public function getIsNewAttribute()
    {
        return $this->downloads()->where('is_new', "true")->exists();
    }

    public function downloads()
    {
        return $this->hasMany(Download::class, 'download_category_id', 'id');
    }
}
