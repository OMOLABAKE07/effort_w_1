<?php

namespace App\Http\Controllers\App;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Tenant\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class Google2FAController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($tenant_id)
    {       
        if(!is_null(session('user_data'))){
            $user_data = session('user_data');
        }else{
            $user_data = Auth::user();
        }
    //    dd($user_data);
        return Inertia::render('App/TwoFaAuth/Settings', ['user'=>$user_data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function generateKey(Request $request)
    {
        
        $google2fa = app('pragmarx.google2fa');
        // dd($google2fa->generateSecretKey());
        // Save the registration data in an array
        $user_data = Auth::user();
       

         // Add the secret key to the registration data
         $user_data["google2fa_secret"] = $google2fa->generateSecretKey();
      
        
        // dd($user_data);
         // Generate the QR image. This is the image the user will scan with their app
        // to set up two factor authentication
         $QR_Image = $google2fa->getQRCodeInline(
             config('app.name'),
             $user_data['email'],
             $user_data['google2fa_secret']
         );

         $user_data["QRCODE"] = $QR_Image;

        //  Update the User Table
        $user = User::where('id', $user_data['id'])->first();
        $user->google2fa_enable = 'yes';
        $user->google2fa_secret = $user_data['google2fa_secret'];
        $user->save();
        $user_data["google2fa_enable"]  = 'yes';
        session(['user_data' => $user_data]);

        return $user_data;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function enableTwoFactor(Request $request)
    {
        
        $google2fa = app('pragmarx.google2fa');
     
        if($google2fa->verifyGoogle2FA(Auth::user()->google2fa_secret, $request->secrete) || Auth::user()->google2fa_secret == $request->secrete){

            $user = User::where('id', Auth::user()->id)->first();
            $user->google2fa_verified = 'yes';
            $user->save();
            session(['user_data' => $user]);
            return response()->json(['messsage'=>"Token Validated", 'data' => $user],200);
        }
        return response()->json(['messsage'=>"Invalid Token Supplied"],401);
    }

        public function validate2FA(Request $request)
        {  
            $google2fa = app('pragmarx.google2fa');
           
            if($google2fa->verifyGoogle2FA(Auth::user()->google2fa_secret, $request->token)){
                session(['2fa' => true]);
                return response()->json(['message'=>'User Authenticated'],200);
            }
           
            return response()->json(['message'=>'Invalid Token Supplied'],401);
        }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function disableTwoFactor(Request $request)
    {
       
        $validate_user = User::where('id', Auth::user()->id)->first();
        if ($validate_user && Hash::check($request->password, $validate_user->password)) {
            session(['user_data' => null]);
            $validate_user->google2fa_verified = 'no';
            $validate_user->google2fa_enable = 'no';
            $validate_user->google2fa_secret = null;
            $validate_user->save();
            return response()->json(['message'=>'Operation Successful','data' => $validate_user], 200);
          }
          return response()->json(['message'=>'Password Does not Match'], 401);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function validateToken(Request $request)
    {
        $google2fa = app('pragmarx.google2fa');
     
        if($google2fa->verifyGoogle2FA(Auth::user()->google2fa_secret, $request->secrete)){

            $user = User::where('id', Auth::user()->id)->first();
            $user->google2fa_verified = 'yes';
            $user->save();
            session(['user_data' => $user]);
            return response()->json(['messsage'=>"Token Validated", 'data' => $user],200);
        }
        return response()->json(['messsage'=>"Invalid Token Supplied"],401);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // public function validate2FA()
    // {
    //     return Inertia::render('App/TwoFaAuth/Settings', ['user'=>$user_data]);
    // }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
