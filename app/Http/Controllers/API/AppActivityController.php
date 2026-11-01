<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\AppActivityLog;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AppActivityController extends Controller
{
    /**
     * Log user app activity.
     * Supports both single event and batch events for maximum mobile network efficiency.
     * Accepts both camelCase (moduleName, moduleNavigation, timeStamp) and snake_case (module_name, module_navigation, timestamp).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function log(Request $request): JsonResponse
    {
        $userId = Auth::id() ?? $request->input('userId') ?? $request->input('user_id');

        // Check if client sent a batch of events
        $events = $request->input('events') ?? $request->input('logs');

        if (is_array($events) && count($events) > 0) {
            return $this->handleBatchLog($events, $userId);
        }

        return $this->handleSingleLog($request, $userId);
    }

    /**
     * Handle single event logging.
     */
    protected function handleSingleLog(Request $request, ?int $userId): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'module_name'       => 'required_without:moduleName|string|max:100',
            'moduleName'        => 'required_without:module_name|string|max:100',
            'module_navigation' => 'nullable|string|max:191',
            'moduleNavigation'  => 'nullable|string|max:191',
            'timestamp'         => 'nullable',
            'timeStamp'         => 'nullable',
        ]);

        if ($validator->fails()) {
            return $this->sendErrorResponse([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ]);
        }

        $moduleName = trim($request->input('moduleName') ?? $request->input('module_name'));
        $moduleNav  = $request->input('moduleNavigation') ?? $request->input('module_navigation');
        $moduleNav  = $moduleNav !== null ? trim($moduleNav) : null;
        $rawTime    = $request->input('timeStamp') ?? $request->input('timestamp') ?? $request->input('logged_at');

        $loggedAt = $this->parseTimestamp($rawTime);

        $activity = AppActivityLog::create([
            'user_id'           => $userId,
            'module_name'       => $moduleName,
            'module_navigation' => $moduleNav,
            'logged_at'         => $loggedAt,
        ]);

        return $this->sendPostSuccessResponse([
            'status'  => 'success',
            'message' => 'App activity logged successfully.',
            'id'      => $activity->id,
        ]);
    }

    /**
     * Handle batch logging for high-performance mobile telemetry.
     */
    protected function handleBatchLog(array $events, ?int $userId): JsonResponse
    {
        $now = Carbon::now();
        $records = [];

        foreach ($events as $event) {
            if (!is_array($event)) {
                continue;
            }

            $moduleName = trim($event['moduleName'] ?? $event['module_name'] ?? '');
            if ($moduleName === '') {
                continue;
            }

            $moduleNav = $event['moduleNavigation'] ?? $event['module_navigation'] ?? null;
            $moduleNav = $moduleNav !== null ? trim($moduleNav) : null;
            $rawTime   = $event['timeStamp'] ?? $event['timestamp'] ?? $event['logged_at'] ?? null;

            $records[] = [
                'user_id'           => $userId,
                'module_name'       => substr($moduleName, 0, 100),
                'module_navigation' => $moduleNav !== null ? substr($moduleNav, 0, 191) : null,
                'logged_at'         => $this->parseTimestamp($rawTime)->toDateTimeString(),
                'created_at'        => $now->toDateTimeString(),
            ];
        }

        if (count($records) > 0) {
            AppActivityLog::insert($records);
        }

        return $this->sendPostSuccessResponse([
            'status'       => 'success',
            'message'      => count($records) . ' app activity events logged successfully.',
            'logged_count' => count($records),
        ]);
    }

    /**
     * Safely parse various timestamp formats (Unix ms, Unix seconds, ISO-8601, SQL datetime).
     */
    protected function parseTimestamp($raw): Carbon
    {
        if (empty($raw)) {
            return Carbon::now();
        }

        try {
            if (is_numeric($raw)) {
                // Determine whether timestamp is in milliseconds (13 digits) or seconds (10 digits)
                return strlen((string) $raw) > 10
                    ? Carbon::createFromTimestampMs($raw)
                    : Carbon::createFromTimestamp($raw);
            }

            return Carbon::parse($raw);
        } catch (\Throwable $e) {
            return Carbon::now();
        }
    }
}
