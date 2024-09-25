<?php

use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\TenantGateway;
use Illuminate\Support\Facades\Http;

/*********************
 * Function to verify autocredit payment
 */


function verifyAutocreditPayment($transref, $user_id)
{


  $private_key = TenantGateway::where('tenant_id', tenant('id'))->with('gateway')->first()->gateway_private_key;

  $url = env('AUTO_CREDIT_URL2') . "/api/v1/payment/new/transactions/verify-transaction?private_key=$private_key&transaction_id=$transref";

  $res = Http::get($url);
  $response = $res->json();

  if ($response['status'] == true) {
    $data = [
      'user_id' => $user_id,
      'transref' => $transref,
      'resp_code' => $response['data']['orderid'],
      'resp_desc' => $response['data']['orderid'],
      'pan' => $response['data']['orderid'],
      'raw_response' => json_encode($response['data']),
      'status' => strtolower($response['data']['status']) == 'approved' ? 'APPROVED' : 'DECLINED',
      'trans_date' => $response['data']['date_paid'],
      // 'amount_paid' => $result['data']['payment']['chargedAmount'],
    ];
  } else {
    $data = [
      'user_id' => $user_id,
      'transref' => $transref,
      'resp_code' => $response['message'],
      'resp_desc' => $response['message'],
      'pan' => $response['message'],
      'raw_response' => $response['message'],
      'status' => 'DECLINED',
      'trans_date' => date('Y-m-d H:i:s'),
      // 'amount_paid' => $result['data']['payment']['chargedAmount'],
    ];
  }

  return $data;
}

function verifySkoolPayPayment($transref, $user_id)
{

  $public_key = TenantGateway::where('tenant_id', tenant('id'))->with('gateway')->first()->gateway_public_key;

  $url = config('skoolpay.url') . "/api/verify_transaction/" . $transref;

  $res = Http::withHeaders(['publicKey' => $public_key])->get($url);
  $response = $res->json();

  if ($response['status'] == 'success') {
    $data = [
      'user_id' => $user_id,
      'transref' => $transref,
      'resp_code' => 200,
      //   'resp_desc' => $response['data'][''],
      //   'pan' => $response['data']['security_info'],
      'raw_response' => json_encode($response['data']),
      'status' => strtolower($response['data']['transaction_status']) == 'approved' ? 'APPROVED' : 'DECLINED',
      'trans_date' => $response['data']['initiated_at'],
      // 'amount_paid' => $result['data']['payment']['chargedAmount'],
    ];
  } else {
    $data = [
      'user_id' => $user_id,
      'transref' => $transref,
      'resp_code' => $response['message'],
      'resp_desc' => $response['message'],
      'pan' => $response['message'],
      'raw_response' => $response['message'],
      'status' => 'DECLINED',
      'trans_date' => date('Y-m-d H:i:s'),
      // 'amount_paid' => $result['data']['payment']['chargedAmount'],
    ];
  }

  return $data;
}

/**************************
 * function to verify express payment 
 */
function verifyXpressPay($transref, $user_id)
{

  $data = [];
  $public_key = TenantGateway::where('tenant_id', tenant('id'))->with('gateway')->first()->gateway_public_key;

  $result = array();

  $postdata =  array(
    'publicKey' => $public_key,
    'transactionId' => $transref
  );

  $ch = curl_init();
  curl_setopt($ch, CURLOPT_URL, env('XPRESS_PAY_URL_REQUERY', 'https://api.xpresspayonline.com/v1/payments/query'));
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
  //   dd($result['status'] == "FAILED");

  if (isset($result['status']) && $result['status'] != "FAILED") {

    $data = [
      'user_id' => $user_id,
      'transref' => $transref,
      'resp_code' => $result['data']['payment']['paymentResponseCode'],
      'resp_desc' => $result['data']['payment']['paymentResponseMessage'],
      'pan' => $result['data']['payment']['paymentResponseCode'],
      'raw_response' => json_encode($result['data']['payment']),
      'status' => '000' == $result['data']['payment']['paymentResponseCode'] ? 'APPROVED' : 'DECLINED',
      'trans_date' => $result['data']['payment']['createdAt'],
      // 'amount_paid' => $result['data']['payment']['chargedAmount'],
    ];
  } else {
    $data = [
      'user_id' => $user_id,
      'transref' => $transref,
      'resp_code' => "--",
      'resp_desc' => "Transaction cancle",
      'pan' => NULL,
      'raw_response' => json_encode([]),
      'status' =>  'DECLINED',
      'trans_date' => date('Y-m-d'),
      // 'amount_paid' => $result['data']['payment']['chargedAmount'],
    ];
  }

  return $data;
}


/*****************************
 * function to save gateway response to payment history
 */
function saveGatewayResponse($gatewayResponse)
{
  $transaction = BursaryPaymentTransaction::where('bulk_orderid', $gatewayResponse['transref'])->where('user_id', $gatewayResponse['user_id'])->get();

  foreach ($transaction as $key => $transaction) {
    $transaction->resp_code = $gatewayResponse['resp_code'];
    // $transaction->resp_desc = $gatewayResponse['resp_desc'];
    // $transaction->pan = $gatewayResponse['pan'];
    $transaction->raw_response = $gatewayResponse['raw_response'];
    $transaction->status = $gatewayResponse['status'];
    $transaction->trans_date = $gatewayResponse['trans_date'];
    // $transaction->amount_paid = $gatewayResponse['amount_paid'];
    $transaction->save();

    activity()
      ->withProperties($transaction)->log($transaction->status . ' transaction created for ' . $transaction->description);
  }


  return true;
}
