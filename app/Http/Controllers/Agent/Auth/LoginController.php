<?php

namespace App\Http\Controllers\Agent\Auth;

use App\Agent;
use App\Http\Controllers\Controller;
use App\Tenant\User;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class LoginController extends Controller
{

    /**
     * This trait has all the login throttling functionality.
     */
    use ThrottlesLogins;

    /**
     * Only guests for "admin" guard are allowed except
     * for logout.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest:agent')->except('logout');
    }



    //Your other code here...

    /**
     * Username used in ThrottlesLogins trait
     *
     * @return string
     */
    public function username()
    {
        return 'email';
    }

    /**
     * Show the login form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showLoginForm()
    {
        // return view('agent.auth.login', [
        //     'title' => 'Agent Login',
        //     'loginRoute' => 'agent.login',
        //     'forgotPasswordRoute' => 'agent.password.request',
        // ]);

        return Inertia::render('Agent/Auth/login');
    }

    // public function showWemaRegistrationForm()
    // {
    //     return Inertia::render('Agent/Auth/Wema/login');
    // }

    /**
     * Login the admin.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        $this->validator($request);
        $Auth_login = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required'
        ]);

        //check if the user has too many login attempts.
        if ($this->hasTooManyLoginAttempts($request)) {
            //Fire the lockout event.
            $this->fireLockoutEvent($request);

            //redirect the user back after lockout.
            return $this->sendLockoutResponse($request);
        }

        //attempt login.
        if (Auth::guard('agent')->attempt($request->only('email', 'password'), $request->filled('remember'))) {
            //Authenticated
            return redirect()
                ->intended(route('agent.home'))
                ->with('success', 'You are Logged in as Agent!');
        }

        //keep track of login attempts from the user.
        $this->incrementLoginAttempts($request);

        //Authentication failed
        return $this->loginFailed();
    }

    public function DoLogin(Request $request) {

        $Auth_Login = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required',
        ]);

        //check if the user has too many login attempts.
        if ($this->hasTooManyLoginAttempts($request)) {
            //Fire the lockout event.
            $this->fireLockoutEvent($request);

            //redirect the user back after lockout.
            return $this->sendLockoutResponse($request);
        }

        $email = Agent::without('tenants')->where('email', $request->email)->first();


        if(!$email)
        {
            return response()->json(['status' => 'error', 'message' => 'User with this email does not exist'], 270);
        }else {
            if (Auth::guard('agent')->attempt($request->only('email', 'password'), $request->filled('remember'))) {

                return redirect()
                ->intended(route('agent.home'))
                ->with('success', 'You are Logged in as Agent!');


                // return response()->json([
                //     'status'=> 'Success',
                //     'message'=> 'Login Successful',
                //     'user' => $email
                // ],200);

            } else {
                return response()->json(['status' => 'error', 'message' => 'Incorrect Password'], 270);
            }

        }

        $this->incrementLoginAttempts($request);
    }

    /**
     * Logout the admin.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout()
    {
        Auth::guard('agent')->logout();

        return redirect()
            ->route('agent.login')
            ->with('success', 'Agent has been logged out!');
    }

    /**
     * Validate the form data.
     *
     * @param \Illuminate\Http\Request $request
     * @return
     */
    private function validator(Request $request)
    {
        $rules = [
            'email'    => 'required|email|exists:agents|min:5|max:191',
            'password' => 'required|string|min:4|max:255',
        ];

        //custom validation error messages.
        $messages = [
            'email.exists' => 'These credentials do not match our records.',
        ];

        //validate the request.
        $request->validate($rules, $messages);
    }

    /**
     * Redirect back after a failed login.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    private function loginFailed()
    {
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Login failed, please try again!');
    }


}
