<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Lcobucci\JWT\Parser;

class AppUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public $api_fail;

    public function __construct()
    {
        $this->api_success = config('custom_config.api_success_res');
        $this->api_forcefully_logout = config('custom_config.api_forcefully_logout_res');
        $this->api_error = config('custom_config.api_error_res');
    }
    // protected function c_logout($request){

    //     Auth::guard('api')->user()->tokens->map(function ($token) use ($request){
    //         $token->revoke();
    //         $token->delete();
    //     });
    //     DB::table('employee_device_tokens')->where('user_id','=',Auth::guard('api')->user()->id)->delete();
    // }
    public function handle(Request $request, Closure $next)
    {  
        $user = Auth::guard('api')->user();
        if($user->is_active === '0'){
            $this->c_logout($request);
            return response()->json(['message'=>trans('custom.error_account_disable')],$this->api_forcefully_logout);
        }
        else if($user->deleted_at != NULL){
            $this->c_logout($request);
            return response()->json(['message'=>trans('custom.error_account_delete')],$this->api_forcefully_logout);
        }

        return $next($request);
    }
}
