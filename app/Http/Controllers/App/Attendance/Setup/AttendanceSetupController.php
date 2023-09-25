<?php

namespace App\Http\Controllers\App\Attendance\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Cookie;
use App\Tenant\Attendance\AttendanceConfiguration;

class AttendanceSetupController extends Controller
{
    //
    private $subschool_id;

    public function __construct()
    {
        $this->subschool_id = Cookie::get('current_sub_school');
    }

    public function index()
    {
        return Inertia::render('App/Attendance/Setup/Index');
    }

   /*
      function to get attendance configuration set for a school
   */
    public function get_config() {

        $config = AttendanceConfiguration::where(['name' => 'attendance_type', 'status' => 'active','sub_school_id' => $this->subschool_id])->first();
        return $config;
    }

   /*
      function to synchronize attendance configuration for subschool
   */
  public function sync_config() {

    $configs = [
        [
          'name' => 'attendance_type',
          'value' => 'simple',
          'description' => 'Simple & easy to use; Take attendance for each student in real time',
          'status' => 'active',
          'sub_school_id' => $this->subschool_id
        ],
        [
         'name' => 'attendance_type',
         'value' => 'extended',
         'description' => 'Allows you state reasons for each attendance taken',
         'status' => 'inactive',
         'sub_school_id' => $this->subschool_id
        ]
     ];

     foreach ($configs as $key => $config) {
         AttendanceConfiguration::firstOrCreate($config);
     }

     return true;
   }

    /*
        function to get all configurations
    */
    public function get_all_config() {

        $config = AttendanceConfiguration::where(['name' => 'attendance_type','sub_school_id' => $this->subschool_id])->get();
        return $config;
     }

     public function manage_status(Request $request)
     {
         return $this->set_config($request->get('id'), $request->get('status'));
     }

   /*
      function to set attendance configuration for a school
   */
    private function set_config($id, $status) {
        
     $config =  AttendanceConfiguration::where('id', $id)->first();

     if ($status == 'active') {
        AttendanceConfiguration::where('status', 'active')->where('sub_school_id', $this->subschool_id)->update(['status' => 'inactive']);
     }

    $update =  AttendanceConfiguration::where('id', $id)->update(['status' => $status]);

    activity()
    ->withProperties(['Attendance Type' => $config->value ,'Status' => $status])
    ->log('Changed attendance configuration');

    return true;

    }

}
