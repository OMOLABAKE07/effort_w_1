<?php

namespace App\Listeners;

use App\Permission;
use App\Tenant\Role;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CreateRoleListener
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
        $subschid = $event->subschool->id;
        $roleDatas = [
            ['name'=> 'admin', 'display_name' => 'Administrator',  'description'=>'Access to all modules and functions'], 
            ['name'=> 'student', 'display_name' => 'Student',  'description'=>'Access to lecture notes , payment =and other student only activities'], 
            ['name'=> 'parent', 'display_name' => 'Parent',  'description'=>'Oversee ward activities and track performance'], 
            ['name'=> 'user', 'display_name' => 'User',  'description'=>'View and edit profile'], 
            ['name'=> 'classteacher', 'display_name' => 'Class Teacher',  'description'=>'Manage student record and activities for allocated class'],
            ['name'=> 'staff',  'display_name' => 'Staff',  'description'=>'This is known to be a staff of the school'],
            ['name'=> 'bursar', 'display_name' => 'Bursar',  'description'=>'Manages the Monetary affairs of the school'],
            ['name'=> 'subject_teacher', 'display_name' => 'Subject Teacher',  'description'=>'Teaches assigned subject for a particular class'],
            ['name'=> 'lesson_note_admin', 'display_name' => 'Lesson Note Administrator',  'description'=>'Approves lesson note of all teachers in assigned department'],
            ['name'=> 'prospective', 'display_name' => 'Prospective',  'description'=>'view pay history and make payments'],
        ];

        foreach ($roleDatas as $roleData) {
            $role = Role::create([
                'name' => $roleData['name'],
                'display_name' => $roleData['display_name'],
                'description' => $roleData['description'],
                'is_sys' => 'yes',
                'sub_school_id' => $subschid,
            ]);

            $permisions = Permission::whereJsonContains('roles', $roleData['name'])->get();

            foreach ($permisions as $key => $perm) {
                $role->givePermissionTo($perm['name']);
            }

        }
        
    }
}
