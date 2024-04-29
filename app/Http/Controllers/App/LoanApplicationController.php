<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Jobs\SendLoanApplicationsMail;
use App\LoanApplication;
use App\Mail\LoanApplicationMail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Mail;

class LoanApplicationController extends Controller
{
   public function index()
   {
    // return Inertia::render('App/LoanApplication/Application');
    return Inertia::render('App/LoanApplication/Index');
   }
   public function application_index()
   {
    return Inertia::render('App/LoanApplication/Application');
   }
   public function success_index()
   {
    return Inertia::render('App/LoanApplication/Success');
   }

   public function submit_application(Request $request)
   { 
        $requestData = $request->all();
        $rules = [
            'head_of_school_fullname' => 'required',
            'head_of_school_phone_no' => 'required',
            'number_of_year_in_operation' => 'required',
            'wema_branch_close_to_you' => 'required',
            'wema_business_account_no' => 'required',
            'loan_request' => 'required',
            'loan_purpose' => 'required',
            'registered_relevant_school' => 'required',
            'do_you_have_wema_account' => 'required',
            'head_of_school_email' => 'required',
            'school_address' => 'required',
            'bvn' => 'required',
            'repayment_plan' => 'required',
        ];
    if($request->do_you_have_wema_account == 'no'){
        $rules = [
            'head_of_school_fullname' => 'required',
            'head_of_school_phone_no' => 'required',
            'number_of_year_in_operation' => 'required',
            'wema_branch_close_to_you' => 'required',
            'loan_request' => 'required',
            'loan_purpose' => 'required',
            'registered_relevant_school' => 'required',
            'do_you_have_wema_account' => 'required',
            'head_of_school_email' => 'required',
            'school_address' => 'required',
            'bvn' => 'required',
            'repayment_plan' => 'required',
            'bank_account_name' => 'required',
            'bank_account_number' => 'required',
            'bank_name' => 'required',
        ];
    }
    // dd($rules);

    $validatedData = $request->validate($rules);
    $detailData =  LoanApplication::create([
        'tenant_id' => tenant('id'),
        'sub_school_id' => Cookie::get('current_sub_school'),
        'data' => json_encode($request->all())
    ]);
// dd($requestData);
    $requestData['request_date'] = Carbon::parse($detailData->created_at)->format('M j, Y h:i A');
    $request->merge($requestData);


    if ($detailData) {
        Mail::to('precious.akpan@wemabank.com')
                ->cc('DigitalSolutions@Wemabank.com')
                ->bcc('smehelpdesk@wemabank.com')
                ->bcc('enquiry@edutams.net')
                ->bcc('admin@edutams.net')
                ->send(new LoanApplicationMail($requestData));
    }
      return true;
   }
}
