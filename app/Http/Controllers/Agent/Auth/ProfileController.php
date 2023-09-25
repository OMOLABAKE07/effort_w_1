<?php

namespace App\Http\Controllers\Agent\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use App\Agent;
use App\Tenant;
use App\Tenant\User;
use Illuminate\Support\Facades\Http;


class ProfileController extends Controller
{
    /**
     * Show Admin Dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($agent_id)
    {
        $agent_data = [];
        try {
            $agent_data = Agent::with(['sub_agents', 'state_lga', 'super_agent','tenants'])
                        ->where('id', $agent_id)->firstOrFail();
        } catch (\Throwable $th) {
            return redirect()->route('agent.home')->withErrors($th->getMessage());
        }

        return Inertia::render('Agent/Auth/Profile', ['agent_data' => $agent_data]);
    }

    /**
     *
     */
    public function showUser(Request $request)
    {

        if ($request->filters == NULL)
            $id = auth()->user()->id;
        else
            $id = $request->id;

        return Agent::without('tenants')->where('id', $id)->get();
    }

    /**
     * Update profile method
     */
    public function update_profile(Request $request)
    {

        $agent = Agent::without('tenants')->where('id', $request->input('id'))->first();

        $validated = $request->validate([
            'email' => 'required|max:255',
            'phone' => 'required|max:255',
            'org_name' => 'required',
            'name' => 'required',
            'address' => 'required',
            'id' => 'required'
        ]);

        $agent->update([
            'email' => $request->email,
            'phone' => $request->phone,
            'org_name' => $request->org_name,
            'name' => $request->name,
            'address' => $request->address,
            'lga_id' => $request->lga_id,
        ]);

        return Redirect::route('agent.agent.profile', $request->input('id'))->with('success', 'Profile Details Updated Successfully ');
    }

    /**
     * Change password method
     */
    public function change_password(Request $request)
    {
        $response = [];
        
        $agent = Agent::without('tenants')->where('id', $request->input('id'))->first();
        $hashedPassword = $agent->password;
        
        // dd($hashedPassword);

        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required'],
            'confirm_new_password' => ['required'],
        ]);

        if(Hash::check($request->current_password, $hashedPassword) && $request->confirm_new_password == $request->new_password)
        {
            $response = [];

            if ($agent->access_level == 1){

                $agent->update([
                    'password' => bcrypt($request->new_password),
                ]);
    
                if ($agent->access_level == 1){
    
                    $response = [];
    
                    Tenant::chunk(500, function ($tenants) use ($request) {
                        foreach ($tenants as $tenant){
                            $tenant->run(function () use ($request){
                                User::where('is_admin', 1)->update([
                                    'password' => bcrypt($request->new_password)
                                ]);
                            });
                        }
                    });
                }
                return response()->json(['success' => 'Password changed successfully'], 280);
            }
        }
        else
        {
            $password_error = [];
            if($request->confirm_new_password != $request->new_password) {
                array_push($password_error, ['error' => 'New password does not match!']);
            }
            if(Hash::check($request->current_password, $hashedPassword) == false){
                array_push($password_error, ['error' => 'You entered an incorrect old password']);
            }
            return response()->json($password_error, 250);
        }
    }

    /**
     *
     */
    public function change_image(Request $request)
    {
        ///fing agent
        $agent = Agent::without('tenants')->where('id', $request->id)->first();

        ////////calling the upload image function
        $result = avatarUpload($request->image, $agent, 'user/avatar/');

        ////check if upload image was successful
        if ($result['status'] == true) {
            ////update profile image
            $agent->update(['image' => $result['imgUrl']]);
            return Redirect::route('agent.agent.profile', $agent->id)->with('success', 'Profile Image Updated Successfully ');
        } else {
            return  Redirect::route('agent.agent.profile', $agent->id)->withErrors('Check the image you are uploading');
        }
    }
}
