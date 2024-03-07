<?php

namespace App\Http\Controllers\Agent;

use App\Agent;
use App\Http\Controllers\Controller;
use App\Mail\InstitutionCreateAccountAdminMail;

use App\Mail\InstitutionCreatedWelcomeMail;
use App\Session;
use App\Subscription;
use App\Tenant;
use App\Tenant\Bursary\BursaryPaymentCategory;
use App\Tenant\ClassDescription;
use App\Tenant\Curriculum;
use App\Tenant\School;
use App\Tenant\Stage;
use App\Tenant\State;
use App\Tenant\Student;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use App\Tenant\User;
use App\TenantGateway;
use Doctrine\DBAL\Schema\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema as FacadesSchema;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Stancl\Tenancy\Database\Models\Domain;

class TenantController extends Controller
{
    /**
     * Show Admin Dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $schStat = $this->getSchStat();

        return Inertia::render('Agent/Tenant/Index', ['schStat' => $schStat]);
    }

    public function tenantSubschools(Request $request, $id)
    {
        //$id = request()->segment(count(request()->segments()));
        //dd($id);
        //$sub_school = SubS

        return Inertia::render('Agent/Tenant/SubSchools', ['sch_title' => $id]);
    }

    /**
     * get subschools in school
     */
    public function getTenantSubschools(Request $request, $id)
    {
        $tenant = Tenant::find($id);
        tenancy()->initialize($tenant);

        $subschol = SubSchool::whereHas('school', function (Builder $query) use ($id) {
            $query->where('sch_title', $id);
        })->with(['school', 'stage'])->paginate(10);

        return $subschol;
    }

    /**
     * update subscription method
     */
    public function updateSubscriptionMethod(Request $request)
    {
        $tenant = Tenant::find($request->tenant);
        tenancy()->initialize($tenant);

        $sub_sch = SubSchool::where('id', $request->subId)->first();

        $sub_sch->subscription_method = $request->subMethod;

        if ($request->subMethod == 'plan') {
            $sub_sch->subscription_amount = null;
        } else {
            $sub_sch->subscription_amount = $request->subAmount;
        }


        $sub_sch->save();

        return true;
    }


    /**
     * this get the agent data
     */
    public function get_tenants(Request $request)
    {
        $tenants = Tenant::with(['state_lga', 'tenantGateway.gateway'])
            ->with(['agent' => function ($query) {
                $query->without('tenants');
            }])
            ->with(['domains' => function ($query) {
                // $query->where('domain', 'like', '%.edutams.net');
            }]);

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.state_id'))) {
                $tenants->where('state_lga.state.state_id', $request->input('filters.level'));
            }

            if (!is_null($request->input('filters.lga_id'))) {
                $tenants->where('lga_id', $request->input('filters.lga_id'));
            }

            if (!is_null($request->input('filters.agent_id'))) {
                $tenants->where('agent_id', $request->input('filters.agent_id'));
            }

            if (!is_null($request->input('filters.from')) && !is_null($request->input('filters.to'))) {
                $tenants->whereBetween('tenants.created_at', [
                    $request->input('filters.from'),
                    $request->input('filters.to')
                ]);
            }

            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $tenants->where('tenant_name', 'like', "%{$searchData}%");
            }
        }

        if (Auth::user()->access_level > 1) {
            $tenants->where('agent_id', Auth::user()->id);
            $tenants->orWhereIn('agent_id', Agent::without('tenants')->where('referer', Auth::user()->id)->pluck('id'));
        }

        return $tenants->orderBy('created_at', 'DESC')->limit(10)->paginate(10);
    }


    /**
     * Get tenant full info
     */
    public function get_tenant_details(Request $request, $id)
    {
        return Tenant::with('domains')->where('id', $id)->first();
    }


    public function get_domain(Request $request)
    {
        return Domain::where('tenant_id', $request->get('id'))->get();
    }

    public function getStat()
    {
        if (Auth::user()->access_level == 1) {
            $total_schools = Tenant::count();
            $my_schools = Tenant::where('agent_id', '=', Auth::user()->id)->count();
            $active_schools = Tenant::where('status', '=', 'active')->count();
            $inactive_schools = Tenant::whereIn('status', ['inactive', 'pending'])->count();
        } else {
            $total_schools = Tenant::count();
            $my_schools = Tenant::where('agent_id', '=', Auth::user()->id)->count();
            $active_schools = Tenant::where('id', Auth::user()->id)
                ->where('status', '=', 'active')->count();
            $inactive_schools = Tenant::where('agent_id', Auth::user()->id)
                ->whereIn('status', ['inactive', 'pending'])->count();
        }

        $data = [
            ["schools_count" => $total_schools, 'status' => 'Total'],
            ["schools_count" => $my_schools, 'status' => 'My Registered'],
            ["schools_count" => $active_schools, 'status' => 'Active'],
            ["schools_count" => $inactive_schools, 'status' => 'Inactive'],
        ];

        Auth::user()->access_level == 1 ? '' : array_splice($data, 0, 1);


        return response()->json(['data' => $data], 200);
    }

    /**
     * Create new tenant function
     */
    public function create_tenant(Request $request)
    {
        $messages = [];
        $module = null;

        $customAttributes = [
            'tenant_name' => 'Institution Name',
            'tenant_short_name' => 'Institution Short name',
            'admin_lname' => 'Admin Last name',
            'admin_fname' => 'Admin First Name',
            'lga_id' => 'Local Gov\'t',
        ];

        $validator = $request->validate([
            'tenant_name' => 'required|max:255',
            'tenant_short_name' => 'required|unique:tenants',
            'admin_email' => 'required',
            'admin_phone' => 'required',
            'admin_lname' => 'required',
            'admin_fname' => 'required',
            'address' => 'required',
            'lga_id' => 'required',
        ], $messages, $customAttributes);

        $current_landlord_session = Session::where('is_current', 'yes')->first();

        if (empty($current_landlord_session)) {
            return Redirect::route('agent.tenant')->with('error', 'Current Session could not be identify kindly set this or contact the super Admin to set this in the session management area');
        }

        $color = array("headcolor" => $request->input('headcolor'), "sidecolor" => $request->input('sidecolor'), "bodycolor" => $request->input('bodycolor'));

        $validatedData = $request->input();
        if ($request->payModuleType == 'mini') {
            $module = ['mini_pay'];
            $module = json_encode($module);
        }

        $validatedData['id'] = $validatedData['tenant_short_name'];
        $validatedData['agent_id'] = Auth::user()->id;
        $validatedData['plan'] = 'basic';
        $validatedData['color'] = json_encode($color);
        $validatedData['session_id'] = $current_landlord_session->id;
        $domain = strtolower($this->RemoveSpecialChar($validatedData['tenant_short_name'])) . '.' . $request->getHost();
        $validatedData['modular'] = $module;

        $tenant = Tenant::create($validatedData);

        $tenant->domains()->create(['domain' => $domain]);

        $new_t = $tenant->with('domains')->where('id', $this->RemoveSpecialChar($validatedData['tenant_short_name']))->first();

        Mail::to($tenant->admin_email)->queue(new InstitutionCreatedWelcomeMail($new_t));
        Mail::to(config('mail.admin.address'))
            ->cc("info@edutams.net")
            ->bcc(["sales@edutams.net"])
            ->queue(new InstitutionCreateAccountAdminMail($new_t));


        return Redirect::route('agent.tenant')->with('success', 'School account created successfully. A welcome email has been sent to the school admin Email Address');
    }

    /**
     * Update school details method
     */
    public function update_tenant(Request $request)
    {
        $tenant = Tenant::
        where('tenants.id', $request->input('id'))->first();
        $module = null;

        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|max:255',
            'phone' => 'required',
            'lname' => 'required',
            'fname' => 'required',
            'address' => 'required'
        ]);

        if ($request->payModuleType == 'mini') {
            $module = ['mini_pay'];
            $module = json_encode($module);
        }
        
        $tenant->update([
            'tenant_name' => $request->name,
            'admin_email' => $request->email,
            'admin_phone' => $request->phone,
            'admin_lname' => $request->lname,
            'admin_fname' => $request->fname,
            'address' =>    $request->address,
            'lga_id'=> $request->lga,
            'modular' => $module,
            
        ]);
        // }


        return Redirect::route('agent.tenant')->with('success', 'School Details Updated Successfully');
    }

    /**
     * activate tenant (school)
     */
    public function activate_tenant(Request $request)
    {
        $t = Artisan::call('tenants:seed', [
            '--tenants' => [$request->get('id')]
        ]);

        if ($t == 0) {
            $this->switch_tenant_status($request->get('id'), 'active');
        }
        Artisan::call('cache:clear');
        return Artisan::output();
    }

    public function clear_2fa_settings(Request $request)
    {
        $tenant = Tenant::findOrFail($request->get('id'));
        tenancy()->initialize($tenant);
        User::where('is_admin', 2)->update([
            'google2fa_enable' => 'no',
            'google2fa_verified' => 'no',
            'google2fa_secret' => NULL
        ]);

        return true;
    }

    /**
     *
     */
    public function manage_status(Request $request)
    {
        return $this->switch_tenant_status($request->get('id'), $request->get('status'));
    }



    private function switch_tenant_status($id, $status)
    {
        return Tenant::where('id', $id)
            ->update([
                'status' => $status
            ]);
    }

    /**
     *
     */
    public function get_details(Request $request)
    {
        return  Tenant::with('domains')->where('id', $request->get('id'))->get();
    }

    /**
     * method to change school's agent
     **/
    public function change_agent(Request $request)
    {
        return Tenant::where('id', $request->input('id'))
            ->update([
                'agent_id' => $request->input('agent')
            ]);
    }

    /**
     *
     */
    public function getAgent($refid)
    {
        return Agent::without('tenants')->where('referer', $refid)->get();
    }


    /**
     *
     */
    public function getAgentSchls($agent_id)
    {
        return Tenant::without('domains')->where('agent_id', $agent_id)->get();
    }

    /**
     *
     */
    public function getSchStat()
    {
        $countSch = 0;
        $active = 0;
        $inactive = 0;
        $schools = [];

        if (Auth::user()->org_name == 'Crownbirth Limited') {
            // this is used to get schools under schools = $this->getAgentSchls(Auth::user()->id);

            foreach ($schools as $sch) {
                // this is used to get the count of active and inactive schools directly under crownbirth
                if ($sch->status == 'active') {
                    $active++;
                } else {
                    $inactive++;
                }
            }
            $countSch += count($schools);

            // this is to get all agents under the Crownbirth User so as to get schools under them
            $agents = $this->getAgent(Auth::user()->referer);
            foreach ($agents as $key => $value) {

                // this is to get all schools under agent thats are under crownbirth
                $schools = $this->getAgentSchls($value->agent_id);

                // this is used to get the count of active and inactive schools indirectly under crownbirth
                //  and also count the total school

                foreach ($schools as $sch) {
                    if ($sch->status == 'active') {
                        $active++;
                    } else {
                        $inactive++;
                    }
                }
                $countSch += count($schools);
            }
        } else {
            $schools = $this->getAgentSchls(Auth::user()->id);
            //    the code below is to get the count of active schools and inactive schools under crownbirth

            foreach ($schools as $sch) {
                if ($sch->status == 'active') {
                    $active++;
                } else {
                    $inactive++;
                }
            }
            $countSch += count($schools);
        }
        $data = [
            'all_schools' => $countSch,
            'active' => $active,
            'inactive' => $inactive,
        ];

        return $data;
    }
    // Function to remove the spacial
    public function RemoveSpecialChar($str)
    {
        $res = str_replace(['\'', '"', ',', ';', '<', '>', '/', '#', '+', '(', ')', '$', '~', '`', '@', ':', '*', '?', '<', '>', '{', '}', '-', '_', '^', '%', '!', ' '], '', $str);

        // Returning the result
        return $res;
    }

    /**
     * Function to delete school
     *  */
    public function delete(Request $request)
    {
        $id = $request->input('id');

        $subscription = Subscription::where('tenant_id', $id)->where('status', 'active')->count();
        $gateway = TenantGateway::where('tenant_id', $id)->count();
        if ($subscription == 0 && $gateway == 0) {
            $database_name = 'edutams_saas_db_' . $id;
            FacadesSchema::getConnection()->getDoctrineSchemaManager()->dropDatabase("`{$database_name}`");
            Domain::where('tenant_id', $id)->delete();
            Tenant::where('id', $id)->delete();
        } else {
            return response()->json(['message' => 'Active subscription or Payment Gateway Set'], 422);
        }
    }

    public function fetchAllStudentsFromOgsera(Request $request)
    {

        $tenant_id = $request->id;

        $tent = Tenant::find($tenant_id);

        tenancy()->initialize($tent);
        $school = School::where('sch_title', $request->id)->first();

        $sub_schools = SubSchool::where('school_id', $school->id)->get();
        $wrong_classes = [];

        foreach ($sub_schools as $sub_school) {

            $bursary_pay_cat = BursaryPaymentCategory::where('code', 'new')->first();
            $sess_term = getActiveTerm($sub_school->id);
            $curriculum =  Curriculum::where('curname', 'Curriculum 1')->first();

            $response = Http::withHeaders([
                "access-control-allow-credentials" => "false",
                "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
                "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
                "access-control-allow-origin" => "*",
            ])
                ->post('https://ogsera.ogunstate.gov.ng/api/edutams/registration/fetch', [
                    'schoolCode' => tenant('school_code')
                ]);
            $api_response = $response->json();

            if ($api_response && $api_response['status'] === true) {
                try {
                    foreach ($api_response['data'] as $key => $reg) {
                        $string = $reg['class_school']['class_description'][0]['class_programme'][0]['classess'][0]['name'];
                        $string = str_replace(' ', '', $string);
                        $string2 = $reg['class_school']['class_description'][0]['class_programme'][0]['programme'][0]['prog_code'];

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

                        $class_descriptions = ClassDescription::join('program_class as pc', 'pc.id', 'class_descriptions.program_class_id')
                            ->join('programmes as prog', 'prog.id', 'pc.program_id')
                            ->join('classes as cls', 'cls.id', 'pc.class_id')
                            ->select('class_descriptions.id', 'pc.program_id')
                            ->where(['prog.prog_code' => $new_code, 'cls.class_name' => $string])
                            ->first();
                        if ($class_descriptions) {
                            $post_data = array(
                                'image' => $reg['user']['image'], 'address' => $reg['user']['address'],
                                'lga_id' => $reg['user']['lga_id'], 'password' => bcrypt('12345')
                            );

                            $check_data = array(
                                'fname' => $reg['user']['fname'], 'mname' => $reg['user']['mname'],
                                'lname' => $reg['user']['lname'], 'sex' => $reg['user']['sex'], 'dob' => $reg['user']['dob']
                            );

                            DB::transaction(function () use ($check_data, $post_data, $reg, $sess_term, $class_descriptions, $bursary_pay_cat, $curriculum) {
                                $user = User::firstOrCreate($check_data, $post_data);

                                $student = Student::firstOrCreate(
                                    [
                                        'user_id' => $user->id,
                                    ],
                                    ['learner_id' => $reg['user']['userid']]
                                );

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
                            });
                        } else {
                            $wrong_classes[] = [
                                'fullname' => $reg['user']['lname'] . ' ' . $reg['user']['lname'] . ' ' . $reg['user']['mname'],
                                'class' => $string,
                                'programme' => $string2
                            ];
                        }
                    }
                } catch (\Throwable $th) {
                    return $th->getMessage();
                }
            } else {
                return response()->json(['An error occured. Please, try again'], 400);
            }
        }
        return $wrong_classes;
    }
}
