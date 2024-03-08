<?php

namespace App\Http\Controllers;

use App\Agent;
use App\Tenant;
use App\Session;
use PDOException;
use Inertia\Inertia;
use App\AgentGateway;
use App\Subscription;
use App\Tenant\School;
use App\TenantGateway;
use App\Tenant\Student;
use App\Tenant\Subject;
use App\Tenant\Programme;
use App\Tenant\SubSchool;
use Illuminate\Http\Request;
use App\Tenant\ProgrammeSubject;
use Illuminate\Support\Facades\DB;
use App\Tenant\StudentRegistration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Mail\MoestAbbreviationCreated;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Artisan;
use Stancl\Tenancy\Database\Models\Domain;
use App\Mail\InstitutionCreatedWelcomeMail;
use App\Mail\InstitutionCreateAccountAdminMail;
use App\SubjectMapping;
use App\SubscriptionTransaction;
use App\Tenant\Bursary\BursaryPaymentCategory;
use App\Tenant\ClassDescription;
use App\Tenant\Curriculum;
use App\Tenant\Classes;
use App\Tenant\SessionTerm;
use App\Tenant\Stage;
use App\Tenant\User;
use Illuminate\Support\Facades\Schema as FacadesSchema;
use Carbon\Carbon;
use PDF;
use App\Tenant\Phet\Client\Activity;
use App\Tenant\Staff;

class OgmoestController extends Controller
{
    public $countArray = [];
    public $onboarded = [];
    public $primarySchool = [];
    public $juniorSchool = [];
    public $seniorSchool = [];
    public $combinedSchool = [];
    public $primarySchoolLive = [];
    public $juniorSchoolLive = [];
    public $seniorSchoolLive = [];
    public $combinedSchoolLive = [];
    public $tenantsInfo = [];

    /**
     *
     */

    public function get_class(Request $request)
    {

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])
            ->post('https://ogsera.ogunstate.gov.ng/api/transfer/get_transfer_class', [
                'regData' => $request->regData,
                'school_code' => $request->school_code
            ]);

        $api_response = $response->json();
        return $api_response;
    }

    public function get_student_details(Request $request)
    {

        // dd($request->all());
        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])
            ->get('https://ogsera.ogunstate.gov.ng/api/transfer/getDetails/' . $request->leaners_id);

        $api_response = $response->json();

        // dd($api_response);
        return $api_response;
    }

    public function create_transfer(Request $request)
    {

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])
            ->post('https://ogsera.ogunstate.gov.ng/api/transfer/create_transfer',  [
                'prev_sch_code' => $request->prev_school_code,
                'current_school_code' => $request->current_school_code,
                'transfer_type' => $request->transfer_type,
                'learner_id' => $request->learners_id,
                'class_school_id' => $request->class_school_id
            ]);

        $api_response = $response->json();

        return $api_response;
    }
    function get_all_session()
    {
        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])

            ->get('https://ogsera.ogunstate.gov.ng/api/all-session-term');


        $api_response = $response->json();
        return $api_response;
    }

    public function get_inward_transfer_history(Request $request)
    {

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])

            ->post('https://ogsera.ogunstate.gov.ng/api/transfer/get_api_transfer/' . $request->school_code, ["filters" => $request->filters]);


        $api_response = $response->json();
        return $api_response;
    }

    public function get_outward_transfer_history(Request $request)
    {

        // dd($request->school_code);

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])

            ->post('https://ogsera.ogunstate.gov.ng/api/transfer/get_api_transfer_outward_history/' . $request->school_code, ["session_term_id" => ($request->filters && $request->filters['session_term_id'])]);


        $api_response = $response->json();

        return $api_response;
    }

    public function get_transfer_analytics(Request $request)
    {

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])

            ->get('https://ogsera.ogunstate.gov.ng/api/transfer/get_api_transfer_analytic/' . $request->school_code, ["filters" => $request->filters]);


        $api_response = $response->json();
        return $api_response;
    }

    public function release_student(Request $request)
    {

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])

            ->post('https://ogsera.ogunstate.gov.ng/api/transfer/release_student', [
                "user_id" => $request->user_id,
                "school_code" => $request->school_code
            ]);


        $api_response = $response->json();
        return $api_response;
    }

    public function decline_student(Request $request)
    {

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])

            ->post('https://ogsera.ogunstate.gov.ng/api/transfer/decline_student', [
                "user_id" => $request->user_id,
                "school_code" => $request->school_code
            ]);


        $api_response = $response->json();
        return $api_response;
    }

    public function add_to__class(Request $request)
    {
        // dd($request->all());
        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])

            ->post('https://ogsera.ogunstate.gov.ng/api/transfer/add_to_class', [
                "school_code" => $request->school_code,
                "class_school_id" => $request->class_school_id,
            ]);


        $api_response = $response->json();

        // dd($api_response['data']);
        $string2 = $api_response['data']['programme_code'];

        $string = $api_response['data']['class_name'];

        // dd($string, $string2);

        if ($string2 == 'JS') {
            $new_code = 'JSS';
        } else if ($string2 == 'SS_SCIENCE') {
            $new_code = 'SSS_SCIENCE';
        } else if ($string2 == 'SS_HUMANITIES') {
            $new_code = 'SSS_HUMANITIES';
        } else if ($string2 == 'SS_BUSINESS') {
            $new_code = 'SSS_BUSINESS';
        } else if ($string2 == 'SS_TECHNOLOGY') {
            $new_code = 'SSS_TECHNOLOGY';
        } else if ($string2 == 'KG') {
            $new_code = 'NUR';
        } else if ($string2 == 'CRE') {
            $new_code = 'KG';
        } else if ($string2 == 'PRY') {
            $new_code = 'PRY';
        } else {
            $new_code = $string2;
        }

        if ($string == 'CRECHE 1') {
            $new_class_name = 'CRECHE1';
        } else if ($string == 'CRECHE 2') {
            $new_class_name = 'CRECHE2';
        } else if ($string == 'KG 1') {
            $new_class_name = 'KG1';
        } else if ($string == 'KG 2') {
            $new_class_name = 'KG2';
        } else if ($string == 'JSS 1') {
            $new_class_name = 'JSS1';
        } else if ($string == 'JSS 2') {
            $new_class_name = 'JSS2';
        } else if ($string == 'JSS 3') {
            $new_class_name = 'JSS3';
        } else if ($string == 'SSS 1') {
            $new_class_name = 'SSS1';
        } else if ($string == 'SSS 2') {
            $new_class_name = 'SSS2';
        } else if ($string == 'SSS 3') {
            $new_class_name = 'SSS3';
        } else if ($string == 'NUR 1') {
            $new_class_name = 'NUR1';
        } else if ($string == 'NUR 2') {
            $new_class_name = 'NUR2';
        } else if ($string == 'PRY 1') {
            $new_class_name = 'PRY1';
        } else if ($string == 'PRY 2') {
            $new_class_name = 'PRY2';
        } else if ($string == 'PRY 3') {
            $new_class_name = 'PRY3';
        } else if ($string == 'PRY 4') {
            $new_class_name = 'PRY4';
        } else if ($string == 'PRY 5') {
            $new_class_name = 'PRY5';
        } else if ($string == 'PRY 6') {
            $new_class_name = 'PRY6';
        } else {
            $new_class_name = substr($string, 0, 3) . " " . substr($string, -1);
        }



        $class_basic_to_add = DB::table('programmes')->join('program_class', 'program_class.program_id', 'programmes.id')
            ->join('classes', 'classes.id', 'program_class.class_id')
            ->join('class_descriptions', 'class_descriptions.program_class_id', 'program_class.id')
            ->where('programmes.prog_code', $new_code)
            ->where('classes.class_name', $new_class_name)
            ->get();

        dd($class_basic_to_add);


        $subschid = Cookie::get('current_sub_school');

        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;

        $student_details = [
            'fname' => $request->fname,
            'lname' => $request->lname,
            'mname' => $request->mname,
            'sex' => $request->sex,
            'dob' => $request->dob,
            'image' => $request->image,
            'address' => null,
            'lga_id' => null,
            'password' => bcrypt('12345'),
            'religion' => null
        ];

        // Check if a user with the same details already exists
        $existing_user = User::where([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'sex' => $request->sex,
            'dob' => $request->dob,

        ])->first();

        // if ($existing_user) {
        // User already exists, return a message to the frontend
        // return response()->json(['message' => 'User already exist in the school'], 422);
        // } else {
        // User does not exist, create a new entry
        if ($existing_user) {
            // User already exists, return a message to the frontend
            return response()->json(['message' => 'User already exists in the school'], 422);
        }


        $created_user = User::create($student_details);

        // dd($created_user);
        $existing_student = Student::where('user_id', $created_user->id)->exists();

        if (!$existing_student) {
            Student::Create([
                'user_id' => $created_user->id,
                'birth_cert_no' => NULL,
                'physically_challenged' => $request->physically_challenged ? $request->physically_challenged : 'no',
                'challenges_value' => $request->challenge_values && count($request->challenge_values) > 0 ? json_encode($request->challenge_values) : NULL,
                'lga_of_birth_id' => NULL,
                'learner_id' => $request->learnerId
            ]);
        }


        $ses_term = getActiveTerm($subschid);

        $ses_term_id = $ses_term->id;                                                       //  get active session-term ID
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term 
        $active_curr = Curriculum::where(['status' => 'active', 'sub_school_id' => $subschid])->get();
        $prog_id = $class_basic_to_add->pluck('program_id');
        $class_id = $class_basic_to_add->pluck('class_id');
        $class_name = $class_basic_to_add->pluck('class_name');
        $arm_name = $class_basic_to_add->pluck('arm_name');
        $prog_name = $class_basic_to_add->pluck('prog_name');
        $student_prog_id = $prog_id[0];
        $student_class_id = $class_id[0];
        $student_class_name = $class_name[0];
        $student_arm_name = $arm_name[0];
        $student_prog_name = $prog_name[0];

        $existing_registration = StudentRegistration::where('user_id', $created_user->id)->exists();

        if (!$existing_registration) {

            $ses_term = getActiveTerm($subschid);

            $active_curr = Curriculum::where(['status' => 'active', 'sub_school_id' => $subschid])->get();

            StudentRegistration::Create([
                'user_id' => $created_user->id,
                'study_mod_id' => 1,
                'session_term_id' => $ses_term_id,
                'curriculum_id' => $active_curr[0]->id,
                'programme_id' => $prog_id[0],
                'class_description_id' => $student_class_id,
                'bursary_payment_category_id' => 2,
            ]);
        }

        activity()
            ->performedOn($created_user)
            ->withProperties([
                'Student ID' => $ses_term->id,
                'firstname' => $request->fname,
                'lastname' => $request->lname,
                'middlename' => $request->mname,
                'email' => null,
                'phone' => null,
                'sex' => $request->sex,
                'D.O.B' => $request->dob,
                'address' => null,
                'religion' => null,
                'lga' => null,
                'state' => null,
                'Active curriculum' => $active_curr[0]->curname,
                'Class' => $student_class_name . ' ' . $student_arm_name,
                'programme' => $student_prog_name,
                'studymode' => null,
                'session-term' => $ses_term_name
            ])
            ->log('Created a new Student via School Transfer at ' . $subschoolname . ' for ' . $ses_term_name);
        // }

        return response()->json(['student' => $created_user]);
    }

    public function add_to_class(Request $request)
    {
        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])

            ->post('https://ogsera.ogunstate.gov.ng/api/transfer/add_to_class', [
                "school_code" => $request->school_code,
                "class_school_id" => $request->class_school_id,
            ]);


        $api_response = $response->json();

        $subschid = Cookie::get('current_sub_school');
        $sess_term = getActiveTerm($subschid);
        $bursary_pay_cat = BursaryPaymentCategory::where('code', 'new')->first();
        $curriculum =  Curriculum::where('curname', 'Curriculum 1')->first();
        $active_curr = Curriculum::where(['status' => 'active', 'sub_school_id' => $subschid])->get();


        $importStudents = [];

        if ($api_response && $api_response['status'] === true) {
            try {
                $reg = $api_response['data'];
                $string2 = $reg['programme_code'];
                $string = $reg['class_name'];


                if ($string2 == 'JS') {
                    $new_code = 'JSS';
                } else if ($string2 == 'SS_SCIENCE') {
                    $new_code = 'SSS_SCIENCE';
                } else if ($string2 == 'SS_HUMANITIES') {
                    $new_code = 'SSS_HUMANITIES';
                } else if ($string2 == 'SS_BUSINESS') {
                    $new_code = 'SSS_BUSINESS';
                } else if ($string2 == 'SS_TECHNOLOGY') {
                    $new_code = 'SSS_TECHNOLOGY';
                } else if ($string2 == 'KG') {
                    $new_code = 'NUR';
                } else if ($string2 == 'CRE') {
                    $new_code = 'KG';
                } else {
                    $new_code = $string2;
                }


                if ($string == 'CRECHE 1') {
                    $new_class_name = 'CRECHE1';
                } else if ($string == 'CRECHE 2') {
                    $new_class_name = 'CRECHE2';
                } else if ($string == 'KG 1') {
                    $new_class_name = 'KG1';
                } else if ($string == 'KG 2') {
                    $new_class_name = 'KG2';
                } else if ($string == 'JSS 1') {
                    $new_class_name = 'JSS1';
                } else if ($string == 'JSS 2') {
                    $new_class_name = 'JSS2';
                } else if ($string == 'JSS 3') {
                    $new_class_name = 'JSS3';
                } else if ($string == 'SSS 1') {
                    $new_class_name = 'SSS1';
                } else if ($string == 'SSS 2') {
                    $new_class_name = 'SSS2';
                } else if ($string == 'SSS 3') {
                    $new_class_name = 'SSS3';
                } else if ($string == 'NUR 1') {
                    $new_class_name = 'NUR1';
                } else if ($string == 'NUR 2') {
                    $new_class_name = 'NUR2';
                } else if ($string == 'PRY 1') {
                    $new_class_name = 'PRY1';
                } else if ($string == 'PRY 2') {
                    $new_class_name = 'PRY2';
                } else if ($string == 'PRY 3') {
                    $new_class_name = 'PRY3';
                } else if ($string == 'PRY 4') {
                    $new_class_name = 'PRY4';
                } else if ($string == 'PRY 5') {
                    $new_class_name = 'PRY5';
                } else if ($string == 'PRY 6') {
                    $new_class_name = 'PRY6';
                } else {
                    $new_class_name = substr($string, 0, 3) . " " . substr($string, -1);
                }


                $class_descriptions = ClassDescription::join('program_class as pc', 'pc.id', 'class_descriptions.program_class_id')
                    ->join('programmes as prog', 'prog.id', 'pc.program_id')
                    ->join('classes as cls', 'cls.id', 'pc.class_id')

                    ->where(['prog.prog_code' => $new_code, 'cls.class_name' => $new_class_name])
                    ->first();


                if ($class_descriptions) {

                    $subschid = Cookie::get('current_sub_school');
                    $subschoolname
                        = SubSchool::where('id', $subschid)->first()->sub_sch_name;

                    $student_details = [
                        'fname' => $request->fname,
                        'lname' => $request->lname,
                        'mname' => $request->mname,
                        'sex' => $request->sex,
                        'dob' => $request->dob,
                        'image' => $request->image,
                        'address' => null,
                        'lga_id' => null,
                        'password' => bcrypt('12345'),
                        'religion' => null
                    ];

                    $existing_user = User::where([
                        'fname' => $request->fname,
                        'lname' => $request->lname,
                        'sex' => $request->sex,
                        'dob' => $request->dob,

                    ])->first();


                    if ($existing_user) {
                        return response()->json(['message' => 'User already exists in the school'], 422);
                    } else {
                        $user = User::create($student_details);;
                    }


                    $existing_student = Student::where('user_id', $user->id)->exists();

                    if (!$existing_student) {

                        $student = Student::firstOrCreate(
                            [
                                'user_id' => $user->id,
                            ],
                            ['learner_id' => $request->learner_id]
                        );
                    }

                    $existing_registration = StudentRegistration::where('user_id', $user->id)->exists();

                    if (!$existing_registration) {
                        StudentRegistration::firstOrCreate(
                            [
                                'user_id' => $user->id,
                                'session_term_id' => $sess_term->id,
                                'programme_id' => $class_descriptions->program_id
                            ],
                            [
                                'study_mod_id' => 1,
                                'curriculum_id' => $curriculum->id,
                                'bursary_payment_category_id' => $bursary_pay_cat->id,
                                'class_description_id' => $class_descriptions->id,
                                'sync_status' => 'yes'
                            ]
                        );
                    }


                    $class_name
                        = $class_descriptions->class_name;
                    $arm_name
                        = $class_descriptions->arm_name;
                    $prog_name
                        = $class_descriptions->prog_name;
                    $ses_term = getActiveTerm($subschid);
                    $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term 



                    activity()
                        ->performedOn($user)
                        ->withProperties([
                            'Student ID' => $sess_term->id,
                            'firstname' => $request->fname,
                            'lastname' => $request->lname,
                            'middlename' => $request->mname,
                            'email' => null,
                            'phone' => null,
                            'sex' => $request->sex,
                            'D.O.B' => $request->dob,
                            'address' => null,
                            'religion' => null,
                            'lga' => null,
                            'state' => null,
                            'Active curriculum' => $active_curr[0]->curname,
                            'Class' => $class_name . ' ' . $arm_name,
                            'programme' => $prog_name,
                            'studymode' => null,
                            'session-term' => $ses_term_name
                        ])
                        ->log('Created a new Student via School Transfer at ' . $subschoolname . ' for ' . $ses_term_name);
                }
                // }

                return $importStudents;
                // return response()->json(['student' => $created_user]);


            } catch (\Throwable $th) {
                return response()->json(["message" => $th->getMessage()], 400);
            }
        } else {
            return response()->json(["message" => 'An error occured. Please, try again'], 400);
        }
    }

    public function edit_transfer(Request $request)
    {

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])
            ->post('https://ogsera.ogunstate.gov.ng/api/transfer/edit_class_transfer',  [
                'current_school_code' => $request->current_school_code,
                'learner_id' => $request->learner_id,
                'class_school_id' => $request->class_school_id
            ]);

        $api_response = $response->json();

        return $api_response;
    }

    public function store_ogsera_tenant(Request $request)
    {
        $validatedData = $request->validate([]);

        $messages = [];

        $customAttributes = [
            'tenant_name' => 'Institution Name',
            'tenant_short_name' => 'Institution Short name',
            'admin_lname' => 'Admin Last name',
            'admin_fname' => 'Admin First Name',
            'lga_id' => 'Local Gov\'t',
        ];

        $validator = $request->validate([
            'tenant_name' => 'required',
            'tenant_short_name' => 'required|unique:tenants',
            'admin_email' => 'required',
            'admin_phone' => 'required',
            'admin_lname' => 'required',
            'admin_fname' => 'required',
            'address' => 'required',
            'state' => 'required',
            'lga_id' => 'required',
            'school_code' => 'required'
        ]);

        $current_landlord_session = Session::where('is_current', 'yes')->first();

        if (empty($current_landlord_session)) {
            return response()->json(['status' => 'error', 'message' => 'Current Session could not be identify kindly set this or contact the super Admin to set this in the session management area'], 400);
        }

        $super_agent = Agent::without('tenants')->where('org_title', 'OGMOEST')->first();

        $validatedData = $request->input();
        $validatedData['id'] = strtolower($this->RemoveSpecialChar($validatedData['tenant_short_name']));
        $validatedData['agent_id'] = $super_agent->id;
        $validatedData['tenant_short_name'] = strtolower($this->RemoveSpecialChar($validatedData['tenant_short_name']));
        $validatedData['plan'] = 'basic';
        $validatedData['session_id'] = $current_landlord_session->id;
        $validatedData['color'] =  json_encode(['bodycolor' => 'default', 'headcolor' => 'default', 'sidecolor' => 'default']);
        $domain1 = strtolower($this->RemoveSpecialChar($validatedData['tenant_short_name'])) . '.' . $request->getHost();

        // $domain2 = strtolower($this->RemoveSpecialChar($validatedData['tenant_short_name'])) . '.moest.ogunstate.gov.ng';
        $tenant = Tenant::create($validatedData);

        $tenant->domains()->create(['domain' => $domain1]);
        // $tenant->domains()->create(['domain' => $domain2]);

        $shortname = $this->RemoveSpecialChar($validatedData['tenant_short_name']);
        $this->activate_tenant($tenant->id);
        $new_t = $tenant->with('domains')->where('id', $this->RemoveSpecialChar($validatedData['tenant_short_name']))->first();

        if ($new_t) {
            $this->create_gateway($request->all());
            Mail::to($new_t->admin_email)->queue(new InstitutionCreatedWelcomeMail($new_t));
            Mail::to(config('mail.admin.address'))->queue(new InstitutionCreateAccountAdminMail($new_t));
            // Mail::to("edutams_moest@ogunstate.gov.ng")
            //         ->cc(config('mail.admin.address'))
            //         ->queue(new MoestAbbreviationCreated($shortname, $request->tenant_name));
            return response()->json(['status' => true, 'data' => $new_t], 200);
        }
        return response()->json(['status' => false, 'data' => []], 200);
    }

    // Function to remove the spacial
    public function RemoveSpecialChar($str)
    {
        $res = str_replace(['\'', '"', ',', ';', '<', '>', '/', '#', '+', '(', ')', '$', '~', '`', '@', ':', '*', '?', '<', '>', '{', '}', '-', '_', '^', '%', '!', ' '], '', $str);

        // Returning the result
        return $res;
    }

    /**
     * activate tenant (school)
     */
    public function activate_tenant($tenant_id)
    {
        $t = Artisan::call('tenants:seed', [
            '--tenants' => [$tenant_id]
        ]);
        if ($t == 0) {
            Tenant::where('id', $tenant_id)->update([
                'status' => 'active'
            ]);
        }
        Artisan::call('cache:clear');
        return Artisan::output();
    }

    //  create payment gateway for school
    public function create_gateway($data)
    {
        $gateway = TenantGateway::firstOrNew([
            'tenant_id' => $data['tenant_short_name']
        ]);

        $gateway->gateway_merchant_id = 'MC3872546';
        $gateway->gateway_public_key = 'PUB_DEMO_AC62DAAE009A98C';
        $gateway->gateway_private_key = 'PRI_DEMO_AC62DAAE009A98F';
        $gateway->currency = 'NGN';
        $gateway->gateway_id = 1;
        $gateway->save();

        return true;

        // $formData = array(
        //     'api_token' =>  env('AUTO_CREDIT_API_TOKEN'),
        //     'first_name' => $data['tenant_name'],
        //     'last_name' => $data['tenant_short_name'],
        //     'email' => $data['admin_email'],
        //     'password' => 'password',
        //     'business_name' => $data['tenant_name'],
        //     'phone' => $data['admin_phone'],
        //     'bvn' => '123456789000',
        //     'business_email' => $data['admin_email'],
        //     'business_phone' => $data['admin_phone'],
        //     'business_address' => "Ogun state Ministry of Education, Science and Technology, Abeokuta",
        //     'account_no' => '0123940564',
        //     'bank_code' => '035',
        //     'website' => $data['tenant_short_name'].'moest.ogunstate.gov.ng'
        // );

        // $curl = curl_init();
        // curl_setopt_array($curl, array(
        //     CURLOPT_URL => "https://test.creditpay.ng/api/create/merchant",
        //     CURLOPT_RETURNTRANSFER => true,
        //     CURLOPT_ENCODING => "",
        //     CURLOPT_MAXREDIRS => 10,
        //     CURLOPT_TIMEOUT => 0,
        //     CURLOPT_FOLLOWLOCATION => true,
        //     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //     CURLOPT_CUSTOMREQUEST => "POST",
        //     CURLOPT_POSTFIELDS => $formData,
        // ));

        // $createAutoCreditAct = curl_exec($curl);
        // $createAutoCreditAct= json_decode($createAutoCreditAct, true);
        // curl_close($curl);
        // if ($createAutoCreditAct['success'] != true) {
        //     return response()->json(['message' =>  'Payment Gateway Error, Contact admin.'], 422);
        // }

        // if ($createAutoCreditAct['success'] == true) {
        //     $gateway = TenantGateway::firstOrNew([
        //         'tenant_id' => $data['tenant_short_name']
        //     ]);

        //     $gateway->gateway_merchant_id = $createAutoCreditAct['requestBody']['merchant']['merchant_id'];
        //     $gateway->gateway_public_key = $createAutoCreditAct['requestBody']['merchant']['public_key'];
        //     $gateway->gateway_private_key = $createAutoCreditAct['requestBody']['merchant']['private_key'];
        //     $gateway->currency = 'NGN';
        //     $gateway->gateway_id = 1;
        //     $gateway->save();

        //     return true;
        // }
    }

    //  Learners View Index
    public function learners_index()
    {
        return Inertia::render('App/Ogsera/Learners/Index.vue');
    }
    public function request_lin(Request $request)
    {
        $root = $request->root();
        $ogsera_url =  config('ogsera.url');

        // dd($request->students);
        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])
            // https://ogsera.ogunstate.gov.ng/api/webhook/c12001
            ->post('https://ogsera.ogunstate.gov.ng/api/lin_manager/request_lin', [
                'sch_code' => $request->sch_code,
                'students' => $request->students,
                'webhook_url' => $root . '/ogsera/learners/process-webhook'
            ]);

        $api_response = $response->json();

        activity()->log('requested lin for students');
        // if ($api_response['status'] === true) {
        try {
            if ($api_response && isset($api_response['data']['successful']) && count($api_response['data']['successful']) > 0) {
                // foreach ($api_response['data']['successful'] as $created_students) {
                //     Student::where('user_id', $created_students['api_uuid'])->update([
                //         'name_verification_status' => 'verified'
                //     ]);
                // }
            } else if ($api_response && isset($api_response['data']['error'])) {
                throw new \Exception($api_response['data']['error']);
            }
            return response()->json(['status' => true, 'data' => $api_response], 200);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()], 400);
        }
    }

    public function setWebhook(Request $request, $school_code)
    {
        $root = $request->root();
        $ogsera_url =  config('ogsera.url');

        try {
            $response = Http::post("$ogsera_url/api/webhook/$school_code", [
                'school_webhook' => $root . '/ogsera/learners/process-webhook'
            ]);
            $api_response = $response->json();
            return $api_response;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function processWebhook(Request $request)
    {
        $school_url = $request->getHost();
        $school_abbrv = explode('.', $school_url)[0];
        $tenant = tenant::find($school_abbrv);
        tenancy()->initialize($tenant);
        $data = $request->getContent();

        // $logFile = storage_path('logs/webhooksentdata.json');
        // file_put_contents($logFile, $data . PHP_EOL, FILE_APPEND);

        // Assuming the response is in JSON format, you can decode it.
        $webhookData = json_decode($data, true);

        // Extract the necessary data from the response
        $learnerId = $webhookData['learner_id'];
        $appUuid = $webhookData['api_uuid'];
        $linStatus = $webhookData['status'];
        $is_verified = $webhookData['is_verified'];
        $rejection_reason = $webhookData['reason'];

        // Update the student's record in the database based on the learner_id
        $student = Student::where('user_id', $appUuid)->first();

        if ($student) {
            // Update the student's status and other fields
            $student->learner_id = $learnerId;
            $student->lin_status = $linStatus;
            $student->name_verification_status = $is_verified == 'true' ? 'verified' : 'pending';
            $student->rejection_reason  = is_null($rejection_reason) ? NULL : $rejection_reason;

            $student->save();
        } else {
            // Student not found in the database, handle this case accordingly
            return response()->json(['message' => 'Student not found'], 404);
        }

        // Return a response to acknowledge the update
        return response()->json(['message' => 'Student record updated successfully'], 200);
    }

    public function lin_generation_index(Request $request)
    {
        return Inertia::render('App/Ogsera/LinGeneration/Index.vue');
    }

    public function get_lin_student(Request $request)
    {
        // get current sub-school Id
        $subschid = Cookie::get('current_sub_school');
        $sesterm = getActiveTerm($subschid);

        $classes = Classes::join('divisions', 'classes.division_id', 'divisions.id')
            ->where([
                'divisions.sub_school_id' => $subschid,
                'divisions.div_code' => 'PRY'
            ])
            ->orderBy('classes.order', 'ASC')
            ->first();
        $pry_1_class_id = $classes ? $classes->id : 0;

        $students = Student::join('student_registrations as sr', 'sr.user_id', '=', 'students.user_id')
            ->join('session_terms as st', 'st.id', '=', 'sr.session_term_id')
            ->join('users', 'students.user_id', '=', 'users.id')
            // ->join('programmes', 'programmes.id', '=', 'sr.programme_id')
            // ->join('divisions', 'divisions.id', '=', 'programmes.division_id')
            // ->join('class_descriptions', 'class_descriptions.id', '=', 'sr.class_description_id')
            // ->join('program_class', 'program_class.id', '=', 'program_class.class_id')
            ->select(
                'students.*',
                'users.fname',
                'users.lname',
                'users.mname',
                'users.user_id',
                'users.image',
                'users.sex',
                'users.dob',
                'users.id as id',
                'users.lga_id'
            )
            // ->groupBy('students.user_id')
            ->where(['st.sub_school_id' => $subschid, 'students.status' => 'student', 'sr.session_term_id' => $sesterm->id])
            // ->whereIn('divisions.div_code', ['CRE', 'KG', 'NUR',])
            // ->where('program_class.class_id', '!=', $pry_1_class_id)
            ->orderBy('users.lname', 'ASC')
            ->orderBy('users.fname', 'ASC');

        if ($request->has('filters')) {
            //todo: query for filters
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $students = $students->where(function ($query) use ($searchData) {
                    $query->orWhere('users.lname', 'like', "%{$searchData}%")
                        ->orWhere('users.fname', 'like', "%{$searchData}%")
                        ->orWhere('users.mname', 'like', "%{$searchData}%")
                        ->orWhere('users.user_id', 'like', "%{$searchData}%");
                });
            }


            if (!is_null($request->input('filters.status'))) {
                $searchData = $request->input('filters.status');
                $students = $students->where('lin_status', $searchData);
            }
        }

        $totalStudents = Student::join('student_registrations as sr', 'sr.user_id', '=', 'students.user_id')
            ->join('session_terms as st', 'st.id', '=', 'sr.session_term_id')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->select('students.*', 'users.fname', 'users.lname', 'users.mname', 'users.user_id', 'users.image')
            ->groupBy('students.user_id')
            ->where(['st.sub_school_id' => $subschid, 'students.status' => 'student', 'sr.session_term_id' => $sesterm->id])
            ->get();

        $totalStudentsWithoutLin = Student::join('student_registrations as sr', 'sr.user_id', '=', 'students.user_id')
            ->join('session_terms as st', 'st.id', '=', 'sr.session_term_id')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->select('students.*', 'users.fname', 'users.lname', 'users.mname', 'users.user_id', 'users.image')
            ->groupBy('students.user_id')
            ->where(['st.sub_school_id' => $subschid, 'students.status' => 'student', 'sr.session_term_id' => $sesterm->id])
            ->whereNull('students.learner_id')->get();

        $totalStudentsWithLin = Student::join('student_registrations as sr', 'sr.user_id', '=', 'students.user_id')
            ->join('session_terms as st', 'st.id', '=', 'sr.session_term_id')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->select('students.*', 'users.fname', 'users.lname', 'users.mname', 'users.user_id', 'users.image')
            ->groupBy('students.user_id')
            ->where(['st.sub_school_id' => $subschid, 'students.status' => 'student', 'sr.session_term_id' => $sesterm->id])
            ->whereNotNull('students.learner_id')->get();

        $students = $students->whereNull('students.learner_id')->paginate(30);

        foreach ($students as $key => $student) {
            $student->base_img = getBase64ImageAttribute($student->image);
        }

        return response()->json([
            'total' => count($totalStudents),
            'data' => $students,
            'student_with_lin' => count($totalStudentsWithLin),
            'student_without_lin' => count($totalStudentsWithoutLin)
        ]);
    }

    //  Teachers View Index
    public function teachers_index()
    {
        return Inertia::render('App/Ogsera/Teachers/SyncTeachers.vue');
    }

    // Sync registration to OGSERA
    public function registration_index()
    {
        return Inertia::render('App/Ogsera/RegisteredStudents/SyncRegistered.vue');
    }


    public function create_entry($code, $sess_term)
    {
        $id = Cookie::get('current_sub_school');
        $subschool = SubSchool::with(['school', 'lgas'])->where('id', $id)->first();

        // Get certificate info on OGSERA
        $schoolCertInfo = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Accept' => 'application/json, text/plain, */*'
        ])->post(config('ogsera.url') . "/api/edutams/certificate", [
            // ])->post("http://edumoest.test/api/edutams/certificate", [
            'schoolCode' =>  $code
        ]);

        $Apidata = json_decode($schoolCertInfo->body(), true);
        $createdAt = Carbon::parse($Apidata['created_at']);
        if ($Apidata["student_count_per_class"]) {
            $studentCount = gettype($Apidata["student_count_per_class"]) == 'array' ? $Apidata["student_count_per_class"] :
                json_decode($Apidata["student_count_per_class"]);
            $ct = (array)($studentCount);
        } else {
            $ct = null;
        }

        $schoolcategory = "";
        if (count($Apidata["school"])) {
            if ($Apidata["school"]["school_type_id"] == 1) {
                $schoolcategory = "Primary Education Department";
            } else {
                $schoolcategory = "Secondary Education Department";
            }
        }
        $data = [
            "school_name" => $subschool->sub_sch_name,
            "school_address" => $subschool->sub_sch_address,
            "school_lga" => $subschool->lgas->lganame,
            "school_code" => $code,
            "date" => $createdAt->format('M d, Y'),
            "schoolcategory" => $schoolcategory,
            "studentcount" => $ct,
            'total_students' => $Apidata["no_of_students"],
            'teachers_count' => $Apidata["no_of_teachers"]
        ];

        $pdf = PDF::chunkLoadView('<html-separator/>', 'certificate.pdf', $data);
        return $pdf->stream('document.pdf');
    }

    public function certificate_download()
    {
        $pdf = PDF::loadView('certificate.certificate');
        return $pdf->stream('document.pdf');
    }

    //Fetch All Moest SUbjects
    public function ogmoest_subjects()
    {
        return Inertia::render('App/Ogsera/SubjectMapping/Index.vue');
    }

    // fetch all learners
    public function get_ogsera_learners(Request $request)
    {
        // get current sub-school Id
        $subschid = Cookie::get('current_sub_school');

        // get Active session-term
        // $ses_term = getActiveTerm($subschid)->id;

        $students = Student::join('student_registrations as sr', 'sr.user_id', '=', 'students.user_id')
            ->join('users as u', 'students.user_id', '=', 'u.id')
            ->join('session_terms as st', 'st.id', '=', 'sr.session_term_id')
            ->select(
                'u.id',
                'u.fname',
                'u.lname',
                'u.mname',
                'u.email',
                'u.phone',
                'u.sex',
                'u.dob',
                'u.image',
                'u.address',
                'u.lga_id',
                'u.religion',
                'u.user_id',
                'students.learner_id',
                'students.status'
            )
            ->where(['st.sub_school_id' => $subschid]);

        if ($request->has('filters')) {
            //todo: query for filters
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $students->where('u.lname', 'like', "%{$searchData}%")
                    ->orWhere('u.fname', 'like', "%{$searchData}%")
                    ->orWhere('u.mname', 'like', "%{$searchData}%")
                    ->orWhere('u.email', 'like', "%{$searchData}%")
                    ->orWhere('u.phone', 'like', "%{$searchData}%")
                    ->orWhere('u.user_id', 'like', "%{$searchData}%");
            }
        }
        return $students->distinct()->orderBy('lname')->get();
    }

    public function fetch_subjects(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');


        $fetch_Subjects = ProgrammeSubject::leftJoin('subjects', 'subjects.id', 'programme_subject.subject_id')
            ->leftJoin('programmes as pr', 'pr.id', 'programme_subject.programme_id')
            ->leftJoin('divisions as div', 'div.id', 'pr.division_id')
            ->select(
                'programme_subject.*',
                'programme_subject.id as prog_subj_id',
                'subjects.*',
                'pr.prog_name',
                'pr.division_id',
                'div.div_name',
                'div.div_code'
            );


        $fetchSubjectsAndProgrammes = $fetch_Subjects->distinct()->orderBy('subject_name')->get();

        foreach ($fetchSubjectsAndProgrammes as $value) {

            $subschid = Cookie::get('current_sub_school');

            $SubjectMapping = SubjectMapping::firstOrNew([
                'moest_prog_subject_id' => $value['prog_subj_id'],
                'moest_prog_id' => $value['programme_id']
            ]);
            $SubjectMapping->moest_prog_subject_id = $value['prog_subj_id'];
            $SubjectMapping->moest_prog_id = $value['programme_id'];
            $SubjectMapping->sub_school_id = $subschid;



            $SubjectMapping->save();
        }

        $SubjectMapping = SubjectMapping::leftJoin('programme_subject', 'programme_subject.id', 'subject_mappings.moest_prog_subject_id')
            ->leftJoin('subjects', 'subjects.id', 'programme_subject.subject_id')
            ->leftJoin('programmes as pr', 'pr.id', 'subject_mappings.moest_prog_id')
            ->leftJoin('divisions as div', 'div.id', 'pr.division_id')
            ->select(
                'subject_mappings.*',
                'subject_mappings.id as sm_id',
                'subjects.subject_name',
                'pr.*',
                'pr.prog_name',
                'pr.division_id',
                'div.div_name',
                'div.div_code'
            );


        if ($request->has('filters')) {
            //todo: query for filters
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $SubjectMapping->where('subjects.subject_name', 'like', "%{$searchData}%");
            }
            if (!is_null($request->input('filters.programme'))) {
                $searchData = $request->input('filters.programme');
                $SubjectMapping->where('pr.id', $searchData);
            }
        }

        return $SubjectMapping->distinct()->orderBy('subject_name')->get();
    }

    public function subject_to_map(Request $request)
    {

        $SubjectMapping = SubjectMapping::leftJoin('programme_subject', 'programme_subject.id', 'subject_mappings.moest_prog_subject_id')
            ->leftJoin('subjects', 'subjects.id', 'programme_subject.subject_id')
            ->leftJoin('programmes as pr', 'pr.id', 'subject_mappings.moest_prog_id')
            ->leftJoin('divisions as div', 'div.id', 'pr.division_id')
            ->select(
                'subject_mappings.*',
                'subject_mappings.id as sm_id',
                'subjects.subject_name',
                'pr.*',
                'pr.prog_name',
                'pr.division_id',
                'div.div_name',
                'div.div_code'
            );


        if ($request->has('filters')) {
            //todo: query for filters
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $SubjectMapping->where('subjects.subject_name', 'like', "%{$searchData}%");
            }
            if (!is_null($request->input('filters.programme'))) {
                $searchData = $request->input('filters.programme');
                $SubjectMapping->where('pr.id', $searchData);
            }
        }

        return $SubjectMapping->distinct()->orderBy('subject_name')->get();
    }

    public function save_subj_mapping(Request $request)
    {


        $subschid = Cookie::get('current_sub_school');
        foreach ($request->data as $value) {
            $SubjectMapping = SubjectMapping::firstOrNew([
                'moest_prog_subject_id' => $value['moest_prog_subject_id'],
                'moest_prog_id' => $value['moest_prog_id']
            ]);
            $SubjectMapping->moest_prog_subject_id = $value['moest_prog_subject_id'];
            $SubjectMapping->moest_prog_id = $value['moest_prog_id'];


            if (array_key_exists("ogsera_school_prog_subject_id", $value)) {

                $SubjectMapping->ogsera_school_prog_subject_id = $value['ogsera_school_prog_subject_id'];
            }

            $SubjectMapping->sub_school_id = $subschid;

            $SubjectMapping->save();
        }
    }

    // function to generate learner ID
    public function generate_learner_id()
    {
        // get current sub-school Id
        $subschid = Cookie::get('current_sub_school');
        $app = Student::join('student_registrations as sr', 'sr.user_id', '=', 'students.user_id')
            ->join('session_terms as st', 'st.id', '=', 'sr.session_term_id')
            ->select('students.*')
            ->groupBy('students.user_id')
            ->whereNull('students.learner_id')
            ->where(['st.sub_school_id' => $subschid]);

        $students = $app->get();

        foreach ($students as $student) {
            generate_number($student);
        }

        if ($students) {
            activity()->log('Generated Learners ID for All Students');
        }

        return true;
    }

    public function fetch_programme(Request $request)
    {

        // $fetch_Programme = Programme::all();

        $fetch_Programme = DB::table('programmes')
            ->select('programmes.*')
            ->get();

        return $fetch_Programme;
    }

    // function to fetch registered students for a selected or set of selected class
    public function show_reg_students(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');

        //Get unsubmited result
        $unsyncedClasses =  DB::table('student_registrations as sr')
            ->join('programmes as p', 'sr.programme_id', '=', 'p.id')
            ->join('class_descriptions as cd', 'cd.id', '=', 'sr.class_description_id')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            ->join('divisions as d', 'c.division_id', '=', 'd.id')
            ->select('c.class_name')
            ->where(['d.sub_school_id' => $subschid, 'sr.sync_status' => 'no', 'sr.session_term_id' => $request->input('filters.sessTermId')])
            ->groupBy('c.class_name')
            ->orderBy('c.class_name')
            ->get();

        $unsyncedStaffs =  DB::table('staff as s')
            ->join('users as u', 's.user_id', '=', 'u.id')
            ->join('model_has_roles as mhr', 's.user_id', '=', 'mhr.model_id')
            ->join('roles as r', 'mhr.role_id', '=', 'r.id')
            ->select('u.id as id', 'u.lname', 'u.mname', 'u.fname', 'u.user_id', 's.*')
            ->where([
                'r.name' => 'staff', 'r.sub_school_id' => $subschid,
                'sync_status' => 'no', 'staff_status' => 'active'
            ])
            ->get();

        $reg_students = DB::table('student_registrations as sr')
            ->join('studymodes as sm', 'sr.study_mod_id', '=', 'sm.id')
            ->join('programmes as p', 'sr.programme_id', '=', 'p.id')
            ->join('class_descriptions as cd', 'cd.id', '=', 'sr.class_description_id')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            ->join('divisions as d', 'c.division_id', '=', 'd.id')
            ->join('bursary_payment_categories as bc', 'sr.bursary_payment_category_id', '=', 'bc.id')
            ->join('users as u', 'sr.user_id', '=', 'u.id')
            ->join('session_terms as st', 'st.id', '=', 'sr.session_term_id')
            ->join('sessions as ss', 'ss.id', '=', 'st.session_id')
            ->join('terms as tm', 'tm.id', '=', 'st.term_id')
            ->join('students as std', 'std.user_id', 'sr.user_id')
            ->select(
                'u.fname',
                'u.lname',
                'u.mname',
                'u.email',
                'u.phone',
                'u.sex',
                'u.dob',
                'u.image',
                'std.learner_id',
                'std.birth_cert_no',
                'std.lga_of_birth_id',
                'std.physically_challenged',
                'std.challenges_value',
                'u.address',
                'u.lga_id',
                'u.religion',
                'u.user_id',
                'u.id',
                'sm.studymode_name',
                'p.prog_name',
                'p.prog_code',
                'c.class_name',
                'cd.arm_name',
                'sr.class_description_id',
                'bc.name as pay_category',
                'sr.id as student_reg_id',
                'bc.id as pay_cat_id',
                'ss.sesname',
                'tm.term_name',
                'sr.session_term_id as sess_term_id',
                'sr.programme_id',
                'sr.id as reg_id',
                'sr.sync_status'
            )
            ->where([
                'st.sub_school_id' => $subschid, 'sr.session_term_id' => $request->input('filters.sessTermId'),
                'std.status' => 'student'
            ]);

        // check if filters are being selected
        if ($request->has('filters')) {

            // check if filter is by Programme
            if (!is_null($request->input('filters.progId'))) {
                $reg_students->where(['sr.programme_id' => $request->input('filters.progId'), 'd.sub_school_id' => $subschid]);
            }

            // check if filter is by class description
            if (!is_null($request->input('filters.classId'))) {
                $reg_students->where(['c.id' => $request->input('filters.classId'), 'd.sub_school_id' => $subschid]);
            }

            // check if filter is by text search field
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $reg_students->where([['u.lname', 'like', "%$searchData%"], ['d.sub_school_id', $subschid]])
                    ->orWhere([['u.fname', 'like', "%$searchData%"], ['d.sub_school_id', $subschid]])
                    ->orWhere([['u.mname', 'like', "%$searchData%"], ['d.sub_school_id', $subschid]])
                    ->orWhere([['u.user_id', 'like', "%$searchData%"], ['d.sub_school_id', $subschid]]);
            }
        }

        return response()->json([
            'data' => $reg_students->orderBy('u.lname')->get(), 'unsynced' => $unsyncedClasses,
            'unsyncedStaff' => $unsyncedStaffs
        ]);
    }

    // function to send student registration to ogsera
    public function sync_registration_to_ogsera(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $subschool = SubSchool::where('id', $subschid)->first();
        $school = School::join('sub_schools as subch', 'schools.id', 'subch.school_id')
            ->where('subch.id', $subschid)->first();
        $tenant = Tenant::where('id', $school->sch_title)->first();
        $school_code = $subschool->school_state_code ? $subschool->school_state_code : $tenant->school_code;
        $reg_data = $request->input('regStudents');

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
        ])
            ->post('https://ogsera.ogunstate.gov.ng/api/edutams/registration/sync', [
                'schoolCode' => $school_code,
                'registrationData' => $reg_data,
                'ogseraClassId' => $request->ogseraClassId
            ]);
        $api_response = $response->json();
        if ($api_response && $api_response['status'] === true) {
            try {
                foreach ($api_response['student'] as $key => $value) {
                    StudentRegistration::join('students as std', 'std.user_id', 'student_registrations.user_id')
                        ->where(['std.learner_id' => $value, 'student_registrations.session_term_id' => $reg_data[0]['sess_term_id']])->update(['student_registrations.sync_status' => 'yes']);
                }

                if ($api_response && $api_response['status'] === true) {
                    activity()->log('Synced Registration For' . $reg_data[0]['class_name'] .  ' Students');
                }

                return $api_response;
            } catch (\Throwable $th) {
                return response()->json(['status' => false, 'error' => $th->getMessage()], 400);
            }
        } else {
            return response()->json(['status' => false, 'error' => $api_response], 400);
        }
    }

    //  function to fetch staff for ogsera sync
    public  function fetch_staff(Request $request)
    {
        $subSchoolId = Cookie::get('current_sub_school');
        $school = tenant('id');

        //Get unsynced staff
        $analytics =  DB::table('staff as s')
            ->join('users as u', 's.user_id', '=', 'u.id')
            ->join('model_has_roles as mhr', 's.user_id', '=', 'mhr.model_id')
            ->join('roles as r', 'mhr.role_id', '=', 'r.id')
            ->select(
                DB::raw("SUM(CASE WHEN sync_status = 'yes' THEN 1 ELSE 0 END) AS TOTAL_SYNC,
                                        SUM(CASE WHEN u.user_id IS NULL THEN 1 ELSE 0 END) AS WITHOUT_ID,
                                        SUM(CASE WHEN u.user_id IS NOT NULL THEN 1 ELSE 0 END) AS WITH_ID")
            )
            ->where([
                'r.name' => 'staff', 'r.sub_school_id' => $subSchoolId, 'sync_status' => 'no',
                's.staff_status' => 'active'
            ])
            ->first();

        //Get unsynced staff
        $unsyncedStaffs =  DB::table('staff as s')
            ->join('users as u', 's.user_id', '=', 'u.id')
            ->join('model_has_roles as mhr', 's.user_id', '=', 'mhr.model_id')
            ->join('roles as r', 'mhr.role_id', '=', 'r.id')
            ->leftJoin('teacher_qualifications as tq', function ($q) {
                $q->on('tq.user_id', 's.user_id');
                $q->where('tq.is_highest', 'yes');
            })
            ->select(
                'u.id as id',
                'u.lname',
                'u.mname',
                'u.fname',
                'u.user_id',
                's.*',
                'u.lga_id',
                'u.sex',
                'u.phone',
                'u.address',
                'u.email',
                'u.image',
                'u.dob',
                'tq.qualification_id',
                'tq.year',
                DB::raw("CONCAT('$school','_',u.user_id) as staff_id")
            )
            ->where([
                'r.name' => 'staff', 'r.sub_school_id' => $subSchoolId, 's.sync_status' => 'no',
                's.staff_status' => 'active'
            ])
            ->get();

        //Get staff with staff ID
        // $withId =  DB::table('staff as s')
        //                     ->join('users as u', 's.user_id', '=', 'u.id')
        //                     ->join('model_has_roles as mhr', 's.user_id', '=', 'mhr.model_id')
        //                     ->join('roles as r', 'mhr.role_id', '=', 'r.id')
        //                     ->select('u.id', 'u.lname', 'u.mname', 'u.fname', 'u.user_id')
        //                     ->where(['r.name' => 'staff', 'r.sub_school_id' => $subSchoolId])
        //                     ->whereNotNull('u.user_id')
        //                     ->count();

        //Get staff without staff ID
        // $withoutId =  DB::table('staff as s')
        //                     ->join('users as u', 's.user_id', '=', 'u.id')
        //                     ->join('model_has_roles as mhr', 's.user_id', '=', 'mhr.model_id')
        //                     ->join('roles as r', 'mhr.role_id', '=', 'r.id')
        //                     ->select('u.id', 'u.lname', 'u.mname', 'u.fname', 'u.user_id')
        //                     ->where(['r.name' => 'staff', 'r.sub_school_id' => $subSchoolId])
        //                     ->whereNull('u.user_id')
        //                     ->count();

        $staffs = DB::table('staff as s')
            ->join('users as u', 's.user_id', '=', 'u.id')
            ->join('model_has_roles as mhr', 's.user_id', '=', 'mhr.model_id')
            ->join('roles as r', 'mhr.role_id', '=', 'r.id')
            ->leftJoin('teacher_qualifications as tq', function ($q) {
                $q->on('tq.user_id', 's.user_id');
                $q->where('tq.is_highest', 'yes');
            })
            ->select(
                'u.id',
                'u.lname',
                'u.mname',
                'u.fname',
                'u.user_id',
                'u.email',
                'u.dob',
                'tq.qualification_id',
                'tq.year',
                'u.phone',
                'u.sex',
                'u.image',
                's.sync_status',
                's.*',
                'u.address',
                'u.lga_id',
                'u.user_id as stf_id',
                DB::raw("CONCAT('$school','_',u.user_id) as staff_id")
            )
            ->where(['r.name' => 'staff', 'r.sub_school_id' => $subSchoolId, 's.staff_status' => 'active']);


        if ($request->has('filters')) {
            //todo: query for filters
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $staffs->where('u.lname', 'like', "%{$searchData}%")
                    ->orWhere('u.fname', 'like', "%{$searchData}%")
                    ->orWhere('u.mname', 'like', "%{$searchData}%")
                    ->groupBy('id');
            }
        }

        return response()->json([
            'data' => $staffs->orderBy('u.lname')->get(),
            'unsynced' => $unsyncedStaffs, 'analytics' => $analytics,
            // 'withId' => $withId, 
            // 'withoutId' => $withoutId, 
        ]);
    }

    public function sync_staff_to_ogsera(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $subschool = SubSchool::where('id', $subschid)->first();
        $school = School::join('sub_schools as subch', 'schools.id', 'subch.school_id')
            ->where('subch.id', $subschid)->first();
        $tenant = Tenant::where('id', $school->sch_title)->first();
        $school_code = $subschool->school_state_code ? $subschool->school_state_code : $tenant->school_code;
        $teacher_data = $request->all();

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])
            ->post(config('ogsera.url') . '/api/edutams/teacher/sync', [
                'school_code' => $school_code,
                'teacherData' => $teacher_data
            ]);
        $api_response = $response->json();
        if (isset($api_response['status']) && $api_response['status'] === true) {
            try {
                foreach ($api_response['teacher']['created_user'] as $key => $value) {
                    Staff::where('user_id', $value['user_id'])->update(['sync_status' => 'yes']);
                }
                foreach ($api_response['teacher']['duplicate'] as $key => $value) {
                    Staff::where('user_id', $value['user_id'])->update(['sync_status' => 'yes']);
                }

                if ($api_response && $api_response['status'] === true) {
                    activity()->log('Synced Teachers record');
                }

                return $api_response;
            } catch (\Throwable $th) {
                return response()->json(['status' => false, 'error' => $api_response], 400);
            }
        } else {
            return response()->json(['status' => false, 'data' => $api_response], 400);
        }
    }

    public function sync_principal_to_ogsera(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $subschool = SubSchool::where('id', $subschid)->first();
        $school = School::join('sub_schools as subch', 'schools.id', 'subch.school_id')
            ->where('subch.id', $subschid)->first();
        $tenant = Tenant::where('id', $school->sch_title)->first();
        $school_code = $subschool->school_state_code ? $subschool->school_state_code : $tenant->school_code;
        $school_head = $request->id;

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])
            ->post(config('ogsera.url') . '/api/edutams/make-school-head', [
                'school_code' => $school_code,
                'staff_id' => $school_head
            ]);
        $api_response = $response->json();

        if ($api_response && $api_response['message'] == 'Operation Successful') {
            try {
                activity()->log('Synced School Head record');

                return true;
            } catch (\Throwable $th) {
                return response()->json(['status' => false, 'error' => $th->getMessage()], 400);
            }
        } else {
            return response()->json(['status' => false], 400);
        }
    }

    public function delete_tanant_if_error(Request $request)
    {
        try {
            $short_name = $request->tenant_short_name;
            $database_name = 'edutams_saas_db_' . $short_name;
            Domain::where('tenant_id', $short_name)->delete();
            Subscription::where('tenant_id', $short_name)->delete();
            $tenant = Tenant::where('id', $short_name)->delete();

            if ($tenant) {
                FacadesSchema::getConnection()->getDoctrineSchemaManager()->dropDatabase("`{$database_name}`");
            }


            // Tenant::where('id', $short_name)->delete();
            // DB::statement("DROP DATABASE IF EXISTS {$database_name}");
            return 'success';
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }


    // check if school has active subscription
    public function check_school_subscription($session_term = null)
    {
        $subschid = Cookie::get('current_sub_school');
        if ($session_term == null) {
            $sess_term = getActiveTerm($subschid);
        } else {
            $sess_term = SessionTerm::where('id', $session_term)->first();
        }

        $term_id = $sess_term->term->id;

        $school = School::first();

        $check_subscription = Subscription::where([
            'tenant_id' => $school->sch_title, 'sub_school_id' => $subschid,
            'session_id' => $sess_term->session->id,
            'term_id' => $term_id
        ])
            ->where('amount', '>', 0)->first();

        return $check_subscription;
    }
    //  update admin email from ogsera
    public function update_admin_email(Request $request)
    {
        $school_abbrv = $request->schoolAbbreviation;
        $email = $request->adminEmail;

        $check_tenant =  Tenant::where('id', $school_abbrv)->first();

        if ($check_tenant) {
            tenancy()->initialize($check_tenant->id);
            $user = User::where('is_admin', 2)->update([
                'email' => $email
            ]);
            return response()->json(['status' => 'true', 'data' =>  $user], 200);
        } else {
            return response()->json(['status' => 'false', 'message' => 'Error updating admin email'], 400);
        }
    }

    //  get school profiling stats
    public function get_profiling_stats(Request $request)
    {
        try {
            $schools = Tenant::join('state_lgas as lg', 'lg.id', 'tenants.lga_id')
                ->select(DB::raw('distinct(tenants.school_code)'), 'tenants.*', 'lg.lganame')
                ->where('lg.state_id', 27)
                ->where('tenants.status', 'active')
                ->groupBy('tenants.school_code')
                ->whereNotNull('tenants.school_code');
            if ($request->has('filters')) {
                if (!is_null($request->input('filters.lga'))) {
                    $schools->where('tenants.lga_id', $request->input('filters.lga'));
                }

                if (!is_null($request->input('filters.school_type_id'))) {
                    $schools->where('school_type', $request->input('filters.school_type_id'));
                }

                if (!is_null($request->input('filters.search'))) {
                    $search = $request->input('filters.search');

                    $schools->where('tenant_name', 'LIKE', '%{$search}%')
                        ->orWhere('tenant_short_name', 'LIKE', '%{$search}%');
                }
            }
            $schools->chunk(500, function ($tenants) {
                foreach ($tenants as $tenant) {
                    $tenant->run(function () use ($tenant) {
                        $live = Stage::where('status', 'live')->first();
                        $status = $live ? 'Completed' : 'Not Completed';

                        $this->tenantsInfo[] = [
                            "name" => $tenant->tenant_name,
                            "lga" => $tenant->lganame,
                            "status" => $status,
                            'schoolCode' => $tenant->school_code,
                            'phone' => $tenant->admin_phone,
                            'email' => $tenant->admin_email
                        ];


                        $onboard_analysis = Stage::select(DB::raw("COUNT(stages.id) AS 'TOTAL_ONBOARDED',
                            SUM(stages.status = 'live') AS 'TOTAL_LIVE',

                            SUM(sub.sub_sch_type = 1) AS 'TOTAL_PRY',
                            SUM(sub.sub_sch_type = 1 AND stages.status = 'live') AS 'TOTAL_PRY_LIVE',

                            SUM(sub.sub_sch_type = 2) AS 'TOTAL_JUN',
                            SUM(sub.sub_sch_type = 2 AND stages.status = 'live') AS 'TOTAL_JUN_LIVE',

                            SUM(sub.sub_sch_type = 3) AS 'TOTAL_SEC',
                            SUM(sub.sub_sch_type = 3 AND stages.status = 'live') AS 'TOTAL_SEC_LIVE',

                            SUM(sub.sub_sch_type = 4) AS 'TOTAL_COMB',
                            SUM(sub.sub_sch_type = 4 AND stages.status = 'live') AS 'TOTAL_COMB_LIVE'
                        "))
                            ->join('sub_schools as sub', 'sub.id', 'stages.sub_school_id')
                            ->get();

                        array_push($this->countArray, $onboard_analysis[0]['TOTAL_LIVE']);
                        array_push($this->onboarded, $onboard_analysis[0]['TOTAL_ONBOARDED']);
                        array_push($this->primarySchool, $onboard_analysis[0]['TOTAL_PRY']);
                        array_push($this->juniorSchool, $onboard_analysis[0]['TOTAL_JUN']);
                        array_push($this->seniorSchool, $onboard_analysis[0]['TOTAL_SEC']);
                        array_push($this->combinedSchool, $onboard_analysis[0]['TOTAL_COMB']);
                        array_push($this->primarySchoolLive, $onboard_analysis[0]['TOTAL_PRY_LIVE']);
                        array_push($this->juniorSchoolLive, $onboard_analysis[0]['TOTAL_JUN_LIVE']);
                        array_push($this->seniorSchoolLive, $onboard_analysis[0]['TOTAL_SEC_LIVE']);
                        array_push($this->combinedSchoolLive, $onboard_analysis[0]['TOTAL_COMB_LIVE']);
                    });
                }
            });
            return response()->json([
                'Total_schools' => array_sum($this->onboarded),
                'Total_Live_schools' => array_sum($this->countArray),
                'Total_PRY_schools' => array_sum($this->primarySchool),
                'Total_JUN_schools' => array_sum($this->juniorSchool),
                'Total_SEC_schools' => array_sum($this->seniorSchool),
                'Total_COMB_schools' => array_sum($this->combinedSchool),
                'Total_PRY_Live_schools' => array_sum($this->primarySchoolLive),
                'Total_JUN_Live_schools' => array_sum($this->juniorSchoolLive),
                'Total_SEC_Live_schools' => array_sum($this->seniorSchoolLive),
                'Total_COMB_Live_schools' => array_sum($this->combinedSchoolLive),
                'Tenant_info' => $this->tenantsInfo
            ]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function fetch_phet_analytics()
    {
        try {
            Tenant::chunk(500, function ($tenants) {
                foreach ($tenants as $tenant) {
                    $tenant->run(function () {
                        $phet_count = Activity::sum('watch_count');
                        array_push($this->countArray, $phet_count);
                    });
                }
            });
            return response()->json([
                'Total_phet_count' => array_sum($this->countArray),
            ]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function Index()
    {
        return Inertia::render('App/Ogsera/StudentTransfer/Index');
    }
}
