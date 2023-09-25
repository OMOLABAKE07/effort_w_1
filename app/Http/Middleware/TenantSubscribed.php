<?php

namespace App\Http\Middleware;

use App\Subscription;
use App\SubscriptionTransaction;
use App\Tenant\SubSchool;
use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Inertia\Inertia;

class TenantSubscribed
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
        // $status = true;

        // $tenant = tenant('id');
        // $subschool_id = Cookie::get('current_sub_school');
        // $ses_term = getActiveTerm($subschool_id);

        // // get active Subscription 
        // $active_sub = Subscription::where(['sub_school_id' => $subschool_id, 'status' => 'active', 'session_id' => $ses_term->session_id, 'term_id' => $ses_term->term_id])->where('tenant_id', $tenant)
        //     ->with(['plans', 'sessions', 'terms'])
        //     ->first();

        // if (is_null($active_sub)) {
        //     return redirect()->route('app.subscription');
        // } else {
        //     $payable = calculateDiscount($active_sub->discount, $active_sub->plans->price);
        //     $sub_stransaction = SubscriptionTransaction::where(['subscription_id' => $active_sub->id, 'trans_status' => 'approved'])->get();
        //     $paid = $sub_stransaction->sum('amount');

        //     if ($paid < $payable) {
        //         return redirect()->route('app.subscription');
        //     }
        // }

        $user = Auth::user();
        $sub_school_id = Cookie::get('current_sub_school');
        $subscription = getActiveSubscription($sub_school_id);
        if (is_null($subscription) && ($user->hasRole('admin') || in_array($user->is_admin, ['1', '2']))) {
            return $next($request);
        } elseif(!is_null($subscription)) {
            return $next($request);
        } elseif(is_null($subscription)) {
            return Inertia::render('App/Setup/SubExpired');
        }

        //dd("testing Subscription");

        return $next($request);
    }
}
