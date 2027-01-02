<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    use HasFactory;
    protected $table = 'settings';
    protected $guarded = [
        'id'
    ];

    /**
     * Cache key for standalone calculator URL settings.
     */
    public const CALCULATOR_SETTINGS_CACHE_KEY = 'calculator_settings:urls';

    /**
     * Fixed calculator URL keys managed under the Calculator Settings tab.
     */
    public const CALCULATOR_URL_KEYS = [
        'bnpl_calculator_url' => 'BNPL Calculator',
        'renewal_calculator_url' => 'Renewal Calculator',
    ];
}
