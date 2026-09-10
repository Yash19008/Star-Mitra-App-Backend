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
            'start_date' => 'datetime:Y-m-d',
            'expiry_date' => 'datetime:Y-m-d',
        ];
    }

    public function viewedByUsers()
    {
        return $this->belongsToMany(User::class, 'popup_user')->withPivot('viewed_at');
    }

    public function getContentAttribute($value)
    {
        return $value ? html_entity_decode($value) : $value;
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/popups/' . $this->image) : null;
    }
}
