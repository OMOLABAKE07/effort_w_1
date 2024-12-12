<?php

namespace App\Http\Controllers\Agent;

use App\Agent;
use App\AgentGateway;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Http\Request;

class BankController extends Controller
{

    /**
     * connecting to paystack API to get all banks
     */
    public function banks()
    {
        // $response = Http::withHeaders([
        //     'Authorization' => 'Bearer sk_test_8c79b469204551198efe58e4415de66b72eca378',
        //     'Cache-Control' => 'no-cache'
        // ])->get("https://api.paystack.co/bank");


        $wema_subscription_key = config('walletservice.wema.subscription_key');
        $x_api_key = config('walletservice.wema.x_api_key');
        $base_url = config('walletservice.wema.base_url');
        $url = $base_url . "/debit-wallet/api/Shared/GetAllBanks";

        $response = Http::withHeaders([
            'x-api-key' => $x_api_key,
            'Content-Type' => 'application/json',
            'Cache-Control' => 'no-cache',
            'Ocp-Apim-Subscription-Key' => $wema_subscription_key
        ])->get($url);

        return $response;
    }


    //////controller function to resolve account
    public function resolve_account(Request $request)
    {
        /////////////connecting to paystack API to validate account number
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('PAYSTACK_SEC_KEY', 'sk_test_8c79b469204551198efe58e4415de66b72eca378'),
            'Cache-Control' => 'no-cache'
        ])->get("https://api.paystack.co/bank/resolve?account_number=" . $request->account_number . "&bank_code=" . $request->bank_code);

        return $response;
    }

    //////controller function to save account details to database
    public function save_account(Request $request)
    {

        // dd($request->id);
        $agent = Agent::without('tenants')->where('id', $request->id)->first();

        $curl = curl_init();

        $gateway = AgentGateway::where('agent_id', $request->id)->first();
        // dd($gateway->gateway_private_key);

        curl_setopt_array($curl, array(
            CURLOPT_URL => env('AUTO_CREDIT_URL2', 'https://live.autocredit.cc') . "/api/v1/revhead",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => array('api_token' =>  env('AUTO_CREDIT_API_TOKEN'), 'revname' => $request->input('account_name'), 'account_no' => $request->input('account_number'), 'bank_code' => $request->input('bank_code'), 'private_key' => $gateway->gateway_private_key, 'merchant_id' =>  env('AUTO_CREDIT_MERCHANT_ID')),
        ));

        $revHead = curl_exec($curl);
        $revHead = json_decode($revHead, true);
        curl_close($curl);


        //////update the agent database with agent bank details
        $agent->update([
            'bank_code' => $request->bank_code,
            'bank_name' => $request->bank_name,
            'account_name' => $request->account_name,
            'account_number' => $request->account_number,
            'revenue_code' => $revHead['revhead'],
        ]);
        return Redirect::route('agent.agent.profile', $agent->id)->with('success', 'Account Details Updated Successfully ');
    }
}
