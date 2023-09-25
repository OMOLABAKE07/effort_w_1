<?php

namespace App\Listeners;

use App\Tenant\Role;
use App\Tenant\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cookie;

class CreateGuardianListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        $user_id = $event->guardian->user_id;
        if(gettype($user_id) == 'string'){
            $user_id = $user_id;
        } else {
            $user_id = $user_id->toString();
        }
        $subschool_id = Cookie::get('current_sub_school');
        
        if(is_null($subschool_id)) {
            $subschool_id = session('current_sub_school');
        }
        
        $roles = Role::where('sub_school_id', $subschool_id)
                    ->whereIn('name', ['user', 'parent'])->get();
                    
        $user = User::where('id', $user_id)->first();
        // $user->givePermissionTo('myward.view');  
        // $user->givePermissionTo('app.admission.my_application.view');      
        $user->syncRoles($roles);
    }
}
