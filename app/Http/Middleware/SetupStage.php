<?php

namespace App\Http\Middleware;

use App\Plan;
use App\Tenant\Stage;
use Closure;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class SetupStage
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
        // $schState = true;

        $subschid = Cookie::get('current_sub_school');

        if ($subschid != null) {
            //////check for undone stage
            $stages = Stage::where('sub_school_id', $subschid)->first();

            if(is_null($stages)) {
                Stage::create([
                    'sub_school_id' => $subschid,
                    'stage1' => '1'
                ]);
            }

            if (in_array('0', $stages->toArray(), true)) {
                if (request()->path() == 'setup') {
                    return Inertia::render('App/Setup/Index');
                } else {
                    return Redirect::route('setup');
                }
            }

            if ($stages->status == 'inactive') {
                if (request()->path() == 'setup') {
                    return Inertia::render('App/Setup/Index');
                } else {
                    return Redirect::route('setup');
                }
            }

            if ($stages->status == 'preview') {
                if (request()->path() == 'setup') {
                    return Inertia::render('App/Setup/Complete');
                } else {
                    return Redirect::route('setup');
                }
            }

            if ($stages->status == 'pending') {
                if (request()->path() == 'setup') {
                    return Inertia::render('App/Setup/Approval');
                } else {
                    return Redirect::route('setup');
                }
            }

            if ($stages->status == 'live') {
                if (request()->path() == 'setup') {
                    return Redirect::route('home');
                } else {
                    return $next($request);
                }
            }
        } else {
            if (request()->path() == 'setup') {
                return Inertia::render('App/Setup/Index');
            } else {
                return Redirect::route('setup');
            }
        }
    }
}
