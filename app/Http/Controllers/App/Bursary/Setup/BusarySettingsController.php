<?php

namespace App\Http\Controllers\App\Bursary\Setup;

use App\Http\Controllers\Controller;
use App\Tenant\Admission\Prospective;
use App\Tenant\Bursary\BursaryResulPaymentSetting;
use App\Tenant\Bursary\BursarySchedule;
use App\Tenant\Bursary\BursarySettings;
use App\Tenant\Student;
use App\Tenant\StudentRegistration;
use App\Tenant\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class BusarySettingsController extends Controller
{
    //function to set active payment term
    public function setActivePayTerm(Request $request)
    {

        $request->validate([
            'value' => 'required'
        ]);

        $setTerm = BursarySettings::where('code', 'active_ses_term')->first();
        $setTerm->update([
            'value' => $request->input('value'),
        ]);

        activity()
                ->performedOn($setTerm)
                ->log('Set an Active Payment Term' );
        return true;
    }

    /***************************************************************
     * Get all bursery settigs except active session term
     */

    public function getBursarySettings(){

        $subschid = Cookie::get('current_sub_school');
        $settings = BursarySettings::where([['code', '!=', 'active_ses_term'], ['sub_school_id', $subschid]])->get();
        return $settings;
     }



     /**********************************************
      * function to change bursary settings
      */
      public function changeSettings(Request $request){

        $subschid = Cookie::get('current_sub_school');

        foreach ($request->all() as $key => $settingRequest) {            
            $settings = BursarySettings::where([['code', $settingRequest['code']], ['sub_school_id', $subschid]])->first();
            $settings->value = $settingRequest['value'];
            $settings->save();

            activity()
            ->performedOn($settings)
            ->withProperties([
                'Old Settings' => $settings->getOriginal('name'),
                'Old Settings Value' => $settings->getOriginal('value'),                
                'New Setting' => $settingRequest['name'],
                'New Settings Value' => $settingRequest['value'], 
            ])
            ->log('Changed bursary settings');
        }

        return true;

      }
    //function to get active payment term
    public function getActivePayTerm()
    {
        $subschid = Cookie::get('current_sub_school');
        $bursesterm = getActiveBursarySesTerm($subschid);

        return response()->json($bursesterm);
    }

    //function to get all active session term
    public function getSessionTerm()
    {
        $subschid = Cookie::get('current_sub_school');
        return getAllSesTerm($subschid);
    }

    /***************************
     * function to get all students
     */
    public function showStudents(Request $request){
        // $students = StudentRegistration::with('user')->where([['session_term_id', $request->input('filters.sessTermId')], ['class_description_id', $request->input('filters.classDescId')]])->get();
        $students = StudentRegistration::join('users', 'student_registrations.user_id', 'users.id')
                    ->where([['student_registrations.session_term_id', $request->input('filters.sessTermId')], ['student_registrations.class_description_id', $request->input('filters.classDescId')]])
                    ->select('student_registrations.*', 'users.fname', 'users.mname', 'users.lname', 'users.user_id as user_uuid')
                    ->get();

        return $students;
    }

    /***************************
     * function to get all admission batch applicants
     */
    public function showApplicants(Request $request){
        $app_batch_id = $request->batchId;
        $applicants = Prospective::join('users as u', 'u.id', 'adm_prospectives.user_id')
                        ->select('u.fname', 'u.lname', 'u.mname', 'adm_prospectives.form_number as user_uuid', 'adm_prospectives.*')
                        ->where('adm_prospectives.admission_batch_id', $app_batch_id)->get();
        return $applicants;
    }

    /***********************
     * function to get student details
     */
    public function showStudentDetails($id){
        $students = User::where('id', $id)->first();
        
        return $students;

    }

    //func to get user type
    public function UserType()
    {
        $id = Auth::user()->id;
        $user = Student::where('user_id', $id)->first();

        return $user;
    }

    //  function to fetch bursary result payment settings
    public function fetch_bursary_result_payment_settings()
    {
        $subschid = Cookie::get('current_sub_school');
        $sess_term = getActiveTerm($subschid)->id;
        
        $result_settings = BursaryResulPaymentSetting::where(['sub_school_id'=> $subschid, 'session_term_id' => $sess_term])->first();

        return $result_settings;
    }

    //  function to save bursary result payment settings
    public function save_bursary_result_payment_settings(Request  $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $sess_term = getActiveTerm($subschid)->id;
        $result_settings = BursaryResulPaymentSetting::firstOrNew([
            'sub_school_id'=> $subschid, 
            'session_term_id' => $sess_term
        ]);

        $result_settings->pay_condition = $request->payCondition;
        $result_settings->pay_type = $result_settings->pay_condition=='no' ? null : $request->payType;
        $result_settings->pay_method = $result_settings->pay_condition=='no' ? null : $request->payMethod;
        $result_settings->compulsory_pay_method = $result_settings->pay_condition=='no' ? null : $request->compPayMethod;
        $result_settings->optional_pay_method = $result_settings->pay_condition=='no' ? null : $request->optPayMethod;

        $result_settings->save();

        return true;
    }
}
