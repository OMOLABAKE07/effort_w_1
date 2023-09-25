<?php

namespace App\Http\Middleware;

use Closure;

class AgentIsActive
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
        // dd($request->user()->status);
        if ($request->user()->status == 'inactive') {
            return redirect()->route('agent.not-active');
            //return Redirect::route('agent.agent')->with('success', 'Your chages are saved now.');;
        }
        return $next($request);
    }
}
