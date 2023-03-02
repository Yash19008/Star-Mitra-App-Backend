<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAPIkey
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle($request, Closure $next) {  
        //IF API KEY IS NOT MATCHED FORCEFULL LOGOUT OPERATION  
        if(config('custom_config.api_key') != $request->header('ApiKey')){    
            return response()->json(['message'=>trans('custom.auth_fail')],config('custom_config.api_forcefully_logout_res'));

        }
        return $next($request);
	}
}
