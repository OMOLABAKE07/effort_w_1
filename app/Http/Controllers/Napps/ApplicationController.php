<?php

namespace App\Http\Controllers\Napps;

use App\Agent;
use App\Tenant;
use App\Session;
use Inertia\Inertia;
use App\NappsTransaction;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Mail\InstitutionCreatedWelcomeMail;
use App\Mail\InstitutionCreateAccountAdminMail;

class ApplicationController extends Controller
{
    // Function to remove the spacial
    private function RemoveSpecialChar($str)
    {
        $res = str_replace(['\'', '"', ',', ';', '<', '>', '/', '#', '+', '(', ')', '$', '~', '`', '@', ':', '*', '?', '<', '>', '{', '}', '-', '_', '^', '%', '!', ' '], '', $str);

        // Returning the result
        return $res;
    }


    public function index()
    {
        $agent = Agent::without('tenants')->where('org_title', 'NAPPS')->first();
        return Inertia::render('Napps/Index', ['agent' => $agent ?? []]);
    }



    /**
     *
     */
    public function createSchool(Request $request)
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
            $query->orWhere(
                'tenant_name',
                'LIKE',
                '%' . $request->search . '%'
            );
            $query->orWhere('tenant_short_name', 'LIKE', '%' . $request->search . '%');
        })->limit(5)->get();
        return $data;
    }


    public function created($id)
    {
        $school = Tenant::with('domains')->where('id', $id)->first();
        $trans = NappsTransaction::where(['tenant_id' => $id, 'status' => 'approved'])->exists();
        $status = 0;
        if ($trans)
            $status = 1;
        return Inertia::render('Napps/Success', ['school' => $school, 'transaction' => $status]);
    }
}
