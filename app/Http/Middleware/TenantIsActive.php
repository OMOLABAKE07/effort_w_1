<?php

namespace App\Http\Middleware;

use App\Tenant\Permission;
use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Inertia\Inertia;

class TenantIsActive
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
        if (tenant('status') != 'active') {
            return redirect()->route('not-active');
        }

        Inertia::share([
            // Lazily
            'auth' => function () {
                if(Auth::user() && !is_null(tenant())){
                    $user = Auth::user();
                    if (in_array($user->is_admin, ['1', '2'])) {
                        $permissions = Permission::get();
                        $roles = ['admin'];
                    } else {
                        $permissions = Auth::user()->getAllPermissions();
                        $roles = Auth::user()->getRoleNames();
                    }
                }
                return [
                    'user' => Auth::user() ? Auth::user() : null,
                    'sub_school' => [
                        'all' => session('all_sub_school', []),
                        'current' => session('current_sub_school', []),
                    ],
                    'permissions' => $permissions ?? [],
                    'roles' =>  $roles ?? [],
                ];
            },


        ]);     

        return $next($request);
    }
}
