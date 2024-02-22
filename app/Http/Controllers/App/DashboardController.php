<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\LoggedInUser;
use App\Tenant\Admission\Admission;
use App\Tenant\Admission\Prospective;
use App\Tenant\Bursary\BursaryPaymentCategory;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\Tenant\Bursary\BursarySchedule;
use App\Tenant\ClassTeacher;
use App\Tenant\LiveClass;
use App\Tenant\StudentRegistration;
use App\Tenant\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use App\Tenant\Quiz\Quiz;
use App\Tenant\Homework\Homework;
use App\Tenant\LessonNote;
use App\Tenant\StaffSubject;
use App\Tenant\SubSchool;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->subschool_id = Cookie::get('current_sub_school');
    }
    /***
     * FUnction to get admin data
     */
    public function adminData(){
        $subschool_id = Cookie::get('current_sub_school'); 
        $ses_term = getActiveTerm($subschool_id);
        $sessionTermDetails = getSessionTermDetails($subschool_id, $ses_term->id);

        //bursary analytics
        $paycats = BursaryPaymentCategory::all();

        $sum = 0;
        $first_term_expected = 0;
        $second_term_expected = 0;
        $third_term_expected = 0;
        foreach ($paycats as $key => $pc) {
        
            $registrations = StudentRegistration::where(['session_term_id'=> $ses_term->id,'bursary_payment_category_id'=> $pc->id])
                                ->whereHas('class_description.myClass.myProgramme.division', function(Builder $query) use ($subschool_id){
                                    $query->where('sub_school_id', $subschool_id);
                                })->with('class_description.myClass')->get();
            foreach ($registrations as $key => $reg) {
                //first term expected income
                $first_term = BursarySchedule::whereHas('paymentname', function (Builder $query) use($reg){
                    $query->where(['status'=> 'active', 'pay_option'=>'COMPULSORY', 'class_id'=> $reg->class_description->myClass->class_id,
                                     ['account_number','!=', null]]);
                   })
                   ->join('session_terms as st', 'st.id','bursary_schedules.session_term_id')
                   ->where(['st.term_id'=> 1, 'st.session_id'=>$ses_term->session_id, 'bursary_schedules.sub_school_id'=> $subschool_id, 'bursary_payment_category_id'=> $pc->id])
                   ->sum('amount');

                $first_term_expected = $first_term + $first_term_expected;

                //second term expected
                $second_term = BursarySchedule::whereHas('paymentname', function (Builder $query) use($reg){
                    $query->where(['status'=> 'active', 'pay_option'=>'COMPULSORY', 'class_id'=> $reg->class_description->myClass->class_id,
                                     ['account_number','!=', null]]);
                   })
                   ->join('session_terms as st', 'st.id','bursary_schedules.session_term_id')
                   ->where(['st.term_id'=> 2, 'st.session_id'=>$ses_term->session_id, 'bursary_schedules.sub_school_id'=> $subschool_id, 'bursary_payment_category_id'=> $pc->id])
                   ->sum('amount');

                $second_term_expected = $second_term + $second_term_expected;

                //third term expected
                $third_term = BursarySchedule::whereHas('paymentname', function (Builder $query) use($reg){
                    $query->where(['status'=> 'active', 'pay_option'=>'COMPULSORY', 'class_id'=> $reg->class_description->myClass->class_id,
                                     ['account_number','!=', null]]);
                   })
                   ->join('session_terms as st', 'st.id','bursary_schedules.session_term_id')
                   ->where(['st.term_id'=> 3, 'st.session_id'=>$ses_term->session_id, 'bursary_schedules.sub_school_id'=> $subschool_id, 'bursary_payment_category_id'=> $pc->id])
                   ->sum('amount');

                $third_term_expected = $third_term + $third_term_expected;
            }
        }
        
        // $paidAmount = BursaryPaymentTransaction::where('status', 'APPROVED')->whereHas('payschedule', function (Builder $query) use ($subschool_id) {
        //     $query->where('sub_school_id', $subschool_id);
        // })
        // ->where('session_term_id', $ses_term->id)->sum('amount_paid');         
        
        //first term paid amount
        $first_paid_amount = BursaryPaymentTransaction::where('bursary_payment_transactions.status', 'APPROVED')->whereHas('payschedule', function (Builder $query) use ($subschool_id) {
                                    $query->where('sub_school_id', $subschool_id);
                                })
                                ->join('session_terms as st', 'st.id','bursary_payment_transactions.session_term_id')
                                ->where(['st.term_id'=> 1,'st.session_id'=>$ses_term->session_id])
                                ->sum('amount_paid');

        //second term paid amount
        $second_paid_amount = BursaryPaymentTransaction::where('bursary_payment_transactions.status', 'APPROVED')->whereHas('payschedule', function (Builder $query) use ($subschool_id) {
            $query->where('sub_school_id', $subschool_id);
        })
        ->join('session_terms as st', 'st.id','bursary_payment_transactions.session_term_id')
        ->where(['st.term_id'=> 2,'st.session_id'=>$ses_term->session_id])
        ->sum('amount_paid');

        //third term paid amount
        $third_paid_amount = BursaryPaymentTransaction::where('bursary_payment_transactions.status', 'APPROVED')->whereHas('payschedule', function (Builder $query) use ($subschool_id) {
            $query->where('sub_school_id', $subschool_id);
        })
        ->join('session_terms as st', 'st.id','bursary_payment_transactions.session_term_id')
        ->where(['st.term_id'=> 3,'st.session_id'=>$ses_term->session_id])
        ->sum('amount_paid');

        //first term owe amount
        $first_owe_amount = $first_term_expected - $first_paid_amount;
        $first_owe_amount = $first_owe_amount < 0 ? 0 : $first_owe_amount;

        //second term owe amount
        $second_owe_amount = $second_term_expected - $second_paid_amount;
        $second_owe_amount = $second_owe_amount < 0 ? 0 : $second_owe_amount;

        //third term owe amount
        $third_owe_amount = $third_term_expected - $third_paid_amount;
        $third_owe_amount = $third_owe_amount < 0 ? 0 : $third_owe_amount;
        
        // $oweAmount = $sum - $paidAmount;
        // $oweAmount = $oweAmount < 0 ? 0 : $oweAmount;
        
        $paidPercent = 0; //round($paidAmount/$sum * 100); 
        $owePercent = 0; //round($oweAmount/$sum * 100);

        //admission analytics
        $totalApplication = Prospective::where(['admitted_session_term_id'=> $ses_term->id, 'sub_school_id'=> $subschool_id])->count();
        $pendingApplication = Prospective::where(['admitted_session_term_id'=> $ses_term->id, 'sub_school_id'=> $subschool_id, 'admission_status'=>'pending'])->count();
        $approvedApplication = Prospective::where(['admitted_session_term_id'=> $ses_term->id, 'sub_school_id'=> $subschool_id, 'admission_status'=>'admitted'])->count();
                    
        $totalQuiz = Quiz::where('session_term_id', $ses_term->id)->count();
        $totalHomework = Homework::where('session_term_id', $ses_term->id)->count();
        $totalLessonnote = LessonNote::count();

        $this->logUser(Auth::user()->id);
        // dd($totalApplication);
        return response()->json(['session' => $sessionTermDetails, 'pendingApplication' => $pendingApplication,
                                 'totalApplication' => $totalApplication, 'approvedApplication' => $approvedApplication, 'totalHomework' => $totalHomework
                                 , 'totalQuiz' => $totalQuiz, 'totalLessonnote' => $totalLessonnote,
                                    'first_paid_amount'=>number_format($first_paid_amount,2), 'second_paid_amount'=>number_format($second_paid_amount,2),
                                     'third_paid_amount'=>number_format($third_paid_amount,2),
                                    'first_term_expected'=>number_format($first_term_expected,2), 'second_term_expected'=>number_format($second_term_expected,2),
                                     'third_term_expected'=>number_format($third_term_expected,2),
                                    'first_owe_amount'=>number_format($first_owe_amount,2), 'second_owe_amount'=>number_format($second_owe_amount,2),
                                     'third_owe_amount'=>number_format($third_owe_amount,2)
                            ]);
    }


    public function subSchool(){
        $subSchool_id = Cookie::get('current_sub_school');
        $sub_school =  SubSchool::where('id', $subSchool_id)->first();

        return $sub_school;

    }

    /**
     * Function to get student data
     */
    public function studentData(){

        $subschool_id = Cookie::get('current_sub_school'); 
        $ses_term = getActiveTerm($subschool_id);
        $sessionTermDetails = getSessionTermDetails($subschool_id, $ses_term->id);

        $registration = StudentRegistration::where('session_term_id', $ses_term->id)->where('user_id', Auth::user()->id)->with('class_description.myClass.myClass')->first();
        $guardian = DB::table('guardian_wards')->where('ward_user_id', Auth::user()->id)->join('users', 'users.id', '=', 'guardian_wards.guardian_user_id')->first();

        $sumsch = BursarySchedule::where('sub_school_id', $subschool_id)
                        ->where('session_term_id', $ses_term->id)
                        ->where('bursary_payment_category_id', $registration->bursary_payment_category_id)
                        ->where('class_id', $registration->class_description->myClass->class_id)
                        ->where('status', 'active')
                        ->whereHas('paymentname', function (Builder $query) {
                            $query->where(['pay_option'=> 'COMPULSORY', 'status'=> 'active']);
                        })->sum('amount');

        $paidAmt =  BursaryPaymentTransaction::whereHas('payschedule.paymentname', function (Builder $query) {
            $query->where('pay_option', 'COMPULSORY');
        })->where('status', 'APPROVED')->where('user_id', Auth::user()->id)->where('session_term_id', $ses_term->id)->sum('amount_paid');
        $due = $sumsch - $paidAmt;

        $liveclass = LiveClass::whereDate('date', Carbon::today())->where('session_term_id', $ses_term->id)->where('class_description_id', $registration->class_description_id)->where('sub_school_id', $subschool_id)->count();
        $this->logUser(Auth::user()->id);
        return response()->json(['parent' => $guardian, 'registration' => $registration, 'session' => $sessionTermDetails, 'due' => number_format($due,2), 'liveclass' => $liveclass]);

    }

    /**
     * Function to get parent data
     */
    public function parentData(){

        $subschool_id = Cookie::get('current_sub_school'); 
        $ses_term = getActiveTerm($subschool_id);
        $sessionTermDetails = getSessionTermDetails($subschool_id, $ses_term->id);

        $guardian = DB::table('guardian_wards')->where('guardian_user_id', Auth::user()->id)->get(); 

        $wards = User::join('guardian_wards', function ($join) {
            $join->on('guardian_wards.ward_user_id', '=', 'users.id');
            $join->where('guardian_wards.guardian_user_id', Auth::user()->id);
        })->join('student_registrations', function ($join) use ($ses_term){
            $join->on('users.id', '=', 'student_registrations.user_id');
            $join->where('student_registrations.session_term_id', $ses_term->id);
        })
        ->join('class_descriptions as cd', 'cd.id', '=', 'student_registrations.class_description_id')
        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
        ->join('classes as c', 'c.id', '=', 'pc.class_id')
        // ->join('classes as c', 'c.id', '=', 'cd.class_id')
        ->select('users.id','users.user_id as matric_id','users.fname','users.lname','users.mname','users.image',
                  'student_registrations.*','cd.*','c.*','guardian_wards.*')
        ->get();
        // return($wards);
        $dueSum = 0;
        
        foreach ($wards as $key => $g) {
            $registration = StudentRegistration::where('session_term_id', $ses_term->id)->where('user_id', $g->ward_user_id)->with('class_description.myClass.myClass')->first();        

            $sumsch = BursarySchedule::where('sub_school_id', $subschool_id)
            ->where('session_term_id', $ses_term->id)
            ->where('bursary_payment_category_id', $registration->bursary_payment_category_id)
            ->where('class_id', $registration->class_description->myClass->class_id)
            ->where('status', 'active')
            ->whereHas('paymentname', function (Builder $query) {
                $query->where('pay_option', 'COMPULSORY');
                $query->where('status', 'active');
            })->sum('amount');

            $paidAmt =  BursaryPaymentTransaction::whereHas('payschedule.paymentname', function (Builder $query) {
                $query->where('pay_option', 'COMPULSORY');
            })->where('status', 'APPROVED')->where('user_id', $g->ward_user_id)->where('session_term_id', $ses_term->id)->sum('amount_paid');
            $due = $sumsch - $paidAmt;
            $due = $due < 0 ? 0 : $due;
            $dues = number_format($due,2);
            $g->due = $dues;
            $dueSum = $due + $dueSum;
        }    
        $applicants = [];

        if(Auth::user()) {
            $auth = Auth::user();
            $applicants = $this->guardian_applicant_details_by_subschool($auth->id, $subschool_id);
        }    
        $this->logUser(Auth::user()->id);
        return response()->json(['wardCount' => count($applicants), 'wards' => $wards, 'session' => $sessionTermDetails, 
                                'due' => number_format($dueSum,2), 'applicants' => $applicants]);

    }

    public function logUser($user_id){
        $logged = LoggedInUser::where('user_id',$user_id)
        ->where(DB::raw('substr(created_at, 1, 10)'), '=' , Carbon::now()->format('Y-m-d'))->count();
           
            if($logged > 0){

                $logged = LoggedInUser::where('user_id',$user_id)
                    ->where(DB::raw('substr(created_at, 1, 10)'), '=' , Carbon::now()->format('Y-m-d'))->first();
                    
                $time_arr = json_decode($logged->logged_time, true);
                $time_arr[] =  Carbon::now();
                
                $logged->update([
                    'logged_time' => json_encode($time_arr)
                ]);

            }else{
            LoggedInUser::create([
                'user_id'=>$user_id,
                'logged_time'=>json_encode([Carbon::now()])
                ]);
            }
    }

    /**
     * Function to get applicants under a specific guardian
    */
    public function guardian_applicant_details_by_subschool($authUserId, $subschool_id) {
        
        $applicants = Prospective::leftJoin('users as u' , 'adm_prospectives.user_id' , '=' , 'u.id')
                                ->join('guardian_wards as gw' , 'adm_prospectives.user_id' , '=' , 'gw.ward_user_id')
                                ->join('adm_admission_batches as bh' , 'adm_prospectives.admission_batch_id' , '=' , 'bh.id')
                                ->join('adm_admissions as adm' , 'bh.admission_id' , '=' , 'adm.id')
                                ->leftJoin('adm_pay_schedules as adm_schedule', function($join){
                                    $join->on('adm_schedule.admission_batch_id', '=', 'bh.id');
                                    $join->where('adm_schedule.pay_stage', '=', '1');
                                })
                                ->leftJoin('bursary_schedules as bs' , 'adm_schedule.payment_schedule_id' , '=', 'bs.id')
                                ->leftJoin('bursary_payment_names as pn' , 'bs.bursary_payment_name_id' , '=' , 'pn.id')
                                ->leftJoin('bursary_payment_transactions as bpt', function($join){
                                    $join->on('bpt.bursary_schedule_id', 'bs.id');
                                    $join->where('bpt.status', 'APPROVED');
                                    $join->where('bpt.user_id', 'u.id');
                                    $join->where('bs.bursary_payment_name_id', 1);
                                })
                                ->select('adm_prospectives.*','u.*','gw.guardian_user_id' , 'adm_prospectives.user_id as pr_userid' ,
                                'u.id as uuid' ,'bh.status as batch_status','adm_schedule.pay_stage','bpt.status as pay_status',
                                'bs.amount' ,'pn.name', 'pn.rev_code', 'bs.session_term_id','bs.id as bursary_schedule_id')
                                ->where(['adm.sub_school_id' => $subschool_id,
                                        'bh.status' => 'open' , 
                                        'gw.guardian_user_id' =>  $authUserId])
                                ->whereNotIn('adm_prospectives.user_id', DB::table('students as sr')
                                ->pluck('sr.user_id')->toArray())
                                ->get();
       return $applicants; 
    }

    //re-route admin based on search type
    public function adminSearchStudent(Request $request)
    {
        // dd($request->all());
        if ($request->search_type === 'Payment') {
            
        } elseif ($request->search_type === 'Result') {

        } elseif ($request->search_type === 'Profile') {
            # code...
        }
    }

    //staff dashboard
    public function staffData(Type $var = null)
    {
        $subschool_id = Cookie::get('current_sub_school'); 
        $ses_term = getActiveTerm($subschool_id);
        $sessionTermDetails = getSessionTermDetails($subschool_id, $ses_term->id);
        $user = Auth::user();
        $last_three_ses_term = DB::table('session_terms as st')
                                    ->join('sessions as s', 's.id','session_id')
                                    ->join('terms as t', 't.id','term_id')
                                    ->where('sub_school_id',$this->subschool_id)
                                    ->select('t.term_name','s.sesname','st.*')
                                    ->orderby('st.created_at','desc')
                                    ->limit(3)->get();

        $totalQuiz = Quiz::where('session_term_id', $ses_term->id)->where('created_by',Auth::id())->count();
        $totalHomework = Homework::where('session_term_id', $ses_term->id)->where('created_by',Auth::id())->count();
        $totalLessonnote = LessonNote::count();
        $totalLiveclass = LiveClass::where('session_term_id', $ses_term->id)->count();

        // $allocations = DB::table('staff_subject as ss')
        //                     ->join('subjects as s','s.id','ss.subject_id')
        //                     ->join('class_descriptions as cd','cd.id','ss.class_description_id')
        //                     ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
        //                     ->join('classes as c', 'c.id', '=', 'pc.class_id')
        //                     ->select('c.class_name','cd.arm_name','cd.id as cd_id','s.subject_name', 's.id as subject_id','ss.id as ss_id','c.order')
        //                     ->where(['ss.user_id'=> Auth::id(), 'ss.session_term_id'=> $ses_term->id ])
        //                     ->orderBy('c.order','asc')
        //                     ->paginate(5);

        // foreach ($allocations as $key => $value) {
        //     $regCount = DB::table('course_registration as cr')
        //                     ->join('student_registrations as sr','sr.id','cr.student_reg_id')
        //                     ->join('class_descriptions as cd','cd.id','sr.class_description_id')
        //                     ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
        //                     ->where(['cr.session_term_id'=> $ses_term->id, 'sr.class_description_id'=> $value->cd_id, 'cr.subject_id' => $value->subject_id])
        //                     ->count();

        //     $value->reg_count = $regCount;
        // }

        
        // 'allocations' => $allocations,

        return response()->json([ 'totalHomework' => $totalHomework,
                                'totalQuiz' => $totalQuiz, 'totalLessonnote' => $totalLessonnote,
                                'session' => $sessionTermDetails, 'totalLiveclass' => $totalLiveclass,
                                'last_three_ses_term'=>$last_three_ses_term,
                                ]);
    }

    public function staffClassData(Request $request) {
        // dd(22222);
        $subschool_id = Cookie::get('current_sub_school'); 
        // $ses_term = $request->sessterm;
        // $sessionTermDetails = getSessionTermDetails($subschool_id, $ses_term);
        $user = Auth::user();
            //staff subject performance chart
        if ($user->hasRole('subject_teacher')){
            $classes = DB::table('staff_subject as ss')
                            ->join('class_descriptions as cd','cd.id','ss.class_description_id')
                            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                            ->join('classes as c', 'c.id', '=', 'pc.class_id')
                            ->select('c.class_name','cd.arm_name','cd.id as cd_id','c.order')
                            ->where('ss.user_id', Auth::id())
                            ->groupBy('c.class_name','cd.arm_name','cd_id','c.order')
                            ->orderBy('c.order','asc')
                            ->get();

        } else {
            $classes = DB::table('class_teachers as ct')
                            ->join('class_descriptions as cd','cd.id','ct.class_description_id')
                            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                            ->join('classes as c', 'c.id', '=', 'pc.class_id')
                            ->select('c.class_name','cd.arm_name','cd.id as cd_id','c.order')
                            ->where('ct.user_id', Auth::id())
                            ->groupBy('c.class_name','cd.arm_name','cd_id','c.order')
                            ->orderBy('c.order','asc')
                            ->get();

                            
        }

        return response()->json([ 'classes'=>$classes,]);
    }

    public function subjectAllocation(Request $request) {
        // dd(22222);

        $subschool_id = Cookie::get('current_sub_school'); 
        $ses_term = getActiveTerm($subschool_id);
        // $sessionTermDetails = getSessionTermDetails($subschool_id, $ses_term->id);
        $user = Auth::user();
        $allocations = DB::table('staff_subject as ss')
                            ->join('subjects as s','s.id','ss.subject_id')
                            ->join('class_descriptions as cd','cd.id','ss.class_description_id')
                            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                            ->join('classes as c', 'c.id', '=', 'pc.class_id')
                            ->select('c.class_name','cd.arm_name','cd.id as cd_id','s.subject_name', 's.id as subject_id','ss.id as ss_id','c.order')
                            ->where(['ss.user_id'=> Auth::id(), 'ss.session_term_id'=> $ses_term->id ])
                            ->orderBy('c.order','asc')
                            ->paginate(5);

        foreach ($allocations as $key => $value) {
            $regCount = DB::table('course_registration as cr')
                            ->join('student_registrations as sr','sr.id','cr.student_reg_id')
                            ->join('class_descriptions as cd','cd.id','sr.class_description_id')
                            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                            ->where(['cr.session_term_id'=> $ses_term->id, 'sr.class_description_id'=> $value->cd_id, 'cr.subject_id' => $value->subject_id])
                            ->count();

            $value->reg_count = $regCount;
        
        }

        return $allocations;

        
    }

    public function ClassSubjectAllocation(Request $request) {
        // dd(22222);

        $subschool_id = Cookie::get('current_sub_school'); 
        $ses_term = getActiveTerm($subschool_id);
        $class_id = $request->class_desc_id;
        // dd($request->class_desc_id);
        // $sessionTermDetails = getSessionTermDetails($subschool_id, $class_id->id);
        $user = Auth::user();
        $subj_allocations = DB::table('staff_subject as ss')
                            ->join('subjects as s','s.id','ss.subject_id')
                            ->join('class_descriptions as cd','cd.id','ss.class_description_id')
                            // ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                            // ->join('classes as c', 'c.id', '=', 'pc.class_id')
                            ->select('s.subject_name', 's.id as subject_id','ss.id as ss_id')
                            ->where(['ss.user_id'=> Auth::id(), 'cd.id'=> $class_id, 'ss.session_term_id'=> $ses_term->id ])
                            // ->orderBy('c.order','asc')
                            ->get();

        // foreach ($subj_allocations as $key => $value) {
        //     $regCount = DB::table('course_registration as cr')
        //                     ->join('student_registrations as sr','sr.id','cr.student_reg_id')
        //                     ->join('class_descriptions as cd','cd.id','sr.class_description_id')
        //                     ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
        //                     ->where(['cr.session_term_id'=> $class_id->id, 'sr.class_description_id'=> $value->cd_id, 'cr.subject_id' => $value->subject_id])
        //                     ->count();

        //     $value->reg_count = $regCount;
        
        // }

        return $subj_allocations;

        
    }

    public function classTeacherRole(Request $request) {

        $sess_term = getActiveTerm($this->subschool_id);

        $user = Auth::user();


        $classTeacherRole = ClassTeacher::select('class_teachers.*')
                                        ->join('class_descriptions as cd', 'class_teachers.class_description_id', 'cd.id')
                                        ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
                                        ->join('classes', 'classes.id', 'pc.class_id')
                                        ->select('class_teachers.*', 'cd.arm_name', 'pc.class_id', 'classes.class_name')
                                        ->where(['class_teachers.user_id'=> $user->id, 'class_teachers.session_term_id'=> $sess_term->id])
                                        ->get();
                        
        return $classTeacherRole;

    }

    public function subjectTeacherRole(Request $request) {

        $sess_term = getActiveTerm($this->subschool_id);

        $user = Auth::user();

        // $subjectTeacherRole = DB::table('staff_subject as ss')
        $subjectTeacherRole = StaffSubject::select('staff_subject.*')
                                            ->where(['staff_subject.user_id'=> $user->id, 'staff_subject.session_term_id'=> $sess_term->id])
                                            ->get();
                                
                                
        return response()->json(['subjects' => $subjectTeacherRole, 'user'=> $user]);


    }


    public function ActiveTerm(Request $request) {

        $sess_term = getActiveTerm($this->subschool_id);

        $user = Auth::user();

        return $sess_term;
                                
                                
        // return response()->json(['active_term' => $sess_term, 'user'=> $user]);


    }
        
}
