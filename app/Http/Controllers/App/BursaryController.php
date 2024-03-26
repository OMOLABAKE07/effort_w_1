<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Tenant\SubSchool;
use App\Tenant\User;
use App\TenantGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;

class BursaryController extends Controller
{
    public function bursary()
    {
        return Inertia::render('App/Bursary/Index');
    }

    //function to render pay info page
    public function payment_info()
    {
        return Inertia::render('App/Bursary/PayInfo/Index');
    }
    
    public function showSetup()
    { 
        return Inertia::render('App/Bursary/BursarySetup/Index');
    }

    public function config()
    {
        return Inertia::render('App/Bursary/BursarySetup/BursarySettings/Index');
    }

    //function to render pay history page
    public function payment_history(Request $request, $id = null)
    {
        $type = '';

        if ($request->has('type')) {
            $type = $request->type;
        }

        if($id == null){
            $id = Auth::user()->id;
        } else {
            $id = $id;
        }
        
        return Inertia::render('App/Bursary/PayHistory/Index', ['id'=>$id,'type'=>$type ]);
    }
    
    //function to render pay overview page
    public function payment_overview()
    {
        return Inertia::render('App/Bursary/PayOverview/Index');
    }
    
    //function to render pay list page
    public function payment_list()
    {
        return Inertia::render('App/Bursary/PayList/Index');
    }

    //function to render class payment list page
    public function New_index()
    {
        return Inertia::render('App/Bursary/NewPaymentList/index');
    }
    
    
    public function new_payment_list()
    {
        return Inertia::render('App/Bursary/NewPaymentList/Index');
    }
    
    //function to render pay list page
    public function classpayment_list()
    {
        return Inertia::render('App/Bursary/NewPayList/index');
    }
    //function to render debtors list page
    public function debtor_list()
    {
        return Inertia::render('App/Bursary/DebtorList/Index');
    }

     //function to render Online Transaction page
     public function onlineTransaction()
     {
         return Inertia::render('App/Bursary/OnlineTransactions/Index');
     }
     public function onlineTransaction2()
     {
         return Inertia::render('App/Bursary/OnlineTransactions2/Index');
     }

     public function settlements()
     {
        return Inertia::render('App/Bursary/Settlements/Index');
     }

     public function settlements2()
     {
        return Inertia::render('App/Bursary/Settlements2/Index');
     }
     
    //function to render pay schedule page
    public function pay_schedule()
    {
        return Inertia::render('App/Bursary/PaySchedule/Index');
    }
    
    //function to render edit payment page
    public function pay_edit()
    {
        return Inertia::render('App/Bursary/EditPay/Index');
    }
    
    //function to render cash payment page
    public function pay_cash()
    {
        return Inertia::render('App/Bursary/CashPay/Index');
    }

    ///function to print receipt
    public function printReceipt(Request $request){
        $id = $request->get('id');
        $user_id = $request->get('user_id');
        $stid = $request->get('stid');
        $subschid = Cookie::get('current_sub_school');
        // $shortname = tenant('id');
        $shortname = SubSchool::where('id',$subschid)->first();
        $total = 0;


        
        $subschid = Cookie::get('current_sub_school');
        $getTransaction = DB::table('bursary_payment_transactions')    
                ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')          
                ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
                ->where('bursary_schedules.sub_school_id', $subschid)
                ->where('bursary_payment_transactions.orderid', $id)
                ->where('bursary_payment_transactions.user_id', $user_id)
                ->where('bursary_payment_transactions.status', 'APPROVED')
                ->select('bursary_payment_transactions.*','bursary_payment_names.name','bursary_payment_names.id as pnid' )->latest()->get();  

        foreach ($getTransaction as $key => $tran) {
            $tran->invoiceno = $shortname->sub_sch_title .'-'. substr($tran->trans_date,0, 4) .'-'. substr($tran->orderid, -6);
            $total += intval($tran->amount_paid);
        }
                
        $user = User::where('id', $user_id)->first();
        $sessionDetails = getSessionTermDetails($subschid, $stid);

        return Inertia::render('App/Bursary/PayHistory/PrintReceipt', ['getTransaction' => $getTransaction, 
        'user' => $user, 'session' => $sessionDetails, 'total_paid' => $total]);
    }

    ///function to print bulk receipt
    public function printBulkReceipt(Request $request){
        $user_id = $request->get('user_id');
        $stid = $request->get('stid');
        $subschid = Cookie::get('current_sub_school');
        $shortname = SubSchool::where('id',$subschid)->first();
        $total = 0;
        // $shortname = tenant('id');

        
        $subschid = Cookie::get('current_sub_school');
        $getTransaction = DB::table('bursary_payment_transactions')    
                ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')          
                ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
                ->where('bursary_schedules.sub_school_id', $subschid)
                ->where('bursary_payment_transactions.user_id', $user_id)
                ->where('bursary_payment_transactions.session_term_id', $stid)
                ->where('bursary_payment_transactions.status', 'APPROVED')
                ->select('bursary_payment_transactions.*','bursary_payment_names.name','bursary_payment_names.id as pnid' )->get();  
                // ->latest()
                 
        foreach ($getTransaction as $key => $tran) {
            $tran->invoiceno = $shortname->sub_sch_title .'-'. substr($tran->trans_date,0, 4).'-'. substr($tran->orderid, -5);
            $total += intval($tran->amount_paid);
        }
        
        $user = User::where('id', $user_id)->first();
        $sessionDetails = getSessionTermDetails($subschid, $stid);

        return Inertia::render('App/Bursary/PayHistory/PrintBulkReceipt', [
                'getTransaction' => $getTransaction, 'user' => $user, 'session' => $sessionDetails,
                'total_paid' => $total
            ]);
    }

    ///function to show registered students for bursar
    public function bursary_pay_category()
    {
        return Inertia::render('App/Bursary/ManagePayCategory/Index');
    }

    
    public function getAllOnlineTransactions() {

        $tenant_id = tenant('id');
        $tenant = TenantGateway::where('tenant_id',$tenant_id)->firstOrFail();
        $gateway_merchant_id = $tenant->gateway_merchant_id;

        $page = request()->page;

        $response = Http::get("https://test.creditpay.ng/api/transactions",[
            'api_token'=> '$2y$10$Q2d4tKpHORo0fX7z5ZTVCeNs5DhzZefHMTI2e602QEbfpbB8V8y',
            'merchant_id'=> $gateway_merchant_id,
            'page' => $page,
        ]);

        $data = $response->body();  
        return $data;

    }


    public function getAllSettlements() {

        $tenant_id = tenant('id');
        $tenant = TenantGateway::where('tenant_id',$tenant_id)->firstOrFail();
        $gateway_merchant_id = $tenant->gateway_merchant_id;
        $page = request()->page;

        
        $response = Http::get('https://test.creditpay.ng/api/settlements',[
            'api_token'=> '$2y$10$Q2d4tKpHORo0fX7z5ZTVCeNs5DhzZefHMTI2e602QEbfpbB8V8y',
            'merchant_id'=> $gateway_merchant_id,
            'page' => $page
        ]);


        $data = $response->body();

        return $data;
    }
    
}
