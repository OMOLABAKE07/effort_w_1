<?php

namespace App\Http\Controllers\Web;

use App\Agent;
use App\State;
use App\Tenant;
use App\Session;
use App\Tenant\User;
use Inertia\Inertia;
use App\Tenant\Staff;
use App\Tenant\Student;
use App\Tenant\Guardian;
use Illuminate\Http\Request;
use App\Mail\AgentCreatedMail;
use App\Mail\AgentRegisterMail;
use App\Http\Controllers\Controller;
use App\Mail\EdutamsContactUsMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Mail\InstitutionCreatedWelcomeMail;
use App\Mail\InstitutionCreateAccountAdminMail;
use App\NappsTransaction;
use App\Rules\ReCaptcha;
use Illuminate\Support\Facades\Cookie;

class WebController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $userCount = []; //declare the user count array
        $staffCount = []; //declare staff count array
        $studentCount = []; //declare student count array
        $parentCount = []; //declare parent count array

        $tenant = Tenant::where('status', 'active')->get(); //get all schools under that agent

        $count = $tenant->count(); ///total number of agent school
        // $count = 0;

        // Tenant::where('status', 'active')->chunk(1000, function($tenant) use($userCount, $studentCount, $staffCount, $parentCount) {
        //     ///loop through all the schoools
        //     foreach ($tenant as $t) {
        //         $t->run(function() use($userCount, $studentCount, $staffCount, $parentCount){
        //             try {
        //                 $user = User::count(); ///get all users in the school
        //                 $staff = Staff::count(); ///get all staff in the school
        //                 $student = Student::count(); ///get all student in the school
        //                 $parent = Guardian::count(); ///get all parent in the school
        //                 array_push($userCount, $user); //push the total number of users in an array
        //                 array_push($studentCount, $student); //push the total number of student in an array
        //                 array_push($staffCount, $staff); //push the total number of staff in an array
        //                 array_push($parentCount, $parent); //push the total number of parent in an array

        //             } catch (\Throwable $th) {
        //                 throw $th;
        //             }
        //         });
        //     }
        // });



        /***********
         * get the avarage number of users in all schools under that agent
         */
        $averageUsers = 0;
        $userCount = array_filter($userCount);
        if (count($userCount)) {
            $averageUsers = array_sum($userCount) / count($userCount);
        }

        /********
         * Assign the data to a variable
         */
        $schools = [
            'school' => $count,
            'average' => $averageUsers,
        ];

        $users = [
            'student' => array_sum($studentCount),
            'parent' => array_sum($parentCount),
            'staff' => array_sum($staffCount),
        ];

        // tenancy()->end();
        $states = State::where('id','!=', 27)->get();

        $url = url()->current();
        // return view('web.index', compact('states', 'schools', 'users'));
        
        // return view('web.welcome', compact('states', 'schools', 'users'));
        if (in_array($url, ['https://edutams.net', 'http://tams_basic.test', 'http://mysaas.test', 'http://tamsbasic.com/', 'http://edutams.test'])) {
            return view('web.index', compact('states', 'schools', 'users'));
        }else {
            $agent = Agent::without('tenants')->where('org_title', 'OGMOEST')->first();
            // dd($agent);
            return Inertia::render('App/Ogsera/Index', ['agent' => $agent ?? []]);
        }
    }

    public function index2() {
        return view('web.index');
    }

    /**
     * Send agent registration request to admin
     */
    public function send_agent_requistion(Request $request)
    {
        $messages = [
            'email.required' => 'We need to know your e-mail address!',
            'phone.required' => 'We need to know your Phone number address!',
            'name.required' => 'We need to know your Name!',
            'lga_id.required' => 'We need to the Local Gov\'t Area you are residented!',
        ];

        $request->validate([
            'email' => 'required|unique:agents|max:255',
            'org_name' => 'required|max:255',
            'org_title' => 'required|max:255',
            'phone' => 'required|unique:agents|max:255',
            'name' => 'required',
            'lga' => 'required',
            'address' => 'required',
            'consideration' => 'required'
        ]);


        // Todo store agent record to DB with status inactive
        $super_agent = Agent::without('tenants')->where('access_level', '1')->first();
        $validatedData = $request->input();

        $validatedData['status'] = 'inactive';
        $validatedData['image'] = 'https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png';
        $validatedData['password'] = bcrypt('12345');
        $validatedData['permissions'] = json_encode(['add_tenant']);
        $validatedData['access_level'] = '3';
        $validatedData['referer'] = $super_agent->id;
        $validatedData['color'] =  json_encode(['bodycolor' => 'default', 'headcolor' => 'default', 'sidecolor' => 'default']);
        try {
            //code...
            $agent = Agent::create($validatedData);
        } catch (\Throwable $th) {
            return $th;
        }
        return $agent;


        Mail::to($agent)->queue(new AgentCreatedMail($agent));

        Mail::to(config('mail.admin.address'))
            ->queue(new AgentRegisterMail($validatedData));

        alert()->success('Your agent account has been created but requires activation after necessary administrative processing. Kindly check your email for further details.', 'Success')->persistent("Ok");

        return true;
    }

    /**
     *
     */
    public function store_tenant(Request $request)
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
            'tenant_name' => 'required|max:255',
            'tenant_short_name' => 'required|unique:tenants',
            'admin_email' => 'required',
            'admin_phone' => 'required',
            'admin_lname' => 'required',
            'admin_fname' => 'required',
            'address' => 'required',
            'state' => 'required',
            'social_link' => 'required',
            'lga_id' => 'required',
        ]);


        $current_landlord_session = Session::where('is_current', 'yes')->first();

        if (empty($current_landlord_session)) {
            alert()->error('Current Session could not be identify kindly set this or contact the super Admin to set this in the session management area', 'Error')->persistent("Ok");
            return redirect('/#school-registration')
                ->withErrors($validator)
                ->withInput();
        }

        $super_agent = Agent::without('tenants')->where('access_level', '1')->first();

        $validatedData = $request->input();
        $validatedData['social_link'] = $request->input('social_link');
        $validatedData['id'] = $validatedData['tenant_short_name'];
        $validatedData['agent_id'] = $super_agent->id;
        $validatedData['plan'] = 'basic';
        $validatedData['session_id'] = $current_landlord_session->id;
        $validatedData['color'] =  json_encode(['bodycolor' => 'default', 'headcolor' => 'default', 'sidecolor' => 'default']);
        $domain = strtolower($this->RemoveSpecialChar($validatedData['tenant_short_name'])) . '.' . $request->getHost();
        $tenant = Tenant::create($validatedData);
        $tenant->domains()->create(['domain' => $domain]);

        $new_t = $tenant->with('domains')->where('id', $this->RemoveSpecialChar($validatedData['tenant_short_name']))->first();

        alert()->success('School account created successfully. A welcome email has been sent to you', 'Success')->persistent("Ok");

        Mail::to($tenant->admin_email)->queue(new InstitutionCreatedWelcomeMail($new_t));
        Mail::to(config('mail.admin.address'))->queue(new InstitutionCreateAccountAdminMail($new_t));

        //return redirect('/');
        return redirect('/get-onboard');
    }


    /**
     * Search school method
     */
    public function search_school(Request $request)
    {
        $input = $request->input('seed');
        $tenants = Tenant::with('domains')->where('tenant_name', 'LIKE', '%' . $input . '%')
                                        ->orWhere('id', 'LIKE', '%' . $input . '%')->limit(7)->get();

        if (count($tenants) > 0) {
            return response()->json(['status' => 1, 'result' => $tenants]);
        } else {
            return response()->json(['status' => 0, 'result' => 'No record found']);
            //alert()->error('No Record Found ', 'Error')->persistent("Ok");
        }
    }

    // Function to remove the spacial
    public function RemoveSpecialChar($str)
    {
        $res = str_replace(['\'', '"', ',', ';', '<', '>', '/', '#', '+', '(', ')', '$', '~', '`', '@', ':', '*', '?', '<', '>', '{', '}', '-', '_', '^', '%', '!', ' '], '', $str);

        // Returning the result
        return $res;
    }


    public function napps_schools_registration()
    {
        $agent = Agent::without('tenants')->where('org_title', 'NAPPS')->first();
        return Inertia::render('Napps/Index', ['agent' => $agent ?? []]);
    }

    /**
     *
     */
    public function store_napps_tenant(Request $request)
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
            'tenant_name' => 'required|max:255',
            'tenant_short_name' => 'required|unique:tenants',
            'admin_email' => 'required',
            'admin_phone' => 'required',
            'admin_lname' => 'required',
            'admin_fname' => 'required',
            'address' => 'required',
            'state' => 'required',
            'lga_id' => 'required',
        ]);


        $current_landlord_session = Session::where('is_current', 'yes')->first();

        if (empty($current_landlord_session)) {
            alert()->error('Current Session could not be identify kindly set this or contact the super Admin to set this in the session management area', 'Error')->persistent("Ok");
            return redirect('/#school-registration')
                ->withErrors($validator)
                ->withInput();
        }

        $super_agent = Agent::without('tenants')->where('org_title', 'NAPPS')->first();

        $validatedData = $request->input();
        $validatedData['id'] = strtolower($this->RemoveSpecialChar($validatedData['tenant_short_name']));
        $validatedData['agent_id'] = $super_agent->id;
        $validatedData['tenant_short_name'] = strtolower($this->RemoveSpecialChar($validatedData['tenant_short_name']));
        $validatedData['plan'] = 'basic';
        $validatedData['session_id'] = $current_landlord_session->id;
        $validatedData['color'] =  json_encode(['bodycolor' => 'default', 'headcolor' => 'default', 'sidecolor' => 'default']);
        $domain = strtolower($this->RemoveSpecialChar($validatedData['tenant_short_name'])) . '.' . $request->getHost();
        $tenant = Tenant::create($validatedData);
        $tenant->domains()->create(['domain' => $domain]);

        $new_t = $tenant->with('domains')->where('id', $this->RemoveSpecialChar($validatedData['tenant_short_name']))->first();



        Mail::to($tenant->admin_email)->queue(new InstitutionCreatedWelcomeMail($new_t));
        Mail::to(config('mail.admin.address'))->queue(new InstitutionCreateAccountAdminMail($new_t));

        return redirect()->route('napps_create_success', ['id' => $tenant->id]);
    }

    public function search(Request $request)
    {
        $data = Tenant::where(function ($query) use ($request) {
            $query->orWhere('id', 'LIKE', '%' . $request->search . '%');
            $query->orWhere('tenant_name', 'LIKE', '%' . $request->search . '%');
            $query->orWhere('tenant_short_name', 'LIKE', '%' . $request->search . '%');
        })->limit(5)->get();
        return $data;
    }

    public function make_payment(Request $request)
    {
        $trans_id = Str::random(30);
        $data = NappsTransaction::create([
            'trans_id' => $trans_id,
            'tenant_id' => $request->id,
            'amount' => config('napps.keys.amount')
        ]);
        $data->revenue_id = config('napps.keys.revenue_id');

        return $data;
    }
    public function callback(Request $request, $trans_id)
    {
        $private_key = config('napps.keys.private_key');
        $response = $this->getStatus($trans_id, $private_key);

        if ($response['status'] == 'success') {
            NappsTransaction::where('trans_id', $trans_id)->update([
                'status' => 'approved',
                'raw_json' => $response,
            ]);
        }
        return true;
    }

    public function getStatus($orderid, $private_key)
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://tamspay.ng/payments/$orderid?token=$private_key",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET"
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        return json_decode($response, true);
    }

    public function napps_create_success($id)
    {
        $school = Tenant::with('domains')->where('id', $id)->first();
        $trans = NappsTransaction::where(['tenant_id' => $id, 'status' => 'approved'])->exists();
        $status = 0;
        if ($trans) {
            $status = 1;
        }
        return Inertia::render('Napps/Success', ['school' => $school, 'transaction' => $status]);
    }



    public function tenant_with_corrupt_db()
    {
        $data= [];
        // $tenant = Tenant::all();

        Tenant::chunk(100, function($tenant) {
            foreach ($tenant as $key => $t) { ///loop through all the schoools
                try {
                    $tent = Tenant::findOrFail($t->id); // for each of the schoool create a new initialisation
                    tenancy()->initialize($tent);
                    $ct = Student::join('student_registrations', 'student_registrations.user_id', 'students.user_id')->where('student_registrations.session_term_id', 4)->count();
                    $data[$key]['domain'] = $t->id;
                    $data[$key]['tot'] = $ct;
                   tenancy()->end(); //unset the database configuration to the initialized schoool
                } catch (\Throwable $th) {
                    tenancy()->end(); //unset the database configuration to the initialized schoool
                    // print_r($t);
                    dd($th);
                    //throw $th;
                }




            }
        });
        dd($data);
    }

    public function check_enable_button()
    {

        $data=Session::where([
            'is_current'=> 'yes',
            'status'=> 'active',
        ])->first();
        return response($data);
    }

    public function sendContactMessage(Request $request)
    {
        $requestData = $request->all();

        $validatedData = $request->validate(([
            'fullname' => 'required|string',
            'email' => 'required|string|email',
            'phone' => 'required',
            'subject' => 'required',
            'message' => 'required',
            'g-recaptcha-response' => ['required', new ReCaptcha]
        ]));

        Mail::to('enquiry@edutams.net')
                ->cc('sales@edutams.net')
                ->bcc('support@edutams.net')
                ->send(new EdutamsContactUsMail($requestData));

    }
}
