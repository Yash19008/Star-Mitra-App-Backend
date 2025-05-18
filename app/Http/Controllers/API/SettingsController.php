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
    
    public function set_android_version(Request $request)
    {
        Settings::where('key', 'android_version')->update(['value' => $request->version]);
        return $this->success('Android version set to '.$request->version, null, 200);
    }
}
