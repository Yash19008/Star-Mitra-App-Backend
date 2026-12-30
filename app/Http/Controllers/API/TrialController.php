<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User;
use App\Models\AuditLog;

class TrialController extends Controller
{
    /**
     * Default trial duration in days.
     */
    public const TRIAL_DURATION_DAYS = 30;

    /**
     * Activate trial for the authenticated user.
     * Enforces one-time trial per user with atomic concurrency protection.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function activate(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'code' => '0',
                'message' => 'Unauthenticated.',
            ], 401);
        }

        // Check if user has already activated their trial
        if (!empty($user->trial_activated_at)) {
            return response()->json([
                'status' => 'error',
                'code' => '0',
                'message' => 'Trial has already been activated for this account.',
                'trial_activated_at' => $user->trial_activated_at ? Carbon::parse($user->trial_activated_at)->toDateTimeString() : null,
                'trial_expires_at' => $user->trial_expires_at ? Carbon::parse($user->trial_expires_at)->toDateTimeString() : null,
                'is_trial_active' => $user->is_trial_active,
                'user' => $user,
            ], 400);
        }

        $now = Carbon::now();
        $expiresAt = $now->copy()->addDays(self::TRIAL_DURATION_DAYS);

        // Atomic update to avoid race conditions with concurrent requests
        $affected = User::where('id', $user->id)
            ->whereNull('trial_activated_at')
            ->update([
                'trial_activated_at' => $now->toDateTimeString(),
                'trial_expires_at' => $expiresAt->toDateTimeString(),
                'updated_at' => $now->toDateTimeString(),
            ]);

        if ($affected === 0) {
            // Concurrent request already activated it
            $user->refresh();
            return response()->json([
                'status' => 'error',
                'code' => '0',
                'message' => 'Trial has already been activated for this account.',
                'trial_activated_at' => $user->trial_activated_at ? Carbon::parse($user->trial_activated_at)->toDateTimeString() : null,
                'trial_expires_at' => $user->trial_expires_at ? Carbon::parse($user->trial_expires_at)->toDateTimeString() : null,
                'is_trial_active' => $user->is_trial_active,
                'user' => $user,
            ], 400);
        }

        $user->refresh();

        // Audit Log entry
        try {
            AuditLog::create([
                'user_id' => $user->id,
                'timestamp' => $now->toDateTimeString(),
                'ip_address' => ip2long($request->ip()) ?: null,
                'action' => 'Activate Trial',
                'module' => 'User Trial',
                'message' => 'User activated 30-day trial period.',
                'old_data' => '',
                'new_data' => json_encode([
                    'trial_activated_at' => $user->trial_activated_at ? Carbon::parse($user->trial_activated_at)->toDateTimeString() : null,
                    'trial_expires_at' => $user->trial_expires_at ? Carbon::parse($user->trial_expires_at)->toDateTimeString() : null,
                ]),
                'other_info' => 'Trial Duration: ' . self::TRIAL_DURATION_DAYS . ' days',
            ]);
        } catch (\Throwable $e) {
            // Ignore audit log error if ip conversion or log fails
        }

        return response()->json([
            'status' => 'success',
            'code' => '1',
            'message' => 'Trial activated successfully for ' . self::TRIAL_DURATION_DAYS . ' days.',
            'trial_activated_at' => Carbon::parse($user->trial_activated_at)->toDateTimeString(),
            'trial_expires_at' => Carbon::parse($user->trial_expires_at)->toDateTimeString(),
            'is_trial_active' => true,
            'user' => $user,
        ], 200);
    }
}

