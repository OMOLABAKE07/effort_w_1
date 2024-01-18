<?php

namespace App\Http\Controllers\App;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Tenant\StudentRegistration;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cookie;
use App\Tenant\Bursary\BursarySchedule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
     //func to get student pay stats for admin
     public function getPayStats(Request $request)
     {
         $subschool_id = Cookie::get('current_sub_school');
         $user_id = Auth::user()->id;
         $ses_term = getActiveTerm($subschool_id)->id;
 
         $registration = StudentRegistration::where('user_id', $user_id)->whereHas('class_description.myClass.myProgramme.division', function(Builder $query) use ($subschool_id, $ses_term){
             $query->where(['sub_school_id'=> $subschool_id, 'session_term_id'=> $ses_term]);
         })->first(); 
 
         /***********
              * //////get the compulsory schedule
              */
             $Compschedule = BursarySchedule::where([
                ['sub_school_id', $subschool_id], 
                ['class_id', $registration->class_description->myClass->class_id], 
                ['session_term_id', $registration->session_term_id], 
                ['bursary_payment_category_id', $registration->bursary_payment_category_id],
                ['status', 'active']
            ])->whereHas('paymentname', function (Builder $query){
                 $query->where(['pay_option'=> 'COMPULSORY', 'status'=> 'active']);
             })->sum('amount');
 
         /***********
              * //////get the optional schedule
              */
             $Optionschedule = BursarySchedule::where([
                ['sub_school_id', $subschool_id], 
                ['class_id', $registration->class_description->myClass->class_id], 
                ['session_term_id', $registration->session_term_id], 
                ['bursary_payment_category_id', $registration->bursary_payment_category_id],
                ['status', 'active']
            ])->whereHas('paymentname', function (Builder $query){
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
 
         return response()->json(['Compschedule'=>$Compschedule, 'Optionschedule'=>$Optionschedule, 'Comptransaction'=>$Comptransaction,
                                    'Optransaction'=> $Optransaction, 'Compbalance'=> $Compbalance, 'Optbalance'=> $Optbalance,
                                    'studentID'=>$user_id, 'sesTermID'=>$ses_term, 'classDescID'=>$registration->class_description->id]);
         
     }
 
    
}
