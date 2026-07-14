<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Popup extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'expiry_date' => 'datetime',
        ];
    }

    public function viewedByUsers()
    {
        return $this->belongsToMany(User::class, 'popup_user')->withPivot('viewed_at');
    }

    public function getImageUrlAttribute()
    {
        return asset('storage/popups/' . $this->image);
    }
}
