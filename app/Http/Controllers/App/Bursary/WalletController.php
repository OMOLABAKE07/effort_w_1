<?php

namespace App\Http\Controllers\App\Bursary;

use App\Tenant\User;
use Inertia\Inertia;
use App\TenantGateway;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Tenant\StudentRegistration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class WalletController extends Controller
{
    //get all student wallets

    public function index_(Request $request)
    {
        $individual_id = $request->query('payment_email');

        // dd($individual_id);
        $tenant_id = tenant('id');
        $tenant = TenantGateway::where('tenant_id', $tenant_id)->firstOrFail();
        $gateway_merchant_id = $tenant->gateway_merchant_id;

        $postdata =  array(
            'publicKey' => '$2y$10$Q2d4tKpHORo0fX7z5ZTVCeNs5DhzZefHMTI2e602QEbfpbB8V8yv',
            'merchant_id' => $gateway_merchant_id
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, env('AUTOCREDIT_WALLET_URL', 'https://creditpay.ng/api/customers'));
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postdata));  // Post Fields
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $headers = [
            'Content-Type: application/json',
        ];
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $request = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($request, true);

        // Check if individual_id is provided
        if ($individual_id) {
            $filtered_result = array_filter($result['Customers'], function ($customer) use ($individual_id) {
                return $customer['email'] == $individual_id;
            });
            $filtered_result = array_values($filtered_result);

            // Call load_page function to render the page
            return $this->load_page($filtered_result, $individual_id);
        } elseif (!$individual_id) {
            $filtered_result = array_filter($result['Customers'], function ($customer) {
                return $customer['wallet_balance'] > 0;
            });
            $filtered_result = array_values($filtered_result);

            // Call load_page function to render the page
            return $this->load_page($filtered_result, $individual_id);
        }
    }

    private function load_page($filtered_result, $individual_id)
    {
        // dd($individual_id);
        return Inertia::render('App/Bursary/Wallet/Index', ['result' => $filtered_result, 'payment_email' => $individual_id]);
    }

    // public function index(Request $request)
    // {
    //     $individual_id = $request->query('payment_email');

    //     // dd($individual_id);
    //     $tenant_id = tenant('id');
    //     $tenant = TenantGateway::where('tenant_id', $tenant_id)->firstOrFail();
    //     $merchantId = $tenant->gateway_merchant_id;

    //     $tenantGatewayData = TenantGateway::where('tenant_id', $tenant_id)
    //         ->select('gateway_merchant_id', 'gateway_public_key', 'gateway_private_key')
    //         ->first();

    //     $result = Http::withHeaders([
    //         "access-control-allow-credentials" => "false",
    //         "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
    //         "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
    //         "access-control-allow-origin" => "*",
    //         "accept" => 'application/json',
    //         'publicKey' => $tenantGatewayData->gateway_public_key,
    //         // 'privateKey' => $tenantGatewayData->gateway_private_key, // Include privateKey in headers
    //     ])

    //         ->post('https://live.skoolpay.ng/api/school_wallets/' . $merchantId, [

    //             'publicKey' => $tenantGatewayData->gateway_public_key,

    //         ]);

    //     $api_response = $result->json();

    //     return Inertia::render('App/Bursary/Wallet/Index', ['result' => $api_response]);
    // }

    public function index(Request $request)
    {

        return Inertia::render('App/Bursary/Wallet/Index');
    }

    public function fetchWallet(Request $request)
    {
        // dd(23434);
        // dd($request->all());
        $individual_id = $request->query('payment_email');

        $tenant_id = tenant('id');
        $page = request()->page;

        $get_merchant_id = TenantGateway::where('tenant_id', $tenant_id)->first();

        $merchant_id = $get_merchant_id->gateway_merchant_id;

        $get_merchant_id = TenantGateway::where(
            'tenant_id',
            $tenant_id
        )->first();

        $merchant_id = $get_merchant_id->gateway_merchant_id;

        $tenantGatewayData = TenantGateway::where('tenant_id', $tenant_id)
            ->select('gateway_merchant_id', 'gateway_public_key', 'gateway_private_key')
            ->first();

        $tenantGatewayData = TenantGateway::where('tenant_id', $tenant_id)
            ->select('gateway_merchant_id', 'gateway_public_key', 'gateway_private_key')
            ->first();

// dd($tenantGatewayData);
        $result = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json',
            // 'publicKey' => "NDZkNjQ5MmNkNWVlMzFiMmExOTE4YTJj",
            'publicKey' => $tenantGatewayData->gateway_public_key,  // Include privateKey in headers
        ])

            ->post('https://live.skoolpay.ng/api/school_wallets/' . $merchant_id . "?page=" . $page);

        $api_response = $result->json();


        return response()->json(
            [
                'results' => $api_response,
            ]
        );
    }


    public function loginAs(Request $request)
    {
        $explode = explode('@', $request->email);
        $id = $explode[0];
        $admin = Auth::user();
        $user = User::where('user_id', $id)->orWhere('id', $id)->firstOrFail();
        session(['previous_user' => $admin]);
        Auth::loginUsingId($user->id, true);

        activity()
            ->log('Account was Logged In to by ' . $admin->lname . ' ' . $admin->fname);
        return true;
    }

    public function school_index()
    {
        $tenant_id = tenant('id');
        $tenant = TenantGateway::where('tenant_id', $tenant_id)->firstOrFail();
        $gateway_merchant_id = $tenant->gateway_merchant_id;
        // $gateway_merchant_id = 'MC644515';
        $result = array();
        $postdata =  array(
            'api_token' => '$2y$10$Q2d4tKpHORo0fX7z5ZTVCeNs5DhzZefHMTI2e602QEbfpbB8V8yv',
            'merchant_id' => $gateway_merchant_id
        );
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, env('AUTOCREDIT_WALLET_URL', 'https://creditpay.ng/api/customers'));
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postdata));  //Post Fields
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $headers = [
            'Content-Type: application/json',
        ];
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $request = curl_exec($ch);
        curl_close($ch);
        $result = json_decode($request, true);

        // $filtered_result =
        $filtered_result = array_filter($result['Customers'], function ($customer) {
            return $customer['wallet_balance'] > 0;
        });

        // Convert the filtered result to an indexed array
        $filtered_result = array_values($filtered_result);

        return Inertia::render('App/Bursary/Wallet/SchoolWallet')->with(['result' => $filtered_result]);
    }
}
