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
use App\Tenant\SessionTerm;
use App\Tenant\Stage;
use App\Tenant\User;

class WemaController extends Controller
{
    //
    public function showWemaRegistrationForm()
    {
        return Inertia::render('Agent/Wema/Index');
    }

    public function store_wema_tenant(Request $request)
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
        ]);

        $current_landlord_session = Session::where('is_current', 'yes')->first();

        if (empty($current_landlord_session)) {
            return response()->json(['status'=>'error', 'message' => 'Current Session could not be identify kindly set this or contact the super Admin to set this in the session management area'], 400);
        }

        $super_agent = Agent::without('tenants')->where('org_title', 'PARTNERSHIP HEAD')->first();

        $validatedData = $request->input();
        $validatedData['id'] = strtolower($this->RemoveSpecialChar($validatedData['tenant_short_name']));
        $validatedData['agent_id'] = $super_agent->id;
        $validatedData['tenant_short_name'] = strtolower($this->RemoveSpecialChar($validatedData['tenant_short_name']));
        $validatedData['plan'] = 'basic';
        $validatedData['session_id'] = $current_landlord_session->id;
        $validatedData['color'] =  json_encode(['bodycolor' => 'default', 'headcolor' => 'default', 'sidecolor' => 'default']);
        $validatedData['settlement_account'] = $request->wema_account_number;
        $validatedData['bank_name'] = 'Wema Bank';
        $domain = strtolower($this->RemoveSpecialChar($validatedData['tenant_short_name'])) . '.' . $request->getHost();
        // DB::transaction(function () use ($validatedData, $domain1, $domain2) {
        $tenant = Tenant::create($validatedData);

        $tenant->domains()->create(['domain' => $domain]);

        $shortname = $this->RemoveSpecialChar($validatedData['tenant_short_name']);
        $this->activate_tenant($tenant->id);
        $new_t = $tenant->with('domains')->where('id', $this->RemoveSpecialChar($validatedData['tenant_short_name']))->first();

        // });

        if ($new_t) {
            $this->create_gateway($request->all());
            Mail::to($new_t->admin_email)->queue(new InstitutionCreatedWelcomeMail($new_t));
            Mail::to(config('mail.admin.address'))->queue(new InstitutionCreateAccountAdminMail($new_t));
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
        //     'business_address' => $data['address'],
        //     'account_no' => '0123940564',
        //     'bank_code' => '035',
        //     'website' => $data['tenant_short_name'].'edutams.net'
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

    public function validate_acct(Request $request)
    {
        $url = "http://wema-alatdev-apimgt.azure-api.net/alat-faith-tems/api/v1/Customer/TamsCustomerDetails/".$request->wema_account_number;
        $curl = curl_init($url);

        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "GET");
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        # Request headers
        $headers = array(
            'Cache-Control: no-cache',
            'Ocp-Apim-Subscription-Key: eb21d081eb024bfbb85b82d483993ee7',);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        $resp = curl_exec($curl);
        curl_close($curl);

        return $resp;
    }
}
