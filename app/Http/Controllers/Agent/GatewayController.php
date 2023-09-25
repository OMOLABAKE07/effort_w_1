<?php

namespace App\Http\Controllers\Agent;

use App\AgentGateway;
use App\Gateway;
use App\Http\Controllers\Controller;
use App\Gateway\Agent;
use App\TenantGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Illuminate\Support\Str;

class GatewayController extends Controller
{
     /**
         * This is the constructor path
         */
        public function __construct()
        {
            $this->middleware(['auth']);
        }
    
         /**
         * this is the index
         *
         */
        public function index(Request $request)
        {
            return Inertia::render('Agent/Gateway/Index');
        }
    
        /**
         * function to get all data in Module table
         */
        public function get_gateways(Request $request)
        {
            $gateway = Gateway::select('*');
    
            if ($request->has('filters')) {
                //todo: query for filters
                if (!is_null($request->input('filters.search'))) {
                    $searchData = $request->input('filters.search');
                    $gateway->where('gateway_name', 'like', "%{$searchData}%");
                }
            }
            return $gateway->paginate(40);
        }
    
           /**
         * Create module method
         */
        public function create_gateway(Request $request)
        {
            
            $request->validate([
                'gateway_name' => 'required | unique:gateways',
                'status' => 'required',
            ]);
                
            $slug = Str::of($request->input('gateway_name'))->snake();
    
            Gateway::create([
                'gateway_name' => $request->input('gateway_name'),
                'code' => $slug,
                'status' => $request->input('status')
            ]);
    
            return Redirect::route('agent.gateway')->with('success', 'Your changes are saved now.');
        }


        /**
         * manage schoool gateway
         */
        public function manageGateway(Request $request)
        {

            if ($request->input('gtcode') == 'CreateGateway') {                
                $request->validate([
                    'gateway_id' => 'required',                    
                    'currency' => 'required',
                    'bank' => 'required',
                    'account_number' => 'required',
                ]);                
            } else {
                $request->validate([
                    'gateway_id' => 'required',
                    'gateway_merchant_id' => 'required',
                    'gateway_public_key' => 'required',
                    'gateway_private_key' => 'required',
                    'currency' => 'required',                    
                ]);
            }
           
            $bankDetail = explode(", ", $request->input('bank'));
            
            if ($request->input('gtcode') == 'CreateGateway') {
                if ($request->input('userType') == 'agent') { ////test for usertypr
                    $formData = array('api_token' =>  env('AUTO_CREDIT_API_TOKEN'), 'first_name' => $request->input('tenant_details.org_name'), 'last_name' => $request->input('tenant_details.org_title'),'email' => $request->input('tenant_details.email'),'password' => 'password', 'business_name' => $request->input('tenant_details.org_name'),'phone' => $request->input('tenant_details.phone'), 'bvn' => '123456789000', 'business_email' => $request->input('tenant_details.email'),'business_phone' => $request->input('tenant_details.phone'),'business_address' => $request->input('tenant_details.address'),'account_no' => $request->input('account_number'),'bank_code' => $bankDetail[0],'website' => url('/'));
                } elseif($request->input('userType') == 'tenant') {
                    $formData = array('api_token' =>  env('AUTO_CREDIT_API_TOKEN'), 'first_name' => $request->input('tenant_details.tenant_name'), 'last_name' => $request->input('tenant_details.tenant_short_name'),'email' => $request->input('tenant_details.admin_email'),'password' => 'password', 'business_name' => $request->input('tenant_details.tenant_name'),'phone' => $request->input('tenant_details.admin_phone'), 'bvn' => '123456789000', 'business_email' => $request->input('tenant_details.admin_email'),'business_phone' => $request->input('tenant_details.admin_phone'),'business_address' => $request->input('tenant_details.address'),'account_no' => $request->input('account_number'),'bank_code' => $bankDetail[0],'website' => $request->input('tenant_details')['domains'][0]['domain']);
                }                
                $curl = curl_init();
                curl_setopt_array($curl, array(
                  CURLOPT_URL => "https://test.creditpay.ng/api/create/merchant",
                  CURLOPT_RETURNTRANSFER => true,
                  CURLOPT_ENCODING => "",
                  CURLOPT_MAXREDIRS => 10,
                  CURLOPT_TIMEOUT => 0,
                  CURLOPT_FOLLOWLOCATION => true,
                  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                  CURLOPT_CUSTOMREQUEST => "POST",
                  CURLOPT_POSTFIELDS => $formData,                 
                ));               
                
                $createAutoCreditAct = curl_exec($curl);
                // dd ($createAutoCreditAct);
                $createAutoCreditAct= json_decode($createAutoCreditAct, true);
                curl_close($curl);                
                if ($createAutoCreditAct['success'] != true) {
                    return response()->json(['message' =>  'Payment Gateway Error, Contact admin.'], 422);
                }

                if ($createAutoCreditAct['success'] == true) {

                    if ($request->input('userType') == 'agent') { ////test for usertypr
                        $gateway = AgentGateway::firstOrNew([
                            'agent_id' => $request->input('tenant_id')
                        ]);
                    } elseif($request->input('userType') == 'tenant') {
                        $gateway = TenantGateway::firstOrNew([
                            'tenant_id' => $request->input('tenant_id')
                        ]);
                    }                    
                        
                    $gateway->gateway_merchant_id = $createAutoCreditAct['requestBody']['merchant']['merchant_id'];
                    $gateway->gateway_public_key = $createAutoCreditAct['requestBody']['merchant']['public_key'];
                    $gateway->gateway_private_key = $createAutoCreditAct['requestBody']['merchant']['private_key'];
                    $gateway->currency = $request->input('currency');
                    $gateway->gateway_id = $request->input('gateway_id');
                    // $gateway->tenant_id = $request->input('tenant_id');
                    $gateway->save();
                                        
                    return true;
                }

            } else {

                if ($request->input('userType') == 'agent') { ////test for usertypr
                    $gateway = AgentGateway::firstOrNew([
                        'agent_id' => $request->input('tenant_id')
                    ]);
                } elseif($request->input('userType') == 'tenant') {
                    $gateway = TenantGateway::firstOrNew([
                        'tenant_id' => $request->input('tenant_id')
                    ]);
                } 
    
                $gateway->gateway_merchant_id = $request->input('gateway_merchant_id');
                $gateway->gateway_public_key = $request->input('gateway_public_key');
                $gateway->gateway_private_key = $request->input('gateway_private_key');
                $gateway->currency = $request->input('currency');
                $gateway->gateway_id = $request->input('gateway_id');
                // $gateway->tenant_id = $request->input('tenant_id');
                $gateway->save();
                                    
                return true;
            }                       
        }


        /************
         * Get tenant gateway
         */
        public function getGateway(Request $request, $id){

            if($request->get('user') == 'agent'){
                $gateway = AgentGateway::where('agent_id', $id)->with('gateway')->first();
            } else {
                $gateway = TenantGateway::where('tenant_id', $id)->with('gateway')->first();
            }            

            return $gateway;
        }
    
         /**
         * Update module method
         */
        public function update_gateway(Request $request)
        {
            $gateway = Gateway::where('id', $request->id)->first();
                $request->validate([
                    'gateway_name' => 'required | unique:gateways',                  
                    'status' => 'required',
                ]);    

                $slug = Str::of($request->input('gateway_name'))->snake();
                
                $gateway->update([
                    'gateway_name' => $request->input('gateway_name'), 
                    'code' => $slug,                  
                    'status' => $request->input('status')
                ]); 
    
    
    
            return Redirect::route('agent.gateway')->with('success', 'Module Details Updated Successfully ');;
        }
    
    
        public function manage_status(Request $request)
        {
            return $this->switch_module_status($request->get('id'), $request->get('status'));
        }
    
        private function switch_module_status($id, $status)
        {
            return Gateway::where('id', $id)
                ->update([
                    'status' => $status
                ]);
        }
    
        ////////////function to delete module
        public function delete_gateway($id){
            $module = Gateway::find($id);
    
            $module->packages()->detach();
            $module->plans()->detach();
            $module->delete();
    
            return true;
        }
    
}
