<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();            
            if($user->status=='disable'){
                Auth::logout();
                return redirect('/')->with('error', __('custom.error_account_disable'));
            }
            else if($user->status=='delete'){
                Auth::logout();
                return redirect('/')->with('error', __('custom.error_account_delete'));
            }
           
            return $next($request);
        }
        else{
        
            return redirect('/');
           
        }
    }
}
