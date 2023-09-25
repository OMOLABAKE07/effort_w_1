<?php

namespace App\Listeners;

use App\Events\StudentCreated;
use App\Tenant\User;
use App\Tenant\Role;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cookie;

class CreateStudentListener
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
    public function handle(StudentCreated $event)
    { 
        $user_id = $event->student->user_id;
        // get the active subschool
        $subschool_id = Cookie::get('current_sub_school');
        // get the roles in the active subschool
        $roles = Role::where('sub_school_id', $subschool_id)
                    ->whereIn('name', ['user', 'student'])->get();
       
        $user = User::where('id', $user_id)->first();
        $user->syncRoles($roles);
    }
}
