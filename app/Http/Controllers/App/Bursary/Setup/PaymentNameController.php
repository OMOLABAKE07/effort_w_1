<?php

namespace App\Http\Controllers\App\Bursary\Setup;

use App\Http\Controllers\Controller;
use App\Tenant;
use App\Agent;
use App\Tenant\Bursary\BursaryPaymentName;
use App\TenantGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentNameController extends Controller
{
    public function createPaymentName(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'account_number' => 'required',
            'pay_option' => 'required',
            'status' => 'required',
            'bank' => 'required',
            'fee_bearer' => 'required',
        ]);


        $agent = Agent::where('id', tenant('agent_id'))->first();

        $bankDetail = explode(", ", $request->input('bank'));

        $accountName =  '';

        /////////////connecting to paystack API to validate account number
        $wema_subscription_key = config('walletservice.wema.subscription_key');
        $x_api_key = config('walletservice.wema.x_api_key');
        $base_url = config('walletservice.wema.base_url');

        /////////////connecting to API to validate account number
        $url = $base_url . "/debit-wallet/api/Shared/AccountNameEnquiry/" . $bankDetail[0] . "/" . $request->account_number;

        $response = Http::withHeaders([
            'x-api-key' => $x_api_key,
            'Content-Type' => 'application/json',
            'Cache-Control' => 'no-cache',
            'Ocp-Apim-Subscription-Key' => $wema_subscription_key
        ])->get($url);

        $response = $response->json();

        if ($response && !is_null($response['result']['accountName'])) {
            $accountName = $response['result']['accountName'];
        } else {
            return response()->json(['message' => 'Could not validate account'], 422);
        }


        // $response = Http::post('https://www.autocredit.cc/api/revhead', [
        //     'api_token' =>  env('AUTO_CREDIT_API_TOKEN'),
        //     'revname' => $request->input('name'),
        //     'account_no' => $request->input('account_number'),
        //     'bank_code' => $bankDetail[0],
        //     'merchant_id' => TenantGateway::where('tenant_id', tenant('id'))->with('gateway')->first()->gateway_merchant_id,
        // ]);

        $gateway = TenantGateway::where('tenant_id', tenant('id'))->with('gateway')->first();
        if (!$gateway) {
            return response()->json(['message' => 'Payment gateway not set yet, contact agent.'], 422);
        }

        if ($gateway->gateway_merchant_id && $gateway->gateway->code == 'skoolpay') {
            $merchantId = $gateway->gateway_merchant_id;

            $response = Http::withHeaders([
                "access-control-allow-credentials" => "false",
                "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
                "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
                "access-control-allow-origin" => "*",
                "accept" => 'application/json',
                'publicKey' => $gateway->gateway_public_key, // Include publicKey in headers
                'privateKey' => $gateway->gateway_private_key, // Include privateKey in headers
            ])

                ->post('https://live.skoolpay.ng/api/update_revenue/' . $merchantId, [

                    'revenue_name' => $request->input('name'),
                    'bank_name' => $bankDetail[1],
                    'bank_code' => $bankDetail[0],
                    'bank_account_number' => $request->input('account_number'),
                    'bank_account_name' => $accountName,
                    'publicKey' => $gateway->gateway_public_key,
                    'privateKey' => $gateway->gateway_private_key,

                ]);


            $revHead = $response->json();
        } else {
            $rev_code =  strtoupper(mb_substr($bankDetail[1], 0, 2)) . substr(str_shuffle("0123456789"), 0, 5);
            $revHead = [
                'success' => true,
                'revhead' => $rev_code,
            ];
        }

        if ($revHead['status'] === "success") {

            BursaryPaymentName::create([
                'name' => $request->input('name'),
                'pay_option' => $request->input('pay_option'),
                'account_number' => $request->input('account_number'),
                'bank_name' => $bankDetail[1],
                'bank_code' => $bankDetail[0],
                'fee_bearer' => $request->input('fee_bearer'),
                'account_name' => $accountName,
                'modules' => json_encode($request->input('modules')),
                'status' => $request->input('status'),
                'rev_code' => $revHead['data']['revenue_code'],
            ]);

            $tenant = Tenant::where('id', tenant('id'))->first();
            if (is_null($tenant->settlement_account)) {
                $tenant->settlement_account = $request->input('account_number');
                $tenant->bank_name = $bankDetail[1];
                $tenant->save();
            }

            activity()
                ->withProperties([
                    'Name' => $request->input('name'),
                    'Pay Option' => $request->input('pay_option'),
                    'Account Number' => $request->input('account_number'),
                    'Bank Name' => $bankDetail[1],
                    'Revenue Code' => $revHead['data']['revenue_code'],
                    'Fee Bearer' => $request->input('fee_bearer'),
                    'Account Name' => $accountName,
                    'Modules dependent on this payment' => json_encode($request->input('modules')),
                    'Status' => $request->input('status'),
                ])
                ->log('Created a new payment name');

            return true;
        } else {
            return response()->json(['message' => 'Payment gateway error, contact admin.', 'gateway_response' => $revHead], 422);
        }
    }

    /***********************
     * function to get all payment names
     */
    public function getPaymentNames(Request $request)
    {

        if ($request->input('filters.search') != '') {
            $searchData = $request->input('filters.search');
            $paynames = BursaryPaymentName::where('name', 'like', "%{$searchData}%")->paginate(10);
        } else {
            $paynames = BursaryPaymentName::paginate(10);
        }

        return $paynames;
    }

    /**
     * Manage subscholl status
     */
    public function manage_status(Request $request)
    {
        return $this->switch_module_status($request->get('id'), $request->get('status'));
    }

    public function updateRevenueCode(Request $request)
    {
        $tenant_id = tenant('id');

        $tenantGatewayData = TenantGateway::where('tenant_id', $tenant_id)
            ->select('gateway_merchant_id', 'gateway_public_key', 'gateway_private_key')
            ->first();

        $merchantId = $tenantGatewayData->gateway_merchant_id;

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json',
            'publicKey' => $tenantGatewayData->gateway_public_key, // Include publicKey in headers
            'privateKey' => $tenantGatewayData->gateway_private_key, // Include privateKey in headers
        ])

            ->post('https://live.skoolpay.ng/api/update_revenue/' . $merchantId, [

                'revenue_name' => $request->paydata['name'],
                'bank_name' => $request->paydata['bank_name'],
                'bank_code' => $request->paydata['bank_code'],
                'bank_account_number' => $request->paydata['account_number'],
                'bank_account_name' => $request->paydata['account_name'],
                'publicKey' => $tenantGatewayData->gateway_public_key,
                'privateKey' => $tenantGatewayData->gateway_private_key,

            ]);


        $api_response = $response->json();

        if ($api_response['status'] === "success") {

            $updateMerchantId = BursaryPaymentName::where('id', $request->paydata['id'])->first();

            if ($updateMerchantId) {
                $updateMerchantId->update([
                    'old_revenue_code' => $request->paydata['rev_code'],
                    'rev_code' => $api_response['data']['revenue_code'],
                ]);
            }

            return response()->json(['message' => 'Revenue code updated successfully.']);
        } else {
            return response()->json(['message' => 'Record not found.'], 404);
        }
    }


    /**
     * 
     */
    private function switch_module_status($id, $status)
    {
        $old_status = BursaryPaymentName::where('id', $id)->select('status')->first();

        BursaryPaymentName::where('id', $id)
            ->update([
                'status' => $status
            ]);


        activity()
            ->withProperties([
                'Old Status' => $old_status,
                'New Status' => $status,
            ])
            ->log('Changed payment name status');

        return true;
    }


    /*************************************** 
     * function to edit bank details
     */
    public function editBankDetails(Request $request)
    {

        $request->validate([
            'account_number' => 'required',
            'bank' => 'required',
        ]);

        $bankDetail = explode(", ", $request->input('bank'));
        $agent = Agent::where('id', tenant('agent_id'))->first();

        if ($agent->org_name != 'WEMA BANK') {
            /////////////connecting to paystack API to validate account number
            $response = Http::withHeaders([
                'Authorization' => 'Bearer sk_test_0d6f9bd91b2f78af2f23d1198ab8dbcd2fc6a9a9',
                'Cache-Control' => 'no-cache'
            ])->get("https://api.paystack.co/bank/resolve?account_number=" . $request->input('account_number') . "&bank_code=" . $bankDetail[0]);

            return $response;
        }
    }

    public function saveBankDetails(Request $request)
    {
        $request->validate([
            'account_number' => 'required',
            'bank' => 'required',
        ]);


        $bankDetail = explode(", ", $request->input('bank'));
        $agent = Agent::where('id', tenant('agent_id'))->first();

        $accountName =  '';

        // if ($agent->org_name == 'WEMA BANK') {
        //     $url = "http://wema-alatdev-apimgt.azure-api.net/alat-faith-tems/api/v1/Customer/TamsCustomerDetails/" . $request->input('account_number');
        //     $curl = curl_init($url);

        //     curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "GET");
        //     curl_setopt($curl, CURLOPT_URL, $url);
        //     curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        //     # Request headers
        //     $headers = array(
        //         'Cache-Control: no-cache',
        //         'Ocp-Apim-Subscription-Key: eb21d081eb024bfbb85b82d483993ee7',
        //     );
        //     curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        //     $resp = curl_exec($curl);
        //     curl_close($curl);

        //     $res = json_decode($resp);
        //     $accountName = $res->response->name;
        // } 

        // else {
        //     /////////////connecting to paystack API to validate account number
        //     $response = Http::withHeaders([
        //         'Authorization' => 'Bearer sk_test_0d6f9bd91b2f78af2f23d1198ab8dbcd2fc6a9a9',
        //         'Cache-Control' => 'no-cache'
        //     ])->get("https://api.paystack.co/bank/resolve?account_number=" . $request->input('account_number') . "&bank_code=" . $bankDetail[0]);

        //     if ($response['status'] == false) {
        //         return response()->json(['message' => $response['message']], 422);
        //     }

        //     $accountName = $response['data']['account_name'];
        // }

        $wema_subscription_key = config('walletservice.wema.subscription_key');
        $x_api_key = config('walletservice.wema.x_api_key');
        $base_url = config('walletservice.wema.base_url');

        /////////////connecting to API to validate account number
        $url = $base_url . "/debit-wallet/api/Shared/AccountNameEnquiry/" . $bankDetail[0] . "/" . $request->account_number;

        $response = Http::withHeaders([
            'x-api-key' => $x_api_key,
            'Content-Type' => 'application/json',
            'Cache-Control' => 'no-cache',
            'Ocp-Apim-Subscription-Key' => $wema_subscription_key
        ])->get($url);

        $response = $response->json();

        if ($response && !is_null($response['result']['accountName'])) {
            $accountName = $response['result']['accountName'];
        } else {
            return response()->json(['message' => 'Could not validate account'], 422);
        }


        $rev_code =  strtoupper(mb_substr($bankDetail[1], 0, 2)) . substr(str_shuffle("0123456789"), 0, 5);
        $payname = BursaryPaymentName::find($request->input('id'));
        $payname->bank_name = $bankDetail[1];
        $payname->bank_code = $bankDetail[0];
        $payname->account_number = $request->input('account_number');
        $payname->rev_code = $request->input('rev_code');
        $payname->account_name = $accountName;

        $payname->save();

        $tenant = Tenant::where('id', tenant('id'))->first();
        if (is_null($tenant->settlement_account)) {
            $tenant->settlement_account = $request->input('account_number');
            $tenant->bank_name = $bankDetail[1];
            $tenant->save();
        }

        activity()
            ->withProperties([
                'Old Bank Name' => $payname->getOriginal('bank_name'),
                'Old Bank Code' => $payname->getOriginal('bank_code'),
                'Old Account Number' => $payname->getOriginal('account_number'),
                'Old Revenue Code' => $payname->getOriginal('rev_code'),
                'Old Account Name' => $payname->getOriginal('account_name'),
                'New Bank Name' => $bankDetail[1],
                'New Bank Code' => $bankDetail[0],
                'New Account Number' => $request->input('account_number'),
                'New Revenue Code' => $request->input('rev_code'),
                'New Account Name' => $accountName,

            ])
            ->log('Changed payment name bank details');

        return true;
    }

    /********************************************
     * update payment details
     */
    public function updatePaymentName(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'pay_option' => 'required',
            'fee_bearer' => 'required',
        ]);

        $payname = BursaryPaymentName::find($request->input('id'));
        $payname->name = $request->input('name');
        $payname->pay_option = $request->input('pay_option');
        $payname->fee_bearer = $request->input('fee_bearer');
        $payname->modules = json_encode($request->input('modules'));

        $payname->save();

        activity()
            ->withProperties([
                'Old Payment Name' => $payname->getOriginal('bank_name'),
                'Old Pay Option' => $payname->getOriginal('bank_code'),
                'Old (Modules dependent on this payment)' => $payname->getOriginal('modules'),
                'Old Fee Bearer' => $payname->getOriginal('fee_bearer'),
                'New Payment Name' => $request->input('name'),
                'New Pay Option' => $request->input('pay_option'),
                'New Modules dependent on this payment' => json_encode($request->input('modules')),
                'New Fee Bearer' => $request->input('fee_bearer'),

            ])
            ->log('Changed payment name details');
    }
}
