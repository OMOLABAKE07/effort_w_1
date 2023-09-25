<?php

namespace App\Http\Middleware;

use App\Tenant;
use Closure;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;

class CheckSchoolPaymentMode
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
        $url= url()->current();
        $brk = explode('.', $url);
        $brk2 = explode('//', $brk[0]);
        $tenant = Tenant::where('id', $brk2[1])->first();
        if($tenant->modular) {
            $tenant_module = json_decode($tenant->modular);
            foreach ($tenant_module as $tmod) {
                if ($tmod == 'mini_pay' && !Auth::check()) {
                    return Redirect::route('minipay'); 
                }
            }
        }
        return $next($request);
    }
}
