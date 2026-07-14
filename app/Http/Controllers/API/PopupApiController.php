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

        $popups = Popup::where('is_active', 'yes')->get();

        $validPopups = [];

        foreach ($popups as $popup) {
            if ($popup->type === 'validity') {
                if (now()->between($popup->start_date, $popup->expiry_date)) {
                    $validPopups[] = $popup;
                }
            } else if ($popup->type === 'one_time') {
                $hasViewed = \Illuminate\Support\Facades\DB::table('popup_user')
                    ->where('popup_id', $popup->id)
                    ->where('user_id', $user_id)
                    ->exists();

                if (!$hasViewed) {
                    $validPopups[] = $popup;
                }
            }
        }

        // Sort by newest first
        usort($validPopups, function ($a, $b) {
            return $b->created_at <=> $a->created_at;
        });

        // Check if we should return all or just the latest one
        if ($request->filled('all') && $request->all == 1) {
            return $this->sendSuccessResponse($validPopups);
        }

        // Return only the latest one if any exist
        $latest = count($validPopups) > 0 ? [$validPopups[0]] : [];
        return $this->sendSuccessResponse($latest);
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
