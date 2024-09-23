<?php

namespace App\Http\Controllers\App\MyWard;

use App\Http\Controllers\Controller;
use App\Tenant\BursaryInvoice;
use App\Tenant\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class MyWardController extends Controller
{
    //render my ward page
    public function MyWard()
    {
        return Inertia::render('App/MyWard/Index');
    }

    //get parent wards
    public function getMyWard()
    {
        $wards = DB::table('guardian_wards as gw')
            ->join('users as u', 'u.id', '=', 'gw.ward_user_id')
            ->select('u.user_id', 'u.fname', 'u.lname', 'u.mname', 'u.phone', 'u.image', 'u.id')
            ->where(['gw.guardian_user_id' => Auth::user()->id])
            ->get();

        return $wards;
    }

    //parent login as their ward
    public function loginAs(Request $request, $id)
    {
        $user = User::where('id', Auth::user()->id)->first();
        session(['previous_user' => Auth::user()]);
        Auth::loginUsingId($id, true);

        activity()
            ->log('Account was Logged In to by ' . $user->lname . ' ' . $user->fname);
        return true;
    }

    //login back to account
    function dologinback(Request $request)
    {
        // dd($request->all());
        // dd($request->id);
        session(['previous_user' => null]);
        Auth::loginUsingId($request->id, true);
        // return true;
        // return redirect()->route('home');
    }

    //get previous logged in user
    function previousLoggedUser(Request $request)
    {
        return session('previous_user');
    }

    function fixBursaryInvoice(Request $request)
    {
        // dd(333);
        BursaryInvoice::whereNull('balance')
            ->update(['balance' => DB::raw('schedule_amount')]);

        BursaryInvoice::whereRaw('CAST(paid_amount AS UNSIGNED) > CAST(schedule_amount AS UNSIGNED)')
            ->where('status', 'complete')
            ->update(['paid_amount' => DB::raw('schedule_amount')]);

        BursaryInvoice::where('status', 'complete')
            ->update(['balance' => DB::raw(0)]);
        return true;
    }
}
