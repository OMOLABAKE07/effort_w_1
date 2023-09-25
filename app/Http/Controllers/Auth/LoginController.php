<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Tenant\User;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;


    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;


    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    /**
     * Show the application's login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return Inertia::render('App/Auth/login');
    }

    /**
     * Get the needed authorization credentials from the request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    // protected function credentials(Request $request)
    // {
    //     //return $request->only($this->username(), 'password');

    //     if (is_numeric($request->get('email'))) {
    //         return ['phone' => $request->get('email'), 'password' => $request->get('password')];
    //     } elseif (filter_var($request->get('email'), FILTER_VALIDATE_EMAIL)) {
    //         return ['email' => $request->get('email'), 'password' => $request->get('password')];
    //     }

    //     return ['user_id' => $request->get('email'), 'password' => $request->get('password')];
    // }

     public function attemptLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if(Auth::attempt(['email' => $request->get('email'), 'password' => $request->get('password')])){
            return redirect()->intended('dashboard');
        }
        if(Auth::attempt(['phone' => $request->get('email'), 'password' => $request->get('password')])){
            return redirect()->intended('dashboard');
        }
        if(Auth::attempt(['user_id' => $request->get('email'), 'password' => $request->get('password')])){
            return redirect()->intended('dashboard');
        }

    }

    public function not_activated()
    {
        if (tenant('status') == 'active') {
            return redirect()->route('home');
        }
        return Inertia::render('App/Auth/waiting');
    }
}
