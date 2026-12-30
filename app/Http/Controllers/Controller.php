<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Build the is_new / is_new_expiry / is_new_days fields safely for Carbon 3 strict scalar types.
     */
    protected function buildNewFlagPayload(Request $request): array
    {
        $rawDays = $request->input('is_new_expiry');
        $days = is_numeric($rawDays) ? max(0, (int) $rawDays) : null;

        return [
            'is_new' => $request->input('is_new') ?? 'false',
            'is_new_expiry' => ($days !== null && $days > 0)
                ? Carbon::now()->addDays($days)->toDateTimeString()
                : null,
            'is_new_days' => $days,
        ];
    }

    
    public function success($message, $data, $code = 200) {
        return response()->json(['status' => 'success', 'message'=> __($message), 'data'=> $data], $code);
    }

    public function failure($message, $data = null, $code = 200) {
        return response()->json(['status' => 'error', 'message'=> __($message), 'data'=> $data], $code);
    }
    
    public function sendSuccessResponse($result) {
        return response()->json($result,config('custom_config.api_success_res'));
    }

    public function sendPostSuccessResponse($result) {
        return response()->json($result,config('custom_config.api_post_success_res'));
    }

    public function sendErrorResponse($result) {
        return response()->json($result,config('custom_config.api_error_res'));
    }

    public function sendToManyResponse($result) {
        return response()->json($result,config('custom_config.api_too_many_requests'));
    }

    public function sendDeleteResponse($result) {
        return response()->json($result,config('custom_config.api_delete_success_res'));
    }
}
