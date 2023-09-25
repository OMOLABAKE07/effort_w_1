<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\PaymentTransaction;
use App\Tenant;
use App\Tenant\DataUpdate;
use App\Tenant\DataUpdateTransaction;
use App\Tenant\School;
use App\Tenant\Student;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use App\Tenant\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class DataUpdateController extends Controller
{
    public function index()
    {
        return Inertia::render("App/DataUpdate/Index");
    }

    public function FunctionName(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $subschool = SubSchool::where('id', $subschid)->first();
        $school = School::join('sub_schools as subch', 'schools.id', 'subch.school_id')
                    ->where('subch.id', $subschid)->first();
        $tenant = Tenant::where('id', $school->sch_title)->first();
        $school_code = $subschool->school_state_code ? $subschool->school_state_code : $tenant->school_code;
    }

    public function save_record(Request $request)
    {
        
        $data=$request->all();
        
        $checkForPendingProcess= DataUpdate::where([
            'userid'=> $request->userid,
            'ogsera_status'=>'processing',
        ])->get();

        if(count($checkForPendingProcess) > 0) return response('Already have a pending process', 520);
        $saveData=new DataUpdate ;
        $saveData->userid=$data["originalData"]["userRecords"]["userid"];
        $saveData->image=$data["originalData"]["userRecords"]["image"];
        $saveData->fname=$data["originalData"]["userRecords"]["fname"];
        $saveData->lname=$data["originalData"]["userRecords"]["lname"];
        $saveData->mname=$data["originalData"]["userRecords"]["mname"];
        $saveData->sex=$data["originalData"]["userRecords"]["sex"];
        $saveData->dob=$data["originalData"]["userRecords"]["dob"];
        $saveData->address=$data["originalData"]["userRecords"]["address"];
        $saveData->religion=$data["originalData"]["userRecords"]["religion"];
        $saveData->initial_data=$data["originalData"];
        $saveData->lga_id=$data["originalData"]["userRecords"]["lga_id"];
        $saveData->change_of_data_prove='Processing';
         
        $saveData->save();
        
       activity()->log('Initiated student Biodata request');

        if($saveData) {
            return response($saveData, 200);
        }
        return response('Something went wrong, please try again later', 500);

    }

    public function change_status_to_sync(Request $request,$id)
    {
       $updateData=DataUpdate::where('id', $id)->update([
           'ogsera_status' => 'processing',
           'synced' => 'yes',
           'fname' => $request->fname,
           'lname' => $request->lname,
           'mname' => $request->mname,
           'fname' => $request->fname,
           'sex' => $request->sex,
           'dob' => $request->dob,
           'address' => $request->address,
           'religion' => $request->religion,
           'change_of_data_prove' => $request->change_of_data_prove,
           'class_programme_id' => $request->user_class_programme_id,
           
           'lga_id' => $request->new_lga_id,
           'class_name' => $request->new_class_name,
       ]);
       activity()->log('Synced student Biodata update to OGSERA');

       if($updateData > 0) return response('Action successful', 200);
       return response('Action not successful', 500);
    }

    public function update_data(Request $request)
    {
        
        $editData=DataUpdate::where('id', $request->id)->update([
            'userid' => $request->userid,
            'image' => $request->image,
            'fname' => $request->fname,
            'lname' => $request->lname,
            'mname' => $request->mname,
            'sex' => $request->sex,
            'dob' => $request->dob,
            'address' => $request->address,
            'religion' => $request->religion,
            'class_name' => $request->class_name,
            'lga_id' => $request->lga_id,
            'class_programme_id' => $request->class_programme_id,
        ]);

       activity()->log('Edited student Biodata request');

        if($editData) {
            return response('Action successful', 200);
        }
        return response('Something went wrong, please try again later', 500);

    }

    public function paginated(Request $request)
    {
        $data= DataUpdate::where(['expunged' => 'no']);
        if($request->has("not_synced")) {
            $data->where(['synced' => 'no', ]);
        } else {
            $data->where(['synced' => 'yes', ]);

        }
        if($request->has("notPaginated")) {
            $data->where(['has_paid' => 'no']);
            if($request->has("filters")) {
                if(!is_null($request->input("filters.search"))) {
                    $data->where('userid', $request->input("filters.search"));

                }
               
            }
            return response($data->orderBy('created_at', 'desc')->get(), 200);
        }

        return response()->json($data->orderBy('created_at', 'desc')->paginate(40), 200);
    }

    public function create_transaction(Request $request)
    {
        // dd(tenant('id'));
        
        $transactionData=[];
        $randomBulk ="BULK_ID". Str::random(11);
        
        foreach ($request->data as $key => $value) {
            $random = Str::random(11);
            // $transactionData[]=[
            //     "trans_id" => $random,
            //     "user_id" => $value,
            //     "bulk_transaction_id" => $randomBulk,
            //     "amount" => $request->price,
            //     "trans_status" => "pending",
            //     "trans_desc" => "Biodata and change of class Payment",
            //     "trans_date" => Carbon::now()->toDateTimeString(),
            //     "created_at" =>Carbon::now()->toDateTimeString(),
            //     "updated_at" =>Carbon::now()->toDateTimeString()
            // ];
            $transactionData[]=[
                "trans_id" => $random,
                "tenant_id" => tenant('id'),
                "payment_revenue_head_id" =>1,
                "user_id" => $value,
                "bulk_transaction_id" => $randomBulk,
                "amount" => $request->price,
                "trans_status" => "pending",
                "trans_desc" => "Biodata and change of class Payment",
                "trans_date" => Carbon::now()->toDateTimeString(),
                "created_at" =>Carbon::now()->toDateTimeString(),
                "updated_at" =>Carbon::now()->toDateTimeString()
            ];
        }
        // dd( $transactionData);
        // DataUpdateTransaction::insert($transactionData);
        PaymentTransaction::insert($transactionData);
          
  
         
        activity()->log('New payment transaction created for Biodata update ' . tenant('id'));
        return  response([
            "bulk_id" => $randomBulk,
            "price" => floor((int)$request->price * count($transactionData)),
            "revenue_code" => getPaymentRevenueHead(1)->code
        ]);
    }

    public function create_transaction_response(Request $request)
    {
        return $this->get_payment_status($request->get('transref'), env('AUTO_CREDIT_PRI_KEY'));
       
    }

    private function get_payment_status($transref, $private_key)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => env('AUTO_CREDIT_URL2', 'http://autocredit.cc') . "/payments/$transref?token=$private_key",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET"
        ));

        $response = curl_exec($curl);
        $result = json_decode($response, true);

        //$transid = $result['data']['transid'];
        $status = $result['status'] ?? false;
        // $previous_units = SmsSubscription::where('sub_school_id', $this->subschool_id)->first()->sms_units;
        if ($status == 'success') {
            
            
            $data= PaymentTransaction::where([
                'bulk_transaction_id'=> $transref,
                'tenant_id'=> tenant('id'),
                'payment_revenue_head_id'=>1
            ])
            ->update([
                'trans_status' => 'approved', 'trans_response' => $response
            ]);
            $data = PaymentTransaction::where([
                'bulk_transaction_id'=> $transref,
                'tenant_id'=> tenant('id'),
                'payment_revenue_head_id'=>1
            ])->select('user_id')->get()->toArray();
            $studentIds= array_column($data, "user_id");

            $dataUpdate= DataUpdate::whereIn('id', $studentIds)->update([
                'has_paid' => 'yes'
            ]);
            
        } 
        else if($status ==false){
            return PaymentTransaction::where([
                'bulk_transaction_id'=> $transref,
                'tenant_id'=> tenant('id'),
                'payment_revenue_head_id'=>1
            ])
            ->update([
                'trans_status' => 'failed', 'trans_response' => $response
            ]);

            return response('Action not successful', 500);
        }
        else {
            
            return DataUpdateTransaction::where('bulk_transaction_id', $transref)
                ->update([
                    'trans_status' => 'pending', 'trans_response' => $response
            ]);
        }
        curl_close($curl);

        return true;
    }

    public function pending_transactions(Request $request)
    {
        // $data = PlacementPaymentTransaction::with('users')
        // ->where([
        //     'session_id'=> $request->session,
        //     'trans_status'=> 'pending',
        // ])->get();

        $data= PaymentTransaction::select(DB::raw("
            COUNT(trans_id) as total_users,
            SUM(amount) as total_amount

        "), 'bulk_transaction_id','trans_status', 'trans_desc', 'trans_response')->groupBy('bulk_transaction_id');
        if($request->has("filters")) {
            if(!is_null($request->input("filters.search"))) {
                $data->where('bulk_transaction_id', $request->input("filters.search"));
            }
            if(!is_null($request->input("filters.status"))) {
                $data->where('trans_status', $request->input("filters.status"));
            }
        }
        $data=$data->where([
            'tenant_id'=> tenant('id'),
            'payment_revenue_head_id'=>1
        ])->orderBy('created_at', 'desc')->paginate(20);
        // foreach ($data as $key => $value) {
        //    json_decode($value['trans_response']);
        //    dd(json_decode($value['trans_response']));
        // }
        return response($data, 200);
    }

    public function auto_update_from_ogsera(Request $request)
    {
        // Log::info($request->all());
       activity()->log('Auto update records based on Approved Biodata request On OGSERA');
        
        $request->validate([
            'status' => 'required|string',
            'fname' => 'required|string',
            'lname' => 'required|string',
            'mname' => 'required|string',
            'sex' => 'required|string',
            'dob' => 'required',
            'address' => 'required|string',
            'lga_id' => 'required',
            'religion' => 'required'
        ]);
        // Log::info($request->status);
        if($request->status =="approved"){
            // Log::info($request->reference_id);
            $dataUpdate = DataUpdate::where('id', $request->reference_id)->update([
                'ogsera_status' => 'approved'
            ]);

            $student= Student::where('learner_id', $request->userid)->first();
            if($student) {
                $user=User::where('id', $student->user_id)->first();
                // Log::info($user);
                $user->fname=$request->fname;
                $user->lname=$request->lname;
                $user->mname=$request->mname;
                $user->sex=$request->sex;
                $user->dob=$request->dob;
                // $user->image=$request->image;
                $user->address=$request->address;
                $user->lga_id=$request->lga_id;
                $user->religion=$request->religion;
                $user->save();
            }
            
        } else{
            
            $dataUpdate=DataUpdate::where('id', $request->reference_id)->update([
                'ogsera_status' => 'declined',
                'declination_message' => $request->declination_message,
            ]);
        }
    }

    public function update_local_record(Request $request, $id)
    {
        // $request->validate([
        //     'ogsera_status' => 'required|string',
        //     'fname' => 'required|string',
        //     'lname' => 'required|string',
        //     'mname' => 'required|string',
        //     'sex' => 'required|string',
        //     'dob' => 'required',
        //     'address' => 'required|string',
        //     'lga_id' => 'required',
        //     'religion' => 'required'
        // ]);
       $data=DataUpdate::where('id', $id)->first();
       $data->ogsera_status=$request->status;
       if($request->status=="declined") {
        $data->declination_message=$request->declination_message;

       } else if($request->status=="approved") {
            $user= User::where('user_id', $request->userid)->first();
            if(null != $user) {
                $user->fname=$request->fname;
                $user->lname=$request->lname;
                $user->mname=$request->mname;
                $user->sex=$request->sex;
                $user->dob=$request->dob;
                // $user->image=$request->image;
                $user->address=$request->address;
                $user->lga_id=$request->lga_id;
                $user->religion=$request->religion;
                $user->religion=$request->religion;
                $user->save();
                
            }
       }
       $data->save();
       return true;
    }
}
