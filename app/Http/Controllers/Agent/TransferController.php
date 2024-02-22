<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;

class TransferController extends Controller
{
    public function transfer()
    {
        return Inertia::render('Agent/Transfer/Index');
    }
    public function request_lin(Request $request)
    {
        $ogsera_url =  config('ogsera.url');

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])
            // https://ogsera.ogunstate.gov.ng/api/webhook/c12001
            ->post('https://ogsera.ogunstate.gov.ng/api/edutams/registration/classes', [
                'regData' => $request->regData,
            ]);

        $api_response = $response->json();
        dd($api_response);

        activity()->log('requested lin for students');
        // if ($api_response['status'] === true) {
        try {
            if ($api_response && isset($api_response['data']['successful']) && count($api_response['data']['successful']) > 0) {
            } else if ($api_response && isset($api_response['data']['error'])) {
                throw new \Exception($api_response['data']['error']);
            }
            return response()->json(['status' => true, 'data' => $api_response], 200);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()], 400);
        }
    }
}
