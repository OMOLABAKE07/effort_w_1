<?php

namespace App\Http\Controllers;

use App\Tenant\Bursary\BursarySchedule;
use App\Tenant\StudentRegistration;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class NewPaymentListController extends Controller
{
     //function to render class payment list page *
    // public function ClassPayment(Request $request)
    // {
    //     dd($request->all());

    //     $subschool_id = Cookie::get('current_sub_school');
    //     $user_id = Auth::user()->id;
    //     $ses_term = getActiveTerm($subschool_id)->id;

    //     // Retrieve the registration with necessary conditions
    //     $registration = StudentRegistration::whereHas('myClass.myProgramme.division', function ($query) use ($subschool_id, $ses_term) {
    //         $query->where(['sub_school_id' => $subschool_id, 'session_term_id' => $ses_term]);
    //     })->first();

    //     // Get the compulsory schedule
    //     $Compschedule = BursarySchedule::where([
    //         ['sub_school_id', $subschool_id],
    //         ['session_term_id', $ses_term],
    //         ['bursary_payment_category_id', $registration->bursary_payment_category_id],
    //         ['status', 'active']
    //     ])->whereHas('paymentname', function ($query) {
    //         $query->where(['pay_option' => 'COMPULSORY', 'status' => 'active']);
    //     })->sum('amount');

    //     // Get the optional schedule
    //     $Optionschedule = BursarySchedule::where([
    //         ['sub_school_id', $subschool_id],
    //         ['session_term_id', $ses_term],
    //         ['bursary_payment_category_id', $registration->bursary_payment_category_id],
    //         ['status', 'active']
    //     ])->whereHas('paymentname', function ($query) {
    //         $query->where(['pay_option' => 'OPTIONAL', 'status' => 'active']);
    //     })->sum('amount');

    //     // Get student compulsory transactions
    //     $Comptransaction = DB::table('bursary_payment_transactions')
    //         ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
    //         ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
    //         ->where([
    //             'bursary_schedules.sub_school_id' => $subschool_id,
    //             'bursary_payment_names.pay_option' => 'COMPULSORY',
    //             'bursary_payment_transactions.session_term_id' => $ses_term
    //         ])
    //         ->where(['bursary_payment_transactions.user_id' => $user_id, 'bursary_payment_transactions.status' => 'APPROVED'])
    //         ->select('bursary_payment_transactions.*', 'bursary_payment_names.name', 'bursary_payment_names.id as pnid')->sum('amount_paid');

    //     // Get student optional transactions
    //     $Optransaction = DB::table('bursary_payment_transactions')
    //         ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
    //         ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
    //         ->where([
    //             'bursary_schedules.sub_school_id' => $subschool_id,
    //             'bursary_payment_names.pay_option' => 'OPTIONAL',
    //             'bursary_payment_transactions.session_term_id' => $ses_term
    //         ])
    //         ->where(['bursary_payment_transactions.user_id' => $user_id, 'bursary_payment_transactions.status' => 'APPROVED'])
    //         ->select('bursary_payment_transactions.*', 'bursary_payment_names.name', 'bursary_payment_names.id as pnid')->sum('amount_paid');

    //     // Get compulsory balance
    //     $Compbalance = $Compschedule - $Comptransaction;

    //     // Get option balance
    //     $Optbalance = $Optionschedule - $Optransaction;

    //     return response()->json([
    //         'Compschedule' => $Compschedule,
    //         'Optionschedule' => $Optionschedule,
    //         'Comptransaction' => $Comptransaction,
    //         'Optransaction' => $Optransaction,
    //         'Compbalance' => $Compbalance,
    //         'Optbalance' => $Optbalance,
    //         'studentID' => $user_id,
    //         'sesTermID' => $ses_term,
    //         'classDescID' => $registration->class_description->id // Assuming you still need this
    //     ]);
        // return Inertia::render('App/Bursary/NewPaymentList/ClassPayment'); // This line seems unreachable
//     }
//      public function StudentPay()
//      {
//          return Inertia::render('App/Bursary/NewPaymentList/StudentPay');
//      }
 
}