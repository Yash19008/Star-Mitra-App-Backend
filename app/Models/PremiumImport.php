<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PremiumImport extends Model
{
    use HasFactory;
    protected $table = 'premium_imports';
    protected $guarded = [
        'id'
    ];
}
