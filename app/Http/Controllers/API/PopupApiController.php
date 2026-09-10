<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Popup;
use Illuminate\Support\Facades\Auth;

class PopupApiController extends Controller
{
    public function getActivePopups(Request $request)
    {
        $user_id = Auth::id() ?: 1;

        $now = now();

        $query = Popup::where('is_active', 'yes')
            ->where(function ($query) use ($now, $user_id) {
                // Validity type logic
                $query->where(function ($q) use ($now) {
                    $q->where('type', 'validity')
                      ->where('start_date', '<=', $now)
                      ->where('expiry_date', '>=', $now);
                })
                // One-time type logic (ensure user hasn't viewed it)
                ->orWhere(function ($q) use ($user_id) {
                    $q->where('type', 'one_time')
                      ->whereNotExists(function ($subQuery) use ($user_id) {
                          $subQuery->select(\Illuminate\Support\Facades\DB::raw(1))
                                   ->from('popup_user')
                                   ->whereColumn('popup_user.popup_id', 'popups.id')
                                   ->where('popup_user.user_id', $user_id);
                      });
                });
            })
            ->orderBy('created_at', 'desc');

        // Check if we should return all or just the latest one
        if ($request->filled('all') && $request->all == 1) {
            return $this->sendSuccessResponse($query->get());
        }

        // Return only the latest one if any exist (as a single object or null)
        return $this->sendSuccessResponse($query->first());
    }

    public function markViewed(Request $request)
    {
        $user_id = Auth::id() ?: 1;
        $popup_id = $request->popup_id;

        if (!$popup_id) {
            return $this->sendErrorResponse(['message' => 'popup_id is required']);
        }

        $popup = Popup::find($popup_id);
        if (!$popup || $popup->type !== 'one_time') {
            return $this->sendErrorResponse(['message' => 'Invalid popup']);
        }

        \Illuminate\Support\Facades\DB::table('popup_user')->updateOrInsert(
            ['popup_id' => $popup_id, 'user_id' => $user_id],
            ['viewed_at' => now()]
        );

        return $this->sendPostSuccessResponse([
            'message' => 'Popup marked as viewed'
        ]);
    }
}
