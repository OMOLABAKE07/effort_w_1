<?php

namespace App\Listeners;
use App\Events\SubSchoolCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Tenant\Attendance\AttendanceConfiguration;

class ConfigureAttendanceListener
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
     * @param  SubSchoolCreated  $event
     * @return void
     */
    public function handle($event)
    {
        //
        $subschid = $event->subschool->id;
        $configs = [
            [
              'name' => 'attendance_type',
              'value' => 'simple',
              'description' => 'Simple & easy to use; Take attendance for each student in real time',
              'status' => 'active',
              'sub_school_id' => $subschid
            ],
            [
             'name' => 'attendance_type',
             'value' => 'extended',
             'description' => 'Allows you state reasons for each attendance taken',
             'status' => 'inactive',
             'sub_school_id' => $subschid
            ]
         ];
 
         foreach ($configs as $key => $config) {
             AttendanceConfiguration::firstOrCreate($config);
         }
    }
}
