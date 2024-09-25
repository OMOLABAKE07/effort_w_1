<?php

namespace App\Http\Controllers\App\Bursary;

use App\Http\Controllers\Controller;
use App\Tenant\Bursary\BursaryPaymentName;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\Tenant\Bursary\BursarySchedule;
use App\Tenant\Student;
use App\Tenant\StudentRegistration;
use App\Tenant\User;
use App\TenantGateway;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class PayHistoryController extends Controller
{
    //get payment transactions
    public function getPayTransaction(Request $request, $id)
    {
        $subschid = Cookie::get('current_sub_school');
        $getTransaction = DB::table('bursary_payment_transactions')
            ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
            ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
            ->where('bursary_schedules.sub_school_id', $subschid)
            ->where('bursary_payment_transactions.user_id', $id)
            ->select(
                'bursary_payment_transactions.*',
                'bursary_payment_names.name',
                'bursary_payment_names.id as pnid',
                'bursary_schedules.class_id',
                'bursary_schedules.bursary_payment_category_id',
                'bursary_schedules.sub_school_id'
            );

        // check if filters are being selected 
        if ($request->has('filters')) {
            // check if filter is by session term
            if (!is_null($request->input('filters.sessTermId'))) {
                $getTransaction->where('bursary_payment_transactions.session_term_id', $request->input('filters.sessTermId'));
            }
            // check if filter is by status
            if (!is_null($request->input('filters.statusID'))) {
                $getTransaction->where('bursary_payment_transactions.status', $request->input('filters.statusID'));
            }
            // check if filter is by payment name
            if (!is_null($request->input('filters.payNameId'))) {
                $getTransaction->where('bursary_payment_names.id', $request->input('filters.payNameId'));
            }
        }

        return $getTransaction->latest()->paginate(10);
    }

    //get payment name
    public function getPayName()
    {
        $paynames = BursaryPaymentName::get();
        return $paynames;
    }

    //search for students
    public function searchStudent(Request $request)
    {
        $student = [];
        if (!is_null($request->input('filters'))) {
            $searchData = $request->input('filters');
            $student = Student::join('users', 'students.user_id', '=', 'users.id')
                ->where('users.lname', 'like', "%$searchData%")
                ->orWhere('users.fname', 'like', "%$searchData%")
                ->orWhere('users.mname', 'like', "%$searchData%")->limit(5)->get();
        }
        return $student;
    }

    //function to edit payment transaction
    public function editTransaction(Request $request)
    {
        // dd($request);
        $EditTrans = BursaryPaymentTransaction::where('id', $request->input('id'));
        $validatedData = $request->validate([
            // 'name' => 'required',
            // 'description' => 'required',
            'status' => 'required',
            // 'amount_paid' => 'required|numeric'
        ]);
        $EditTrans->update([
            // 'name' => $request->input('name'),
            'description' => $request->input('description'),
            'status' => $request->input('status'),
            'amount_paid' => $request->input('amount_paid'),


        ]);

        activity()
            ->performedOn($EditTrans)
            ->withProperties([
                'Description' => $request->input('description'),
                'status' => $request->input('status'),
                'Amount paid' => $request->input('amount_paid')
            ])
            ->log('Updated a Student history');
        return true;
    }

    //resolve dispute
    public function resolveDispute(Request $request)
    {
        dd($request->all());
    }


    /****
     * 
     * public function to update payment status
     */
    public function updateStatus(Request $request)
      {
        $id = $request->get('id');
        $trans = BursaryPaymentTransaction::where('id', $id)->first();
        $user = User::where('id', $trans->user_id)->first();

        $gatewayname = TenantGateway::where('tenant_id', tenant('id'))->with('gateway')->first()->gateway->code;
        switch ($gatewayname) {
            case 'skoolpay':
                $gatewayResponse = verifySkoolPayPayment($trans->bulk_orderid, $trans->user_id);
                break;
            case 'xpress_pay':
                $gatewayResponse = verifyXpressPay($trans->bulk_orderid, $trans->user_id);
                break;
            default:
                $gatewayResponse = verifySkoolPayPayment($trans->bulk_orderid, $trans->user_id);
        }

        saveGatewayResponse($gatewayResponse);

        activity()->performedOn($trans)->withProperties($trans)->log('Updated Payment Status for ' . $user->fname . ' ' . $user->lname);

        return true;

        // $response = Http::withHeaders([
        //     'Cache-Control' => 'no-cache'
        // ])->get(env('AUTO_CREDIT_URL2', 'https://live.autocredit.cc')."/payments/$trans->bulk_orderid?token=$private_key");                              

        // if($response['status'] == 'success'){
        //     $trans->status = $response['data']['status'] == 'approved' ? 'APPROVED' : 'DECLINED';
        //     $trans->save();
        // } else {
        //     return response()->json(['message' =>'Transaction not found.'], 422);
        // }       

    }

    //func to get student pay stats for admin
   public function getPayStats(Request $request)
    {
        $subschool_id = Cookie::get('current_sub_school');
        $user_id = $request->input('studentID');
        $ses_term = $request->input('sesTermID');
<<<<<<< HEAD

        $registration = StudentRegistration::where('user_id', $user_id)->whereHas('class_description.myClass.myProgramme.division', function (Builder $query) use ($subschool_id, $ses_term) {
            // $registration = StudentRegistration::where('user_id', $user_id)->whereHas('class_description.myClass.division', function(Builder $query) use ($subschool_id, $ses_term){
            $query->where(['sub_school_id' => $subschool_id, 'session_term_id' => $ses_term]);
        })->first();

        /***********
         * //////get the compulsory schedule
         */
        $Compschedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['status', 'active'], ['class_id', $registration->class_description->myClass->class_id], ['session_term_id', $registration->session_term_id], ['bursary_payment_category_id', $registration->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query) {
            // $Compschedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['class_id', $registration->class_description->myClass->class_id], ['session_term_id', $registration->session_term_id], ['bursary_payment_category_id', $registration->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query){
            $query->where(['pay_option' => 'COMPULSORY', 'status' => 'active']);
        })->sum('amount');

        /***********
         * //////get the optional schedule
         */
        $Optionschedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['status', 'active'], ['class_id', $registration->class_description->myClass->class_id], ['session_term_id', $registration->session_term_id], ['bursary_payment_category_id', $registration->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query) {
            $query->where(['pay_option' => 'OPTIONAL', 'status' => 'active']);
        })->sum('amount');

        //get student compulsory transactions
        $Comptransaction = DB::table('bursary_payment_transactions')
            ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
            ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
            ->where([
                'bursary_schedules.sub_school_id' => $subschool_id,
                'bursary_payment_names.pay_option' => 'COMPULSORY',
                'bursary_payment_transactions.session_term_id' => $ses_term
            ])
            ->where(['bursary_payment_transactions.user_id' => $user_id, 'bursary_payment_transactions.status' => 'APPROVED'])
            ->select('bursary_payment_transactions.*', 'bursary_payment_names.name', 'bursary_payment_names.id as pnid')->sum('amount_paid');

        //get student optional transactions
        $Optransaction = DB::table('bursary_payment_transactions')
            ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
            ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
            ->where([
                'bursary_schedules.sub_school_id' => $subschool_id,
                'bursary_payment_names.pay_option' => 'OPTIONAL',
                'bursary_payment_transactions.session_term_id' => $ses_term
            ])
            ->where(['bursary_payment_transactions.user_id' => $user_id, 'bursary_payment_transactions.status' => 'APPROVED'])
            ->select('bursary_payment_transactions.*', 'bursary_payment_names.name', 'bursary_payment_names.id as pnid')->sum('amount_paid');

        //get compulsory balance
        $Compbalance = $Compschedule - $Comptransaction;

        //get option balance
        $Optbalance = $Optionschedule - $Optransaction;

        return response()->json([
            'Compschedule' => $Compschedule,
            'Optionschedule' => $Optionschedule,
            'Comptransaction' => $Comptransaction,
            'Optransaction' => $Optransaction,
            'Compbalance' => $Compbalance,
            'Optbalance' => $Optbalance
=======

        $registration = StudentRegistration::where('user_id', $user_id)->whereHas('class_description.myClass.myProgramme.division', function (Builder $query) use ($subschool_id, $ses_term) {
            // $registration = StudentRegistration::where('user_id', $user_id)->whereHas('class_description.myClass.division', function(Builder $query) use ($subschool_id, $ses_term){
            $query->where(['sub_school_id' => $subschool_id, 'session_term_id' => $ses_term]);
        })->first();

        /***********
         * //////get the compulsory schedule
         */
        $Compschedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['status', 'active'], ['class_id', $registration->class_description->myClass->class_id], ['session_term_id', $registration->session_term_id], ['bursary_payment_category_id', $registration->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query) {
            // $Compschedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['class_id', $registration->class_description->myClass->class_id], ['session_term_id', $registration->session_term_id], ['bursary_payment_category_id', $registration->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query){
            $query->where(['pay_option' => 'COMPULSORY', 'status' => 'active']);
        })->sum('amount');

        /***********
         * //////get the optional schedule
         */
        $Optionschedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['status', 'active'], ['class_id', $registration->class_description->myClass->class_id], ['session_term_id', $registration->session_term_id], ['bursary_payment_category_id', $registration->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query) {
            $query->where(['pay_option' => 'OPTIONAL', 'status' => 'active']);
        })->sum('amount');

        //get student compulsory transactions
        $Comptransaction = DB::table('bursary_payment_transactions')
            ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
            ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
            ->where([
                'bursary_schedules.sub_school_id' => $subschool_id, 'bursary_payment_names.pay_option' => 'COMPULSORY',
                'bursary_payment_transactions.session_term_id' => $ses_term
            ])
            ->where(['bursary_payment_transactions.user_id' => $user_id, 'bursary_payment_transactions.status' => 'APPROVED'])
            ->select('bursary_payment_transactions.*', 'bursary_payment_names.name', 'bursary_payment_names.id as pnid')->sum('amount_paid');

        //get student optional transactions
        $Optransaction = DB::table('bursary_payment_transactions')
            ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
            ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
            ->where([
                'bursary_schedules.sub_school_id' => $subschool_id, 'bursary_payment_names.pay_option' => 'OPTIONAL',
                'bursary_payment_transactions.session_term_id' => $ses_term
            ])
            ->where(['bursary_payment_transactions.user_id' => $user_id, 'bursary_payment_transactions.status' => 'APPROVED'])
            ->select('bursary_payment_transactions.*', 'bursary_payment_names.name', 'bursary_payment_names.id as pnid')->sum('amount_paid');

        //get compulsory balance
        $Compbalance = $Compschedule - $Comptransaction;

        //get option balance
        $Optbalance = $Optionschedule - $Optransaction;

        return response()->json([
            'Compschedule' => $Compschedule, 'Optionschedule' => $Optionschedule, 'Comptransaction' => $Comptransaction,
            'Optransaction' => $Optransaction, 'Compbalance' => $Compbalance, 'Optbalance' => $Optbalance
>>>>>>> development
        ]);
    }

    //get fee breakdown for admin
    public function feeBreakdown(Request $request)
    {
        $subschool_id = Cookie::get('current_sub_school');
        $user_id = $request->input('studentID');
        $ses_term = $request->input('sesTermID');
        $paytype = $request->input('paytype');

        $registration = StudentRegistration::where('user_id', $user_id)->whereHas('class_description.myClass.myProgramme.division', function (Builder $query) use ($subschool_id, $ses_term) {
            $query->where(['sub_school_id' => $subschool_id, 'session_term_id' => $ses_term]);
        })->first();

        if ($paytype == 'comp') {
            /***********
             * //////get the compulsory schedule
             */
            $Compschedule = BursarySchedule::where([
                ['sub_school_id', $subschool_id],
                ['class_id', $registration->class_description->myClass->class_id],
                ['session_term_id', $registration->session_term_id],
                ['status', 'active'],
                ['bursary_payment_category_id', $registration->bursary_payment_category_id]
            ])
                ->whereHas('paymentname', function (Builder $query) {
                    $query->where(['pay_option' => 'COMPULSORY', 'status' => 'active']);
                })->with('paymentname')->get();

            //get student compulsory transactions
            $Comptransaction = [];

            foreach ($Compschedule as $key => $Compsche) {
                $Comptransac = DB::table('bursary_payment_transactions')
                    ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
                    ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
                    ->where([
                        'bursary_schedules.sub_school_id' => $subschool_id,
                        'bursary_payment_names.pay_option' => 'COMPULSORY',
                        'bursary_payment_transactions.session_term_id' => $ses_term,
                        'bursary_payment_transactions.bursary_schedule_id' => $Compsche->id,
                        'bursary_payment_transactions.status' => 'APPROVED'
                    ])
                    ->where(['bursary_payment_transactions.user_id' => $user_id, 'bursary_payment_transactions.status' => 'APPROVED'])
                    ->select('bursary_payment_transactions.*', 'bursary_payment_names.name', 'bursary_payment_names.id as pnid')->sum('amount_paid');

                array_push($Comptransaction, $Comptransac);
            }

            //get amount due
            $due = [];
            for ($i = 0; $i < count($Compschedule); $i++) {
                array_push($due, $Compschedule[$i]->amount);
            }

            //get balance
            $Compbalance = [];
            for ($i = 0; $i < count($Comptransaction); $i++) {
                array_push($Compbalance, $Compschedule[$i]->amount - $Comptransaction[$i]);
            }

            return response()->json(['schedule' => $Compschedule,  'transaction' => $Comptransaction, 'balance' => $Compbalance, 'due' => $due]);
        } else {
            /***********
             * //////get the optional schedule
             */
            $Optionschedule = BursarySchedule::where([
                ['sub_school_id', $subschool_id],
                ['class_id', $registration->class_description->myClass->class_id],
                ['status', 'active'],
                ['session_term_id', $registration->session_term_id],
                ['bursary_payment_category_id', $registration->bursary_payment_category_id]
            ])
                ->whereHas('paymentname', function (Builder $query) {
                    $query->where(['pay_option' => 'OPTIONAL', 'status' => 'active']);
                })->with('paymentname')->get();

            //get student optional transactions
            $Optransaction = [];

            foreach ($Optionschedule as $key => $Compsche) {
                $optransac = DB::table('bursary_payment_transactions')
                    ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
                    ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
                    ->where([
                        'bursary_schedules.sub_school_id' => $subschool_id,
                        'bursary_payment_names.pay_option' => 'OPTIONAL',
                        'bursary_payment_transactions.session_term_id' => $ses_term,
                        'bursary_payment_transactions.bursary_schedule_id' => $Compsche->id,
                        'bursary_payment_transactions.status' => 'APPROVED'
                    ])
                    ->where(['bursary_payment_transactions.user_id' => $user_id, 'bursary_payment_transactions.status' => 'APPROVED'])
                    ->select('bursary_payment_transactions.*', 'bursary_payment_names.name', 'bursary_payment_names.id as pnid')->sum('amount_paid');

                array_push($Optransaction, $optransac);
            }

            //get amount due
            $due = [];
            for ($i = 0; $i < count($Optionschedule); $i++) {
                array_push($due, $Optionschedule[$i]->amount);
            }


            //get balance
            $Optbalance = [];
            for ($i = 0; $i < count($Optransaction); $i++) {
                array_push($Optbalance, $Optionschedule[$i]->amount - $Optransaction[$i]);
            }
            return response()->json(['schedule' => $Optionschedule, 'transaction' => $Optransaction, 'balance' => $Optbalance, 'due' => $due]);
        }
    }

    //fun to delete transaction
    public function deleteTransaction(Request $request)
    {
        $id = $request->get('id');

        $trans = BursaryPaymentTransaction::find($id);

        $ses_term = DB::table('session_terms as st')
            ->join('sessions as s', 'st.session_id', 's.id')
            ->join('terms as t', 'st.term_id', 't.id')
            ->select('t.term_name', 's.sesname')
            ->where('st.id', $trans->session_term_id)
            ->first();

        $schedule = DB::table('bursary_schedules as bs')
            ->join('bursary_payment_names as bp', 'bs.bursary_payment_name_id', 'bp.id')
            ->where('bs.id', $trans->bursary_schedule_id)
            ->select('bp.name')
            ->first();

        if ($trans->payment_type === 'CASH') {
            $delete = $trans->delete();

            activity()
                ->performedOn($trans)
                ->withProperties([
                    'Payment for' => $schedule->name,
                    'Amount paid' => $trans->amount_paid,
                    'Type' => $trans->payment_type,
                    'Session' => $ses_term->sesname,
                    'Term' => $ses_term->term_name,
                    'Status' => $trans->status,
                    'Description' => $trans->description,

                ])
                ->log('deleted a payment transaction record');

            return true;
        }
    }

    // public function search__student(Request $request)
    // {

    //     dd($request->all());

    //     $search_student_by_name = StudentRegistration::join('users as u', 'student_registrations.user_id', '=', 'u.id')
    //         ->select('')
    //         ->where('session_term_id', $request->input('sessionTermID'))->get()->toArray();

    //     $student = [];
    //     if (!is_null($request->input('filters'))) {
    //         $searchData = $request->input('filters');
    //         $student = Student::join('users', 'students.user_id', '=', 'users.id')
    //             ->where('users.lname', 'like', "%$searchData%")
    //             ->orWhere('users.fname', 'like', "%$searchData%")
    //             ->orWhere('users.mname', 'like', "%$searchData%")
    //             ->orWhere('users.user_id', 'like', "%$searchData%")
    //             ->limit(7)->get();
    //     }
    //     return $student;
    // }

    public function search_student(Request $request)
    {
        // Retrieve search term and session term ID from the request
        $searchTerm = $request->input('search');
        $sessionTermID = $request->input('sesTermID');


        // Query to fetch students from the StudentRegistration table based on session term ID and search term

        $students = StudentRegistration::join('users', 'student_registrations.user_id', 'users.id')
            ->where('student_registrations.session_term_id', $sessionTermID)
            ->select(
                'student_registrations.*',
                'users.fname',
                'users.mname',
                'users.lname',
                'users.user_id as user_uuid',

            )
            // ->get();

            // return $students;

            // $students = StudentRegistration::join('users as u', 'student_registrations.user_id', '=', 'u.id')
            //     ->where('session_term_id', $sessionTermID)
            //     ->select('u.*')
            ->where(function ($query) use ($searchTerm) {
                $query->where('users.lname', 'like', "%$searchTerm%")
                    ->orWhere('users.fname', 'like', "%$searchTerm%")
                    ->orWhere('users.mname', 'like', "%$searchTerm%")
                    ->orWhere('users.user_id', 'like', "%$searchTerm%");
            })
            ->get();

        return $students;
    }
}
