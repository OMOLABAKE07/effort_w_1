<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
        // if (Auth::guard($guard)->check()) {
        //     return redirect(RouteServiceProvider::HOME);
        // }

        if (Auth::guard($guard)->check()) {

            if ($guard == "agent") {
                //user was authenticated with admin guard.
                return redirect()->route('agent.home');
            } else {
                //default guard.
                return redirect()->route('home');
                //return redirect(RouteServiceProvider::HOME);
            }
        }

        return $next($request);
    }
}
