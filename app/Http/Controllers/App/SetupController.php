<?php

namespace App\Http\Controllers\App;

use App\Plan;
use Inertia\Inertia;
use App\Subscription;
use App\Tenant\Staff;
use App\Tenant\Stage;
use App\Tenant\School;
use App\Tenant\Classes;
use App\Tenant\Student;
use App\Tenant\Guardian;
use App\Tenant\WeekTerm;
use App\Tenant\Programme;
use App\Tenant\SubSchool;
use App\Tenant\SessionTerm;
use Illuminate\Http\Request;
use App\Jobs\SubSchoolSetToLive;
use App\SubscriptionTransaction;
use App\Jobs\SubSchoolSetupFinish;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Tenant;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use App\Tenant\Bursary\BursarySettings;
use App\Tenant\Bursary\BursaryInstalment;
use Illuminate\Database\Eloquent\Builder;

class SetupController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }


    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function setup()
    {
        $plan = Plan::all();
        return Inertia::render('App/Setup/Index', ['plans' => $plan]);
    }

    public function getStage($id){
        $subschid = $id;

        $stages = Stage::where('sub_school_id', $subschid)->first();
        $lstage = array_search('1', array_reverse($stages->toArray()));

        if(preg_match("/stage/", $lstage)){
            $lstage = str_replace('stage', '', $lstage);
            if ($lstage == 5) {
                // return response()->json(['data' => $stages, 'stage' => 'tab7']);
                return response()->json(['data' => $stages, 'stage' => 'tab5']);
            } else {
                return response()->json(['data' => $stages, 'stage' => 'tab'. ($lstage + 1)]);
            }
        } else {
            return response()->json(['data' => $stages, 'stage' => 'tab1']);
        }

    }

    public function nextStage(Request $request){

        $stage = $request->input('stage');
        $subschid = $request->input('id');

        /**
         *
         * THis is for stage one (school)
         */
        if($stage == '1'){
            $school = School::first()->toArray();
            $subschool = SubSchool::first();

            if(in_array(null, $school, true) || !isset($subschool) ){
                return response()->json(['status' => 'false', 'error' => 'You are yet to complete this stage'], 422);
            } else {
                Stage::where('sub_school_id', $subschid)->update([
                    'stage1' => '1'
                ]);
                return 'tab2';
            }
        }

        /**
         *
         * THis is for stage two (subschool and classes)
         */
        if($stage == '2'){
            $school = School::first()->toArray();
            $subschool = SubSchool::where('id', $subschid)
                        ->select('sub_sch_name', 'sub_sch_title', 'sub_sch_email', 'sub_sch_phone', 'sub_sch_address', 'image', 'lga_id',
                                'sub_sch_type', 'school_id')
                        ->first()->toArray();

            $classes = Classes::doesntHave('programClass.myClassDescription')->whereHas('division', function (Builder $query) use ($subschid) {
                $query->where('sub_school_id', $subschid);
            })->with('division')->orderBy('order', 'asc')->get();

            if(in_array(null, $subschool, true)){
                return response()->json(['status' => 'false', 'error' => 'You are yet to complete this stage'], 422);
            }

            if(count($classes) > 0){
                return response()->json(['status' => 'false', 'error' => 'You are yet to complete this stage'], 422);
            }

            Stage::where('sub_school_id', $subschid)->update([
                'stage2' => '1'
            ]);
            return 'tab3';

        }

         /**
         *
         * THis is for stage three (week term)
         */
        if($stage == '3'){
            $ses_term = SessionTerm::where('sub_school_id', $subschid)->get();
            $week_term = WeekTerm::whereHas('session_terms', function (Builder $query) use ($subschid) {
                $query->where('sub_school_id', $subschid);
            })->get();

            $c = 1;

            foreach ($week_term as $key => $wk) {
                if($wk->start_date == null){
                    $c++;
                }
            }

            if($ses_term->isEmpty()){
                return response()->json(['status' => 'false', 'error' => 'You are yet to complete this stage'], 422);
            }

            ////////////////////////////////////////////todo: enforce the condition
            if($c > 10 ){
                return response()->json(['status' => 'false', 'error' => 'You are yet to complete this stage'], 422);
            }

            Stage::where('sub_school_id', $subschid)->update([
                'stage3' => '1'
            ]);
            return 'tab4';

        }

        /**
         *
         * THis is for stage four (subscription)
         */
        if($stage == '4'){
            ////////////////////////////////////////////todo: when the transaction model is set
            $tenant_name= tenant('id');
            $subscription = Subscription::where(['sub_school_id'=> $subschid, 'tenant_id' => $tenant_name])->get();
            if(count($subscription) == 0){
                return response()->json(['status' => 'false', 'error' => 'You are yet to complete this stage'], 422);
            }

            Stage::where('sub_school_id', $subschid)->update([
                'stage4' => '1'
            ]);
            return 'tab5';
        }

        /**
         *
         * THis is for stage five (user management)
         */
        if($stage == '5'){
            $staff = Staff::get();
            $guardian = Guardian::get();
            $student = Student::get();

            // if($staff->isEmpty() || $guardian->isEmpty() || $student->isEmpty()){
            if($staff->isEmpty() || $student->isEmpty()){
                return response()->json(['status' => 'false', 'error' => 'You are yet to complete this stage'], 422);
            }
            // Stage::where('sub_school_id', $subschid)->update([
            //     'stage5' => '1'
            // ]);
            // return 'tab6';

            Stage::where('sub_school_id', $subschid)->update([
                'stage5' => '1',
                'stage6' => '1',
                'stage7' => '1',
                'status' => 'preview'
            ]);
            return 'complete';
        }

        /**
         *
         * THis is for stage six (curriculum)
         */
        // if($stage == '6'){

        //     $program = Programme::whereHas('division', function (Builder $query) use ($subschid) {
        //         $query->where('sub_school_id', $subschid);
        //     })->get();

        //     foreach ($program as $key => $prog) {
        //         $subject = DB::table('programme_subject')->where('programme_id', $prog['id'])->get();

        //         if($subject->isEmpty()){
        //             return response()->json(['status' => 'false', 'error' => 'You are yet to complete this stage'], 422);
        //         }

        //     }


        //     Stage::where('sub_school_id', $subschid)->update([
        //         'stage6' => '1'
        //     ]);
        //     return 'tab7';

        // }

        /**
         *
         * THis is for stage seven (user allocation)
         */
        // if($stage == '7'){

        //     // $appointments = DB::table('appointments')->get();
        //     $appointments = DB::table('positions')
        //                     ->leftJoin('appointments', function ($join){
        //                         $join->on('positions.id', '=', 'appointments.position_id');
        //                     })
        //                     ->leftJoin('users', 'users.id', '=', 'appointments.user_id')
        //                     ->select('positions.*', 'appointments.user_id', 'users.fname', 'users.lname',
        //                             'users.mname', 'users.email', 'users.phone')->where('positions.sub_school_id',$subschid)->get();

        //     $subject_teacher = DB::table('staff_subject')->get();
        //     $class_teacher = DB::table('class_teachers')->get();

        //     if($appointments->isEmpty() || $subject_teacher->isEmpty() || $class_teacher->isEmpty()){
        //         return response()->json(['status' => 'false', 'error' => 'You are yet to complete this stage'], 422);
        //     }


        //     Stage::where('sub_school_id', $subschid)->update([
        //         'stage7' => '1',
        //         'status' => 'preview'
        //     ]);
        //     return 'complete';

        // }


    }

    public function goBack(Request $request){

        $subschid = Cookie::get('current_sub_school');

        Stage::where('sub_school_id', $subschid)->update([
            'status' => 'inactive'
        ]);

        return true;
    }

    public function Finish(Request $request){
        Cache::flush();
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);

        Stage::where('sub_school_id', $subschid)->update([
            'status' => 'live'
        ]);

        //////migrate bursary settings data
        // $bursarySettings = [
        //     [
        //         'name' => 'Active Session Term',
        //         'code' => 'active_ses_term',
        //         'description' => 'Active session term for payment',
        //         'value' => $ses_term->id,
        //         'sub_school_id' => $subschid,
        //     ],
        //     [
        //         'name' => 'Fee Collection Method',
        //         'code' => 'fee_collection_method',
        //         'description' => 'Choose to collect all fees as a gross amount or process each fee for collection separately.',
        //         'value' => 'single',
        //         'sub_school_id' => $subschid,
        //         'options' => json_encode([
        //             [ 'text' => 'Gross all fees and process as a single transaction.', 'value' => 'gross' ],
        //             [ 'text' => 'Process each fee as a transaction.', 'value' => 'single' ],
        //           ])
        //     ],
        //     [
        //         'name' => 'Instalment Settings',
        //         'code' => 'instalment_settings',
        //         'description' => 'Allow Installment in percentage or on amount available.',
        //         'value' => 'percentage',
        //         'sub_school_id' => $subschid,
        //         'options' => json_encode([
        //             [ 'text' => 'Allow installment on amount available.', 'value' => 'available' ],
        //             [ 'text' => 'Allow installment in Percentage.', 'value' => 'percentage' ],
        //           ])
        //     ],
        //     [
        //         'name' => 'Fee Bearer',
        //         'code' => 'fee_bearer',
        //         'description' => 'Decide who bears the gateway charges (on bulk payment).',
        //         'value' => 'client',
        //         'sub_school_id' => $subschid,
        //         'options' => json_encode([
        //             [ 'text' => 'Client (User).', 'value' => 'client' ],
        //             [ 'text' => 'Merchant (School)', 'value' => 'merchant' ],
        //           ])
        //     ]
        // ];

        // foreach ($bursarySettings as $key => $setting) {
        //     BursarySettings::firstOrCreate($setting);
        // }

        $subschool = SubSchool::where('id', $subschid)->first();
        $tenant = tenant();

        dispatch(new SubSchoolSetToLive($subschool, $tenant));

        return true;
    }

    public function Pending(Request $request){

        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);

        Stage::where('sub_school_id', $subschid)->update([
            'status' => 'pending'
        ]);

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

        $subschool = SubSchool::where('id', $subschid)->first();
        $tenant = Tenant::with('agent')->where('id', tenant('id'))->first();

        dispatch(new SubSchoolSetupFinish($subschool, $tenant));
        return true;
    }


    // public function complete()
    // {
    //     $subschid = Cookie::get('current_sub_school');

    //     $stages = Stage::where('sub_school_id', $subschid)->first();

    //     if(in_array('0', $stages->toArray(), true)){
    //         $plan = Plan::all();
    //         return Inertia::render('App/Setup/Index', ['plans' => $plan]);
    //     } else {
    //         return Inertia::render('App/Setup/Complete');
    //     }
    // }

    public function approval()
    {
        $subschid = Cookie::get('current_sub_school');

        $stages = Stage::where('sub_school_id', $subschid)->first();

        if(in_array('0', $stages->toArray(), true)){
            $plan = Plan::all();
            return Inertia::render('App/Setup/Index', ['plans' => $plan]);
        } else {
            return Inertia::render('App/Setup/Approval');
        }
    }



}
