<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class User extends Authenticatable 
{
    use HasFactory, Notifiable, HasApiTokens, SoftDeletes;
  
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [
        'id'
    ];
  
    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'is_trial_active',
    ];
  
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'trial_activated_at' => 'datetime',
            'trial_expires_at' => 'datetime',
        ];
    }

    /**
     * Determine if the user's trial is currently active.
     */
    public function getIsTrialActiveAttribute(): bool
    {
        if (empty($this->trial_expires_at)) {
            return false;
        }

        return Carbon::now()->lt(Carbon::parse($this->trial_expires_at));
    }

    /**
     * Get the registered devices/tokens for the user.
     */
    public function devices()
    {
        return $this->hasMany(UserDevice::class, 'user_id');
    }
}
