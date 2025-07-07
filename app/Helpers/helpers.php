<?php

use App\AnalyticsByMonth;
use App\Events\SubscriptionSuccessful;
use App\Month;
use App\PaymentRevenueHead;
use App\SchoolAnalyticReport;
use App\SchoolClassAnalysis;
use App\Tenant\Curriculum;
use App\Tenant\SessionTerm;
use App\Tenant\WeekTerm;
use App\Subscription;
use App\SubscriptionTransaction;
use App\Tenant\Bursary\BursaryInstalment;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\Tenant\Bursary\BursarySchedule;
use App\Tenant\Bursary\BursarySettings;
use App\SmsSubscription;
use App\StudentNumberManager;
use App\Tenant;
use App\Tenant\BursaryInvoice;
use App\Tenant\Classes;
use App\Tenant\ClassTeacher;
use App\Tenant\Division;
use App\Tenant\Guardian;
use App\Tenant\Quiz\QuizCategory;
use App\Tenant\Quiz\QuizStyle;
use App\Tenant\Rating;
use App\Tenant\Result\ResultGrade;
use App\Tenant\Result\ResultMarksConfiguration;
use App\Tenant\School;
use App\Tenant\Staff;
use App\Tenant\StaffSubject;
use App\Tenant\Student;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use App\Tenant\User;
use App\TenantGateway;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Intervention\Image\ImageManagerStatic as Image;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


////////pass the base64 string, user details, and the location (folder path) you want to store the image
function avatarUpload($base64, $userDetails, $location)
{

    ///////Get file type from base64
    $pos  = strpos($base64, ';');
    $type = explode(':', substr($base64, 0, $pos))[1];

    ////declaring function response
    $status = false;
    $imgUrl = null;


    //first check if file is png,jpg,jpeg
    if ($type == 'image/png' || $type == 'image/jpg' || $type == 'image/jpeg') {

        //////get the file dir of previous image
        $prevImg = str_replace(url('/storage'), "", $userDetails['image']);

        ///////get the file dir of tenant previous image
        $prevImgTenant = str_replace(url('/tenancy/assets/'), "", $userDetails['image']);

        ////if condition to check if image exist and if it exist it should delete it
        if (file_exists(storage_path('app/public' . $prevImgTenant))) {
            unlink(storage_path('app/public' . $prevImgTenant));
        }

        if (file_exists(storage_path('app/public' . $prevImg))) {
            unlink(storage_path('app/public' . $prevImg));
        }


        /////assignt a name to the new image
        $name = $userDetails['id'] . '_' . time() . '.jpg';

        ////////code to make directory if it does not exist
        $path = storage_path('app/public/' . $location);
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0777, true, true);
        }

        //////save to storage
        Image::make($base64)->fit(500)->save($path . $name);

        ////get image url
        $imgUrl = url('/') . '/storage' . '/' . $location . $name;
        $status = true;
    }


    return  array(
        'status' => $status,
        'imgUrl' => $imgUrl,
        'imgName' => $name,
    );
}



function allActiveSessionTerm()
{
    return (Session::get('all_active_ses_term')) ? Session::get('all_active_ses_term') : (object) [];
}



/**
 * Get Active session term for the specify school
 */
function getActiveTerm($sub_school_id)
{
    $all_active_ses_term = SessionTerm::with('session', 'term')
        ->where('status', 'active')->where('sub_school_id', $sub_school_id)->first();

    session(['active_ses_term' => $all_active_ses_term]);
    return $all_active_ses_term;
}

function getPaymentRevenueHead($id)
{
    $data = PaymentRevenueHead::where('id', $id)->firstOrFail();
    return $data;
}

/**
 * Get the week that the current day falls into and make it active week
 */
function getActiveWeek($sub_school_id)
{
    $sesterm = getActiveterm($sub_school_id);

    if ($sesterm) {
        /**
         * todays date
         */
        $today = Carbon::now()->format('Y-m-d');

        $active_weeks = WeekTerm::with('weeks')->where('session_term_id', $sesterm->id)->get();

        /**
         * Loop through the week term table
         */
        foreach ($active_weeks as $active_week) {

            $start_date = Carbon::parse($active_week['start_date']);
            $end_date =  Carbon::parse($active_week['end_date']);
            /*
             * Subtract a day from the start date and add a day to the end date to get sunday and friday
             */
            $sunday = $start_date->subDays(1)->format('Y-m-d');
            $saturday = $end_date->addDays(1)->format('Y-m-d');

            /**
             * Check if today falls in between the week
             */
            if (($sunday <= $today) && ($today <= $saturday)) {

                if (!is_null($active_week)) {
                    session(['active_week' => $active_week]);
                    return $active_week;
                }
            }
        }
    }
}


function getActiveCurriculum($subschool = null)
{


    if ($subschool > 0) {
        return Curriculum::where('sub_school_id', $subschool)->where('status', 'active')->first();
    }
    $subschid = Cookie::get('current_sub_school');
    return Curriculum::where('sub_school_id', $subschid)->where('status', 'active')->first();
}

function getActiveSubscription($sub_school_id)
{

    $sesterm = getActiveterm($sub_school_id);
    $activeweek = getActiveWeek($sub_school_id);
    $activeweek_id = $activeweek == null ? 1 : $activeweek['week_id'];
    $free_sub_ids = [10, 11];



    $active_subscription = Subscription::where([
        'sub_school_id' => $sub_school_id,
        'tenant_id' => tenant('id'),
        'session_id' => $sesterm->session_id ?? -1,
        'term_id' => $sesterm->term_id ?? -1,
        'status' => 'active'
    ])
        ->with(['plans', 'sessions', 'terms'])
        ->first();

    // dd($active_subscription->my_plans->plan_id);

    $new_amount = 0;
    $trans_amount = 0;

    //Expected price to be paid for subscription
    if (!is_null($active_subscription)) {

        $discounted_price = ($active_subscription->discount / 100) * $active_subscription->amount;
        $new_amount = $active_subscription->amount - $discounted_price;

        // //get the total amount of approved entries for that particular subscription
        $transactions = SubscriptionTransaction::where([
            'subscription_id' => $active_subscription->id,
            'trans_status' => 'approved'
        ])->get();

        $trans_amount = 0;

        foreach ($transactions as $transaction) {

            $trans_amount = $trans_amount + $transaction['amount'];
        }
    }

    //Check if the the subscription amount is equal to the  transaction amount
    if (($new_amount > 0 && $new_amount <= $trans_amount) || ($active_subscription && in_array($active_subscription->my_plans->plan_id, $free_sub_ids))) {
        return $active_subscription;
    } else if ($activeweek && $activeweek_id < 5) {
        $active_subscription = Subscription::where([
            'sub_school_id' => $sub_school_id,
            'tenant_id' => tenant('id'),
            'session_id' => $sesterm->session_id ?? -1,
            'term_id' => $sesterm->term_id ?? -1,
        ])
            ->with(['plans', 'sessions', 'terms'])
            ->first();
        return $active_subscription;
    } else {
        return null;
    }
}


/*************************
 * function to get active bursary term
 */
function getActiveBursarySesTerm($sub_school_id)
{

    $getTerm = DB::table('bursary_settings')
        ->join('session_terms', 'session_terms.id', '=', 'bursary_settings.value')
        ->join('sessions', 'sessions.id', '=', 'session_terms.session_id')
        ->join('terms', 'terms.id', '=', 'session_terms.term_id')
        ->where('bursary_settings.code', 'active_ses_term')
        ->where('bursary_settings.sub_school_id', $sub_school_id)
        ->select('bursary_settings.name', 'sessions.sesname', 'terms.term_name', 'bursary_settings.value')
        ->first();

    return $getTerm;
}

/***************************************
 * function to get all sesion term
 */
function getAllSesTerm($sub_school_id)
{
    return SessionTerm::with('session', 'term')->where('sub_school_id', $sub_school_id)->get();
}

/***************************************
 * function to inst settings
 */
function bursaryInstSetting($sub_school_id)
{
    return BursarySettings::where('code', 'instalment_settings')->where('sub_school_id', $sub_school_id)->first()->value;
}

/***************************************
 * function to fee colleection settings
 */
function bursaryFeeCollectSetting($sub_school_id)
{
    return BursarySettings::where('code', 'fee_collection_method')->where('sub_school_id', $sub_school_id)->first()->value;
}

/**********************
 * function to get bulk fee bearer settings
 */

function bursaryFeeBearerSetting()
{
    $subschid = Cookie::get('current_sub_school');
    return BursarySettings::where('code', 'fee_bearer')->where('sub_school_id', $subschid)->first()->value;
}

/************************
 * function to check sum amount paid for a particular schedule
 */
function checkPaid($user_id, $scheduleID)
{
    $TransAmount = BursaryPaymentTransaction::where([['user_id', $user_id], ['bursary_schedule_id', $scheduleID], ['status', 'APPROVED']])->sum('amount_paid');
    return $TransAmount;
}


function UpdateInvoicePayment($user_id, $scheduleID, $amount)
{
    $invoice = BursaryInvoice::where(['user_id' => $user_id, 'bursary_schedule_id' => $scheduleID])->first();

    if ($invoice) {
        $newPaidAmount = (is_null($invoice->paid_amount) ? 0 : intval($invoice->paid_amount)) + intval($amount);
        $invoice->paid_amount = $newPaidAmount;
        $invoice->balance = intval($invoice->schedule_amount) - intval($newPaidAmount);
        $invoice->status = $invoice->balance > 0 ? 'incomplete' : 'complete';
        $invoice->save();
    }

    // // Retrieve the current paid_amount from the database
    // $currentPaidAmount = DB::table("bursary_invoices as bur")
    //     ->where([
    //         ['bur.user_id', $user_id],
    //         ['bur.bursary_schedule_id', $scheduleID]
    //     ])->first();

    // // Add the existing paid_amount to the new amount
    // $newPaidAmount = $currentPaidAmount->paid_amount + $amount;

    // // Update the paid_amount column in the bursary_invoices table
    // DB::table("bursary_invoices as bur")
    //     ->where([
    //         ['bur.user_id', $user_id],
    //         ['bur.bursary_schedule_id', $scheduleID]
    //     ])
    //     ->update(['paid_amount' => $newPaidAmount]);
}


/******************************
 * function to get payment schedule
 */
function getSchedule($subschool_id, $class_id, $owingST, $pay_cat, $pay_option, $user_id)
{
    // dd($subschool_id, $class_id, $owingST, $pay_cat, $pay_option, $user_id);

    $fee_bearer = bursaryFeeBearerSetting();

    $scheduleData = [];
    $schedules = BursarySchedule::where([
        ['sub_school_id', $subschool_id],
        ['status', 'active'],
        ['class_id', $class_id],
        ['session_term_id', $owingST],
        ['bursary_payment_category_id', $pay_cat]
    ])->whereHas('paymentname', function (Builder $query) use ($pay_option) {
        $query->where('pay_option', $pay_option)->where('status', 'active')->whereNotNull(['account_number', 'rev_code', 'bank_name']);
    })->with(['paymentname', 'payinstalment'])->get()->toArray();


    foreach ($schedules as $key => $Sche) {
        $scheTransAmount = checkPaid($user_id, $Sche['id']);

        $Sche['payable'] = $Sche['amount'] - $scheTransAmount;

        $Sche['fee_bearer'] = $fee_bearer;

        if ($scheTransAmount < $Sche['amount']) {
            $Sche['paid'] = $scheTransAmount;

            array_push($scheduleData, $Sche);
        }
    }

    // dd($scheduleData);
    return $scheduleData;
}


/***********************
 * function to get selected Sesterm Details
 */
function getSessionTermDetails($sub_school_id, $session_term_id)
{

    $sesTermDetails = SessionTerm::with('session', 'term')
        ->where('sub_school_id', $sub_school_id)->where('id', $session_term_id)->first();

    return $sesTermDetails;
}


//This retrun previouse sesseion term
function getPreviousSessionTerm($current_session_term, $subschool_id = null)
{
    // todo user session term id to get the term_id
    $subschid = Cookie::get('current_sub_school');
    if (!is_null($subschool_id)) {
        $subschid = $subschool_id;
    }
    $all_session_term = SessionTerm::where('sub_school_id', $subschid)->orderBy('session_id', 'asc')->orderBy('term_id', 'asc')->get()->toArray();
    $cur_session_term = SessionTerm::where('id', $current_session_term)->where('sub_school_id', $subschid)->first();

    $cur_index = 0;
    foreach ($all_session_term as $key => $value) {
        if ($value['session_id'] == $cur_session_term->session_id && $value['term_id'] == $cur_session_term->term_id) {
            $cur_index = $key;
            break;
        }
    }

    if ($cur_index > 0) {
        $cur_index = $cur_index - 1;
    }

    $sesTermDetails = SessionTerm::with('session', 'term')
        ->where('sub_school_id', $subschid)
        ->where('id', $all_session_term[$cur_index]['id'])
        ->first();

    return $sesTermDetails;
}

//  automatically allocate teachers
function allocateTeachers($sess_term, $teacher_type)
{
    $prev_ses_term = getPreviousSessionTerm($sess_term);
    if ($prev_ses_term != null) {
        $staff_subj = StaffSubject::where('session_term_id', $sess_term)->first();
        $class_tch = ClassTeacher::where('session_term_id', $sess_term)->first();

        if (!$staff_subj) {
            if ($teacher_type == 'subject_teacher') {
                DB::table('staff_subject as ss')->where('ss.session_term_id', $prev_ses_term->id)->orderBy('ss.id')
                    ->chunk(100, function ($allocations) use ($sess_term) {
                        foreach ($allocations as $allocation) {
                            $subject_allocation = StaffSubject::firstOrNew([
                                'user_id' => $allocation->user_id,
                                'session_term_id' => $sess_term,
                                'subject_id' => $allocation->subject_id,
                                'programme_id' => $allocation->programme_id,
                                'class_description_id' =>  $allocation->class_description_id
                            ]);
                            $subject_allocation->save();
                        }
                    });
                //return $subject_allocation;
            }
        }

        if (!$class_tch) {
            if ($teacher_type == 'class_teacher') {
                $prev_class_teacher_allocation = ClassTeacher::where('session_term_id', $prev_ses_term->id)->get();
                foreach ($prev_class_teacher_allocation as $key => $allocation) {
                    $class_teacher_allocation = ClassTeacher::firstOrNew([
                        'session_term_id' => $sess_term,
                        'class_description_id' => $allocation->class_description_id
                    ]);
                    $class_teacher_allocation->user_id = $allocation->user_id;
                    //$class_teacher_allocation->class_description_id = $allocation->class_description_id;

                    $class_teacher_allocation->save();
                }
                //return $class_teacher_allocation;
            }
        }
    }
}

/*******************************
 * Function to create pending transaction
 */
function creatPendingTransaction($data)
{
    $subschool_id = Cookie::get('current_sub_school');

    if (is_null($subschool_id)) {
        $subschool_id = session('current_sub_school');
    }

    // dd($data);
    $sessionTerm = getSessionTermDetails($subschool_id, $data['session_term_id']);

    $transaction = BursaryPaymentTransaction::create([
        'orderid' =>  $data['orderid'],
        'bulk_orderid' => $data['bulk_orderid'],
        'user_id' =>  $data['user_id'],
        'session_term_id' =>   $data['session_term_id'],
        'bursary_schedule_id' =>   $data['id'],
        'amount_paid' =>   $data['instValue'],
        'reference' =>  $data['orderid'],
        'description' =>   $data['paymentname']['name'] . " " . $sessionTerm->session->sesname . " " . $sessionTerm->term->term_name,
        'trans_date' =>   Carbon::now()->format('Y-m-d H:i:s'),
        'gateway' =>   TenantGateway::where('tenant_id', tenant('id'))->with('gateway')->first()->gateway->code,
        'percent' =>   round(($data['instValue'] / $data['amount']) * 100),
        'payment_type' =>   $data['payment_type'],
    ]);

    $user = User::where('id', $data['user_id'])->first();

    activity()
        ->withProperties($transaction)->log('PENDING transaction created ' . $data['paymentname']['name'] . ' ' . $sessionTerm->session->sesname . ' ' . $sessionTerm->term->term_name . ' for ' . $user->fname . ' ' . $user->lname);

    return $transaction;
}

function createPaymentEmail($user)
{
    $payment_email =  str_replace(['\\', '/', '-'], '', $user->user_id) . "_" . tenant('id') . "@edutams.net";

    $user->payment_email = $payment_email;
    $user->save();

    return $payment_email;
}

/***************************8
 * function to check if student payment made for a payhead in a session term is completed
 */

function payHeadPaid($user_id, $paynameID, $sessionTermID)
{
    $paid =  BursaryPaymentTransaction::whereHas('payschedule', function (Builder $query) use ($paynameID) {
        $query->where('bursary_payment_name_id', $paynameID);
    })->where('status', 'APPROVED')->where('user_id', $user_id)->where('session_term_id', $sessionTermID)->sum('percent');

    return $paid;
}

/**************************
 * check total amount a student made for a payhead
 */
function payHeadPaidAmt($user_id, $paynameID, $sessionTermID)
{

    $paidAmt =  BursaryPaymentTransaction::whereHas('payschedule', function (Builder $query) use ($paynameID) {
        $query->where('bursary_payment_name_id', $paynameID);
    })->where('status', 'APPROVED')->where('user_id', $user_id)->where('session_term_id', $sessionTermID)->sum('amount_paid');

    return $paidAmt;
}

/*************************
 * function to update sms subscription for already created school
 */
function update_school_sms_subscription($sub_school_id)
{
    $DB_sender_id = SubSchool::where('id', $sub_school_id)->first()->sub_sch_title;
    if (strlen($DB_sender_id) > 11) {
        $new_sender_id = substr($DB_sender_id, 0, 11);
    } else {
        $new_sender_id = $DB_sender_id;
    }

    $sub_school = SmsSubscription::where(['sub_school_id' => $sub_school_id, 'tenant_id' => tenant('id')])->get();
    if (count($sub_school) > 0) {
        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
        ])
            ->post(env('X_WIRELESS_SMS_URL', 'https://45.77.146.255:6005/api/v2') . '/SenderId', [
                'SenderId' => $new_sender_id,
                'ApiKey' => env('X_WIRELESS_SMS_API_KEY', 'UtGeItOmL0SuPgN5zaa7x2nlROW44+1gkuGvum6jMyU='),
                'ClientId' => env('X_WIRELESS_SMS_API_CLIENT_ID', 'da16d008-505c-488c-b2dd-cadb5d00789e'),
                'Purpose' => 'To send SMS to School users',
            ]);
    } else {
        $new_sms_subscription = SmsSubscription::create([
            'sub_school_id' => $sub_school_id,
            'sms_units' => 100,
            'sender_id' => $new_sender_id,
            'tenant_id' => tenant('id')
        ]);
        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
        ])
            ->post(env('X_WIRELESS_SMS_URL', 'https://45.77.146.255:6005/api/v2') . '/SenderId', [
                'SenderId' => $new_sender_id,
                'ApiKey' => env('X_WIRELESS_SMS_API_KEY', 'UtGeItOmL0SuPgN5zaa7x2nlROW44+1gkuGvum6jMyU='),
                'ClientId' => env('X_WIRELESS_SMS_API_CLIENT_ID', 'da16d008-505c-488c-b2dd-cadb5d00789e'),
                'Purpose' => 'To send SMS to School users',
            ]);
    }
}


function calculateDiscount($discount, $amount)
{
    $discounted_price = ($discount / 100) * $amount;
    $new_amount = $amount - $discounted_price;
    return $new_amount;
}
/*
Function to get all classes based on the logged in user
*/
function getAllClasses($sub_school_id)
{
    $user = User::where('id', Auth::user()->id)->get();
    if ($user[0]->is_admin == 1 || $user[0]->is_admin == 2) {
        $classes = DB::table('class_descriptions as cd')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            // ->join('classes as c', 'c.id', '=', 'cd.class_id')
            ->join('divisions as d', 'c.division_id', '=', 'd.id')
            ->select('cd.id as class_description_id', 'c.class_name', 'cd.arm_name')
            ->where('d.sub_school_id', $sub_school_id)->get();
    } else if ($user[0]->is_admin == null) {
        $teacher_id = Auth::user()->id;
        $classes = DB::table('class_teachers')
            ->join('class_descriptions as cd', 'cd.id', '=', 'class_teachers.class_description_id')
            // ->join('classes', 'classes.id', '=', 'class_descriptions.class_id')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            ->join('divisions', 'c.division_id', '=', 'divisions.id')
            ->select('class_teachers.class_description_id', 'c.class_name', 'cd.arm_name')
            ->where(['class_teachers.user_id' => $teacher_id, 'divisions.sub_school_id' => $sub_school_id])->get();
    }
    return $classes;
}

//func to get student payment statistics
function getPayStats($user_id, $ses_term)
{
    $subschool_id = Cookie::get('current_sub_school');

    // $registration = StudentRegistration::where('user_id', $user_id)->whereHas('class_description.myClass.myProgramme.division', function(Builder $query) use ($subschool_id, $ses_term){
    //     $query->where(['sub_school_id'=> $subschool_id, 'session_term_id'=> $ses_term]);
    // })->first();

    $registration = StudentRegistration::join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
        ->join('classes as cls', 'cls.id', 'pc.class_id')
        ->join('programmes as prog', 'prog.id', 'pc.program_id')
        ->join('divisions as div', 'div.id', 'prog.division_id')
        ->select('student_registrations.*', 'cls.id as class_id')
        ->where([
            'div.sub_school_id' => $subschool_id,
            'user_id' => $user_id,
            'student_registrations.session_term_id' => $ses_term
        ])
        ->first();

    /***********
     * //////get the compulsory schedule
     */
    $Compschedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['class_id', $registration->class_id], ['session_term_id', $registration->session_term_id], ['bursary_payment_category_id', $registration->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query) {
        $query->where(['pay_option' => 'COMPULSORY', 'status' => 'active']);
    })->sum('amount');

    /***********
     * //////get the optional schedule
     */
    $Optionschedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['class_id', $registration->class_id], ['session_term_id', $registration->session_term_id], ['bursary_payment_category_id', $registration->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query) {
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

    $data = [
        'Compschedule' => $Compschedule,
        'Optionschedule' => $Optionschedule,
        'Comptransaction' => $Comptransaction,
        'Optransaction' => $Optransaction,
        'Compbalance' => $Compbalance,
        'Optbalance' => $Optbalance
    ];

    return $data;
}

function position_calculator($array)
{
    arsort($array);

    //re-sort position
    $position_count = 0;
    $pos = 0;
    $previous_score = 0;
    $new_position = [];

    foreach ($array as $key => $score) {
        $position_count++;
        if ($previous_score == $score) {
            $new_position[$key] = $pos == 0 ? 1 : $pos;
            $previous_score = $score;
        } else {
            $new_position[$key] = $position_count;
            $previous_score = $score;
            $pos = $position_count;
        }
    }
    return $new_position;
}

//  get grade based on score and term
function getGrade($score, $division_id, $ses_term_id, $type)
{
    $round_score = round($score, 2);
    $resultGrade = ResultGrade::where('session_term_id', $ses_term_id)
        ->where('division_id', $division_id)
        ->whereRaw("$round_score between min_score and max_score")->first();
    if (is_null($resultGrade)) {
        return '-';
    }
    if ($type == 'grade') {
        return $resultGrade->grade;
    }
    if ($type == 'remark') {
        return $resultGrade->remark;
    }
    if ($type == 'point') {
        return $resultGrade->point;
    }
}

function getNumberOfCa($ca, $sesion_term, $div_id)
{
    if (!is_null($sesion_term)) {
        $ses_term_id = $sesion_term;
    }

    if (gettype($ca) == 'array') {
        $myCaRec = $ca ?? [];
    } else {
        $myCaRec = json_decode($ca, true) ?? [];
    }
    $newArr = [];
    $ResConf = ResultMarksConfiguration::where(['session_term_id' => $ses_term_id, 'division_id' => $div_id])->first();
    $noOfCa = array_keys(json_decode($ResConf->ca_content, true));


    $count = 0;
    foreach ($myCaRec as $entities) {
        $calculated = 0;
        foreach ($entities['entities'] as $key => $value) {
            if (isset($value['score']) && is_numeric($value['score'])) {
                $calculated += $value['score'];
            }
        }
        $newArr[] = round($calculated);
    }
    $anotherArr = [];
    foreach ($noOfCa as $key => $val) {
        if (!empty($newArr[$key])) {
            $anotherArr[$val] = ($newArr) ? $newArr[$key] : '-';
        } else {
            $anotherArr[$val] = 0;
        }
    }
    return $anotherArr;
}

function getGroupNumberOfCa($report, $sesion_term, $group_no, $div_id, $type)
{

    $subschid = Cookie::get('current_sub_school');

    if (!is_null($sesion_term)) {
        $ses_term_id = $sesion_term;
    }

    $newArr = [];
    $ResConf = ResultMarksConfiguration::where(['session_term_id' => $ses_term_id, 'division_id' => $div_id])->first();
    $noOfCa = array_keys(json_decode($ResConf->ca_content, true));

    foreach ($report as $key => $val) {
        $myCaRec = ($val->ca) ? json_decode($val->ca, true) : [];
        if (gettype($myCaRec) == 'string') {
            $myCaRec = json_decode($myCaRec, true);
        }
        $count = 0;
        foreach ($myCaRec as $keyz => $entities) {
            $calculated = 0;

            foreach ($entities['entities'] as $key => $value) {
                if (isset($value['score']) && is_numeric($value['score'])) {
                    $calculated += $value['score'];
                }
            }

            if (array_key_exists($keyz, $newArr)) {
                $old_score = $newArr[$keyz];
                $newArr[$keyz] = $old_score + ($calculated / $group_no);
            } else {
                $newArr[$keyz] = $calculated / $group_no;
            }
        }
    }

    $anotherArr = [];
    foreach ($noOfCa as $key => $val) {
        $anotherArr[$val] = ($newArr) ? round($newArr[$val]) : '-';
    }
    if ($type == 'breakdown') {
        return $anotherArr;
    }
    if ($type == 'ca_total') {
        return array_sum($newArr);
    }
}


function generate_number($student)
{
    $subschid = Cookie::get('current_sub_school');
    $subschool = SubSchool::where('id', $subschid)->first();
    $school = School::join('sub_schools as subch', 'schools.id', 'subch.school_id')
        ->where('subch.id', $subschid)->first();
    $tenant = Tenant::where('id', $school->sch_title)->first();
    $reg = StudentRegistration::where('user_id', $student->user_id)
        ->join('session_terms as st', 'st.id', 'student_registrations.session_term_id')
        ->join('sessions as ss', 'ss.id', 'st.session_id')
        ->select('ss.sesname', 'ss.id')
        ->orderBy('student_registrations.session_term_id')->first();

    $year = $reg->sesname;
    $entry_session_id = $reg->id;
    $school_code = $subschool->school_state_code ? $subschool->school_state_code : $tenant->school_code;

    if (strlen($school_code) > 0) {
        $last_code = StudentNumberManager::where('entry_session_id', $entry_session_id)->first();
        if (!$last_code) {
            $last_code =  StudentNumberManager::create([
                'entry_session_id' => $entry_session_id,
                'last_generated_code' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }

        $new_code = intVal($last_code->last_generated_code) + 1;
        $new_code = sprintf('%04d', $new_code);
        $year = explode('/', $year)[0];


        if ($student->learner_id == null) {
            $student->learner_id = $year . $school_code . $new_code;
            $student->save();

            $last_code->last_generated_code = $new_code;
            $last_code->save();
        }
    }
}

function getSentences($gender, $text)
{
    $pronouns = [
        'he' => 'she',
        'him' => 'her',
        'his' => 'her',
        'himself' => 'herself',
        'she' => 'he',
        'her' => 'his',
        'herself' => 'himself',
    ];

    $hasPronoun = false;
    foreach ($pronouns as $pronoun => $replacement) {
        if (stripos($text, $pronoun) !== false) {
            $hasPronoun = true;
            break;
        }
    }

    if (!$hasPronoun) {
        return $text;
    }

    if ($gender === 'male') {
        foreach ($pronouns as $masculine => $feminine) {
            $text = preg_replace('/\b' . preg_quote($masculine, '/') . '\b/i', $feminine, $text);
        }
    } else if ($gender === 'female') {
        foreach ($pronouns as $masculine => $feminine) {
            $text = preg_replace('/\b' . preg_quote($feminine, '/') . '\b/i', $masculine, $text);
        }
    }

    return $text;
}

function getClassIds($subschool_id)
{
    $divisions = Division::where('sub_school_id', $subschool_id)
        ->whereIn('div_code', ['PRY', 'SSS'])->get();
    $classIds = [];
    foreach ($divisions as $key => $division) {
        $classId = Classes::join('divisions as div', 'div.id', 'classes.division_id')
            ->select('classes.id')
            ->where(['div.div_code' => $division->div_code, 'div.sub_school_id' => $subschool_id])
            ->orderBy('classes.order', 'DESC')
            ->first()->id;
        $classIds[] = $classId;
    }
    return $classIds;
}


function studentAnalyticsReport($session_term, $sub_sch_id = null)
{

    $subschid = $sub_sch_id ? $sub_sch_id : Cookie::get('current_sub_school');
    $studentDivisionCode = ['CRE' => 0, 'KG' => 0, 'NUR' => 0, 'PRY' => 0, 'JSS' => 0, 'SSS' => 0, 'all' => 0];
    $currentYear = date('Y');

    $active_sess_term = $session_term;
    $subschool_details = SubSchool::where('id', $subschid)->first();
    $tenant_id = Tenant('id');

    $saved_months = Month::all();

    //get students count
    $stdReg = StudentRegistration::join('programmes as p', 'p.id', 'student_registrations.programme_id')
        ->join('divisions as d', 'd.id', 'p.division_id')
        ->where('session_term_id', $session_term->id)->get()->toArray();

    $studentDivisionCode['all'] += count($stdReg);

    foreach ($stdReg as $key => $std) {

        if (in_array($std['div_code'], array_keys($studentDivisionCode))) {

            $studentDivisionCode[$std['div_code']] += 1;
        }
    }

    $total_reg_students = DB::table('student_registrations as sr')
        ->join('session_terms as st', 'st.id', 'sr.session_term_id')
        ->where(['st.sub_school_id' => $subschid, 'sr.session_term_id' => $active_sess_term->id])
        ->count();

    $total_male_registered_students = DB::table('student_registrations as sr')
        ->join('session_terms as st', 'st.id', 'sr.session_term_id')
        ->join('users as u', 'sr.user_id', '=', 'u.id')
        ->where(['st.sub_school_id' => $subschid, 'sr.session_term_id' => $active_sess_term->id, 'u.sex' => 'male'])
        ->count();

    $total_female_registered_students = DB::table('student_registrations as sr')
        ->join('session_terms as st', 'st.id', 'sr.session_term_id')
        ->join('users as u', 'sr.user_id', '=', 'u.id')
        ->where(['st.sub_school_id' => $subschid, 'sr.session_term_id' => $active_sess_term->id, 'u.sex' => 'female'])
        ->count();



    $first_std_reg = StudentRegistration::orderBy('id', 'ASC')->first();
    if ($first_std_reg) {
        $first_session = SessionTerm::where('id', $first_std_reg->session_term_id)->first()->session_id;
    } else {
        $first_session = tenant('session_id');
    }
    // dd($active_sess_term);
    // $student = $event->student;

    DB::beginTransaction();

    $school_analytic = SchoolAnalyticReport::firstOrNew([
        'tenant_id' => $tenant_id,
        'sub_school_name' => $subschool_details->sub_sch_name,
        'sub_sch_type' => $subschool_details->sub_sch_type,
        'session_id' => $active_sess_term->session_id,
        'term_id' => $active_sess_term->term_id
    ]);
    $school_analytic->created_session = $first_session;
    $school_analytic->student_total = $total_reg_students;
    $school_analytic->male_students_total = $total_male_registered_students;
    $school_analytic->female_students_total = $total_female_registered_students;

    $school_analytic->save();

    $school_class_analytic = SchoolClassAnalysis::firstOrNew([
        'tenant_id' => $tenant_id,
        'user_type' => 'student',
        'session_id' => $active_sess_term->session_id,
        'sub_school_name' => $subschool_details->sub_sch_name,
        'term_id' => $active_sess_term->term_id
    ]);
    $school_class_analytic->pre_pry = $studentDivisionCode['CRE'] + $studentDivisionCode['KG'] + $studentDivisionCode['NUR'];
    $school_class_analytic->pry = $studentDivisionCode['PRY'];
    $school_class_analytic->jss = $studentDivisionCode['JSS'];
    $school_class_analytic->sss = $studentDivisionCode['SSS'];
    $school_class_analytic->total_students = $studentDivisionCode['all'];

    $school_class_analytic->save();

    foreach ($saved_months as $month) {
        $monthly_student_reg = Student::join('student_registrations', 'student_registrations.user_id', 'students.user_id')
            // ->join('programmes as p', 'p.id', 'student_registrations.programme_id')
            // ->join('divisions as d', 'd.id', 'p.division_id')
            // ->where('d.sub_school_id', $subschid)
            ->whereYear('students.created_at', $currentYear)
            ->whereMonth('students.created_at', $month->id)
            ->groupBy('students.user_id')
            ->get()->toArray();

        $monthly_analytic = AnalyticsByMonth::firstOrNew([
            'tenant_id' => $tenant_id,
            'user_type' => 'student',
            'year' => $currentYear,
            'month_id' => $month->id
        ]);
        $monthly_analytic->total_count = count($monthly_student_reg);

        $monthly_analytic->save();
    }

    DB::commit();
}

function teacherAnalyticsReport($session_term, $sub_sch_id = null)
{
    $subschid = $sub_sch_id ? $sub_sch_id : Cookie::get('current_sub_school');
    $active_sess_term = $session_term;
    $subschool_details = SubSchool::where('id', $subschid)->first();
    $currentYear = date('Y');
    $tenant_id = Tenant('id');
    $saved_months = Month::all();

    $teacherDivisionCode = ['CRE' => 0, 'KG' => 0, 'NUR' => 0, 'PRY' => 0, 'JSS' => 0, 'SSS' => 0, 'all' => 0];
    $adminDivisionCode = ['CRE' => 0, 'KG' => 0, 'NUR' => 0, 'PRY' => 0, 'JSS' => 0, 'SSS' => 0, 'all' => 0];

    $administrators = Staff::join('divisions as d', 'd.id', 'staff.type_id')->where(['staff_type' => 'non-teaching', 'd.sub_school_id' => $subschid])->get();

    $teacherReg = Staff::join('divisions as d', 'd.id', 'staff.type_id')->where('d.sub_school_id', $subschid)->get();


    $teacherDivisionCode['all'] += count($teacherReg);

    $adminDivisionCode['all'] += count($administrators);

    foreach ($teacherReg->toArray() as $key => $tch) {

        if (in_array($tch['div_code'], array_keys($teacherDivisionCode))) {

            $teacherDivisionCode[$tch['div_code']] += 1;
        }
    }

    foreach ($administrators->toArray() as $key => $admin) {

        if (in_array($admin['div_code'], array_keys($adminDivisionCode))) {

            $adminDivisionCode[$admin['div_code']] += 1;
        }
    }

    $maleTeachersTotal = Staff::join('divisions as d', 'd.id', 'staff.type_id')
        ->join('users', 'users.id', 'staff.user_id')
        ->where([
            ['d.sub_school_id', '=', $subschid],
            ['users.sex', '=', 'male']
        ])
        ->get();

    $femaleTeachersTotal = Staff::join('divisions as d', 'd.id', 'staff.type_id')
        ->join('users', 'users.id', 'staff.user_id')
        ->where([
            ['d.sub_school_id', '=', $subschid],
            ['users.sex', '=', 'female']
        ])
        ->get();


    $teacher_total = $teacherReg->count();
    $admin_total = $administrators->count();
    $male_teachers_total = $maleTeachersTotal->count();
    $female_teachers_total = $femaleTeachersTotal->count();


    $first_std_reg = StudentRegistration::orderBy('id', 'ASC')->first();
    if ($first_std_reg) {
        $first_session = SessionTerm::where('id', $first_std_reg->session_term_id)->first()->session_id;
    } else {
        $first_session = tenant('session_id');
    }

    DB::beginTransaction();
    $school_analytic = SchoolAnalyticReport::firstOrNew([
        'tenant_id' => $tenant_id,
        'sub_school_name' => $subschool_details->sub_sch_name,
        'sub_sch_type' => $subschool_details->sub_sch_type,
        'session_id' => $active_sess_term->session_id,
        'term_id' => $active_sess_term->term_id
    ]);
    $school_analytic->created_session = $first_session;
    $school_analytic->teacher_total = $teacher_total;
    $school_analytic->admin_total = $admin_total;
    $school_analytic->male_teachers_total = $male_teachers_total;
    $school_analytic->female_teachers_total = $female_teachers_total;

    $school_analytic->save();

    $school_class_analytic = SchoolClassAnalysis::firstOrNew([
        'tenant_id' => $tenant_id,
        'user_type' => 'teacher',
        'session_id' => $active_sess_term->session_id,
        'sub_school_name' => $subschool_details->sub_sch_name,
        'term_id' => $active_sess_term->term_id
    ]);
    $school_class_analytic->pre_pry = $teacherDivisionCode['CRE'] + $teacherDivisionCode['KG'] + $teacherDivisionCode['NUR'];
    $school_class_analytic->pry = $teacherDivisionCode['PRY'];
    $school_class_analytic->jss = $teacherDivisionCode['JSS'];
    $school_class_analytic->sss = $teacherDivisionCode['SSS'];
    $school_class_analytic->total_students = $teacherDivisionCode['all'];

    $school_class_analytic->save();

    $school_class_analytic = SchoolClassAnalysis::firstOrNew([
        'tenant_id' => $tenant_id,
        'user_type' => 'admin',
        'session_id' => $active_sess_term->session_id,
        'sub_school_name' => $subschool_details->sub_sch_name,
        'term_id' => $active_sess_term->term_id
    ]);
    $school_class_analytic->pre_pry = $adminDivisionCode['CRE'] + $adminDivisionCode['KG'] + $adminDivisionCode['NUR'];
    $school_class_analytic->pry = $adminDivisionCode['PRY'];
    $school_class_analytic->jss = $adminDivisionCode['JSS'];
    $school_class_analytic->sss = $adminDivisionCode['SSS'];
    $school_class_analytic->total_students = $adminDivisionCode['all'];

    $school_class_analytic->save();

    foreach ($saved_months as $month) {
        $monthly_staff_count = Staff::whereYear('created_at', $currentYear)
            ->whereMonth('created_at', $month->id)
            ->get()->toArray();

        $monthly_analytic = AnalyticsByMonth::firstOrNew([
            'tenant_id' => $tenant_id,
            'user_type' => 'staff',
            'year' => $currentYear,
            'month_id' => $month->id
        ]);
        $monthly_analytic->total_count = count($monthly_staff_count);

        $monthly_analytic->save();
    }

    DB::commit();
}

function parentAnalyticsreport($session_term, $sub_sch_id = null)
{
    $subschid = $sub_sch_id ? $sub_sch_id : Cookie::get('current_sub_school');
    $active_sess_term = $session_term;
    $subschool_details = SubSchool::where('id', $subschid)->first();
    $currentYear = date('Y');
    $tenant_id = Tenant('id');

    $parentDivisionCode = ['CRE' => 0, 'KG' => 0, 'NUR' => 0, 'PRY' => 0, 'JSS' => 0, 'SSS' => 0, 'all' => 0];


    $parent_student = Guardian::join('guardian_wards as gw',  'gw.guardian_user_id', 'guardians.user_id')
        ->join('student_registrations as st',  'st.user_id', 'gw.ward_user_id')
        ->join('programmes as p', 'p.id', 'st.programme_id')
        ->join('divisions as d', 'd.id', 'p.division_id')
        ->where(['session_term_id' => $active_sess_term->id, 'd.sub_school_id' => $subschid])->get();

    // $parent_prospective = Guardian::join('guardian_wards as gw',  'gw.guardian_user_id', 'guardians.user_id')
    //     ->join('adm_prospectives as ap',  'ap.user_id', 'gw.ward_user_id')
    //     ->join('adm_admission_batches as ab',  'ab.id', 'ap.admission_batch_id')
    //     ->join('adm_admissions as adm',  'adm.id', 'ab.admission_id')
    //     ->join('programmes as p', 'p.id', 'ap.intending_programme_id')
    //     ->join('divisions as d', 'd.id', 'p.division_id')
    //     ->where(['adm.session_id' => $active_sess_term->session_id, 'd.sub_school_id' => $subschid])->get();

    //     if (!is_null($parent_prospective->toArray())) {
    //         $parent_student = $parent_student->toArray();
    //         foreach ($parent_prospective as $pro) {
    //             array_push($parent_student, $pro);
    //         }
    //     }

    $parentDivisionCode['all'] += count($parent_student);

    foreach ($parent_student as $key => $par) {

        if (in_array($par['div_code'], array_keys($parentDivisionCode))) {

            $parentDivisionCode[$par['div_code']] += 1;
        }
    }

    $totalCount = count($parent_student); //+ count($parent_prospective);

    $first_std_reg = StudentRegistration::orderBy('id', 'ASC')->first();
    if ($first_std_reg) {
        $first_session = SessionTerm::where('id', $first_std_reg->session_term_id)->first()->session_id;
    } else {
        $first_session = tenant('session_id');
    }

    DB::beginTransaction();
    $school_analytic = SchoolAnalyticReport::firstOrNew([
        'tenant_id' => $tenant_id,
        'sub_school_name' => $subschool_details->sub_sch_name,
        'sub_sch_type' => $subschool_details->sub_sch_type,
        'session_id' => $active_sess_term->session_id,
        'term_id' => $active_sess_term->term_id
    ]);
    $school_analytic->created_session = $first_session;
    $school_analytic->parent_total = $totalCount;

    $school_analytic->save();

    $school_class_analytic = SchoolClassAnalysis::firstOrNew([
        'tenant_id' => $tenant_id,
        'user_type' => 'parent',
        'session_id' => $active_sess_term->session_id,
        'sub_school_name' => $subschool_details->sub_sch_name,
        'term_id' => $active_sess_term->term_id
    ]);
    $school_class_analytic->pre_pry = $parentDivisionCode['CRE'] + $parentDivisionCode['KG'] + $parentDivisionCode['NUR'];
    $school_class_analytic->pry = $parentDivisionCode['PRY'];
    $school_class_analytic->jss = $parentDivisionCode['JSS'];
    $school_class_analytic->sss = $parentDivisionCode['SSS'];
    $school_class_analytic->total_students = $parentDivisionCode['all'];

    $school_class_analytic->save();
    DB::commit();
}

// Define the function for the 'base64_image' attribute
function getBase64ImageAttribute($imageUrl)
{
    // Fetch the image content
    $imageContent = file_get_contents($imageUrl);

    // Encode the image content to base64
    $base64Image = base64_encode($imageContent);

    // Return the base64 representation of the image
    return "data:image/jpeg;base64," . $base64Image;
}

function calculateScheduleOrTransaction($payOption, $sumColumn, $isTransaction, $filters, $subschool_id)
{

    $ses_term = $filters['sessionTermID'] ?? null;
    // dd($ses_term);
    $classDescID = $filters['classDescId'] ?? null;
    $prog_id = $filters['progId'] ?? null;

    $query = BursaryInvoice::join('bursary_schedules', 'bursary_invoices.bursary_schedule_id', '=', 'bursary_schedules.id')
        ->join('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', '=', 'bursary_payment_names.id')
        ->join('classes', 'bursary_schedules.class_id', '=', 'classes.id')
        ->join('program_class', 'program_class.class_id', '=', 'classes.id')
        ->join('programmes', 'programmes.id', '=', 'program_class.program_id')
        ->join('student_registrations', 'student_registrations.user_id', '=', 'bursary_invoices.user_id')
        ->where('bursary_payment_names.pay_option', $payOption)
        ->where('bursary_schedules.sub_school_id', $subschool_id);

    if ($isTransaction) {
        $query->where('bursary_invoices.status', 'complete');
    }

    if (!empty($ses_term)) {
        $query->where('bursary_invoices.session_term_id', $ses_term)
            ->where('student_registrations.session_term_id', $ses_term);
    }

    if (!empty($classDescID)) {
        // $query->whereIn('bursary_schedules.class_id', function ($subQuery) use ($classDescID) {
        //     $subQuery->select('program_class.class_id')
        //         ->from('class_descriptions')
        //         ->join('program_class', 'class_descriptions.program_class_id', '=', 'program_class.id')
        //         ->where('class_descriptions.id', $classDescID);
        // });

        $query->where('student_registrations.class_description_id', $classDescID);
    }

    if (!empty($prog_id)) {
        $query->where('programmes.id', $prog_id);
    }

    return $query->sum("bursary_invoices.$sumColumn");
}
