<?php

namespace App\Http\Controllers\MiniPay;

use App\Tenant\User;
use App\Tenant\SessionTerm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Tenant\StudentRegistration;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use App\Tenant\Bursary\BursarySchedule;
use App\Tenant\Bursary\BursarySettings;
use App\Tenant\SubSchool;
use Illuminate\Database\Eloquent\Builder;

class BursarySettingsController extends Controller
{
    // public $subschool_id;
    //  public function __construct()
    //  {
    //      $this->subschool_id = Cookie::get('current_sub_school');
    //  }
    
    //sync bursary settings
    public function syncSettings()
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);   

        //////migrate bursary settings data
        $bursarySettings = [
            [
                'name' => 'Active Session Term',
                'code' => 'active_ses_term',
                'description' => 'Active session term for payment',
                'value' => $ses_term->id,
                'sub_school_id' => $subschid,
            ],
            [
                'name' => 'Fee Collection Method',
                'code' => 'fee_collection_method',
                'description' => 'Choose to collect all fees as a gross amount or process each fee for collection separately.',
                'value' => 'single',
                'sub_school_id' => $subschid,
                'options' => json_encode([
                    [ 'text' => 'Gross all fees and process as a single transaction.', 'value' => 'gross' ],
                    [ 'text' => 'Process each fee as a transaction.', 'value' => 'single' ],
                  ])
            ],
            [
                'name' => 'Instalment Settings',
                'code' => 'instalment_settings',
                'description' => 'Allow Installment in percentage or on amount available.',
                'value' => 'percentage',
                'sub_school_id' => $subschid,
                'options' => json_encode([
                    [ 'text' => 'Allow installment on amount available.', 'value' => 'available' ],
                    [ 'text' => 'Allow installment in Percentage.', 'value' => 'percentage' ],
                  ])
            ],
            [
                'name' => 'Fee Bearer',
                'code' => 'fee_bearer',
                'description' => 'Decide who bears the gateway charges (on bulk payment).',
                'value' => 'client',
                'sub_school_id' => $subschid,
                'options' => json_encode([
                    [ 'text' => 'Client (User).', 'value' => 'client' ],
                    [ 'text' => 'Merchant (School)', 'value' => 'merchant' ],
                  ])
            ]
        ];

        foreach ($bursarySettings as $key => $setting) {
            BursarySettings::firstOrCreate($setting);
        } 

        return true; 
    }

    //func to search student and return payment
    public function searchStudent(Request $request)
    {
        $id = $request->get('stud_id');
        $student = User::where('user_id',$id)->firstOrFail();
        $subschool_id = DB::table('student_registrations as sr')
                        ->join('session_terms as st', 'sr.session_term_id', 'st.id')
                        ->where('sr.user_id',$student->id)
                        ->select('st.sub_school_id')
                        ->latest('sr.created_at')->first();
                        // dd($subschool_id);
        $subschool_id = $subschool_id->sub_school_id;
        $user_id = $student->id;
        $ses_term = getActiveBursarySesTerm($subschool_id)->value;
        $registration = StudentRegistration::where('user_id', $user_id)->whereHas('class_description.myClass.myProgramme.division', function(Builder $query) use ($subschool_id, $ses_term){
            $query->where(['sub_school_id'=> $subschool_id, 'session_term_id'=> $ses_term]);
        })->first(); 
        // dd($registration);
        /***********
         * //////get the compulsory schedule
         */
        $Compschedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['class_id', $registration->class_description->myClass->class_id], ['session_term_id', $registration->session_term_id], ['bursary_payment_category_id', $registration->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query){
            $query->where(['pay_option'=> 'COMPULSORY', 'status'=> 'active']);
        })->sum('amount');
        
        /***********
             * //////get the optional schedule
             */
            $Optionschedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['class_id', $registration->class_description->myClass->class_id], ['session_term_id', $registration->session_term_id], ['bursary_payment_category_id', $registration->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query){
                $query->where(['pay_option'=> 'OPTIONAL', 'status'=> 'active']);
            })->sum('amount');

        //get student compulsory transactions
        $Comptransaction = DB::table('bursary_payment_transactions')    
                ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')          
                ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
                ->where(['bursary_schedules.sub_school_id'=> $subschool_id, 'bursary_payment_names.pay_option'=> 'COMPULSORY',
                            'bursary_payment_transactions.session_term_id'=> $ses_term])
                ->where(['bursary_payment_transactions.user_id'=> $user_id, 'bursary_payment_transactions.status'=> 'APPROVED'])
                ->select('bursary_payment_transactions.*','bursary_payment_names.name','bursary_payment_names.id as pnid' )->sum('amount_paid');

        //get student optional transactions
        $Optransaction = DB::table('bursary_payment_transactions')    
                ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')          
                ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
                ->where(['bursary_schedules.sub_school_id'=> $subschool_id, 'bursary_payment_names.pay_option'=> 'OPTIONAL',
                            'bursary_payment_transactions.session_term_id'=> $ses_term])
                ->where(['bursary_payment_transactions.user_id'=> $user_id, 'bursary_payment_transactions.status'=> 'APPROVED'])
                ->select('bursary_payment_transactions.*','bursary_payment_names.name','bursary_payment_names.id as pnid' )->sum('amount_paid');
        
        //get compulsory balance
        $Compbalance = $Compschedule - $Comptransaction;

        //get option balance
        $Optbalance = $Optionschedule - $Optransaction;

        //log student into the application
        Auth::loginUsingId($student->id, true);

        return response()->json(['Compschedule'=>$Compschedule, 'Optionschedule'=>$Optionschedule, 'Comptransaction'=>$Comptransaction,
                                   'Optransaction'=> $Optransaction, 'Compbalance'=> $Compbalance, 'Optbalance'=> $Optbalance,
                                   'student'=>$student, 'classDescID'=>$registration->class_description_id, 'sesTermID'=> $ses_term]) ;
    }

    //get fee breakdown for admin
    public function feeBreakdown(Request $request)
    {
        $subschool_id = Cookie::get('current_sub_school');
        $user_id = $request->input('studentID');
        $ses_term = $request->input('sesTermID');
        $paytype = $request->input('paytype');

        $registration = StudentRegistration::where('user_id', $user_id)->whereHas('class_description.myClass.myProgramme.division', function(Builder $query) use ($subschool_id, $ses_term){
            $query->where(['sub_school_id'=> $subschool_id, 'session_term_id'=> $ses_term]);
        })->first(); 
        
        if ($paytype == 'comp') {
            /***********
             * //////get the compulsory schedule
             */
            $Compschedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['class_id', $registration->class_description->myClass->class_id], 
                                                    ['session_term_id', $registration->session_term_id], ['bursary_payment_category_id', $registration->bursary_payment_category_id]])
                                                    ->whereHas('paymentname', function (Builder $query){
                                                    $query->where(['pay_option'=> 'COMPULSORY', 'status'=> 'active']);
                                                    })->with('paymentname')->get();
                    
            //get student compulsory transactions
            $Comptransaction = [];
            
            foreach ($Compschedule as $key => $Compsche) {
                $Comptransac = DB::table('bursary_payment_transactions')    
                ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')          
                ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
                ->where(['bursary_schedules.sub_school_id'=> $subschool_id, 'bursary_payment_names.pay_option'=> 'COMPULSORY',
                            'bursary_payment_transactions.session_term_id'=> $ses_term, 'bursary_payment_transactions.bursary_schedule_id'=> $Compsche->id,
                            'bursary_payment_transactions.status'=>'APPROVED'])
                ->where(['bursary_payment_transactions.user_id'=> $user_id, 'bursary_payment_transactions.status'=> 'APPROVED'])
                ->select('bursary_payment_transactions.*','bursary_payment_names.name','bursary_payment_names.id as pnid' )->sum('amount_paid');

                 array_push($Comptransaction, $Comptransac);
            }

            //get amount due
            $due = [];
            for ($i=0; $i <count($Compschedule) ; $i++) { 
                array_push($due, $Compschedule[$i]->amount);
            }

            //get balance
            $Compbalance = [];
            for ($i=0; $i <count($Comptransaction) ; $i++) { 
                array_push($Compbalance, $Compschedule[$i]->amount-$Comptransaction[$i]);
            }
            
            return response()->json(['schedule'=>$Compschedule,  'transaction'=>$Comptransaction, 'balance'=> $Compbalance, 'due'=>$due]);

        }else {
            /***********
             * //////get the optional schedule
             */
            $Optionschedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['class_id', $registration->class_description->myClass->class_id], 
                                                    ['session_term_id', $registration->session_term_id], ['bursary_payment_category_id', $registration->bursary_payment_category_id]])
                                                    ->whereHas('paymentname', function (Builder $query){
                                                    $query->where(['pay_option'=> 'OPTIONAL', 'status'=> 'active']);
                                                    })->with('paymentname')->get();
                    
            //get student optional transactions
            $Optransaction = [];
            
            foreach ($Optionschedule as $key => $Compsche) {
                $optransac = DB::table('bursary_payment_transactions')    
                ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')          
                ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
                ->where(['bursary_schedules.sub_school_id'=> $subschool_id, 'bursary_payment_names.pay_option'=> 'OPTIONAL',
                            'bursary_payment_transactions.session_term_id'=> $ses_term, 'bursary_payment_transactions.bursary_schedule_id'=> $Compsche->id,
                            'bursary_payment_transactions.status'=>'APPROVED'])
                ->where(['bursary_payment_transactions.user_id'=> $user_id, 'bursary_payment_transactions.status'=> 'APPROVED'])
                ->select('bursary_payment_transactions.*','bursary_payment_names.name','bursary_payment_names.id as pnid' )->sum('amount_paid');

                 array_push($Optransaction, $optransac);
            }

            //get amount due
            $due = [];
            for ($i=0; $i <count($Optionschedule) ; $i++) { 
                array_push($due, $Optionschedule[$i]->amount);
            }
            
            
            //get balance
            $Optbalance = [];
            for ($i=0; $i <count($Optransaction) ; $i++) { 
                array_push($Optbalance, $Optionschedule[$i]->amount-$Optransaction[$i]);
            }
            return response()->json([ 'schedule'=>$Optionschedule,'transaction'=> $Optransaction, 'balance'=> $Optbalance, 'due'=>$due]) ;
        }

    }

    /*************************************
     * Function to get student due schedule
     */    
    public function getStudentSchedule($id){
        /************* 
         * //////declaration of variables
         */
        $user = User::where('user_id',$id)->firstOrFail();
        $subschool_id = Cookie::get('current_sub_school');
        $activeBursaryST = getActiveBursarySesTerm($subschool_id)->value;
        // $activeBursaryST =$request->input('sesTermID') == null ? getActiveBursarySesTerm($subschool_id)->value : $request->input('sesTermID');
        $activeST = getActiveTerm($subschool_id)->id;
        $user_id = $user->id;
        $instSetting = bursaryInstSetting($subschool_id);
        
        $owingST = $activeBursaryST;
        $class_id = '';
        $pay_cat = '';
        /******************************************
         * get all student previous student registration
         */
        $registrations = StudentRegistration::where('user_id', $user_id)->whereHas('class_description.myClass.myProgramme.division', function(Builder $query) use ($subschool_id){
            $query->where('sub_school_id', $subschool_id);
        })->get();         
        
        
        if($registrations->count() == 0){
            return response()->json(['message' => 'You have no registration in this school'], 422);
        }
        /***************
         * //for each of the registration get the compulsory schedule and check if the student is owing.
         */         
        foreach ($registrations as $key => $reg) {
            /***********
             * //////get the compulsory schedule
             */ 
            $schedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['class_id', $reg->class_description->myClass->class_id], ['session_term_id', $reg->session_term_id], ['bursary_payment_category_id', $reg->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query){
                $query->where('pay_option', 'COMPULSORY');
                $query->where('status', 'active');
            })->get();
            
            /*******************
             * ///for each of the schedule, check if the student is not owing
             ////declear the default owing session term as the bursary active paymant term
             */            
            
            
            $owingStatus = 'current';
            foreach ($schedule as $key => $sche) {
                /*********
                 * //////get the sum of all amount paid for taht schedule
                 */
                $scheTrans = checkPaid($user_id, $sche->id);
                
                //get session term of all required variables
                $owingSes = SessionTerm::where('id',$owingST)->first();
                $regSes = SessionTerm::where('id',$reg->session_term_id)->first();
                $activeSes = SessionTerm::where('id',$activeBursaryST)->first();
                
                //get the total to compare
                $owingSesTotal = $owingSes->session_id + $owingSes->term_id;
                $regSesTotal = $regSes->session_id + $regSes->term_id;
                $activeSesTotal = $activeSes->session_id + $activeSes->term_id;
                
                /********
                 * /////if the amount paid is less than the schedule amount, then the student is still owing. break the loop
                 */
                if ($scheTrans < $sche->amount) { 
                    if ($regSesTotal < $owingSesTotal ) {
                        $owingST = $reg->session_term_id;
                        $owingStatus = 'owing';
                    }   
                    $class_id =  $reg->class_description->myClass->class_id;
                    $pay_cat =  $reg->bursary_payment_category_id;
                    break;           
                } else {
                    $class_id =  $reg->class_description->myClass->class_id;
                    $pay_cat =  $reg->bursary_payment_category_id;
                } 
                
            }
            
            /****************
             * //////if there is a change in the default owing session term. break the loop
             */
            // if ($owingST != $activeBursaryST) {
                
                // if ($owingSesTotal < $activeSesTotal) {
                    //     $owingStatus = 'owing';
                    //     break; 
                    // }
                    
                    
                }
                /******************
                 * get owing session term details
                 */
                $sessionTerm = getSessionTermDetails($subschool_id, $owingST);
                
                
                /*************
                 * check if student is registered for the owing bursary term 
                 */
                $stuReg = StudentRegistration::where('session_term_id', $owingST)->where('user_id', $user_id)->get();
                
                if($stuReg->count() > 0){
                    /**************
                     * ////now that you have gotten the owing session term, get the payment scheduled for that session term
                     */          
                    $compulsorySchedule =  getSchedule($subschool_id, $class_id, $owingST, $pay_cat, 'COMPULSORY', $user_id);
                    $optionalSche =  getSchedule($subschool_id, $class_id, $owingST, $pay_cat, 'OPTIONAL', $user_id);
                } else {
                    /*****************
                     * return that student is not registeres for the owing session term
                     */
            //   dd($optionalSche);
                return response()->json(['compulsorySchedule' => [], 'optionalSchedule' => [], 'sessionTerm' => $sessionTerm, 'instSetting' => $instSetting, 'owingStatus' =>  'not_registered']);
          }
                 
          return response()->json(['compulsorySchedule' => $compulsorySchedule, 'optionalSchedule' => $optionalSche, 'sessionTerm' => $sessionTerm, 'instSetting' => $instSetting, 'owingStatus' =>  $owingStatus]);
    }
}
