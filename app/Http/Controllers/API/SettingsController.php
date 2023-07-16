<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Settings;

class SettingsController extends Controller
{
    public function get_settings(Request $request)
    {
        $settings = Settings::all();
        return $this->sendSuccessResponse($settings);
    }
}
