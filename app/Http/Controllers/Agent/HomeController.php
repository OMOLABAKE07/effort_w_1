<?php

namespace App\Http\Controllers\Agent;

use App\Term;
use App\Agent;
use App\Tenant;
use App\Session;
use Carbon\Carbon;
use App\Permission;
use App\Tenant\User;
use Inertia\Inertia;
use App\LoggedInUser;
use App\Tenant\Staff;
use App\Tenant\School;
use App\Tenant\Student;
use App\Tenant\Guardian;
use App\Tenant\StateLga;
use App\Tenant\SubSchool;
use App\Tenant\SessionTerm;
use Illuminate\Http\Request;
use App\SubscriptionTransaction;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Tenant\StudentRegistration;
use App\Http\Controllers\Controller;
use App\PaymentTransaction;
use App\Plan;
use App\SchoolAnalyticReport;
use App\SchoolClassAnalysis;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Auth;
use Stancl\Tenancy\Database\Models\Domain;

class HomeController extends Controller
{
    /**
     * Show Admin Dashboard.
     *
     * @return \Illuminate\Http\Response
     */

    public function not_activated()
    {
        return Inertia::render('Agent/waiting');
    }

    /**
     * this is the cards
     *
     */
    ////this is the cards for the dashboard controller
    public function index()
    {
        return Inertia::render('Agent/Dashboards/Analytics');
    }

    public function subscriptiondetails_index()
    {
        return Inertia::render('Agent/Transactions/Index');
        // return Inertia::render('Agent/Subscription/SubscriptionDetails/Index.vue');
    }

    public function logged_in_index()
    {
        return Inertia::render('Agent/Dashboards/BreakDown/LoggedIn.vue');
    }

    public function get_subscription_transactions_details(Request $request)
    {

        $authenticated = Auth::user()->id; // authenticatedId
        $allReferers = $this->getReferer($authenticated);
        $allReferers[] = $authenticated;

        if ($request->has('filters')) {

            if (!is_null($request->input('filters.sessionId'))) {
                $sessionId = $request->input('filters.sessionId');
            } else {
                $sessions = $this->get_sessions();
                $sessionId = $sessions[0]->id;
            }


            if (!is_null($request->input('filters.termId'))) {
                $termId = $request->input('filters.termId');
            } else {
                $terms = $this->get_terms();
                $termId = $terms[0]->id;
            }

            $transactions = Tenant::join('subscriptions as sub', 'sub.tenant_id', '=', 'tenants.id')
                ->join('subscription_transactions as st', 'st.subscription_id', '=', 'sub.id')
                ->join('agent_plans as ap', 'ap.id', '=', 'sub.agent_plan_id')
                ->join('plans as pl', 'pl.id', '=', 'ap.plan_id')
                ->whereIn('tenants.agent_id', $allReferers)
                ->where(['sub.status' => 'active', 'sub.session_id' => $sessionId, 'sub.term_id' => $termId, 'st.trans_status' => 'approved'])
                ->select('tenants.tenant_name', 'tenants.id as tenant_id', 'ap.display_name', 'st.*', 'sub.sub_school_id', 'sub.id as sub_id');

            // $transactionRecord =
            // foreach ($transactions as $key => $t) { ///loop through all the schoools

            //     $tenant = Tenant::find($t->tenant_id); // for each of the schoool create a new initialisation
            //     tenancy()->initialize($tenant);

            //     $subschool = SubSchool::where('id' , $t->sub_school_id)->first();

            //     $t['sub_school_name'] = $subschool->sub_sch_name;
            // }

            // tenancy()->end();

            return $transactions->paginate(25);
        }
    }

    public function get_subscription_transactions_sum(Request $request)
    {

        $authenticated = Auth::user()->id; // authenticatedId
        $allReferers = $this->getReferer($authenticated);
        $allReferers[] = $authenticated;

        if ($request->has('filters')) {

            if (!is_null($request->input('filters.sessionId'))) {
                $sessionId = $request->input('filters.sessionId');
            } else {
                $sessions = $this->get_sessions();
                $sessionId = $sessions[0]->id;
            }

            // dd($request->input('filters.termId'));


            if (!is_null($request->input('filters.termId'))) {
                $termId = $request->input('filters.termId');
            } else {
                $terms = $this->get_terms();
                $termId = $terms[0]->id;
            }

            $selects = array(
                "SUM(level1_commission) as level1_commission",
                "SUM(level2_commission) as level2_commission",
                "SUM(level3_commission) as level3_commission",
                'tenants.tenant_name',
                'tenants.id as tenant_id',
                'ap.display_name', 'st.*',
                'sub.sub_school_id', 'sub.id as sub_id'
            );

            $transactions = Tenant::join('subscriptions as sub', 'sub.tenant_id', '=', 'tenants.id')
                ->join('subscription_transactions as st', 'st.subscription_id', '=', 'sub.id')
                ->join('agent_plans as ap', 'ap.id', '=', 'sub.agent_plan_id')
                ->join('plans as pl', 'pl.id', '=', 'ap.plan_id')
                ->selectRaw(implode(',', $selects))
                ->groupByRaw('ap.display_name')
                ->whereIn('tenants.agent_id', $allReferers)
                ->where(['sub.status' => 'active', 'sub.session_id' => $sessionId, 'sub.term_id' => $termId, 'st.trans_status' => 'approved']);
            // ->select('tenants.tenant_name', 'tenants.id as tenant_id', 'ap.display_name', 'st.*', 'sub.sub_school_id', 'sub.id as sub_id');

            // dd($transactions);


            return $transactions->get();
        }
    }

    public function get_bece_transactions_details(Request $request)
    {
        $selects = array(
            'payment_transactions.*',
            'SUM(payment_transactions.amount) as total_paid',
            'COUNT(user_id) as total_payees'
        );

        $bece_transactions = PaymentTransaction::with(['tenant'])
            ->where(['payment_revenue_head_id' => 3, 'trans_status' => 'approved'])
            ->selectRaw(implode(',', $selects))
            ->groupBy('bulk_transaction_id');


        return $bece_transactions->paginate(25);
    }

    public function get_bece_transactions_breakdown(Request $request)
    {
        // dd($request->all());

        $tenant_id = $request->tenant_id;

        $tent = Tenant::find($tenant_id); // for each of the schoool create a new initialisation
        tenancy()->initialize($tent);

        $users = User::all();
        // return $users;
        $applicant_details = [];

        $bece_transactions = PaymentTransaction::with(['paymentRevenuHead', 'tenant'])
            ->where(['payment_revenue_head_id' => 3, 'trans_status' => 'approved', 'bulk_transaction_id' => $request->bulk_id])->get();
        $applicant_details = [];
        // dd($bece_transactions);
        // $i=0;
        foreach ($bece_transactions as $key => $value) {
            $single_student = [];
            foreach ($users as $key1 => $user) {
                if ($value["user_id"] == $user->id) {
                    // $applicant_details[$key1]["index"]= $i+1;
                    $applicant_details[$key1]["name"] = $user->lname . " " . $user->fname . " " . $user->mname;
                    $applicant_details[$key1]["email"] = $user->email;
                    $applicant_details[$key1]["id"] = $user->id;
                    $applicant_details[$key1]["amount"] = $value["amount"];
                    $applicant_details[$key1]["trans_date"] = $value["trans_date"];
                }
            }
            // $i++;


        }

        $applicant_details = array_values(($applicant_details));
        // dd($applicant_details);

        // return $applicant_details;
        return response()->json(['applicant_details' => $applicant_details], 200);
    }

    public function get_bece_transactions_details_sum(Request $request)
    {

        $bece_transactions_sum = PaymentTransaction::with(['paymentRevenuHead', 'tenant'])
            ->where(['payment_revenue_head_id' => 3, 'trans_status' => 'approved'])
            ->get()
            ->sum('amount');

        return response()->json(['bece_transactions_data' => $bece_transactions_sum], 200);
    }

    public function get_change_of_data_transactions_details(Request $request)
    {

        // $bece_transactions = PaymentTransaction::with(['paymentRevenuHead', 'tenant'])
        //                                         ->where(['payment_revenue_head_id' => 1, 'trans_status' => 'approved']);


        //     return $bece_transactions->paginate(25);

        $selects = array(
            'payment_transactions.*',
            'SUM(payment_transactions.amount) as total_paid',
            'COUNT(user_id) as total_payees'
        );

        $cod_transactions = PaymentTransaction::with(['tenant'])
            ->where(['payment_revenue_head_id' => 1, 'trans_status' => 'approved'])
            ->selectRaw(implode(',', $selects))
            ->groupBy('bulk_transaction_id');


        return $cod_transactions->paginate(25);
    }

    public function get_change_of_data_transactions_breakdown(Request $request)
    {
        // dd($request->all());
        // dd($request->all());

        $tenant_id = $request->tenant_id;

        $tent = Tenant::find($tenant_id); // for each of the schoool create a new initialisation
        tenancy()->initialize($tent);

        $users = User::all();
        // return $users;
        $applicant_details = [];

        $cod_transactions = PaymentTransaction::with(['paymentRevenuHead', 'tenant'])
            ->where(['payment_revenue_head_id' => 1, 'trans_status' => 'approved', 'bulk_transaction_id' => $request->bulk_id])->get();
        $applicant_details = [];
        // dd($bece_transactions);
        foreach ($cod_transactions as $key => $value) {
            $single_student = [];
            foreach ($users as $key1 => $user) {
                if ($value["user_id"] == $user->id) {
                    // $applicant_details[$key1]["serial_no"]= 
                    $applicant_details[$key1]["name"] = $user->lname . " " . $user->fname . " " . $user->mname;
                    $applicant_details[$key1]["email"] = $user->email;
                    $applicant_details[$key1]["id"] = $user->id;
                    $applicant_details[$key1]["amount"] = $value["amount"];
                    $applicant_details[$key1]["trans_date"] = $value["trans_date"];
                }
            }
        }


        // dd($applicant_details);

        // return $applicant_details;
        return response()->json(['applicant_details' => $applicant_details, 'transaction_details' => $cod_transactions], 200);
    }

    public function get_change_of_data_transactions_details_sum(Request $request)
    {

        $cod_transactions_sum = PaymentTransaction::with(['paymentRevenuHead', 'tenant'])
            ->where(['payment_revenue_head_id' => 1, 'trans_status' => 'approved'])
            ->get()
            ->sum('amount');

        return response()->json(['cod_transactions_data' => $cod_transactions_sum], 200);
    }

    /**
     * function to get all Terms in Terms table
     */
    public function get_terms()
    {
        $term = Term::select('*')->get();

        return $term;
    }

    /**
     * function to get all Sessions
     */
    public function get_sessions()
    {
        $sessions = Session::select('*')->where('is_current', 'yes')->get();

        return $sessions;
    }

    public function get_tenant($sessionId, $termId)
    {

        $authenticated = Auth::user()->id; // authenticatedId
        $allReferers = $this->getReferer($authenticated);
        $allReferers[] = $authenticated;

        $tenant = Tenant::join('school_analytic_reports as sarp', 'sarp.tenant_id', 'tenants.id')
                        ->whereIn('tenants.agent_id', $allReferers)
                        ->select('tenants.*', 'sarp.sub_sch_type')
                        ->where(['tenants.status' => 'active', 'tenants.session_id' => $sessionId])
                        ->groupBy('tenants.id')
                        ->get();
        return $tenant;
    }

    public function get_all_tenants()
    {
        $authenticated = Auth::user()->id; // authenticatedId
        $allReferers = $this->getReferer($authenticated);
        $allReferers[] = $authenticated;


        $tenant = Tenant::whereIn('tenants.agent_id', $allReferers)
            ->select('tenants.*')
            ->get();
        return $tenant;
    }

    /*
      * Get schools record
    */
    public function schools_record(Request $request)
    {
        $schoolCount = []; //declare schools count array

        $primary = 0;
        $juniorSecondary = 0;
        $seniorSecondary = 0;
        $combined = 0;

        if ($request->has('filters')) {

            if (!is_null($request->input('filters.sessionId'))) {
                $sessionId = $request->input('filters.sessionId');
            } else {
                $sessions = $this->get_sessions();
                $sessionId = $sessions[0]->id;
            }


            if (!is_null($request->input('filters.termId'))) {
                $termId = $request->input('filters.termId');
            } else {
                $terms = $this->get_terms();
                $termId = $terms[0]->id;
            }

            $tenant = $this->get_tenant($sessionId, $termId);

            $count = count($tenant);

            foreach ($tenant as $key => $t) { ///loop through all the schoools

                //get the number of schools for each school type
                $primary += $t->sub_sch_type == '1' ? 1 : 0;
                $juniorSecondary += $t->sub_sch_type == '2' ? 1 : 0;
                $seniorSecondary += $t->sub_sch_type == '3' ? 1 : 0;
                $combined += $t->sub_sch_type == '4' ? 1 : 0;
            }

            // prepare record for the first tiles on the analytics dashboard
            $schoolCount['school'] = $count;
            $schoolCount['primary'] = $primary;
            $schoolCount['juniorSecondary'] = $juniorSecondary;
            $schoolCount['seniorSecondary'] = $seniorSecondary;
            $schoolCount['combined'] = $combined;

            return $schoolCount;
        }
    }

    public function getMonthlyAnalysis(Request $request)
    {
        $authenticated = Auth::user()->id; // authenticatedId
        $allReferers = $this->getReferer($authenticated);
        $allReferers[] = $authenticated;
        $months = range(1, 12);

        $selects = array(
            "SUM(MONTH(created_at) = 1) as January",
            "SUM(MONTH(created_at) = 2) AS February",
            "SUM(MONTH(created_at) = 3) AS March",
            "SUM(MONTH(created_at) = 4) AS April",
            "SUM(MONTH(created_at) = 5) AS May",
            "SUM(MONTH(created_at) = 6) AS June",
            "SUM(MONTH(created_at) = 7) AS July",
            "SUM(MONTH(created_at) = 8) AS August",
            "SUM(MONTH(created_at) = 9) AS September",
            "SUM(MONTH(created_at) = 10) AS October",
            "SUM(MONTH(created_at) = 11) AS November",
            "SUM(MONTH(created_at) = 12) AS December"
        ); 

        // $tenant = Tenant::
        // // whereIn('tenants.agent_id', $allReferers)
        //                 selectRaw(implode(',', $selects))
        //                 ->where(['tenants.status' => 'active'])
        //                 ->whereYear('created_at', $request->year)
        //                 ->groupBy('tenants.id')
        //                 ->get();

        $tenant = Tenant::selectRaw('MONTH(created_at) as extracted_month')
        ->selectRaw('COUNT(*) as record_count')
        ->where(['tenants.status' => 'active'])
        ->whereIn('tenants.agent_id', $allReferers)
        ->whereYear('created_at', $request->year)
        ->groupBy('extracted_month')
        ->orderBy('extracted_month')
        ->get();

        return $tenant;
    }

    public function get_staff_records(Request $request)
    {

        $userCount = [];
        $teacher_sums = [
            "total_stud" => 0,
            "PRY" => 0,
            "JSS" => 0,
            "SSS" => 0,
            "PRE_PRY" => 0,
        ];

        $admin_sums = [
            "total_stud" => 0,
            "PRY" => 0,
            "JSS" => 0,
            "SSS" => 0,
            "PRE_PRY" => 0,
        ];

        if ($request->has('filters')) {

            if (!is_null($request->input('filters.sessionId'))) {
                $sessionId = $request->input('filters.sessionId');
            } else {
                $sessions = $this->get_sessions();
                $sessionId = $sessions[0]->id;
            }


            if (!is_null($request->input('filters.termId'))) {
                $termId = $request->input('filters.termId');
            } else {
                $terms = $this->get_terms();
                $termId = $terms[0]->id;
            }

            $selects = array(
                "SUM(school_class_analyses.total_students) as total_stud",
                "SUM(school_class_analyses.pre_pry) as PRE_PRY",
                "SUM(school_class_analyses.pry) as PRY",
                "SUM(school_class_analyses.jss) as JSS",
                "SUM(school_class_analyses.sss) as SSS",
                "t.id"
            ); 

            $authenticated = Auth::user()->id; // authenticatedId
            $allReferers = $this->getReferer($authenticated);
            $allReferers[] = $authenticated;

            $teacher = SchoolClassAnalysis::join('tenants as t', 'school_class_analyses.tenant_id', '=', 't.id')
                            ->selectRaw(implode(',', $selects))
                            ->groupBy('school_class_analyses.tenant_id')
                            ->whereIn('t.agent_id', $allReferers)
                            ->where(['t.status' => 'active', 'school_class_analyses.session_id' => $sessionId,
                                    'school_class_analyses.term_id' => $termId, 'school_class_analyses.user_type' => 'teacher'])
                            ->get()->toArray();

            $admin = SchoolClassAnalysis::join('tenants as t', 'school_class_analyses.tenant_id', '=', 't.id')
                            ->selectRaw(implode(',', $selects))
                            ->groupBy('school_class_analyses.tenant_id')
                            ->whereIn('t.agent_id', $allReferers)
                            ->where(['t.status' => 'active', 'school_class_analyses.session_id' => $sessionId,
                                    'school_class_analyses.term_id' => $termId, 'school_class_analyses.user_type' => 'admin'])
                            ->get()->toArray();


            // Iterate through each sub-array
            foreach ($teacher as $subArray) {
                // Iterate through the keys and accumulate the values
                foreach ($teacher_sums as $key => $value) {
                    $teacher_sums[$key] += (int)$subArray[$key];
                }
            }

            // Iterate through each sub-array
            foreach ($admin as $subArray) {
                // Iterate through the keys and accumulate the values
                foreach ($admin_sums as $key => $value) {
                    $admin_sums[$key] += (int)$subArray[$key];
                }
            }

            $userCount['administrators'] = $admin_sums;
            $userCount['teachers'] = $teacher_sums;

            return $userCount;
        }
    }

    public function get_student_records(Request $request)
    {

        $students = [];

        $sums = [
            "total_stud" => 0,
            "PRY" => 0,
            "JSS" => 0,
            "SSS" => 0,
            "PRE_PRY" => 0,
        ];


        if ($request->has('filters')) {

            if (!is_null($request->input('filters.sessionId'))) {
                $sessionId = $request->input('filters.sessionId');
            } else {
                $sessions = $this->get_sessions();
                $sessionId = $sessions[0]->id;
            }


            if (!is_null($request->input('filters.termId'))) {
                $termId = $request->input('filters.termId');
            } else {
                $terms = $this->get_terms();
                $termId = $terms[0]->id;
            }

            $selects = array(
                "SUM(school_class_analyses.total_students) as total_stud",
                "SUM(school_class_analyses.pre_pry) as PRE_PRY",
                "SUM(school_class_analyses.pry) as PRY",
                "SUM(school_class_analyses.jss) as JSS",
                "SUM(school_class_analyses.sss) as SSS",
                "t.id"
            ); 

            $authenticated = Auth::user()->id; // authenticatedId
            $allReferers = $this->getReferer($authenticated);
            $allReferers[] = $authenticated;

            $tenant = SchoolClassAnalysis::join('tenants as t', 'school_class_analyses.tenant_id', '=', 't.id')
                            ->selectRaw(implode(',', $selects))
                            ->groupBy('school_class_analyses.tenant_id')
                            ->whereIn('t.agent_id', $allReferers)
                            ->where(['t.status' => 'active', 'school_class_analyses.session_id' => $sessionId,
                                    'school_class_analyses.term_id' => $termId, 'school_class_analyses.user_type' => 'student'])
                            ->get()->toArray();


            // Iterate through each sub-array
            foreach ($tenant as $subArray) {
                // Iterate through the keys and accumulate the values
                foreach ($sums as $key => $value) {
                    $sums[$key] += (int)$subArray[$key];
                }
            }

            $students['students'] = $sums;

            return $students;
        }
    }

    public function get_parent_records(Request $request)
    {

        $parents = [];
        $sums = [
            "total_stud" => 0,
            "PRY" => 0,
            "JSS" => 0,
            "SSS" => 0,
            "PRE_PRY" => 0,
        ];

        if ($request->has('filters')) {

            if (!is_null($request->input('filters.sessionId'))) {
                $sessionId = $request->input('filters.sessionId');
            } else {
                $sessions = $this->get_sessions();
                $sessionId = $sessions[0]->id;
            }


            if (!is_null($request->input('filters.termId'))) {
                $termId = $request->input('filters.termId');
            } else {
                $terms = $this->get_terms();
                $termId = $terms[0]->id;
            }

            $selects = array(
                "SUM(school_class_analyses.total_students) as total_stud",
                "SUM(school_class_analyses.pre_pry) as PRE_PRY",
                "SUM(school_class_analyses.pry) as PRY",
                "SUM(school_class_analyses.jss) as JSS",
                "SUM(school_class_analyses.sss) as SSS",
                "t.id"
            ); 

            $authenticated = Auth::user()->id; // authenticatedId
            $allReferers = $this->getReferer($authenticated);
            $allReferers[] = $authenticated;

            $tenant = SchoolClassAnalysis::join('tenants as t', 'school_class_analyses.tenant_id', '=', 't.id')
                            ->selectRaw(implode(',', $selects))
                            ->groupBy('school_class_analyses.tenant_id')
                            ->whereIn('t.agent_id', $allReferers)
                            ->where(['t.status' => 'active', 'school_class_analyses.session_id' => $sessionId,
                                    'school_class_analyses.term_id' => $termId, 'school_class_analyses.user_type' => 'parent'])
                            ->get()->toArray();


            // Iterate through each sub-array
            foreach ($tenant as $subArray) {
                // Iterate through the keys and accumulate the values
                foreach ($sums as $key => $value) {
                    $sums[$key] += (int)$subArray[$key];
                }
            }

            $parents['parents'] =  $sums;

            return $parents;
        }
    }

    public function get_logged_in_users(Request $request)
    {

        $date = Carbon::today()->format('Y-m-d');

        $tenant = $this->get_all_tenants();
        $loggedUser = array();

        foreach ($tenant as $key => $t) { ///loop through all the schoools

            $tent = Tenant::find($t->id); // for each of the schoool create a new initialisation
            tenancy()->initialize($tent);


            $loggedUser['total_1'][] =  LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                ->where(DB::raw('substr(logged_in_users.created_at, 1, 10)'), '=', $date)
                ->where(function ($query) {
                    $query->where('u.email', '!=', 'crownbirth@gmail.com')
                        ->orWhereNull('u.email');
                })->count();


            $loggedUser['teacher_1'][] =  LoggedInUser::join('staff as s', 's.user_id', 'logged_in_users.user_id')
                ->where('s.staff_type', 'teaching')
                ->where(DB::raw('substr(logged_in_users.created_at, 1, 10)'), '=', $date)->count();

            $loggedUser['admin_1'][] =  LoggedInUser::join('staff as s', 's.user_id', 'logged_in_users.user_id')
                ->where('s.staff_type', 'non-teaching')
                ->where(DB::raw('substr(logged_in_users.created_at, 1, 10)'), '=', $date)->count();

            $loggedUser['guardian_1'][] =   LoggedInUser::join('guardians as g', 'g.user_id', 'logged_in_users.user_id')
                ->where(DB::raw('substr(logged_in_users.created_at, 1, 10)'), '=', $date)->count();

            $loggedUser['student_1'][] =  LoggedInUser::join('students as s', 's.user_id', 'logged_in_users.user_id')
                ->where(DB::raw('substr(logged_in_users.created_at, 1, 10)'), '=', $date)->count();
        }
        tenancy()->end(); //unset the database configuration to the initialized schoool


        $loggedUser['total'] = array_sum($loggedUser['total_1']);
        $loggedUser['teacher'] = array_sum($loggedUser['teacher_1']);
        $loggedUser['admin'] = array_sum($loggedUser['admin_1']);
        $loggedUser['guardian'] = array_sum($loggedUser['guardian_1']);
        $loggedUser['student'] = array_sum($loggedUser['student_1']);


        return $loggedUser;
    }

    //function to get number of logged in user per school based on selected user type
    public function get_logged_in_users_by_school(Request $request)
    {


        if ($request->has('filters')) {

            if (!is_null($request->input('filters.userType'))) {
                $userType = $request->input('filters.userType');
            } else {
                $userType = 'teacher';
            }


            $tenant = $this->get_all_tenants();

            $loggedUser = array();

            if (!is_null($request->input('filters.from'))) {
                // $from = Carbon::parse($request->input('filters.from'));
                // $to = Carbon::parse($request->input('filters.to'));

                $period = CarbonPeriod::create($request->input('filters.from'), $request->input('filters.to'));

                $dates = [];
                // Iterate over the period
                foreach ($period as $date) {
                    $dates[] = $date->format('Y-m-d');
                }


                foreach ($tenant as $key => $t) { ///loop through all the schoools
                    // dd($t);
                    $tent = Tenant::find($t->id); // for each of the schoool create a new initialisation
                    $domain = Domain::where('tenant_id', $t->id)->first();

                    tenancy()->initialize($tent);

                    // $school = School::where('sch_title',$tent->id)->first()->toArray();
                    if ($userType == 'teacher') {

                        $t_count =  LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                            ->join('staff as s', 's.user_id', 'u.id')
                            ->where('s.staff_type', 'teaching')
                            ->whereIn(DB::raw('substr(logged_in_users.created_at, 1, 10)'),  $dates)->count();

                        if ($t_count != 0) {

                            $loggedUser[$tent->tenant_name] =  [$t_count, $tent->id, "https://" . $domain->domain];
                        }
                    }

                    if ($userType == 'admin') {

                        $a_count = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                            ->join('staff as s', 's.user_id', 'u.id')
                            ->where('s.staff_type', 'non-teaching')
                            ->whereIn(DB::raw('substr(logged_in_users.created_at, 1, 10)'),  $dates)->count();

                        if ($a_count != 0) {
                            $loggedUser[$tent->tenant_name] =  [$a_count, $tent->id, "https://" . $domain->domain];
                        }
                    }

                    if ($userType == 'parent') {
                        $p_count = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                            ->join('guardians as g', 'g.user_id', 'u.id')
                            ->whereIn(DB::raw('substr(logged_in_users.created_at, 1, 10)'),  $dates)->count();;

                        if ($p_count != 0) {
                            $loggedUser[$tent->tenant_name] =  [$p_count, $tent->id, "https://" . $domain->domain];
                        }
                    }

                    if ($userType == 'student') {
                        $s_count = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                            ->join('students as s', 's.user_id', 'u.id')
                            ->whereIn(DB::raw('substr(logged_in_users.created_at, 1, 10)'), $dates)->count();

                        if ($s_count != 0) {
                            $loggedUser[$tent->tenant_name] =  [$s_count, $tent->id, "https://" . $domain->domain];
                        }
                    }
                }
            } else {
                $date = Carbon::today()->format('Y-m-d');
                foreach ($tenant as $key => $t) { ///loop through all the schoools

                    $tent = Tenant::find($t->id); // for each of the schoool create a new initialisation
                    $domain = Domain::where('tenant_id', $t->id)->first();

                    tenancy()->initialize($tent);

                    $date = Carbon::today()->format('Y-m-d');
                    // $school = School::where('sch_title',$tent->id)->first()->toArray();
                    if ($userType == 'teacher') {

                        $t_count =  LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                            ->join('staff as s', 's.user_id', 'u.id')
                            ->where('s.staff_type', 'teaching')
                            ->where(DB::raw('substr(logged_in_users.created_at, 1, 10)'), '=', $date)

                            ->count();

                        if ($t_count != 0) {

                            $loggedUser[$tent->tenant_name] =  [$t_count, $tent->id, "https://" . $domain->domain];
                        }
                    }

                    if ($userType == 'admin') {

                        $a_count = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                            ->join('staff as s', 's.user_id', 'u.id')
                            ->where('s.staff_type', 'non-teaching')
                            ->where(DB::raw('substr(logged_in_users.created_at, 1, 10)'), '=', $date)->count();

                        if ($a_count != 0) {
                            $loggedUser[$tent->tenant_name] =  [$a_count, $tent->id, "https://" . $domain->domain];
                        }
                    }

                    if ($userType == 'parent') {
                        $p_count = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                            ->join('guardians as g', 'g.user_id', 'u.id')
                            ->where(DB::raw('substr(logged_in_users.created_at, 1, 10)'), '=', $date)->count();;

                        if ($p_count != 0) {
                            $loggedUser[$tent->tenant_name] =  [$p_count, $tent->id, "https://" . $domain->domain];
                        }
                    }

                    if ($userType == 'student') {

                        $s_count = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                            ->join('students as s', 's.user_id', 'u.id')
                            ->where(DB::raw('substr(logged_in_users.created_at, 1, 10)'), '=', $date)->count();

                        if ($s_count != 0) {
                            $loggedUser[$tent->tenant_name] =  [$s_count, $tent->id, "https://" . $domain->domain];
                        }
                    }
                }
            }



            tenancy()->end(); //unset the database configuration to the initialized schoool


            return $loggedUser;
        }
    }

    //function to get list of users that logged in per school based on selected user type
    public function get_logged_in_users_by_user_type(Request $request)
    {

        $usersList = array();

        $userType = $request->input('userType');
        $tent = Tenant::find($request->input('tenantId')); // for each of the schoool create a new initialisation

        $date = Carbon::today()->format('Y-m-d');

        tenancy()->initialize($tent);

        if (!is_null($request->from)) {

            $period = CarbonPeriod::create($request->from, $request->to);

            $dates = [];
            // Iterate over the period
            foreach ($period as $date) {
                $dates[] = $date->format('Y-m-d');
            }

            // $school = School::where('sch_title',$tent->id)->first()->toArray();
            if ($userType == 'teacher') {

                $usersList[$tent->tenant_name] =  LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('staff as s', 's.user_id', 'u.id')
                    ->where('s.staff_type', 'teaching')
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->whereIn(DB::raw('substr(logged_in_users.created_at, 1, 10)'),  $dates)->get();
            }

            if ($userType == 'admin') {

                $usersList[$tent->tenant_name] = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('staff as s', 's.user_id', 'u.id')
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->where('s.staff_type', 'non-teaching')
                    ->whereIn(DB::raw('substr(logged_in_users.created_at, 1, 10)'),  $dates)->get();
            }

            if ($userType == 'parent') {
                $usersList[$tent->tenant_name] = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('guardians as g', 'g.user_id', 'u.id')
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->whereIn(DB::raw('substr(logged_in_users.created_at, 1, 10)'),  $dates)->get();;
            }

            if ($userType == 'student') {
                $usersList[$tent->tenant_name] = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('students as s', 's.user_id', 'u.id')
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->whereIn(DB::raw('substr(logged_in_users.created_at, 1, 10)'), $dates)->get();
            }

            foreach ($usersList[$tent->tenant_name] as $key => $value) {
                $value->logged_time = json_decode($value->logged_time, true);
            }
        } else {
            if ($userType == 'teacher') {
                $usersList[$tent->tenant_name] =  LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('staff as s', 's.user_id', 'u.id')
                    ->where('s.staff_type', 'teaching')
                    ->where(DB::raw('substr(logged_in_users.created_at, 1, 10)'), '=', $date)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->get();
            }

            if ($userType == 'admin') {

                $usersList[$tent->tenant_name] =  LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('staff as s', 's.user_id', 'u.id')
                    ->where('s.staff_type', 'non-teaching')
                    ->where(DB::raw('substr(logged_in_users.created_at, 1, 10)'), '=', $date)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->get();
            }

            if ($userType == 'parent') {
                $usersList[$tent->tenant_name] = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('guardians as g', 'g.user_id', 'u.id')
                    ->where(DB::raw('substr(logged_in_users.created_at, 1, 10)'), '=', $date)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->get();
            }

            if ($userType == 'student') {
                $usersList[$tent->tenant_name] = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('students as s', 's.user_id', 'u.id')
                    ->where(DB::raw('substr(logged_in_users.created_at, 1, 10)'), '=', $date)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->get();
            }

            foreach ($usersList[$tent->tenant_name] as $key => $value) {
                $value->logged_time = json_decode($value->logged_time, true);
            }
        }

        tenancy()->end(); //unset the database configuration to the initialized schoool


        return $usersList;
    }
    //function to get list of users that logged in per school based on selected user type
    public function get_logged_in_users_by_days(Request $request)
    {

        $usersList = array();
        // $days = [
        //     "today" => "",
        //     "this_week" => "",
        //     "this_month" => "",
        //     "this_year" => "",
        // ];

        $tenant = $this->get_all_tenants();

        $userType = $request->filters['userType'];
        // $tent = Tenant::find($request->input('tenantId')); // for each of the schoool create a new initialisation

        $today = Carbon::today()->format('Y-m-d');
        $this_month = Carbon::today()->format('Y-m');
        $this_year = Carbon::today()->format('Y');

        $now = Carbon::now();
        $weekStartDate = $now->startOfWeek()->format('Y-m-d H:i');
        $weekEndDate = $now->endOfWeek()->format('Y-m-d H:i');
        $monday = date('Y-m-d', strtotime('monday this week'));

        $day_of_week = date('N', strtotime($monday));

        $given_date = strtotime($monday);

        $first_of_week =  date('Y-m-d', strtotime("- {$day_of_week} day", $given_date));

        $first_of_week = strtotime($first_of_week);

        for ($i = 0; $i <= 7; $i++) {
            $this_week[] = date('Y-m-d', strtotime("+ {$i} day", $first_of_week));
        }

        foreach ($tenant as $key => $t) {

            // tenancy()->initialize($tent);
            $tent = Tenant::find($t->id); // for each of the schoool create a new initialisation
            tenancy()->initialize($tent);

            if ($userType == 'teacher') {
                $days['today_1'][] =  LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('staff as s', 's.user_id', 'u.id')
                    ->where('s.staff_type', 'teaching')
                    ->where(DB::raw('substr(logged_in_users.created_at, 1, 10)'), '=', $today)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->count();
                $days['this_week_1'][] =  LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('staff as s', 's.user_id', 'u.id')
                    ->where('s.staff_type', 'teaching')
                    ->whereIn(DB::raw('substr(logged_in_users.created_at, 1, 10)'), $this_week)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->count();
                $days['this_month_1'][] =  LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('staff as s', 's.user_id', 'u.id')
                    ->where('s.staff_type', 'teaching')
                    ->where(DB::raw('substr(logged_in_users.created_at, 1, 7)'), '=', $this_month)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->count();
                $days['this_year_1'][] =  LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('staff as s', 's.user_id', 'u.id')
                    ->where('s.staff_type', 'teaching')
                    ->where(DB::raw('substr(logged_in_users.created_at, 1, 4)'), '=', $this_year)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->count();
            }

            if ($userType == 'admin') {

                $days['today_1'][] =  LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('staff as s', 's.user_id', 'u.id')
                    ->where('s.staff_type', 'non-teaching')
                    ->where(DB::raw('substr(logged_in_users.created_at, 1, 10)'), '=', $today)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->count();
                $days['this_week_1'][] =  LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('staff as s', 's.user_id', 'u.id')
                    ->where('s.staff_type', 'non-teaching')
                    ->whereIn(DB::raw('substr(logged_in_users.created_at, 1, 10)'), $this_week)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->count();
                $days['this_month_1'][] =  LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('staff as s', 's.user_id', 'u.id')
                    ->where('s.staff_type', 'non-teaching')
                    ->where(DB::raw('substr(logged_in_users.created_at, 1, 7)'), '=', $this_month)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->count();
                $days['this_year_1'][] =  LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('staff as s', 's.user_id', 'u.id')
                    ->where('s.staff_type', 'non-teaching')
                    ->where(DB::raw('substr(logged_in_users.created_at, 1, 4)'), '=', $this_year)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->count();
            }

            if ($userType == 'parent') {
                $days['today_1'][] = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('guardians as g', 'g.user_id', 'u.id')
                    ->where(DB::raw('substr(logged_in_users.created_at, 1, 10)'), '=', $today)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->count();

                $days['this_week_1'][] = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('guardians as g', 'g.user_id', 'u.id')
                    ->whereIn(DB::raw('substr(logged_in_users.created_at, 1, 10)'), $this_week)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->count();

                $days['this_month_1'][] = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('guardians as g', 'g.user_id', 'u.id')
                    ->where(DB::raw('substr(logged_in_users.created_at, 1, 7)'), '=', $this_month)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->count();

                $days['this_year_1'][] = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('guardians as g', 'g.user_id', 'u.id')
                    ->where(DB::raw('substr(logged_in_users.created_at, 1, 4)'), '=', $this_year)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->count();
            }

            if ($userType == 'student') {
                $days['today_1'][] = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('students as s', 's.user_id', 'u.id')
                    ->where(DB::raw('substr(logged_in_users.created_at, 1, 10)'), '=', $today)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->count();

                $days['this_week_1'][] = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('students as s', 's.user_id', 'u.id')
                    ->whereIn(DB::raw('substr(logged_in_users.created_at, 1, 10)'), $this_week)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->count();

                $days['this_month_1'][] = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('students as s', 's.user_id', 'u.id')
                    ->where(DB::raw('substr(logged_in_users.created_at, 1, 7)'), '=', $this_month)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->count();

                $days['this_year_1'][] = LoggedInUser::join('users as u', 'u.id', 'logged_in_users.user_id')
                    ->join('students as s', 's.user_id', 'u.id')
                    ->where(DB::raw('substr(logged_in_users.created_at, 1, 4)'), '=', $this_year)
                    ->select('u.lname', 'u.fname', 'u.mname', 'u.is_logged_in', 'logged_in_users.logged_time')
                    ->orderBy('logged_in_users.created_at', 'desc')->count();
            }

            tenancy()->end(); //unset the database configuration to the initialized schoool
        }

        $days['today'] = array_sum($days['today_1']);
        $days['this_week'] = array_sum($days['this_week_1']);
        $days['this_month'] = array_sum($days['this_month_1']);
        $days['this_year'] = array_sum($days['this_year_1']);

        return $days;
    }


    // public function get_subscription_record(Request $request){

    //     $authenticated = Auth::user()->id; // authenticatedId
    //     $allReferers = $this->getReferer($authenticated);
    //     $allReferers[] = $authenticated;
    //     $agent = Agent::without('tenants')->where('id', $authenticated)->first();


    //     $get_plans= Plan::all();


    //     if ($request->has('filters')){




    //     }
    // }

    //Method to get record of subscription for each school and the type of plans they choose
    public function get_subscription_record(Request $request)
    {

        $authenticated = Auth::user()->id; // authenticatedId
        $allReferers = $this->getReferer($authenticated);
        $allReferers[] = $authenticated;
        $agent = Agent::without('tenants')->where('id', $authenticated)->first();

        $get_plans = Plan::all();

        // dd($get_plans);

        $primaryBasic = 0;
        $juniorBasic = 0;
        $seniorBasic = 0;
        $combinedBasic = 0;
        $amount_basic = 0;

        $primaryBasicp = 0;
        $juniorBasicp = 0;
        $seniorBasicp = 0;
        $combinedBasicp = 0;
        $amount_basicp = 0;

        $primaryBasicpp = 0;
        $juniorBasicpp = 0;
        $seniorBasicpp = 0;
        $combinedBasicpp = 0;
        $amount_basicpp = 0;

        $record = [];

        if ($request->has('filters')) {

            if (!is_null($request->input('filters.sessionId'))) {
                $sessionId = $request->input('filters.sessionId');
            } else {
                $sessions = $this->get_sessions();
                $sessionId = $sessions[0]->id;
            }


            if (!is_null($request->input('filters.termId'))) {
                $termId = $request->input('filters.termId');
            } else {
                $terms = $this->get_terms();
                $termId = $terms[0]->id;
            }

            $basic = Tenant::join('subscriptions as sub', 'sub.tenant_id', '=', 'tenants.id')
                ->join('agent_plans as ap', 'ap.id', '=', 'sub.agent_plan_id')
                ->join('plans as pl', 'pl.id', '=', 'ap.plan_id')
                ->where('pl.data', 'LIKE', '%' . $request->input('data.value') . '%')
                ->whereIn('tenants.agent_id', $allReferers)
                ->where(['pl.name' => 'Basic', 'sub.status' => 'active', 'sub.session_id' => $sessionId, 'sub.term_id' => $termId])
                ->select('tenants.*', 'sub.sub_school_id', 'sub.id as sub_id')
                ->get();

            $basicp = Tenant::join('subscriptions as sub', 'sub.tenant_id', '=', 'tenants.id')
                ->join('agent_plans as ap', 'ap.id', '=', 'sub.agent_plan_id')
                ->join('plans as pl', 'pl.id', '=', 'ap.plan_id')
                ->where('pl.data', 'LIKE', '%' . $request->input('data.value') . '%')
                ->whereIn('tenants.agent_id', $allReferers)
                ->where(['pl.name' => 'Basic +', 'sub.status' => 'active', 'sub.session_id' => $sessionId, 'sub.term_id' => $termId])
                ->select('tenants.*', 'sub.sub_school_id', 'sub.id as sub_id')
                ->get();

            $basicpp = Tenant::join('subscriptions as sub', 'sub.tenant_id', '=', 'tenants.id')
                ->join('agent_plans as ap', 'ap.id', '=', 'sub.agent_plan_id')
                ->join('plans as pl', 'pl.id', '=', 'ap.plan_id')
                ->where('pl.data', 'LIKE', '%' . $request->input('data.value') . '%')
                ->whereIn('tenants.agent_id', $allReferers)
                ->where(['pl.name' => 'Basic ++', 'sub.status' => 'active', 'sub.session_id' => $sessionId, 'sub.term_id' => $termId])
                ->select('tenants.*', 'sub.sub_school_id', 'sub.id as sub_id')
                ->get();

            foreach ($basic as $key => $t) {


                $tent = Tenant::find($t->id); // for each of the schoool create a new initialisation
                tenancy()->initialize($tent);

                // this is to get number of schools
                $subschool = SubSchool::where('id', $t->sub_school_id)->get();

                //get the number of schools for each school type
                $primaryBasic += count($subschool->where('sub_sch_type', 1));
                $juniorBasic += count($subschool->where('sub_sch_type', 2));
                $seniorBasic += count($subschool->where('sub_sch_type', 3));
                $combinedBasic += count($subschool->where('sub_sch_type', 4));
            }

            foreach ($basicp as $key => $t) {


                $tent = Tenant::find($t->id); // for each of the schoool create a new initialisation
                tenancy()->initialize($tent);

                // this is to get number of schools
                $subschool = SubSchool::where('id', $t->sub_school_id)->get();

                //get the number of schools for each school type
                $primaryBasicp += count($subschool->where('sub_sch_type', 1));
                $juniorBasicp += count($subschool->where('sub_sch_type', 2));
                $seniorBasicp += count($subschool->where('sub_sch_type', 3));
                $combinedBasicp += count($subschool->where('sub_sch_type', 4));
            }

            foreach ($basicpp as $key => $t) {

                $tent = Tenant::find($t->id); // for each of the schoool create a new initialisation
                tenancy()->initialize($tent);

                // this is to get number of schools
                $subschool = SubSchool::where('id', $t->sub_school_id)->get();

                //get the number of schools for each school type
                $primaryBasicpp += count($subschool->where('sub_sch_type', 1));
                $juniorBasicpp += count($subschool->where('sub_sch_type', 2));
                $seniorBasicpp += count($subschool->where('sub_sch_type', 3));
                $combinedBasicpp += count($subschool->where('sub_sch_type', 4));
            }

            tenancy()->end();

            $record['primaryBasic'] = $primaryBasic;
            $record['juniorBasic'] = $juniorBasic;
            $record['seniorBasic'] = $seniorBasic;
            $record['combinedBasic'] = $combinedBasic;
            $record['totalBasic'] = $combinedBasic + $seniorBasic + $juniorBasic + $primaryBasic;
            // $record['amountBasic'] = $amount_basic;

            $record['primaryBasicp'] = $primaryBasicp;
            $record['juniorBasicp'] = $juniorBasicp;
            $record['seniorBasicp'] = $seniorBasicp;
            $record['combinedBasicp'] = $combinedBasicp;
            $record['totalBasicp'] = $combinedBasicp + $seniorBasicp + $juniorBasicp + $primaryBasicp;
            // $record['amountBasicp'] = $amount_basicp;

            $record['primaryBasicpp'] = $primaryBasicpp;
            $record['juniorBasicpp'] = $juniorBasicpp;
            $record['seniorBasicpp'] = $seniorBasicpp;
            $record['combinedBasicpp'] = $combinedBasicpp;
            $record['totalBasicpp'] = $combinedBasicpp + $seniorBasicpp + $juniorBasicpp + $primaryBasicpp;
            // $record['amountBasicpp'] = $amount_basicpp;

            return response()->json(['sub_records' => $record, 'tenant' => $get_plans], 200);
            // return $get_plans;
        }
    }

    public function perm_to_role(Request $request)
    {
        // $tenant = Tenant::all(); //get all schools under that agent
        $count = Tenant::count(); ///total number of agent school

        Tenant::chunk(500, function ($tenant) {
            foreach ($tenant as $key => $t) { ///loop through all the schoools

                $tent = Tenant::find($t->id); // for each of the schoool create a new initialisation
                tenancy()->initialize($tent);  //set the database configuration to the initialized schoool

                $role = DB::table('roles')->get();

                foreach ($role as $key => $r) {

                    $permisions = Permission::whereJsonContains('roles', $r->name)->get();

                    foreach ($permisions as $key => $perm) {
                        $role = Role::find($r->id);
                        $role->givePermissionTo($perm['name']);
                    }
                }

                tenancy()->end();
            }
        });
    }

    public function getReferer($id)
    {
        $data = [];
        $underLineAgent = Agent::without('tenants')->where('referer', $id)->get();
        foreach ($underLineAgent as $key => $value) {
            $data[] = $value->id;
            $secondAgent = Agent::without('tenants')->where('referer', $value->id)->get();
            foreach ($secondAgent as $key => $second) {
                $data[] =  $second->id;
                $thirdAgent = Agent::without('tenants')->where('referer', $second->id)->get();
                foreach ($thirdAgent as $key => $third) {
                    $data[] =  $third->id;
                }
            }
        }
        return $data;
    }


    public function uniqueState(Request $request, $division = null)
    {

        $authenticated = Auth::user()->id; // authenticatedId
        $allReferers = $this->getReferer($authenticated);
        $allReferers[] = $authenticated;
        $tenant = Tenant::whereIn('agent_id', $allReferers)
            ->join('state_lgas as sl', 'sl.id', 'tenants.lga_id')
            ->join('states as s', 's.id', 'sl.state_id')->get()->toArray();
        $stateArr = [];
        $duplicate = 0;
        foreach ($tenant as $key => $value) {
            if (!array_key_exists($value['stname'], $stateArr)) {
                $stateArr[$value['stname']] = [
                    'state_id' => $value['state_id'],
                    'stname' => $value['stname'],
                ];
            }
        }

        return response()->json(['stateData' => $stateArr, 'tenant' => $tenant], 200);
    }

    public function school_per_state(Request $request, $id, $division_type = null)
    {


        if (!is_null($request->input('filters.sessionId'))) {
            $sessionId = $request->input('filters.sessionId');
        } else {
            $sessions = $this->get_sessions();
            $sessionId = $sessions[0]->id;
        }

        if (!is_null($request->input('filters.termId'))) {
            $termId = $request->input('filters.termId');
        } else {
            $terms = $this->get_terms();
            $termId = $terms[0]->id;
        }


        $authenticated = Auth::user()->id; // authenticatedId
        $allReferers = $this->getReferer($authenticated);
        $allReferers[] = $authenticated;

        // first get all local government in a state
        $lags = StateLga::where('state_id', $id)->get();
        $schoolCount = [];



        // loop through the localgovernment to getschools
        foreach ($lags as $key => $value) {
            // tenant has lgaid
            $tenant = Tenant::whereIn('agent_id', $allReferers)
                ->join('state_lgas as sl', 'sl.id', 'tenants.lga_id')
                ->join('states as s', 's.id', 'sl.state_id')
                ->where(['s.id' => $id, 'sl.id' => $value->id])->select('tenants.*')->get();
            $schoolCount[$value->lganame]  = 0;

            foreach ($tenant as $key => $t) {

                $tent = Tenant::find($t->id);
                tenancy()->initialize($tent);
                // return $division_type == 'null' ;
                if ($division_type == "null" || is_null($division_type)) {
                    $subschools = SubSchool::join('schools as s', 's.id', 'sub_schools.school_id')
                        ->where('s.sch_title', $tent->id)->count();
                } else {
                    $subschools = SubSchool::join('schools as s', 's.id', 'sub_schools.school_id')
                        ->where('s.sch_title', $tent->id)
                        ->where(function ($query) use ($division_type) {
                            $query->where('sub_sch_type', $division_type);
                        })->count();
                }
                $schoolCount[$value->lganame] += (int)$subschools;
                tenancy()->end(); //unset the database configuration to the initialized schoool
            }
        }


        return $schoolCount;
    }

    public function student_per_state(Request $request, $id, $user_type = null, $filter = null)
    {

        $query = '';

        switch ($user_type) {
            case 'Student':
                $query = " JOIN students s ON s.user_id = users.id";
                break;

            case 'Parent':
                $query = " JOIN guardians g ON g.user_id = users.id";
                break;

            case 'Administrator':
                $query = " JOIN staff s ON s.user_id = users.id WHERE staff_type = 'non-teaching'";
                break;

            case 'Staff':
                $query = " JOIN staff s ON s.user_id = users.id WHERE staff_type = 'teaching'";
                break;

            default:
                $query = "";
        }

        // first get all the lgas and get student in each lga in each school
        $lga =  StateLga::where('state_id', $id)->with('state')->get();

        //  then iterate through school in a local government to get the actual number of student ina school
        $data = [];
        $male = 0;
        $female = 0;
        foreach ($lga as $key => $value) {

            // get all the tenant per localgovt
            $tenant = Tenant::where('lga_id', $value->id)->get();

            //get all schools under that agent
            // dd(count($tenant));
            if (count($tenant) > 0) {

                foreach ($tenant as $key => $val) {
                    $tent = Tenant::find($val->id); // for each of the schoool create a new initialisation
                    tenancy()->initialize($tent);  //set the database configuration to the initialized schoool
                    $users = DB::select((DB::raw("select COUNT(case when users.sex='male' then 1 end) as male,
                                        COUNT(case when users.sex='female' then 1 end) as female
                                        from users $query")));

                    // this is for the sake of having more than one school in a local government
                    //  it just add up to the existing one else it creates a new array key

                    if (array_key_exists($value->lganame, $data)) {
                        $data[$value->lganame]['male']  += $users[0]->male;
                        $data[$value->lganame]['female']  += $users[0]->female;
                    } else {
                        $male += $users[0]->male;
                        $female += $users[0]->female;
                        $data[$value->lganame]  = [
                            'male' => $male,
                            'female' => $female,
                        ];
                    }
                    tenancy()->end();
                }
            } else {
                $data[$value->lganame]['male'] = 0;
                $data[$value->lganame]['female'] = 0;
            }
        }

        return ($data);
    }

    public function get_active_schools_by_school_type(Request $request)
    {
        dd($request->all());
    }

    public function update_comment_on_student_reg()
    {
        // $tenant = Tenant::all();

        Tenant::chunk(500, function ($tenant) {
            foreach ($tenant as $key => $t) { ///loop through all the schoools

                $tent = Tenant::find($t->id); // for each of the schoool create a new initialisation
                tenancy()->initialize($tent);

                DB::statement("UPDATE result_comments rc
                                JOIN student_registrations sr ON rc.student_reg_id = sr.id
                                SET sr.class_teachers_comment = rc.teacher_comment, sr.hos_comment = rc.admin_comment");
                tenancy()->end(); //unset the database configuration to the initialized schoool

            }
        });
        return "Operation Successful";
    }

    public function delete_tenant_without_db()
    {
        // Tenant::chunk(500, function ($tenants) {
        //     foreach ($tenants as $t) {
        //         $db_name = "edutams_saas_db_". $t->id;
        //         $query = "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME =  ?";
        //         $db = DB::select($query, [$db_name]);
        //         if (empty($db)) {
        //             Tenant::where('id', $t->id)->delete();
        //         }
        //         // else {
        //         //     return 'db already exists!';
        //         // }
        //     }
        // });
        // return "Process completed";

        Tenant::chunk(500, function ($tenants) {
            foreach ($tenants as $t) {
                $database_name = 'edutams_saas_db_' . $t->id;
                $tent = Tenant::find($t->id); // for each of the schoool create a new initialisation
                tenancy()->initialize($tent);
                $state = StateLga::all();
                if (count($state) == 0) {
                    DB::statement("DROP DATABASE IF EXISTS {$database_name}");
                    Tenant::where('id', $t->id)->delete();
                }
                tenancy()->end(); //unset the database configuration to the initialized schoool
            }
        });
        return "Process completed";
    }

}
