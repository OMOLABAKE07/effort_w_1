<?php

namespace App\Listeners;

use App\Tenant\Role;
use App\Tenant\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cookie;

class CreateSubjectTeacher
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
        $user = User::where('id', $event->subjectTeacher->user_id)->first();
        
        $subschool_id = Cookie::get('current_sub_school');
        $roles = Role::where('sub_school_id', $subschool_id)
                ->whereIn('name', ['subject_teacher'])->get();
                
        $user->assignRole($roles);
    }
}
