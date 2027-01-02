<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\Controller;
use App\Models\Settings;

class SettingsController extends Controller
{
    public function get_settings(Request $request)
    {
        $settings = Settings::all();
        return $this->sendSuccessResponse($settings);
    }

    /**
     * Fetch fixed standalone calculator URL settings (BNPL Calculator, Renewal Calculator).
     */
    public function getCalculatorSettings(): JsonResponse
    {
        $data = Cache::remember(Settings::CALCULATOR_SETTINGS_CACHE_KEY, 3600, function () {
            $keys = array_keys(Settings::CALCULATOR_URL_KEYS);

            $stored = Settings::query()
                ->whereIn('key', $keys)
                ->pluck('value', 'key')
                ->all();

            $result = [];
            foreach (Settings::CALCULATOR_URL_KEYS as $key => $label) {
                $raw = $stored[$key] ?? null;
                $url = (is_string($raw) && trim($raw) !== '') ? trim($raw) : null;
                $shortKey = str_ends_with($key, '_url') ? substr($key, 0, -4) : $key;

                $result[$shortKey] = [
                    'key' => $key,
                    'label' => $label,
                    'url' => $url,
                ];
            }

            return $result;
        });

        return response()->json([
            'message' => 'success',
            'data' => $data,
        ], 200);
    }

    public function set_android_version(Request $request)
    {
        Settings::where('key', 'android_version')->update(['value' => $request->version]);
        return $this->success('Android version set to '.$request->version, null, 200);
    }
}
