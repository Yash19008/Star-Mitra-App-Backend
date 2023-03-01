<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    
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
