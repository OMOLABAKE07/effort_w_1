<?php

namespace App\Http\Controllers\App\Admission\Application;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Tenant\Admission\Admission;
use App\Tenant\Admission\AdmissionBatch;
use App\Tenant\Admission\Prospective;
use App\Tenant\Bursary\BursaryPaymentCategory;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\Tenant\Bursary\BursarySchedule;
use App\Tenant\User;
use App\Tenant\Guardian;
use App\Tenant\Session;
use App\Tenant\SessionTerm;
use App\Tenant\Student;
use App\Tenant\StudentRegistration;
use App\Tenant\Classes;
use App\Tenant\Studymode;
use App\Tenant\ClassDescription;
use App\Tenant\ProgrammeClass;
use App\TenantGateway;
use Inertia\Inertia;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;




class ApplicationController extends Controller
{
    private $subschool_id;

    public function __construct()
    {
        $this->subschool_id = Cookie::get('current_sub_school');
    }
    /**
     * Method to render application form page.
     */

    public function activeSessionTerm()
    {


        $active_ses_term = SessionTerm::join('sessions', 'session_terms.session_id', 'sessions.id')
            ->select('session_terms.*')
            ->where('session_terms.status', 'active')
            ->get();

        // $active_ses_term = SessionTerm::where('status', 'active')
        //                                 ->get();
        return $active_ses_term;
    }

    public function getNextTerm()
    {
        $active_ses_term = SessionTerm::join('sessions', 'session_terms.session_id', 'sessions.id')
            ->select('session_terms.*')
            ->where('session_terms.status', 'active')
            ->first();


        if ($active_ses_term) {
            $next_ses_term = SessionTerm::join('sessions', 'session_terms.session_id', 'sessions.id')
                ->select('session_terms.*')
                ->where('session_terms.created_at', '>', $active_ses_term->created_at)
                ->where('session_id', '>', $active_ses_term->session_id)
                ->orderBy('session_terms.created_at', 'asc')
                ->first();
            return $next_ses_term;
        } else {

            return $active_ses_term;
        }
    }


    public function application_form($batch_id)
    {

        $batch_details = $this->application_batch_details($batch_id);

        Cookie::queue(Cookie::forget('current_sub_school'));
        Cookie::queue(Cookie::make('current_sub_school', $batch_details->sub_school_id, '360000', null, null, false, false));

        $applicants = [];

        if (Auth::user()) {
            $auth = Auth::user();
            $applicants = $this->guardian_applicant_details($auth->id, $batch_id);
        }

        return Inertia::render('App/Admission/Client/Application/Index.vue', ['batch_data' => $batch_details, 'applicants' => $applicants]);
    }

    /**
     * Method to render admission status page.
     */
    public function show_adm_status(Request $request, $id)
    {
        $application = DB::table('adm_prospectives as adm_prosp')
            ->join('users as u', 'u.id', '=', 'adm_prosp.user_id')
            ->join('adm_admission_batches as adm_batch', 'adm_batch.id', '=', 'adm_prosp.admission_batch_id')
            //->leftJoin('adm_pay_schedules as adm_schedule', 'adm_schedule.admission_batch_id', '=', 'adm_batch.id')
            ->leftJoin('adm_pay_schedules as adm_schedule', function ($join) {
                $join->on('adm_schedule.admission_batch_id', '=', 'adm_batch.id');
                $join->where('adm_schedule.pay_stage', '=', '1');
            })
            ->leftJoin('bursary_schedules as bs', 'adm_schedule.payment_schedule_id', '=', 'bs.id')
            ->leftJoin('bursary_payment_names as pn', 'bs.bursary_payment_name_id', '=', 'pn.id')
            ->leftJoin('bursary_payment_transactions as bpt', function ($join) use ($id) {
                $join->on('bpt.bursary_schedule_id', 'bs.id');
                $join->where('bpt.status', 'APPROVED');
                $join->where('bpt.user_id', $id);
                $join->where('bs.bursary_payment_name_id', 1);
            })
            ->join('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
            ->join('programmes as p', 'p.id', '=', 'adm.programme_id')
            ->join('sessions as s', 's.id', '=', 'adm.session_id')
            ->join('studymodes as stmod', 'adm_prosp.study_mode_id', '=', 'stmod.id')
            ->join('classes as cl', 'adm_prosp.intending_class_id', '=', 'cl.id')
            ->join('classes as cls', 'adm_prosp.admitted_class_id', '=', 'cls.id')
            ->join('program_class as pc', 'pc.class_id', 'cls.id')
            ->join('class_descriptions as cd', 'cd.program_class_id', 'pc.id')
            ->leftJoin('state_lgas as sl', 'u.lga_id', '=', 'sl.id')
            ->leftJoin('states as st', 'sl.state_id', '=', 'st.id')
            ->select(
                's.id as session_id',
                'p.id as prog_id',
                'p.prog_name',
                's.sesname',
                'u.fname',
                'u.lname',
                'u.mname',
                'u.dob',
                'u.image',
                'u.sex',
                'u.religion',
                'u.id as uuid',
                'adm_batch.admission_id as admission_id',
                'adm_batch.id as batch_id',
                'adm_batch.batchname',
                'adm_batch.use_assessment',
                'adm.programme_id',
                'adm.session_id',
                'adm.curriculum_id',
                'adm_batch.require_payment',
                'stmod.id as study_id',
                'adm.sub_school_id',
                'st.id as state_id',
                'st.stname',
                'sl.id as lga_id',
                'sl.lganame',
                'adm_prosp.*',
                'cl.class_name as intending_class',
                'cls.class_name as admitted_class',
                'adm_schedule.pay_stage',
                'pn.name',
                'pn.rev_code',
                'bs.amount',
                'bs.id as id',
                'bs.session_term_id',
                'cd.arm_name',
                'bpt.status as pay_status',
                'bpt.amount_paid as pay_amount',
            )
            ->where(['adm_prosp.user_id' => $id, 'adm.sub_school_id' => $this->subschool_id])->first();

        return Inertia::render('App/Admission/Client/Parent/admission-status', ['prospective' => $application]);
    }

    public function print_letter(Request $request, $id)
    {
        $application = DB::table('adm_prospectives as adm_prosp')
            ->join('users as u', 'u.id', '=', 'adm_prosp.user_id')
            ->join('adm_admission_batches as adm_batch', 'adm_batch.id', '=', 'adm_prosp.admission_batch_id')
            ->leftJoin('adm_pay_schedules as adm_schedule', 'adm_schedule.admission_batch_id', '=', 'adm_batch.id')
            ->join('adm_admissions as adm', 'adm.id', '=', 'adm_batch.admission_id')
            ->join('programmes as p', 'p.id', '=', 'adm.programme_id')
            ->join('sessions as s', 's.id', '=', 'adm.session_id')
            ->join('studymodes as stmod', 'adm_prosp.study_mode_id', '=', 'stmod.id')
            ->join('classes as cl', 'adm_prosp.intending_class_id', '=', 'cl.id')
            ->join('classes as cls', 'adm_prosp.admitted_class_id', '=', 'cls.id')
            ->join('program_class as pc', 'pc.class_id', 'adm_prosp.admitted_class_id')
            ->join('class_descriptions as cd', 'cd.program_class_id', '=', 'pc.id')
            ->join('divisions as dv', 'dv.id', '=', 'cls.division_id')
            ->leftJoin('state_lgas as sl', 'u.lga_id', '=', 'sl.id')
            ->leftJoin('states as st', 'sl.state_id', '=', 'st.id')
            ->select(
                's.id as session_id',
                'p.id as prog_id',
                'p.prog_name',
                's.sesname',
                'u.fname',
                'u.lname',
                'u.mname',
                'u.dob',
                'u.email',
                'u.image',
                'u.sex',
                'u.religion',
                'adm_batch.admission_id as admission_id',
                'adm_batch.id as batch_id',
                'u.address',
                'adm_batch.batchname',
                'adm_batch.admission_letter',
                'adm_batch.use_assessment',
                'adm.programme_id',
                'adm.session_id',
                'adm.curriculum_id',
                'stmod.id as study_id',
                'adm.sub_school_id',
                'st.id as state_id',
                'st.stname',
                'sl.id as lga_id',
                'sl.lganame',
                'adm_prosp.*',
                'cl.class_name as intending_class',
                'cls.class_name as admitted_class',
                'adm_schedule.pay_stage',
                'cd.arm_name',
                'dv.div_name'
            )
            ->where(['adm_prosp.user_id' => $id, 'adm.sub_school_id' => $this->subschool_id])->get();

        $data = [
            '[@address]', '[@surname]', '[@firstname]', '[@middlename]', '[@email]', '[@formnum]',
            '[@progoffered]', '[@entrancescore]', '[@session]', '[@schooldivison]', '[@classname]'
        ];

        $replace = [
            $application[0]->address, $application[0]->lname, $application[0]->fname,  $application[0]->mname,
            $application[0]->email, $application[0]->form_number, $application[0]->prog_name, $application[0]->entrance_exam_score,
            $application[0]->sesname, $application[0]->div_name, $application[0]->admitted_class . ' ' . $application[0]->arm_name
        ];


        //$new_admission = str_ireplace("[@firstname]","Bayo",$application[0]->admission_letter);
        $new_admission = str_ireplace($data, $replace, $application[0]->admission_letter);

        return Inertia::render('App/Admission/Client/Parent/print-letter', ['admission_letter' => $new_admission]);
    }

    //Print application form
    public function printpaymentReceipt(Request $request)
    {


        $batch_id = $request->get('batchid');
        $user_id = $request->get('user_id');


        $getTransaction = DB::table('bursary_payment_transactions as bpt')
            ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bpt.bursary_schedule_id')
            ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
            ->join('adm_pay_schedules as aps', 'aps.payment_schedule_id', '=', 'bursary_schedules.id')
            ->join('adm_admission_batches as bh', 'bh.id', '=', 'aps.admission_batch_id')
            ->where(['bh.id' => $batch_id, 'aps.pay_stage' => '0', 'bpt.status' => 'APPROVED', 'bpt.user_id' => $user_id])
            ->select('bpt.*', 'bursary_payment_names.name', 'bursary_payment_names.id as pnid')->latest()->get();

        $user = User::where('id', $user_id)->first();

        $batch_details = $this->application_batch_details($batch_id);

        return Inertia::render('App/Admission/Client/Application/print-payment-receipt.vue', ['getTransaction' => $getTransaction, 'user' => $user, 'batch_details' => $batch_details]);
    }
    /**
     * Method to render application form page from parent profile.
     */
    public function app_form($batchid)
    {

        $batch_details = $this->application_batch_details($batchid);

        $applicants = [];

        if (Auth::user()) {
            $auth = Auth::user();
            $applicants = $this->guardian_applicant_details_by_subschool($auth->id);
        }

        return Inertia::render('App/Admission/Client/Parent/appform.vue', ['batch_data' => $batch_details, 'applicants' => $applicants]);
    }

    /**
     * Method to render open admission page.
     */
    public function open_adm()
    {

        return Inertia::render('App/Admission/Client/Parent/open_admissions.vue');
    }


    /**
     * Method to render edit application form page from parent profile.
     */
    public function edit_app_form($userid)
    {

        $batch_details = $this->application_batch_details_by_applicant($userid);

        $applicants = [];

        $applicants = $this->completedProspectiveDetails($userid);

        return Inertia::render('App/Admission/Client/Parent/appform.vue', ['batch_data' => $batch_details, 'applicants' => $applicants]);
    }

    /**
     * Method to render parent application page.
     */
    public function my_application()
    {
        $applicants = [];

        if (Auth::user()) {
            $auth = Auth::user();
            $applicants = $this->guardian_applicant_details_by_subschool($auth->id);
        }

        return Inertia::render('App/Admission/Client/Parent/Index.vue', ['applicants' => $applicants]);
    }

    /**
     * Function to test if string is base64
     */

    public function is_base64($s)
    {
        // Check if there are valid base64 characters
        if (!preg_match('/^[a-zA-Z0-9\/\r\n+]*={0,2}$/', $s)) return false;

        // Decode the string in strict mode and check the results
        $decoded = base64_decode($s, true);
        if (false === $decoded) return false;

        // Encode the string again
        if (base64_encode($decoded) != $s) return false;

        return true;
    }

    /**
     * Function to get applicants under a specific guardian
     */
    public function guardian_applicant_details($authUserId, $batchid)
    {
        $applicants = Prospective::leftJoin('users as u', 'adm_prospectives.user_id', '=', 'u.id')
            ->join('guardian_wards as gw', 'adm_prospectives.user_id', '=', 'gw.ward_user_id')
            ->join('adm_admission_batches as bh', 'adm_prospectives.admission_batch_id', '=', 'bh.id')
            ->join('adm_admissions as adm', 'bh.admission_id', '=', 'adm.id')
            ->select('adm_prospectives.*', 'u.*', 'gw.guardian_user_id', 'adm_prospectives.user_id as pr_userid', 'u.id as uuid', 'bh.status as batch_status')
            ->where([
                'bh.id' => $batchid,
                'bh.status' => 'open',
                'gw.guardian_user_id' =>  $authUserId
            ])
            ->get();
        return $applicants;
    }

    /**
     * Function to get applicants under a specific guardian
     */
    public function guardian_applicant_details_by_subschool($authUserId)
    {


        $applicants = Prospective::leftJoin('users as u', 'adm_prospectives.user_id', '=', 'u.id')
            ->join('guardian_wards as gw', 'adm_prospectives.user_id', '=', 'gw.ward_user_id')
            ->join('adm_admission_batches as bh', 'adm_prospectives.admission_batch_id', '=', 'bh.id')
            ->join('adm_admissions as adm', 'bh.admission_id', '=', 'adm.id')
            ->select('adm_prospectives.*', 'u.*', 'gw.guardian_user_id', 'adm_prospectives.user_id as pr_userid', 'u.id as uuid', 'bh.status as batch_status')
            ->where([
                'adm.sub_school_id' => $this->subschool_id,
                'bh.status' => 'open',
                'gw.guardian_user_id' =>  $authUserId
            ])
            ->get();
        return $applicants;
    }


    /**
     * Function to get athe details of a specific application batch
     */
    private function application_batch_details($batchid)
    {

        $details = AdmissionBatch::join('adm_admissions as adm', 'adm_admission_batches.admission_id', '=', 'adm.id')
            ->join('sub_schools as sub', 'adm.sub_school_id', '=', 'sub.id')
            ->join('sessions as ses', 'adm.session_id', '=', 'ses.id')
            ->join('programmes as prog', 'adm.programme_id', '=', 'prog.id')
            ->leftJoin('adm_pay_schedules as aps', 'aps.admission_batch_id', '=', 'adm_admission_batches.id')
            ->select([
                'adm_admission_batches.*',
                'adm_admission_batches.id as batchid',
                'adm.*', 'sub.*', 'ses.sesname',
                'adm_admission_batches.status as batch_status',
                'prog.prog_name', 'aps.pay_stage'
            ])
            ->where('adm_admission_batches.id', $batchid)
            ->first();
        return $details;
    }

    /**
     * Function to get the details of a specific application batch by the userid of the applicant
     */
    private function application_batch_details_by_applicant($userid)
    {

        $details = AdmissionBatch::join('adm_admissions as adm', 'adm_admission_batches.admission_id', '=', 'adm.id')
            ->join('sub_schools as sub', 'adm.sub_school_id', '=', 'sub.id')
            ->join('sessions as ses', 'adm.session_id', '=', 'ses.id')
            ->join('programmes as prog', 'adm.programme_id', '=', 'prog.id')
            ->join('adm_prospectives as pro', 'adm_admission_batches.id', '=', 'pro.admission_batch_id')
            ->leftJoin('adm_pay_schedules as aps', 'aps.admission_batch_id', '=', 'adm_admission_batches.id')
            ->select([
                'adm_admission_batches.*',
                'adm_admission_batches.id as batchid',
                'adm.*', 'sub.*', 'ses.sesname',
                'adm_admission_batches.status as batch_status',
                'prog.prog_name', 'aps.pay_stage'
            ])
            ->where('pro.user_id', $userid)
            ->first();
        return $details;
    }

    /**
     * Method to display all open admissions
     */
    public function open_admissions()
    {
        //
        $admission = AdmissionBatch::join('adm_admissions as adm', 'adm_admission_batches.admission_id', '=', 'adm.id')
            ->join('sub_schools as sub', 'adm.sub_school_id', '=', 'sub.id')
            ->join('sessions as ses', 'adm.session_id', '=', 'ses.id')
            ->join('programmes as prog', 'adm.programme_id', '=', 'prog.id')
            ->select(['adm_admission_batches.*', 'adm_admission_batches.id as batchid', 'adm.*', 'sub.sub_sch_name', 'sub.id', 'ses.sesname', 'prog.prog_name'])
            ->where('adm_admission_batches.status', 'open')
            ->get();
        return $admission;
    }

    /**
     * Method to display all open admissions fo a particular subschool
     */
    public function get_open_admissions_by_subschool()
    {
        //
        $admission = AdmissionBatch::join('adm_admissions as adm', 'adm_admission_batches.admission_id', '=', 'adm.id')
            ->join('sub_schools as sub', 'adm.sub_school_id', '=', 'sub.id')
            ->join('sessions as ses', 'adm.session_id', '=', 'ses.id')
            ->join('programmes as prog', 'adm.programme_id', '=', 'prog.id')
            ->select(['adm_admission_batches.*', 'adm_admission_batches.id as batchid', 'adm.*', 'sub.sub_sch_name', 'sub.id', 'ses.sesname', 'prog.prog_name'])
            ->where(['adm_admission_batches.status' => 'open', 'adm.sub_school_id' => $this->subschool_id])
            ->get();
        return $admission;
    }

    /**
     * Method to process parent details
     */
    public function process_parent(Request $request, $id)
    {

        // dd(222);

        //get application batch details
        $batch_details = $this->application_batch_details($id);
        $applicants = [];

        //form field validation
        $validatedData = $request->validate([
            'fname' => 'required',
            'lname' => 'required',
            'phone' => 'required',
            'sex' => 'required'
        ]);

        //check if parent account exists
        $guardian = User::where(['phone' => $request->input('phone')])
            ->join('guardians as g', 'users.id', '=', 'g.user_id')
            ->first();


        if ($guardian == null) {

            $validateData = $request->validate([
                $request->input('email') == '' ? '' : 'email' => 'unique:users|max:255',
                'phone' => 'required|unique:users|max:255',
            ]);

            $post_data = array(
                'fname' => $request->input('fname'),
                'lname' => $request->input('lname'),
                'mname' => $request->input('mname'),
                'phone' => $request->input('phone'),
                'sex' => $request->input('sex'),
                'address' => $request->input('address'),
                'image' => 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848',
                'password' => bcrypt('12345'),
            );

            if ($request->filled('email')) {
                $post_data['email'] = $request->input('email');
            }

            // save new parent record into the database
            $created_user = User::create($post_data);

            //add the newly created user into the guradian table
            if ($created_user) {
                $created_parent = Guardian::create([
                    'user_id' => $created_user->id,
                ]);

                activity()
                    ->withProperties([
                        'firstname' => $request->input('fname'),
                        'lastname' => $request->input('lname'),
                        'middlename' => $request->input('mname'),
                        'email' => $request->input('email'),
                        'phone' => $request->input('phone'),
                        'sex' => $request->input('sex'),
                    ])
                    ->log('Parent account created in' . tenant('tenant_name') . 'on application form');
            }


            session(['current_sub_school' => $batch_details['sub_school_id']]);

            //Log user in automatically
            Auth::loginUsingId($created_user->id, true);

            return Redirect::route('admission.application.form', $id);
        } else {

            session(['current_sub_school' => $batch_details['sub_school_id']]);

            //Log user in automatically
            Auth::loginUsingId($guardian->user_id, true);

            return Redirect::route('admission.application.form', $id);
        }
    }

    /**
     * Method to create new prospective and update the details if the user already exists
     */
    public function create_prospective(Request $request)
    {

        if (!is_null($request->input('guardian_user_id'))) {

            //form field validation
            $validatedData = $request->validate([
                'fname' => 'required',
                'lname' => 'required',
                // 'mname' => 'required',
                'dob' => 'required',
                'sex' => 'required',

            ]);
            // save new applicant  record into the user table
            $create_user = User::firstOrNew(array('id' => $request->input('uuid')));

            $create_user->fname = $request->input('fname');
            $create_user->lname = $request->input('lname');
            $create_user->mname = $request->input('mname');
            $create_user->sex = $request->input('sex');
            $create_user->dob = $request->input('dob');
            $create_user->image = 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848';
            $create_user->password = bcrypt('12345');

            $create_user->save();

            $subschid = $request->input('sub_school_id');
            $class = Classes::whereHas('division', function ($q) use ($subschid) {
                $q->where('sub_school_id', $subschid);
            })->first();
            $prog_class = ProgrammeClass::where('class_id', $class->id)->first();
            $class_desc = ClassDescription::where('program_class_id', $prog_class->id)->first();
            $study_mode = Studymode::first();

            if ($create_user) {
                //add the newly created user into the prospective table
                $created_pro = Prospective::firstOrNew(array('user_id' => $request->input('uuid')));
                $created_pro->user_id = $create_user->id;
                $created_pro->form_number = 0;
                $created_pro->admission_batch_id = $request->input('admission_batch_id');
                $created_pro->intending_programme_id = $request->input('intending_programme_id');
                $created_pro->intending_class_id =  $class->id;
                $created_pro->admitted_programme_id = $request->input('admitted_programme_id');
                $created_pro->study_mode_id = $study_mode->id;
                $created_pro->admitted_class_id =  $class->id;
                $created_pro->admitted_class_description_id = $class_desc->id;
                $created_pro->sub_school_id = $request->input('sub_school_id');

                $created_pro->save();

                ///Check if the form number doesnt have a value yet

                if ($created_pro->form_number == 0) {
                    ///Get teh current admission session
                    $session = Session::where('id', $request->get('id'))->first();

                    //extract the last two digits of the fir year in the session
                    $ses = substr($session->sesname, 2, 2);

                    //  $count_pro = Prospective::join('adm_admission_batches as bat' , 'bat.id' , '=' , 'adm_prospectives.admission_batch_id')
                    //                       ->join('adm_admissions as adm' , 'adm.id' , '=' , 'bat.admission_id')
                    //                       ->where(['adm_prospectives.sub_school_id' => $request->input('sub_school_id'),
                    //                                 'adm.session_id' => $session->id])->get();
                    //  $count = count($count_pro);

                    //  $plus = $count + 1;

                    //Update the form_number with the autogenerated form number
                    $form_no = $ses . '-' . strtotime("now");
                    $pro = Prospective::where('user_id', $create_user->id)->first();
                    $prospective_user = User::where('id', $create_user->id)->first();

                    $pro->update(['form_number' => $form_no]);
                    $prospective_user->update(['user_id' => $form_no]);
                }

                $guardianId = $request->input('guardian_user_id');
                $guardian =  Guardian::where('user_id', $guardianId)->first();

                //Check if there exist any record for the parent/ward
                $check_guardian_wards = DB::table('guardian_wards')->where(['guardian_user_id' => $guardianId, 'ward_user_id' => $create_user->id])->first();

                if ($check_guardian_wards == null) {
                    //Attach ward to parent
                    $guardian_ward = $guardian->myWards()->attach(['ward_user_id' => $create_user->id]);
                }


                $image = '';
                if ($request->image == null) {
                    $image = 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848';
                } else {
                    $check_img = explode(':', $request->image);
                    //return $check_img;
                    if ($check_img[0] == 'http') {
                        $image = $request->image;
                    } else {
                        $dir = 'prospectives/' . 'avatar/';

                        ////////calling the upload image function
                        $result = avatarUpload($request->image, $create_user, $dir);

                        ////check if upload image was successful
                        if ($result['status'] == true) {
                            $image = tenant_asset($dir . $result['imgName']);
                        }
                    }
                }

                $create_user->image = $image;
                $create_user->save();

                return true;
            }
        } else {
            return response()->json(['message' => "Parent Record is not set , please click on the 'Save & Continue' button under the parent section"], 422);
        }
    }
    /**
     * Method to update prospective student's details
     */
    public function update_prospective(Request $request)
    {

        $validatedData = $request->validate([
            'lga_id' => 'required',
            'religion' => 'required',
            'intending_class_id' => 'required',
        ]);

        $user = User::where('id', $request->input('uuid'))->first();
        $prospective = Prospective::where('user_id', $request->input('uuid'))->first();

        $user->lga_id = $request->input('lga_id');
        $user->religion = $request->input('religion');

        $user->save();

        $prospective->intending_class_id = $request->input('intending_class_id');
        $prospective->study_mode_id = $request->input('study_mode_id');
        $prospective->prev_school_name = $request->input('prev_school_name');
        $prospective->prev_school_address = $request->input('prev_school_address');

        $prospective->save();

        activity()->withProperties([
            'Previous USER ID' => $user->user_id, 'New USER ID' => $request->input('uuid'),
            'Previous Religion' => $user->religion, 'New Religion' => $request->input('religion'),
            'Applicant\'s Old Previous School' => $prospective->prev_school_name, 'New status' => $request->input('prev_school_name'),
            'Applicant\'s Old Previous School Address' => $prospective->prev_school_address, 'New status' => $request->input('prev_school_address'),
        ])
            ->log('Updated a Prospective\'s other details');

        return true;
    }

    public function submit_form(Request $request)
    {

        $id = $request->get('id');

        $prospective = Prospective::where('user_id', $request->input('uuid'))->first();
        $admission = AdmissionBatch::where('id', $prospective->admission_batch_id)->first();

        $check_payment = BursaryPaymentTransaction::join('adm_pay_schedules as aps', 'aps.payment_schedule_id', 'bursary_payment_transactions.bursary_schedule_id')
            ->where([
                'aps.admission_batch_id' => $prospective->admission_batch_id,
                'aps.pay_stage' => '0',
                'bursary_payment_transactions.status' => 'APPROVED',
                'bursary_payment_transactions.user_id' => $prospective->user_id
            ])->first();

        if ($admission->require_payment == 'yes' && is_null($check_payment)) {
            return response()->json(['status' => 'error', 'message' => 'Application fee not paid'], 404);
        }

        $prospective->update(['form_submit' => 'yes']);

        activity()->log('Applicant Succesfully Submitted Form');

        return Redirect::route('admission.application.form', $id);
    }

    public function submit_appform(Request $request)
    {

        $id = $request->get('id');

        $prospective = Prospective::where('user_id', $request->input('uuid'))->first();
        $admission = AdmissionBatch::where('id', $prospective->admission_batch_id)->first();

        $check_payment = BursaryPaymentTransaction::join('adm_pay_schedules as aps', 'aps.payment_schedule_id', 'bursary_payment_transactions.bursary_schedule_id')
            ->where([
                'aps.admission_batch_id' => $prospective->admission_batch_id,
                'aps.pay_stage' => '0',
                'bursary_payment_transactions.status' => 'APPROVED',
                'bursary_payment_transactions.user_id' => $prospective->user_id
            ])->first();

        if ($admission->require_payment == 'yes' && is_null($check_payment)) {
            return response()->json(['status' => 'error', 'message' => 'Application fee not paid'], 404);
        }

        $prospective->update(['form_submit' => 'yes']);

        activity()->log('Applicant Succesfully Submitted Form');

        return Redirect::route('app.admission.my_application', $id);
    }

    /**
     * Method to get the details of payment attached to  an application batch
     */
    public function getPaymentDetails($batchid)
    {

        $payment = BursarySchedule::join('adm_pay_schedules as aps', 'aps.payment_schedule_id', '=', 'bursary_schedules.id')
            ->join('bursary_payment_names as pn', 'bursary_schedules.bursary_payment_name_id', '=', 'pn.id')
            ->join('adm_admission_batches as bh', 'bh.id', '=', 'aps.admission_batch_id')
            ->select(
                'pn.name',
                'pn.fee_bearer',
                'bursary_schedules.amount',
                'bursary_schedules.id as id',
                'bursary_schedules.session_term_id',
                'pn.rev_code'
            )
            ->where(['bh.id' => $batchid, 'aps.pay_stage' => '0'])
            ->first();
        return $payment;
    }

    /**
     * Method to get the details of applicant
     */
    public function completedProspectiveDetails($userid)
    {


        $auth = Auth::user();

        $prospective = Prospective::leftJoin('users as u', 'adm_prospectives.user_id', '=', 'u.id')
            ->join('guardian_wards as gw', 'adm_prospectives.user_id', '=', 'gw.ward_user_id')
            ->join('adm_admission_batches as bh', 'adm_prospectives.admission_batch_id', '=', 'bh.id')
            ->join('adm_admissions as adm', 'bh.admission_id', '=', 'adm.id')
            ->leftJoin('state_lgas as sl', 'u.lga_id', '=', 'sl.id')
            ->leftJoin('states as s', 'sl.state_id', '=', 's.id')
            ->select('s.id as state_id', 's.stname', 'sl.id as lga_id', 'sl.lganame', 'adm_prospectives.*', 'adm.curriculum_id', 'u.*', 'gw.guardian_user_id', 'adm_prospectives.user_id as pr_userid', 'u.id as uuid')
            ->where([
                'adm_prospectives.user_id' => $userid,
                'bh.status' => 'open', 'adm_prospectives.form_submit' => 'yes',
                'gw.guardian_user_id' => $auth->id
            ])
            ->first();
        // dd($prospective);
        if (!is_null($prospective)) {
            session(['current_applicant' => $userid]);
        }


        return $prospective;
    }

    /**
     * Method to get the details of applicant that is yet to complete/submit application form
     */
    public function uncompletedProspectiveDetails($batchid)
    {


        $auth = Auth::user();
        $prospective = Prospective::leftJoin('users as u', 'adm_prospectives.user_id', '=', 'u.id')
            ->join('guardian_wards as gw', 'adm_prospectives.user_id', '=', 'gw.ward_user_id')
            ->join('adm_admission_batches as bh', 'adm_prospectives.admission_batch_id', '=', 'bh.id')
            ->join('adm_admissions as adm', 'bh.admission_id', '=', 'adm.id')
            ->leftJoin('state_lgas as sl', 'u.lga_id', '=', 'sl.id')
            ->leftJoin('states as s', 'sl.state_id', '=', 's.id')
            ->select('s.id as state_id', 's.stname', 'sl.id as lga_id', 'sl.lganame', 'adm_prospectives.*', 'adm.curriculum_id', 'u.*', 'gw.guardian_user_id', 'adm_prospectives.user_id as pr_userid', 'u.id as uuid')
            ->where([
                'bh.id' => $batchid,
                'bh.status' => 'open', 'adm_prospectives.form_submit' => 'no',
                'gw.guardian_user_id' => $auth->id
            ])
            ->first();
        if ($prospective == null) {

            $batch = AdmissionBatch::join('adm_admissions as adm', 'adm_admission_batches.admission_id', '=', 'adm.id')
                ->where([
                    'adm_admission_batches.id' => $batchid,
                    'adm_admission_batches.status' => 'open'
                ])
                ->select('adm_admission_batches.id as batchid', 'adm.sub_school_id', 'adm.programme_id')
                ->first();


            $prospective = [
                'fname' => '',
                'lname' => '',
                'mname' => '',
                'dob' => '',
                'sex' => '',
                'image' => '',
                'admission_batch_id' => $batch->batchid,
                'sub_school_id' => $batch->sub_school_id,
                'intending_programme_id' => $batch->programme_id,
                'admitted_programme_id' => $batch->programme_id,
                'guardian_user_id' => $auth->id
            ];
            // dd($prospective);
        }

        return $prospective;
    }

    public function parent_details()
    {

        if (Auth::user()) {
            $auth_user = Auth::user();
            $parent = User::select('users.lname', 'users.mname', 'users.fname', 'users.email', 'users.sex', 'users.phone', 'users.address')->where('id', $auth_user->id)->first();
        } else {
            $parent = [
                'lname' => '',
                'fname' => '',
                'mname' => '',
                'email' => '',
                'sex'   => '',
                'phone' => ''
            ];
        }
        return $parent;
    }

    public function fetch_parent_details_by_phone(Request $request)
    {
        $parent = User::where('phone', $request->phone)->first();

        return $parent;
    }

    //  function to process admission offer acceptance
    public function accept_adm_offer(Request $request)
    {
        try {
            DB::beginTransaction();
            $prospective = Prospective::where('user_id', $request->uuid)->first();

            $prospective->update([
                'accept_admission_offer' => 'yes'
            ]);
            // add student ID to students table in DB
            Student::firstOrCreate([
                'user_id' => $request->uuid
            ]);

            //  get the bursary payment category of a new student
            $bursary_pay_cat = BursaryPaymentCategory::where('code', 'new')->first();

            //  get the first term of the admission session
            //$sess_term_id = SessionTerm::where(['session_id' => $request->input('data')['session_id'], 'term_id' => 1])->first();
            //$sess_term_id = SessionTerm::where(['session_id' => $request->session_id, 'term_id' => 1])->first();
            $sess_term = getActiveTerm($this->subschool_id);

            //  create admitted student details in student registration table
            StudentRegistration::firstOrCreate(
                [
                    'user_id' => $request->user_id,
                    'session_term_id' => $request->admitted_session_term_id,
                    'programme_id' => $request->admitted_programme_id
                ],
                [
                    'study_mod_id' => $request->study_id ? $request->study_id : $request->study_mode_id,
                    'curriculum_id' => $request->curriculum_id,
                    'bursary_payment_category_id' => $bursary_pay_cat->id,
                    'class_description_id' => $request->admitted_class_description_id
                ]
            );

            DB::commit();
            return response()->json(['status' => 'success', 'message' => "Admission offer accepted successfully"], 400);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 400);
        }
    }

    //  function to check application fee payment status and requery
    public function check_application_payment_status($userid, $batchid)
    {
        $check_trans = Prospective::join('adm_pay_schedules as aps', 'adm_prospectives.admission_batch_id', '=', 'aps.admission_batch_id')
            ->join('bursary_schedules as bs', 'bs.id', '=', 'aps.payment_schedule_id')
            ->join('bursary_payment_transactions as bpt1', function ($join) use ($userid) {
                $join->on('bpt1.bursary_schedule_id', '=', 'aps.payment_schedule_id')
                    ->where('bpt1.user_id', $userid);
            })
            ->where(['adm_prospectives.user_id' =>  $userid, 'aps.admission_batch_id' => $batchid])
            ->get();
        if (count($check_trans) > 0) {
            foreach ($check_trans as $key => $value) {
                if ($value->status != 'APPROVED') {
                    $gatewayname = TenantGateway::where('tenant_id', tenant('id'))->with('gateway')->first()->gateway->code;
                    switch ($gatewayname) {
                        case 'auto_credit':
                            $gatewayResponse = verifyAutocreditPayment($value->bulk_orderid, $value->user_id);
                            break;
                        case 'xpress_pay':
                            $gatewayResponse = verifyXpressPay($value->bulk_orderid, $value->user_id);
                            break;
                        default:
                            $gatewayResponse = verifyAutocreditPayment($value->bulk_orderid, $value->user_id);
                    }

                    saveGatewayResponse($gatewayResponse);

                    // $gatewayname = TenantGateway::where('tenant_id', tenant('id'))->with('gateway')->first()->gateway->code;
                    // if($gatewayname == "xpress_pay"){
                    //     return Redirect::route('bursary.payment.info');
                    // } else {
                    //     return true;
                    // }
                }
            }

            $transactions = Prospective::join('adm_pay_schedules as aps', 'adm_prospectives.admission_batch_id', '=', 'aps.admission_batch_id')
                ->join('bursary_schedules as bs', 'bs.id', '=', 'aps.payment_schedule_id')
                ->join('bursary_payment_transactions as bpt1', 'bpt1.bursary_schedule_id', '=', 'bs.id')
                ->where(['bpt1.user_id' =>  $userid, 'aps.admission_batch_id' => $batchid])
                ->get();

            return response()->json($transactions, 220);
        }
    }
}
