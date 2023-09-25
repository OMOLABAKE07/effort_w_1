<?php

namespace App\Listeners;

use App\Events\StaffCreated;
use App\Tenant\Staff;
use App\Tenant\User;
use App\Tenant\Role;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cookie;

class CreateStaffListener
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
    public function handle(StaffCreated $event)
    {
        $user_id = $event->staff->user_id->toString();
        $subschool_id = Cookie::get('current_sub_school');

        $roles = Role::where('sub_school_id', $subschool_id)
                    ->whereIn('name', ['user', 'staff'])->get();
        $user = User::where('id', $user_id)->first();
        $user->syncRoles($roles);
    }
}
