<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Settings;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CalculatorSettingController extends Controller
{
    protected string $main_module = 'CalculatorSettings';

    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $keys = array_keys(Settings::CALCULATOR_URL_KEYS);

        $stored = Settings::query()
            ->whereIn('key', $keys)
            ->pluck('value', 'key')
            ->all();

        $settings = [];
        foreach (Settings::CALCULATOR_URL_KEYS as $key => $label) {
            $settings[$key] = [
                'key' => $key,
                'label' => $label,
                'value' => $stored[$key] ?? '',
            ];
        }

        $title = 'Calculator Settings';
        $main_module = $this->main_module;

        return view('admin.calculator_settings.index', compact('settings', 'title', 'main_module'));
    }

    public function update(Request $request)
    {
        $rules = [];
        $messages = [];
        $normalized = [];

        foreach (Settings::CALCULATOR_URL_KEYS as $key => $label) {
            $raw = $request->input($key);
            $clean = is_string($raw) ? trim($raw) : $raw;
            $normalized[$key] = ($clean === '') ? null : $clean;

            $rules[$key] = ['nullable', 'string', 'max:500', 'url:http,https'];
            $messages["{$key}.url"] = "Please enter a valid HTTP or HTTPS URL for {$label}.";
            $messages["{$key}.max"] = "The URL for {$label} may not be greater than 500 characters.";
        }

        $request->merge($normalized);
        $validated = $request->validate($rules, $messages);

        $keys = array_keys(Settings::CALCULATOR_URL_KEYS);
        $oldData = Settings::query()
            ->whereIn('key', $keys)
            ->pluck('value', 'key')
            ->all();

        $newData = [];

        DB::transaction(function () use ($validated, &$newData) {
            foreach (Settings::CALCULATOR_URL_KEYS as $key => $label) {
                $value = $validated[$key] ?? null;
                Settings::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
                $newData[$key] = $value;
            }
        });

        Cache::forget(Settings::CALCULATOR_SETTINGS_CACHE_KEY);

        AuditLog::create([
            'user_id' => Auth::guard('admin')->id(),
            'timestamp' => Carbon::now()->toDateTimeString(),
            'ip_address' => ip2long($request->ip()) ?: 0,
            'action' => 'Update',
            'module' => $this->main_module,
            'message' => 'Calculator settings URLs updated.',
            'old_data' => json_encode($oldData),
            'new_data' => json_encode($newData),
            'other_info' => '',
        ]);

        return redirect()
            ->route('admin.calculator_settings.index')
            ->with('success', 'Calculator settings updated successfully.');
    }
}
