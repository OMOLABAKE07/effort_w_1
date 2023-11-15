<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Redirect;

class IsSchoolSubscribed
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

        $sub_school_id = Cookie::get('current_sub_school');

        $subscription = getActiveSubscription($sub_school_id);

        if (!is_null($subscription)) {
            return Redirect::route('home');
        }

        return $next($request);
    }
}
