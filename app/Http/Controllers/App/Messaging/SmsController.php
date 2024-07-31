<?php

namespace App\Http\Controllers\App\Messaging;

use App\Http\Controllers\Controller;
use App\PaymentRevenueHead;
use App\Tenant\Guardian;
use App\Tenant\School;
use App\Tenant\smsMessage;
use App\SmsPricing;
use App\SmsSubscription;
use App\SmsSubscriptionTransaction;
use App\Tenant;
use App\Tenant\Staff;
use App\Tenant\Student;
use App\Tenant\SubSchool;
use App\Tenant\User;
use App\WhatsappPricing;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SmsController extends Controller
{
    private $subschool_id;

    public function __construct()
    {
        $this->subschool_id = Cookie::get('current_sub_school');
    }


    //  function to get classes
    public function get_classes()
    {
        $classes = DB::table('class_descriptions as cd')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            // ->join('classes as c', 'c.id', '=', 'cd.class_id')
            ->join('divisions as d', 'c.division_id', '=', 'd.id')
            ->select('cd.id as class_description_id', 'c.class_name', 'cd.arm_name')
            ->where('d.sub_school_id', $this->subschool_id)->get();

        return $classes;
    }

    //  function to get users for SMS
    public function get_users(Request $request)
    {
        //  if user is parent
        if ($request->input('filters.userType') == 'parent') {

            if ($request->input('filters.recipient') == 'all') {
                $user = Guardian::join('users as u', 'guardians.user_id', '=', 'u.id')
                    ->select('u.id', 'u.user_id', 'u.lname', 'u.fname', 'u.mname', 'u.phone')->get();
            }

            if (($request->input('filters.recipient') == 'group') && ($request->input('filters.userClass') != '')) {
                $user = DB::table('student_registrations as sr')
                    ->join('guardian_wards as gw', 'gw.ward_user_id', '=', 'sr.user_id')
                    ->join('users as u', 'gw.guardian_user_id', '=', 'u.id')
                    ->select('u.id', 'u.user_id', 'u.lname', 'u.fname', 'u.mname', 'u.phone')
                    ->where('sr.class_description_id', $request->input('filters.userClass'))->get();
            }
        }

        //  if user is staff
        if ($request->input('filters.userType') == 'staff') {
            if ($request->input('filters.recipient') == 'all') {
                $user = Staff::join('users as u', 'staff.user_id', '=', 'u.id')
                    ->select('u.id', 'u.user_id', 'u.lname', 'u.fname', 'u.mname', 'u.phone')->get();
            }

            if (($request->input('filters.recipient') == 'group') && ($request->input('filters.userClass') != '')) {
                if ($request->input('filters.userCategory') == 'teaching') {
                    $staff = DB::table('staff_subject as stf')
                        ->join('users as u', 'u.id', '=', 'stf.user_id')
                        ->join('programmes as prog', 'prog.id', '=', 'stf.programme_id')
                        ->join('divisions as div', 'div.id', '=', 'prog.division_id')
                        ->select('u.id', 'u.user_id', 'u.lname', 'u.fname', 'u.mname', 'u.phone')
                        ->where([
                            'stf.class_description_id' => $request->input('filters.userClass'),
                            'div.sub_school_id' => $this->subschool_id
                        ]);

                    $user = DB::table('class_teachers as ct')
                        ->join('users as u', 'u.id', '=', 'ct.user_id')
                        ->join('class_descriptions as cd', 'cd.id', '=', 'ct.class_description_id')
                        // ->join('classes as c', 'c.id', '=', 'cd.class_id')
                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                        ->join('divisions as div', 'div.id', '=', 'c.division_id')
                        ->select('u.id', 'u.user_id', 'u.lname', 'u.fname', 'u.mname', 'u.phone')
                        ->where([
                            'ct.class_description_id' => $request->input('filters.userClass'),
                            'div.sub_school_id' => $this->subschool_id
                        ])
                        ->union($staff)->get();
                }
                if ($request->input('filters.userCategory') == 'non-teaching') {
                    $user = User::whereDoesntHave('staffSubject.sessionTerm', function (Builder $query) {
                        $query->where('sub_school_id', $this->subschool_id);
                    })
                        ->whereDoesntHave('classTeacher.sessionTerm', function (Builder $query) {
                            $query->where('sub_school_id', $this->subschool_id);
                        })
                        ->has('staff')->get();
                }
            }
        }

        //  if user is student
        if ($request->input('filters.userType') == 'student') {

            if ($request->input('filters.recipient') == 'all') {
                $user = Student::join('users as u', 'students.user_id', '=', 'u.id')
                    ->select('u.id', 'u.user_id', 'u.lname', 'u.fname', 'u.mname', 'u.phone')->get();
            }

            if (($request->input('filters.recipient') == 'group') && ($request->input('filters.userClass') != '')) {
                $user = DB::table('student_registrations as sr')
                    ->join('users as u', 'sr.user_id', '=', 'u.id')
                    ->select('u.id', 'u.user_id', 'u.lname', 'u.fname', 'u.mname', 'u.phone')
                    ->where('sr.class_description_id', $request->input('filters.userClass'))->get();
            }
        }
        return $user;
    }

    //  function to search users
    public function search_users(Request $request)
    {
        if (($request->input('filters.userType') == 'parent') &&
            ($request->input('filters.recipient') == 'individual') &&
            ($request->input('filters.search') != '')
        ) {

            $searchData = $request->input('filters.search');
            $guardian = Guardian::join('users as u', 'guardians.user_id', '=', 'u.id')
                ->select('u.id', 'u.user_id', 'u.lname', 'u.fname', 'u.mname', 'u.phone')
                ->where('u.lname', 'like', "%{$searchData}%")
                ->orWhere('u.fname', 'like', "%{$searchData}%")
                ->orWhere('u.mname', 'like', "%{$searchData}%")
                ->orWhere('u.user_id', 'like', "%{$searchData}%")
                ->orWhere('u.phone', 'like', "%{$searchData}%")->limit(5);
            return $guardian->get();
        }
        if (($request->input('filters.userType') == 'staff') &&
            ($request->input('filters.recipient') == 'individual') &&
            ($request->input('filters.search') != '')
        ) {

            $searchData = $request->input('filters.search');
            $staff = Staff::join('users as u', 'staff.user_id', '=', 'u.id')
                ->select('u.id', 'u.user_id', 'u.lname', 'u.fname', 'u.mname', 'u.phone')
                ->where('u.lname', 'like', "%{$searchData}%")
                ->orWhere('u.fname', 'like', "%{$searchData}%")
                ->orWhere('u.mname', 'like', "%{$searchData}%")
                ->orWhere('u.user_id', 'like', "%{$searchData}%")
                ->orWhere('u.phone', 'like', "%{$searchData}%")->limit(5);
            return $staff->get();
        }
        if (($request->input('filters.userType') == 'student') &&
            ($request->input('filters.recipient') == 'individual') &&
            ($request->input('filters.search') != '')
        ) {

            $searchData = $request->input('filters.search');
            $student = Student::join('users as u', 'students.user_id', '=', 'u.id')
                ->select('u.id', 'u.user_id', 'u.lname', 'u.fname', 'u.mname', 'u.phone')
                ->where('u.lname', 'like', "%{$searchData}%")
                ->orWhere('u.fname', 'like', "%{$searchData}%")
                ->orWhere('u.mname', 'like', "%{$searchData}%")
                ->orWhere('u.user_id', 'like', "%{$searchData}%")
                ->orWhere('u.phone', 'like', "%{$searchData}%")->limit(5);
            return $student->get();
        }
    }

    //  function to search more users
    public function search_more_users(Request $request)
    {
        if ($request->input('filters') != '') {
            $searchData = $request->input('filters');
            $users = User::where('is_admin', NULL)
                ->select('id', 'user_id', 'lname', 'fname', 'mname', 'phone');

            $recipients = $users->where('lname', 'like', "%{$searchData}%")
                ->orWhere('fname', 'like', "%{$searchData}%")
                ->orWhere('mname', 'like', "%{$searchData}%")
                ->orWhere('user_id', 'like', "%{$searchData}%")
                ->orWhere('phone', 'like', "%{$searchData}%")->limit(5);

            return $recipients->get();
        }
    }

    //  function to save SMS messages into DB
    public function save_sms_messages(Request $request)
    {
        DB::beginTransaction();
        $ses_term = getActiveTerm($this->subschool_id);                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term
        $ses_term_id = $ses_term->id;
        $used_unit = $request->unitUsed;
        $school_subscription = SmsSubscription::where(['sub_school_id' => $this->subschool_id, 'tenant_id' => tenant('id')])->first();
        $existing_unit = $school_subscription->sms_units;
        $DB_sender_id = SubSchool::where('id', $this->subschool_id)->first()->sub_sch_title;
        if (strlen($DB_sender_id) > 11) {
            $new_sender_id = substr($DB_sender_id, 0, 11);
        } else {
            $new_sender_id = $DB_sender_id;
        }

        $subschoolname = SubSchool::where('id', $this->subschool_id)->first()->sub_sch_name;

        if ($existing_unit < $used_unit) {
            return response()->json(['error' => 'You do not have sufficient SMS Units to send this message. Click on the BUY MORE UNITS button to buy units'], 250);
        } else {
            //  check if recipients are selected
            if (count($request->receivers) > 0) {
                $response = Http::withHeaders([
                    "access-control-allow-credentials" => "false",
                    "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
                    "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
                    "access-control-allow-origin" => "*",
                ])
                    ->post(env('BULK_SMS_API_URL', 'https://www.bulksmsnigeria.com/api/v1/sms/create'), [
                        'from' => $new_sender_id,
                        'api_token' => env('BULK_SMS_API_KEY', 'FHDEnUGTrAGjN6wz1dAIMHPYPHAtykypDpGYGNWi6aDNsPFAGM6hiERHnwaj'),
                        'to' => implode(', ', $request->receivers),
                        'body' => $request->message
                    ]);
                $api_response = json_decode($response);

                if ($api_response && $api_response->data->status == 'success') {
                    $new_unit = $existing_unit - $used_unit;
                    if ($new_unit < 0) {
                        $new_unit = 0;
                    }

                    $school_subscription->update([
                        'sms_units' => $new_unit
                    ]);

                    foreach ($request->recipient as $key => $value) {
                        $save_message = smsMessage::create([
                            'from' => Auth::user()->id,
                            'to' => $value['id'],
                            'message' => $request->message,
                            'session_term_id' => $ses_term_id
                        ]);

                        activity()
                            ->withProperties([
                                'message' => $request->message
                            ])
                            ->log('Sent an SMS to' . $value['lname'] . ' ' . $value['fname'] . ' ' . $value['mname'] . ' for ' . $ses_term_name . ' at ' . $subschoolname);
                    }
                }
            }
            DB::commit();
            return $new_unit;
        }
    }

    //  function to get SMS statistics
    public function get_sms_statistics()
    {
        $ses_term = getActiveTerm($this->subschool_id);

        $all_msgs = smsMessage::join('session_terms as st', 'sms_messages.session_term_id', '=', 'st.id')
            ->where('st.sub_school_id', $this->subschool_id);

        $active_term_msgs = smsMessage::join('session_terms as st', 'sms_messages.session_term_id', '=', 'st.id')
            ->where(['st.sub_school_id' => $this->subschool_id, 'sms_messages.session_term_id' => $ses_term->id]);

        $msg_to_parents = smsMessage::join('session_terms as st', 'sms_messages.session_term_id', '=', 'st.id')
            ->join('guardians as g', 'g.user_id', '=', 'sms_messages.to')
            ->where('st.sub_school_id', $this->subschool_id);

        $msg_to_staff = smsMessage::join('session_terms as st', 'sms_messages.session_term_id', '=', 'st.id')
            ->join('staff as s', 's.user_id', '=', 'sms_messages.to')
            ->where('st.sub_school_id', $this->subschool_id);

        $msg_to_students = smsMessage::join('session_terms as st', 'sms_messages.session_term_id', '=', 'st.id')
            ->join('students as stu', 'stu.user_id', '=', 'sms_messages.to')
            ->where('st.sub_school_id', $this->subschool_id);

        $data = [
            'all' => $all_msgs->count(),
            'term_message' => $active_term_msgs->count(),
            'to_parents' => $msg_to_parents->count(),
            'to_staff' => $msg_to_staff->count(),
            'to_students' => $msg_to_students->count()

        ];

        return response()->json(['data' => $data], 200);
    }

    // function to get sms pricing
    public function get_pricing()
    {
        $pricing =  SmsPricing::all();
        return $pricing;
    }

    // function to get sms pricing
    public function get_whatapp_pricing()
    {
        $pricing =  WhatsappPricing::all();
        return $pricing;
    }


    //  function to get sms subscription for the subschool
    public function get_sms_subscription()
    {
        $subscription =  SmsSubscription::where(['sub_school_id' => $this->subschool_id, 'tenant_id' => tenant('id')])->get();
        return $subscription;
    }

    //  function to create transaction for SMS purchase
    public function create_transaction(Request $request)
    {
        //function to get random string
        $random = Str::random(11);
        $amount = $request->amount;
        $pricing_id = $request->id;
        $units = $request->units;
        $subscription_id = SmsSubscription::where(['sub_school_id' => $this->subschool_id, 'tenant_id' => tenant('id')])->first()->id;

        $new_transaction = SmsSubscriptionTransaction::create([
            'trans_id' => $random,
            'pricing_id' => $pricing_id,
            'subscription_id' => $subscription_id,
            'amount' => $amount,
            'trans_date' => now()
        ]);

        //get the current subschool details to get necesaary data for payment
        $subsch = SubSchool::where('id', $this->subschool_id)->first();

        $school = School::select('*')->get();

        $school_name = $school[0]->sch_name;

        $sms_revenue_code = PaymentRevenueHead::where('id', 4)->first();

        $data = [
            'fname' => $school_name,
            'lname' => $subsch->sub_sch_name,
            'email' => $subsch->sub_sch_email,
            'phone_no' => $subsch->sub_sch_phone,
            'trans_id' => $new_transaction->trans_id,
            'amount' => $amount,
            'units' => $units,
            'revenue_code' => $sms_revenue_code->code
        ];
        activity()->log('New payment transaction created');
        return  $data;
    }

    public function transaction_response(Request $request)
    {
        //    dd($request->get('transref'));
        return $this->get_payment_status($request->get('transref'), $request->get('units'), env('AUTO_CREDIT_PRI_KEY'));
    }


    private function get_payment_status($transref, $units, $private_key)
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
        $status = $result['status'];
        $previous_units = SmsSubscription::where('sub_school_id', $this->subschool_id)->first()->sms_units;
        if ($status == 'success') {
            $new_units = $units + $previous_units;
            $subscription_trans = SmsSubscriptionTransaction::where('trans_id', $transref)->first();
            $update = SmsSubscription::where('id', $subscription_trans->subscription_id)->update([
                'sms_units' => $new_units
            ]);
            return SmsSubscriptionTransaction::where('trans_id', $transref)
                ->update([
                    'trans_status' => 'approved', 'trans_response' => $response
                ]);
        } else {
            $subscription_trans = SmsSubscriptionTransaction::where('trans_id', $transref)->first();
            $update = SmsSubscriptionTransaction::where('id', $subscription_trans->subscription_id)->update([
                'sms_units' => $previous_units
            ]);
            return SmsSubscriptionTransaction::where('trans_id', $transref)
                ->update([
                    'trans_status' => 'pending', 'trans_response' => $response
                ]);
        }
        curl_close($curl);

        return true;
    }

    //  function to create sms_subscription details for already created tenent
    public function create_subschool_sms_entry(Request $request)
    {
        // $tenant = Tenant::all(); //get all schools under that agent
        $count = Tenant::count(); ///total number of agent school

        Tenant::chunk(500, function ($tenant) {
            foreach ($tenant as $key => $t) { ///loop through all the schoools
                $tent = Tenant::find($t->id); // for each of the schoool create a new initialisation
                tenancy()->initialize($tent); //set the database configuration to the initialized schoool

                $subschs = SubSchool::all();
                foreach ($subschs as $key => $ss) {
                    update_school_sms_subscription($ss->id);
                }
                tenancy()->end();
            }
        });
        return 'success';
    }

    public function transactionHistory(Request $request)
    {
        // $searchData = $request->input('filters.search');

        $transactions = SmsSubscriptionTransaction::join('sms_pricings', 'sms_pricings.id', 'sms_subscription_transactions.pricing_id')
        ->select('trans_id', 'sms_subscription_transactions.amount', 'units', 'sms_subscription_transactions.trans_status', 'trans_date');
       
        if ($request->has('filters')) {
            if(!is_null($request->input("filters.search"))) {
               $transactions->where('trans_id', $request->input("filters.search"));
            }
            if(!is_null($request->input("filters.status"))) {
               $transactions->where('sms_subscription_transactions.trans_status', $request->input("filters.status"));
            }
        }
       
        $transactions = $transactions->paginate(1);
        return response()->json(['data' => $transactions], 200);
    }

    // public function create_sms_transaction_history_response(Request $request)
    // {
    //     return $this->get_sms_transaction_history_status($request->get('transref'), env('AUTO_CREDIT_PRI_KEY'));

    // }
    // private function get_sms_transaction_history_status($transref, $private_key)
    // {
    //     $curl = curl_init();

    //     curl_setopt_array($curl, array(
    //         CURLOPT_URL => env('AUTO_CREDIT_URL2', 'http://autocredit.cc') . "/payments/$transref?token=$private_key",
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_FOLLOWLOCATION => true,
    //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //         CURLOPT_CUSTOMREQUEST => "GET"
    //     ));

    //     $response = curl_exec($curl);
    //     $result = json_decode($response, true);

    //     $status = $result['status'] ?? false;
    //     if ($status == 'success') {
    //         $data= SmsSubscriptionTransaction::where([
    //             'trans_id'=> $transref,
    //         ])
    //         ->update([
    //             'trans_status' => 'approved', 'trans_response' => $response
    //         ]);

    //     }
    //     else if($status ==false){
    //         return SmsSubscriptionTransaction::where([
    //             'trans_id'=> $transref,
    //         ])
    //         ->update([
    //             'trans_status' => 'failed', 'trans_response' => $response
    //         ]);

    //         return response('Action not successful', 500);
    //     }
    //     else {
    //         return SmsSubscriptionTransaction::where('trans_id', $transref)
    //             ->update([
    //                 'trans_status' => 'pending', 'trans_response' => $response
    //         ]);
    //     }
    //     curl_close($curl);

    //     return true;
    // }

}
