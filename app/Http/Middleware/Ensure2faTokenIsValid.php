<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class Ensure2faTokenIsValid
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (Auth::user()->google2fa_verified == 'yes') {
            
            if(!is_null(session('2fa'))){
                return $next($request);
            }
 
            return Inertia::render('App/Auth/TwofaAuth');
        }
 
        return $next($request);
    }
}
