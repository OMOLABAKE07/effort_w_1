<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Tenant\PlacementPaymentTransaction;
use App\Tenant\Session;
use App\Tenant\SessionTerm;
use App\Tenant\StudentRegistration;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;
use Illuminate\Support\Str;
use App\Tenant;
use App\Tenant\School;
use App\Tenant\SubSchool;
use App\Tenant\Classes;
use App\Tenant\Student;

class PlacementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Inertia::render('App/Placement/Index');
    }


    public function log_activity(Request $request)
    {
        $student= Student::with('user')->where('learner_id', $request->learnerid)->firstOrFail();
        $mssg="";
       if($request->action == "add") {
           $mssg= auth()->user()->fname . ' ' . auth()->user()->lname . " set " . $student->user->fname . $student->user->lname . " placement to". $request->school_name;
        } else {
            $mssg= auth()->user()->fname . ' ' . auth()->user()->lname . " removed " . $student->user->fname . $student->user->lname . " placement school (". $request->school_name .")";

        }
        activity($mssg);
    }

    public function all_students(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $subschool = SubSchool::where('id', $subschid)->first();
        $school = School::join('sub_schools as subch', 'schools.id', 'subch.school_id')
                    ->where('subch.id', $subschid)->first();
        $tenant = Tenant::where('id', $school->sch_title)->first();
        $code = $subschool->school_state_code ? $subschool->school_state_code : $tenant->school_code;
        $data=false;
        try {
            $getSchoolInfo = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json, text/plain, */*'
            ])->get(config("ogsera.url")."/api/edutams/placement/get-quota/".$code);
            $data=json_decode($getSchoolInfo->body(), true);
        } catch (\Throwable $th) {
            return response()->json('Network error', 400);
        }

        if(!$data) return response()->json('Something went wrong', 500);
        // return($data);
        if(count($data["school_info"]["student_placement"])){
            $placementRecords = array_column(array_column($data["school_info"]["student_placement"],"user"), 'userid');
        }else{
            $placementRecords = [];
        }

        $subschid = Cookie::get('current_sub_school');
        $activeTerm =SessionTerm::where(['sub_school_id' => $subschid, 'status' => 'active'])->first();
        $classId = Classes::join('divisions as div', 'div.id', 'classes.division_id')->where(['div.div_code' => 'PRY', 'div.sub_school_id' => $subschid])->max('order');
        $prysixFromOgsera= $data["pry_six"];
        $students = StudentRegistration::with(['users.student','class_description.myClass.myClass'])
                        ->join('session_terms as st','student_registrations.session_term_id', 'st.id')
                            ->whereHas("class_description.myClass.myClass", function ($q) use ($classId) {
                            $q->where('order', $classId);
                        })
        ->whereHas('users.student', function($query) use ($prysixFromOgsera) {
            $query->whereIn('learner_id', $prysixFromOgsera);
        })
        ->where('st.term_id', 3)
        ->where(['sync_status'=> 'yes', 'session_term_id' =>$activeTerm->id])->distinct();
        // ->where('st.term_id', 3)->
        // FILTERS

        // dd($students->get());

        // if ($request->input("filters.ses_id") != null) {
        //     $students->where([
        //         'st.session_id'=> $request->input('filters.ses_id'),
        //         'st.status'=> 'active'
        //     ]);
        // }
        // dd($activeTerm->id);
        // dd($students->get());
        if (!is_null($request->input('filters.search'))) {

            $students->whereHas('users',function ($query) use ($request) {
                $search='%'.$request->input('filters.search').'%';
                $query->where('lname', 'like', $search)
                ->orWhere('fname', 'like', $search)
                ->orWhere('mname', 'like', $search)
                ->orWhere('email', 'like', $search)
                ->orWhere('phone', 'like', $search)
                ->orWhere('user_id', 'like', $search);
            });
        }

        if($request->has("placed")) {
            $students->whereHas('users.student', function($query)use($placementRecords) {
                $query->whereNotIn('learner_id', $placementRecords);
            });

        }

        if($request->has("unplaced")) {
            $students->whereHas('users.student', function($query)use($placementRecords) {
                $query->whereIn('learner_id', $placementRecords);
            });


        }


        if($request->has('notPaginated')) {
            $approvedTransactions=DB::table("placement_payment_transactions")->where([
                'trans_status' => 'approved',
                'session_id' => $request->activeSession
            ])->select('user_id')->get()->toArray();

            $students->whereNotIn('user_id', array_column($approvedTransactions, 'user_id'));
            if($request->has("filters")) {
                $students->whereHas('users.student', function($query)use($request) {
                    if(!is_null($request->input("filters.search"))) {
                        $query->where('learner_id', $request->input("filters.search"));
                    }
                });

            }
            return response($students->get(), 200);

        }

        $students=$students->paginate(40);
        // dd($students);
        // dd($data["student_placement"]);
        if(count($students) > 0) {
            foreach ($students as $key => $value) {

                $value["school"] = $data["school_info"];
                $currentStudentPlacement =  null;

                 if(count($data['school_info']["student_placement"])){
                    $currentStudentPlacement = collect($data['school_info']["student_placement"])->first(function($val, $key) use($value) {
                            return $val["user"]["userid"] == $value["users"]["student"]["learner_id"];

                    });
                 }
                if($currentStudentPlacement != null){
                    $value["users"]["student_placement"]= $currentStudentPlacement;
                } else {
                    $value["users"]["student_placement"]=null;
                }

                // $paymentStatus= PlacementPaymentTransaction::where([
                //     'user_id' => $value['user_id'],
                //     'session_id' => $request->input("filters.ses_id"),
                //     'trans_status' => 'approved'
                // ])->first();
                // $value['paymentStatus'] = $paymentStatus ?$paymentStatus->trans_status : false;


            }

        }
        $sessionId= $request->filters != null ?  $request->input("filters.ses_id") : Session::where('status', 'active')->first()->id;
        // $requeryStatus=PlacementPaymentTransaction::where([
        //     'session_id' => $sessionId,
        //     'trans_status' => 'pending',
        // ])->get();
        
        return response(["data"=>$students, "requery" => false, ], 200);

    }

    public function pending_transactions(Request $request)
    {
        // $data = PlacementPaymentTransaction::with('users')
        // ->where([
        //     'session_id'=> $request->session,
        //     'trans_status'=> 'pending',
        // ])->get();

        $data= PlacementPaymentTransaction::where('session_id', $request->session)->select(DB::raw("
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
        $data=$data->orderBy('created_at', 'desc')->paginate(20);
        // foreach ($data as $key => $value) {
        //    json_decode($value['trans_response']);
        //    dd(json_decode($value['trans_response']));
        // }
        return response($data, 200);
    }

    public function create_transaction(Request $request)
    {

        $transactionData=[];
        $randomBulk ="BULK_ID". Str::random(11);

        foreach ($request->data as $key => $value) {
            $random = Str::random(11);
            $transactionData[]=[
                "trans_id" => $random,
                "user_id" => $value,
                "bulk_transaction_id" => $randomBulk,
                "amount" => $request->price,
                "trans_status" => "pending",
                "trans_desc" => "Placement Payment",
                "trans_date" => Carbon::now()->toDateTimeString(),
                "session_id" => $request->session,
                "created_at" =>Carbon::now()->toDateTimeString(),
                "updated_at" =>Carbon::now()->toDateTimeString()
            ];
        }
        // dd( $transactionData);
        PlacementPaymentTransaction::insert($transactionData);



        activity()->log('New payment transaction created for placement');
        return  response(["bulk_id" => $randomBulk, "price" => floor(1000 * count($transactionData))]);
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


            return PlacementPaymentTransaction::where('bulk_transaction_id', $transref)
                ->update([
                    'trans_status' => 'approved', 'trans_response' => $response
                ]);
        }
        else if($status ==false){
            return PlacementPaymentTransaction::where('bulk_transaction_id', $transref)
            ->update([
                'trans_status' => 'failed', 'trans_response' => $response
            ]);

            return response('Action not successful', 500);
        }
        else {

            return PlacementPaymentTransaction::where('bulk_transaction_id', $transref)
                ->update([
                    'trans_status' => 'pending', 'trans_response' => $response
            ]);
        }
        curl_close($curl);

        return true;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
