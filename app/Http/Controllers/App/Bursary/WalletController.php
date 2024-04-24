<?php

namespace App\Http\Controllers\App\Bursary;

use App\Tenant\User;
use Inertia\Inertia;
use App\TenantGateway;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    //get all student wallets
    public function index()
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

        return Inertia::render('App/Bursary/Wallet/Index')->with(['result' => $filtered_result]);
    }

    //login as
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
