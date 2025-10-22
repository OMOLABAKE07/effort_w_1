<?php

namespace App\Http\Controllers;

use App\Agent;
use App\Events\SubscriptionSuccessful;
use App\Http\Controllers\Controller;
use App\Plan;
use App\MyPlan;
use App\Subscription;
use App\Session;
use App\Term;
use App\SubscriptionTransaction;
use App\Tenant;
use App\Tenant\School;
use App\Tenant\SessionTerm;
use App\Tenant\StudentRegistration;
use App\TenantGateway;
use App\Tenant\SubSchool;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Illuminate\Support\Facades\Http;

class SubscriptionController extends Controller
{
    private $subschid;

    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }
    //
    public function index()
    {
        return Inertia::render('App/Subscription/Index');
    }

    //
    public function view_transaction()
    {
        return Inertia::render('App/Subscription/TransactionIndex.vue');
    }

    /****
     * Method to get subschool subscription
     *
     */
    public function get_subscription($tenant = null, $subSchool = null)
    {

        $tenant_id = (is_null($tenant)) ? tenant('id') : $tenant;

        $sub_school = (is_null($subSchool)) ? $this->subschid : $subSchool;

        $subscriptions = Subscription::where(['sub_school_id' =>  $sub_school, 'tenant_id' => $tenant_id])
            ->with(['my_plans.plan', 'sessions', 'terms'])
            ->orderBy('session_id', 'desc')
            ->paginate(10);
        return $subscriptions;
    }

    /****
     * Method to get active subschool subscription
     *
     */
    public function get_active_subscription()
    {
        $active_subscription = Subscription::where(['sub_school_id' => $this->subschid, 'status' => 'active'])->where('tenant_id', tenant('id'))
            ->with(['plans', 'sessions', 'terms'])
            ->first();
        return $active_subscription;
    }

    /****
     * Method to get selected subschool subscription
     *
     */
    public function get_subschool_active_sub($id)
    {
        $active_sub = Subscription::where(['sub_school_id' => $id, 'status' => 'active'])->where('tenant_id', tenant('id'))
            ->with(['plans', 'sessions', 'terms'])
            ->first();
        return $active_sub;
    }
    /****
     * Method to get subschool transaction

     */
    public function get_transaction()
    {
        $transactions = Subscription::join('subscription_transactions as st', 'st.subscription_id', '=', 'subscriptions.id')
            ->join('app_sessions as ses', 'ses.id', '=', 'subscriptions.session_id')
            ->join('app_terms as t', 't.id', '=', 'subscriptions.term_id')
            ->join('agent_plans as apl', 'apl.id', '=', 'subscriptions.agent_plan_id')
            ->join('plans as pl', 'pl.id', '=', 'apl.plan_id')
            ->select('st.*', 'pl.name', 'pl.data', 'ses.sesname', 't.term_name')
            ->where(['sub_school_id' => $this->subschid, 'tenant_id' => tenant('id')])
            ->orderBy('st.trans_status')
            ->paginate(50);

        return $transactions;
    }

    /****
     * Method to get transaction for a single subscription

     */
    public function get_subscription_transaction($id)
    {

        $transactions = SubscriptionTransaction::join('subscriptions as sub', 'sub.id', '=', 'subscription_transactions.subscription_id')
            ->join('app_sessions as ses', 'ses.id', '=', 'sub.session_id')
            ->join('app_terms as t', 't.id', '=', 'sub.term_id')
            ->join('agent_plans as apl', 'apl.id', '=', 'sub.agent_plan_id')
            ->join('plans as pl', 'pl.id', '=', 'apl.plan_id')
            ->where(['sub.sub_school_id' =>  $this->subschid, 'sub.id' => $id])
            ->select(['subscription_transactions.*', 'pl.name', 'pl.data', 'ses.sesname', 't.term_name'])->orderBy('subscription_transactions.trans_status')->get();

        return $transactions;
    }

    // get transaction for receipt printing
    public function get_subscription_transaction_receipt(Request $request)
    {
        $transaction = SubscriptionTransaction::join('subscriptions as sub', 'sub.id', '=', 'subscription_transactions.subscription_id')
            ->join('tenants', 'tenants.id', 'sub.tenant_id')
            ->join('agents', 'agents.id', 'tenants.agent_id')
            ->select(
                'subscription_transactions.amount as amount_paid',
                'subscription_transactions.trans_date',
                'sub.amount as amount_payable',
                'sub.discount',
                'tenants.tenant_name',
                'tenants.tenant_short_name',
                'agents.org_name',
                'agents.email',
                'agents.phone',
                'agents.address',
                'agents.image'
            )
            ->where(['sub.sub_school_id' =>  $this->subschid, 'subscription_transactions.trans_id' => $request->trans_id])
            ->first();

        return $transaction;
    }

    /****
     * Method to create subscription
     *
     */
    public function create(Request $request)
    {
        $checkSubscription = Subscription::where([
            'tenant_id' => $request->tenant_id,
            'session_id' => $request->session_id,
            'term_id' => $request->term_id,
            'sub_school_id' => $this->subschid
        ])->first();

        if ($checkSubscription) {
            return response()->json(['error' => 'Subscription creation failed as the term exists'], 409);
        } else {

            $validatedData = $request->validate([
                'tenant_id' => "required| unique_with: mysql.subscriptions, session_id, term_id, sub_school_id ",
            ]);

            // $check = Subscription::where(['sub_school_id' => $request->input('sub_school_id') , 'status' => 'active']);

            // if(!is_null($check)){
            //     $check->update([
            //         'status' => 'expired'
            //     ]);
            // }

            $subschid = Cookie::get('current_sub_school');
            $subschool = SubSchool::where('id', $subschid)->first();
            $sess_term = SessionTerm::where([
                'sub_school_id' => $subschid, 'session_id' => $request->session_id,
                'term_id' => $request->term_id
            ])->first();

            $registered_student_count = StudentRegistration::where('session_term_id', $sess_term->id)->count();

            if ($subschool->subscription_method == 'plan') {
                $amount = $request->input('price');
            } else {
                $amount = $registered_student_count * $subschool->subscription_amount;
            }


            $create = Subscription::create([
                'tenant_id' => $request->input('tenant_id'),
                'sub_school_id' => $request->input('sub_school_id'),
                'session_id' => $request->input('session_id'),
                'term_id' => $request->input('term_id'),
                'agent_plan_id' => $request->input('id'),
                'amount' => $amount,
                'discount' => 0,
                'status' => 'pending',
                'subscription_mode' => $request->input('createSubscription'),
                // 'sub_sch_type' =>$subschool->sub_sch_type
            ]);

            $session = Session::where('id', $request->input('session_id'))->first();
            $term = Term::where('id', $request->input('term_id'))->first();

            activity()->log('Created a new subscription for ' . $session->sesname . '/' . $term->term_name);

            return true;
        }
    }
    //to delete a subscription
    public function deleteSubscription($subscriptionId)
    {
        try {

            $subscription = SubscriptionTransaction::where('subscription_id', $subscriptionId)->delete();
            $subscription = Subscription::where('id', $subscriptionId)->delete();


            return response()->json(['message' => 'Subscription plan deleted successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete subscription plan', 'exception' => $e->getMessage()], 500);
        }
    }

    public function import_previous_subscription(Request $request)
    {

        $subschid = Cookie::get('current_sub_school');

        $lastSubscription = Subscription::where([
            'tenant_id' => tenant('id'),
            'sub_school_id' => $subschid
        ])
            ->orderBy('id', 'desc')
            ->first();

        if ($lastSubscription) {
            $existingSubscription = Subscription::where([
                'tenant_id' => tenant('id'),
                'sub_school_id' => $subschid,
                'session_id' => $request->session_id,
                'term_id' => $request->term_id
            ])
                ->first();

            if (is_null($existingSubscription)) {
                $create = Subscription::firstOrCreate([
                    'tenant_id' => $lastSubscription->tenant_id,
                    'sub_school_id' => $lastSubscription->sub_school_id,
                    'session_id' => $request['sess_id']['session_id'],
                    'term_id' => $request['sess_id']['term_id'],
                    'agent_plan_id' => $lastSubscription->agent_plan_id,
                    'amount' => $lastSubscription->amount,
                    'discount' => $lastSubscription->discount,
                    'status' => 'pending',
                    'subscription_mode' => $lastSubscription->subscription_mode,
                ]);

                $session = Session::where('id', $lastSubscription->session_id)->first();
                $term = Term::where('id', $lastSubscription->term_id)->first();

                activity()->log('Created a new subscription for ' . $session->sesname . '/' . $term->term_name);

                return true;
            }
        }
    }



    public function createMultipleSubscription(Request $request)
    {


        $checkMultipleSubscription = Subscription::where([
            'tenant_id' => $request->tenant_id,
            'session_id' => $request->session_id,
        ]);

        if ($checkMultipleSubscription) {
            return response()->json(['error' => 'Subscription creation failed as the session exists'], 409);
        } else {


            $validatedData = $request->validate([
                'tenant_id' => "required| unique_with: mysql.subscriptions, session_id, term_id, sub_school_id ",
            ]);

            $subschid = Cookie::get('current_sub_school');
            $subschool = SubSchool::where('id', $subschid)->first();
            $terms = Term::all();

            foreach ($terms as $term) {
                $create = Subscription::firstOrCreate([
                    'tenant_id' => $request->input('tenant_id'),
                    'sub_school_id' => $request->input('sub_school_id'),
                    'session_id' => $request->input('session_id'),
                    'term_id' => $term->id,
                    'agent_plan_id' => $request->input('id'),
                    'amount' => $request->input('price'),
                    'discount' => 0,
                    'status' => 'pending',
                    'subscription_mode' => $request->input('createSubscription'),
                ]);
            }

            $session = Session::where('id', $request->input('session_id'))->first();
            $term = Term::where('id', $request->input('term_id'))->first();

            activity()->log('Created a new subscription for ' . $session->sesname . ' with all session terms automatically created');

            return true;
        }
    }
    /****
     * Method to get registered students
     *
     */

    public function get_registered_students(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $active_sess_term = getActiveTerm($subschid);
        $registered_students = StudentRegistration::where('session_term_id', $active_sess_term->id)->get();

        return $registered_students;
    }

    /****
     * Method to chnage plan before payment
     *
     */

    public function change_plan(Request $request)
    {


        $change_plan = Subscription::where('id', $request->input('id'));

        $validated = $request->validate([
            'my_plans' => 'required',
        ]);


        $plan = $request->input("my_plans");


        $prev_plan = Subscription::where([
            'id' => $request->input('id'),
            'sub_school_id' => $this->subschid,
            'tenant_id' => tenant('id')
        ])
            ->with('my_plans.plan')->first();

        $new_plan = MyPlan::with('plan')->where('id', $request->input('agent_plan_id'))->first();

        $change_plan->update([
            'agent_plan_id' =>  $request->input('agent_plan_id'),
            'amount' => $new_plan['price'],
            'status' => 'pending'
        ]);

        activity()->withProperties([
            'Previous Plan' => $prev_plan->my_plans->display_name,
            'Previous Plan Data' => $prev_plan->my_plans->plan->data,
            'Previous Plan Price' => $prev_plan->my_plans->price,
            'New Plan' => $new_plan->display_name,
            'New Plan Data' => $new_plan->plan->data,
            'New Plan Price' => $new_plan->price
        ])
            ->log('Changed Subscription Plan');

        return true;
    }


    /****
     * Method to upgrade plan after payment
     *
     */

    public function upgrade_plan(Request $request)
    {


        $upgrade_plan = Subscription::where('id', $request->input('id'))->first();

        $validated = $request->validate([
            'my_plans' => 'required',
        ]);


        $plan = $request->input("my_plans");


        $prev_plan = Subscription::where([
            'id' => $request->input('id'),
            'sub_school_id' => $this->subschid,
            'tenant_id' => tenant('id')
        ])
            ->with('my_plans.plan')->first();

        $new_plan = MyPlan::with('plan')->where('id', $request->input('agent_plan_id'))->first();

        $upgrade_plan->update([
            'agent_plan_id' =>  $request->input('agent_plan_id'),
            'amount' => $new_plan['price'],
            'status' => 'pending',
            'previous_plan_id' => $upgrade_plan->agent_plan_id
        ]);

        activity()->withProperties([
            'Previous Plan' => $prev_plan->my_plans->display_name,
            'Previous Plan Data' => $prev_plan->my_plans->plan->data,
            'Previous Plan Price' => $prev_plan->my_plans->price,
            'New Plan' => $new_plan->display_name,
            'New Plan Data' => $new_plan->plan->data,
            'New Plan Price' => $new_plan->price
        ])
            ->log('Upgraded Subscription Plan');

        return true;
    }


    /*****
     *
     * Revert plan to the previous one
     */

    public function revert_plan(Request $request)
    {

        $sub = Subscription::where('id', $request->input('id'));

        $plan = MyPlan::where('id', $request->input('previous_plan_id'))->first();



        $sub->update([
            'agent_plan_id' => $request->input('previous_plan_id'),
            'amount' => $plan->price,
            'status' => 'active'
        ]);

        activity()->log('Reverted Plan');

        return true;
    }

    /****
     * This method gets the discount and calculates the discounted price
     *
     */
    public function calculateDiscount($discount, $amount)
    {
        $discounted_price = ($discount / 100) * $amount;
        $new_amount = $amount - $discounted_price;
        return $new_amount;
    }
    /**
     * Update agent commission method
     */
    public function update_discount(Request $request)
    {

        $subscription = Subscription::where('id', $request->input('id'))->first();

        $validated = $request->validate([
            'discount' => 'required',
            'id' => 'required'
        ]);

        $subscription->update([
            'discount' => $request->input('discount'),
        ]);

        activity()->withProperties([
            'Previous Discount' => $subscription->discount . '%',
            'New Discount' => $request->input('discount') . '%'
        ])
            ->log('Subscription Discount Updated');

        return true;
    }
    /****
     * This methods creates an entry into the transaction and then generate data for the payment gateway
     *
     */
    public function create_transaction(Request $request)
    {
        // return $request->all();
        $bulk_id = Str::random(16);

        $request_amount = $request->mode == 'per_session' ? $request->input('amount') * 3 : $request->input('amount');

        if ($request->mode == 'per_session') {
            $subscription = Subscription::where([
                'session_id' => $request->session_id,
                'tenant_id' => tenant('id')
            ])->get();
        }

        $amount = $this->calculateDiscount($request->input('discount'), $request_amount);
        $per_session_base_amount = $this->calculateDiscount($request->input('discount'), $request->input('amount'));

        //To check if the subscription ID has an entry already in the db
        $subscription_trans = SubscriptionTransaction::where([
            'subscription_id' => $request->input('sub_id'),
            'trans_status' => 'approved'
        ]);

        if (count($subscription_trans->get()) > 0) {
            if ($request->mode == 'per_session') {
                $trans_amount = SubscriptionTransaction::join('subscriptions as sub', 'sub.id', 'subscription_transactions.subscription_id')
                    ->where(['sub.session_id' => $request->session_id, 'subscription_transactions..trans_status' => 'approved'])
                    ->sum('subscription_transactions.amount');
            } else {
                $trans_amount = $subscription_trans->sum('amount');
            }

            $amount = $amount - $trans_amount;
        }

        $expected_crownbirth_commission_percentage = 0;
        $expected_agent_two_commission_percentage = 0;
        $expected_agent_three_commission_percentage = 0;
        $agent_two_rev_code = '';
        $agent_three_rev_code = '';

        //  get school referer details
        $referer  = Subscription::join('tenants as tnts', 'tnts.id', '=', 'subscriptions.tenant_id')
            ->join('agents as agnt', 'agnt.id', '=', 'tnts.agent_id')
            ->where('subscriptions.id', $request->input('sub_id'))->first();

        if ($referer->access_level == 1) {
            $receiver[0]['subAccountCode'] = env('SKOOLPAY_SUBSCRIPTION_REVENUE_ID', 'REV_852755901875');
            $receiver[0]['feePercentage'] = 100;

            if ($request->mode == 'per_term') {
                $random = Str::random(11);
                $create = SubscriptionTransaction::create([
                    'trans_id' => $random,
                    'trans_bulk_id' => $random,
                    'subscription_id' => $request->input('sub_id'),
                    'amount' => $amount,
                    'trans_status' => 'pending',
                    'trans_date' => now(),
                    'level1_commission' => $amount
                ]);
            } else {
                foreach ($subscription as $sub) {
                    $random = Str::random(11);
                    $create = SubscriptionTransaction::create([
                        'trans_id' => $random,
                        'trans_bulk_id' => $bulk_id,
                        'subscription_id' => $sub->id,
                        'amount' => $per_session_base_amount,
                        'trans_status' => 'pending',
                        'trans_date' => now(),
                        'level1_commission' => $per_session_base_amount
                    ]);
                }
            }
        }

        if ($referer->access_level == 2) {
            $amt = $request->mode == 'per_session' ? $per_session_base_amount : $amount;

            //  get commission
            $agent_two = Agent::without('tenants')->where('id', $referer->referer)->first();
            $agent_two_commission = $referer->commission;

            $agent_two_rev_code = $referer->revenue_code;
            $expected_agent_two_commission = $this->calculate_agent_commission($amt, $agent_two_commission);
            $expected_agent_two_commission_percentage = $this->calculate_agent_commission_percentage($amt, $expected_agent_two_commission);

            $crownbirth_commission = $amt - $expected_agent_two_commission;
            $expected_crownbirth_commission_percentage = $this->calculate_agent_commission_percentage($amt, $crownbirth_commission);

            $receiver[0]['subAccountCode'] = env('SKOOLPAY_SUBSCRIPTION_REVENUE_ID', 'RV_9087524361');
            $receiver[0]['feePercentage'] = $expected_crownbirth_commission_percentage;
            $receiver[1]['subAccountCode'] = $agent_two_rev_code;
            $receiver[1]['feePercentage'] = $expected_agent_two_commission_percentage;
            if ($request->mode == 'per_term') {
                $random = Str::random(11);
                $create = SubscriptionTransaction::create([
                    'trans_id' => $random,
                    'trans_bulk_id' => $random,
                    'subscription_id' => $request->input('sub_id'),
                    'amount' => $amount,
                    'trans_status' => 'pending',
                    'trans_date' => now(),
                    'level1_commission' => $crownbirth_commission,
                    'level2_commission' => $expected_agent_two_commission
                ]);
            } else {
                foreach ($subscription as $sub) {
                    $random = Str::random(11);
                    $create = SubscriptionTransaction::create([
                        'trans_id' => $random,
                        'trans_bulk_id' => $bulk_id,
                        'subscription_id' => $sub->id,
                        'amount' => $amount,
                        'trans_status' => 'pending',
                        'trans_date' => now(),
                        'level1_commission' => $crownbirth_commission,
                        'level2_commission' => $expected_agent_two_commission
                    ]);
                }
            }
        }
    if ($referer->access_level == 3) {
            $amt = $request->mode == 'per_session' ? $per_session_base_amount : $amount;
            //  get commission
            $agent_two = Agent::without('tenants')->where('id', $referer->referer)->first();
            $agent_two_commission = $agent_two->commission;
            $agent_two_rev_code = $agent_two->revenue_code;
            $expected_agent_two_commission = $this->calculate_agent_commission($amt, $agent_two_commission);
            $agent_three_commission = $referer->commission;
            $agent_three_rev_code = $referer->revenue_code;
            $expected_agent_three_commission = $this->calculate_agent_commission($expected_agent_two_commission, $agent_three_commission);
            $expected_agent_three_commission_percentage = $this->calculate_agent_commission_percentage($amt, $expected_agent_three_commission);
            $crownbirth_commission = $amount - $expected_agent_two_commission;
            $expected_crownbirth_commission_percentage = $this->calculate_agent_commission_percentage($amt, $crownbirth_commission);
            $commission_balance = $expected_agent_two_commission - $expected_agent_three_commission;
            $expected_agent_two_commission_percentage = $this->calculate_agent_commission_percentage($amt, $commission_balance);


            $receiver[0]['subAccountCode'] = env('SKOOLPAY_SUBSCRIPTION_REVENUE_ID', 'RV_6523801749');
            $receiver[0]['feePercentage'] = $expected_crownbirth_commission_percentage;
            $receiver[1]['subAccountCode'] = $agent_two_rev_code;
            $receiver[1]['feePercentage'] = $expected_agent_two_commission_percentage;
            $receiver[2]['subAccountCode'] = $agent_three_rev_code;
            $receiver[2]['feePercentage'] = $expected_agent_three_commission_percentage;

            if ($request->mode == 'per_term') {
                $random = Str::random(11);
                $create = SubscriptionTransaction::create([
                    'trans_id' => $random,
                    'trans_bulk_id' => $random,
                    'subscription_id' => $request->input('sub_id'),
                    'amount' => $amount,
                    'trans_status' => 'pending',
                    'trans_date' => now(),
                    'level1_commission' => $crownbirth_commission,
                    'level2_commission' => $expected_agent_two_commission,
                    'level3_commission' => $expected_agent_three_commission
                ]);
            } else {
                foreach ($subscription as $sub) {
                    $random = Str::random(11);
                    $create = SubscriptionTransaction::create([
                        'trans_id' => $random,
                        'trans_bulk_id' => $bulk_id,
                        'subscription_id' => $sub->id,
                        'amount' => $amount,
                        'trans_status' => 'pending',
                        'trans_date' => now(),
                        'level1_commission' => $crownbirth_commission,
                        'level2_commission' => $expected_agent_two_commission,
                        'level3_commission' => $expected_agent_three_commission
                    ]);
                }
            }
        }

        //get the current subschool details to get ecesaary data for payment
         $subSchoolId = Cookie::get('current_sub_school');
        $subsch = SubSchool::where('id', $subSchoolId)->first();

        $user_id = Auth::user()->id;
        $data = [
            'fname' => $subsch->sub_sch_title,
            'lname' => tenant('tenant_short_name'),
            'email' => tenant('admin_email'),
            'phone_no' => $subsch->sub_sch_phone,
            'trans_bulk_id' => $request->mode == 'per_term' ? $create->trans_bulk_id : $bulk_id,
            'amount' => $amount,
            'user_id' => $user_id,
            'country' => 'NG',
            'currency' => 'NGN',
            'callbackUrl' => $request->input('base_url') . "/subscription_transaction/response?transref=" . $create->trans_id . "&user_id=" . $user_id,
            'receivers' => $receiver ?? []
        ];


         $options = [
            'firstName' => $subsch->sub_sch_title,
            'lastName' => tenant('tenant_short_name'),
            'email' => tenant('admin_email'),
            'phoneNumber' => $subsch->sub_sch_phone,
            'transactionId' => $create->trans_bulk_id,
            'amount' => $amount,
            'country' => 'NG',
            'currency' => 'NGN',
            'callbackUrl' => $request->input('base_url') . "/subscription_transaction/response?transref=" . $create->trans_id . "&user_id=" . $user_id,
        ];

        ksort($options);



        $hashedPayload = '';

        foreach ($options as $key => $value) {

            $hashedPayload .= $value;
        }

        $public_key = env('XPRESS_PAY_PUB_KEY');
        $hash = hash('sha256', $public_key . $hashedPayload);
        $gateway = TenantGateway::where('tenant_id', tenant('id'))->with('gateway')->first()->gateway->code;
        // activity()->log('New payment transaction created');

        if ($gateway == 'auto_credit') {
            return response()->json(['data' => $data]);
        } elseif ($gateway == 'skoolpay') {
            return response()->json(['data' => $data]);
        } elseif ($gateway == 'xpress_pay') {
            return response()->json(['data' => $options, 'hash' => $hash]);
        }
    }

    // function calculate commission to be received by agents
    public function calculate_agent_commission($amount, $commission)
    {
        $expected_commission = $commission / 100 * $amount;
        return $expected_commission;
    }

    // function calculate commission percentage to be received by agents
    public function calculate_agent_commission_percentage($amount, $commission)
    {
        $expected_commission_percentage = ($amount > 0) ? $commission / $amount * 100 : 0;
        return round($expected_commission_percentage);
    }

    public function transaction_response(Request $request)
    {
        $autocredit_pri_key = env('AUTO_CREDIT_PRI_KEY', 'PRI_Key731629282358');
        $skoolpay_pri_key = env('SKOOLPAY_PRI_KEY', 'YTZlMzI2ZGQyNGVkZDkxZWE0ZWMxMWQw');

        $gatewayname = TenantGateway::where('tenant_id', tenant('id'))->with('gateway')->first()->gateway->code;
        switch ($gatewayname) {
            case 'credit_pay':
                $gatewayResponse = $this->autocredit_get_payment_status($request->get('transref'), $autocredit_pri_key);
                break;
            case 'xpress_pay':
                $gatewayResponse = $this->xpress_get_payment_status($request->get('transref'));
                break;
                // default:
                //     $gatewayResponse = $this->autocredit_get_payment_status($request->get('transref'), $autocredit_pri_key);
            case 'skoolpay':
                $gatewayResponse = $this->skoolpay_get_payment_status($request->get('transref'));
                break;
            default:
                $gatewayResponse = $this->skoolpay_get_payment_status($request->get('transref'));
        }

        return $gatewayResponse;
    }


    // public function check_status(Request $request)
    // {

    //     $id = $request->get('id');

    //     $private_key = env('AUTO_CREDIT_PRI_KEY', 'PRI_Key731629282358');

    //     $url = env('AUTO_CREDIT_URL2', 'https://live.autocredit.cc') . "/api/v1/payment/new/transactions/verify-transaction?private_key=$private_key&transaction_id=$id";

    //     $response = Http::get($url);

    //     if ($response['status'] == 'success') {
    //         Subscription::join('subscription_transactions as st', 'subscriptions.id', 'st.subscription_id')
    //             ->where('st.trans_bulk_id', $id)->update([
    //                 'subscriptions.status' => 'active'
    //             ]);
    //         SubscriptionTransaction::where('trans_bulk_id', $id)
    //             ->update([
    //                 'trans_status' => $response['status'] == 'approved' ? 'APPROVED' : 'DECLINED'
    //             ]);

    //         // $trans->trans_status = $response['data']['status'] == 'approved' ? 'APPROVED' : 'DECLINED';
    //         // $trans->save();

    //         // // update subscription
    //         // $subscription->status = 'active';
    //         // $subscription->save();
    //     } else {
    //         return response()->json(['message' => 'Transaction not found.'], 422);
    //     }
    // }

    // ******************* --- Check Status for SKOOLPAY --- ****************************************
    public function check_status(Request $request)
    {
        $id = $request->get('id');

        $public_key = config('skoolpay.public_key'); //TenantGateway::where('tenant_id', tenant('id'))->with('gateway')->first()->gateway_public_key;

        $url = config('skoolpay.url') . "/api/verify_transaction/" . $id;

        $res = Http::withHeaders(['publicKey' => $public_key])->get($url);
        $response = $res->json();

        if ($response['status'] == 'success') {
            Subscription::join('subscription_transactions as st', 'subscriptions.id', 'st.subscription_id')
                ->where('st.trans_bulk_id', $id)->update([
                    'subscriptions.status' => 'active'
                ]);
            SubscriptionTransaction::where('trans_bulk_id', $id)
                ->update([
                    'trans_status' => $response['data']['transaction_status'] == 'approved' ? 'APPROVED' : 'DECLINED'
                ]);

            // $trans->trans_status = $response['data']['status'] == 'approved' ? 'APPROVED' : 'DECLINED';
            // $trans->save();

            // // update subscription
            // $subscription->status = 'active';
            // $subscription->save();
        } else {
            return response()->json(['message' => 'Transaction not found.'], 422);
        }
    }

    private function autocredit_get_payment_status($transref, $public_key)
    {

        $curl = curl_init();
        $auto_credit_url = env('AUTO_CREDIT_URL2', 'https://live.autocredit.cc');
        curl_setopt_array($curl, array(
            CURLOPT_URL => "$auto_credit_url/payments/$transref?token=$public_key",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET"
        ));

        $response = curl_exec($curl);
        $result = json_decode($response, true);

        $transid = $result['data']['transid'];
        $status = $result['status'];

        if ($status == 'success') {
            // $subscription_trans = SubscriptionTransaction::where('trans_bulk_id', $transref)->first();
            // $update = Subscription::where('id', $subscription_trans->subscription_id)->update([
            //     'status' => 'active'
            // ]);
            $subscription_trans = Subscription::join('subscription_transactions as st', 'subscriptions.id', 'st.subscription_id')
                ->where('st.trans_bulk_id', $transref)->update([
                    'subscriptions.status' => 'active'
                ]);
            return SubscriptionTransaction::where('trans_bulk_id', $transref)
                ->update([
                    'trans_status' => 'approved', 'trans_response' => $response
                ]);
        } else {
            $subscription_trans = Subscription::join('subscription_transactions as st', 'subscriptions.id', 'st.subscription_id')
                ->where('st.trans_bulk_id', $transref)->update([
                    'subscriptions.status' => 'pending'
                ]);
            return SubscriptionTransaction::where('trans_bulk_id', $transref)
                ->update([
                    'trans_status' => 'pending', 'trans_response' => $response
                ]);
        }
        curl_close($curl);

        return true;
    }

    private function xpress_get_payment_status($transref)
    {

        $public_key = env('XPRESS_PAY_PUB_KEY');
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

        if (isset($result['data'])  && '000' == $result['data']['payment']['paymentResponseCode']) {
            $status = "APPROVED";
        } else {
            $status = "DECLINED";
        }


        if ($status == 'APPROVED') {
            $subscription_trans = Subscription::join('subscription_transactions as st', 'subscriptions.id', 'st.subscription_id')
                ->where('st.trans_bulk_id', $transref)->update([
                    'subscription.status' => 'active'
                ]);
            SubscriptionTransaction::where('trans_bulk_id', $transref)
                ->update([
                    'trans_status' => 'approved', 'trans_response' => json_encode($result['data']['payment'])
                ]);
        } else {
            $subscription_trans = Subscription::join('subscription_transactions as st', 'subscriptions.id', 'st.subscription_id')
                ->where('st.trans_bulk_id', $transref)->update([
                    'subscription.status' => 'pending'
                ]);
            SubscriptionTransaction::where('trans_bulk_id', $transref)
                ->update([
                    'trans_status' => 'pending', 'trans_response' => isset($result['data']) ? json_encode($result['data']['payment']) :  $result['message']
                ]);
        }


        return Redirect::route('app.subscription');
    }

    private function skoolpay_get_payment_status($transref)
    {

        $public_key = config('skoolpay.public_key'); //TenantGateway::where('tenant_id', tenant('id'))->with('gateway')->first()->gateway_public_key;

        $url = config('skoolpay.url') . "/api/verify_transaction/" . $transref;

        $res = Http::withHeaders(['publicKey' => $public_key])->get($url);
        $response = $res->json();

        if ($response['status'] == 'success') {
            // $subscription_trans = SubscriptionTransaction::where('trans_bulk_id', $transref)->first();
            // $update = Subscription::where('id', $subscription_trans->subscription_id)->update([
            //     'status' => 'active'
            // ]);
            $subscription_trans = Subscription::join('subscription_transactions as st', 'subscriptions.id', 'st.subscription_id')
                ->where('st.trans_bulk_id', $transref)->update([
                    'subscriptions.status' => 'active'
                ]);

            return SubscriptionTransaction::where('trans_bulk_id', $transref)
                ->update([
                    'trans_status' => 'approved',
                    'trans_response' => $response
                ]);
        } else {
            $subscription_trans = Subscription::join('subscription_transactions as st', 'subscriptions.id', 'st.subscription_id')
                ->where('st.trans_bulk_id', $transref)->update([
                    'subscriptions.status' => 'pending'
                ]);
            return SubscriptionTransaction::where('trans_bulk_id', $transref)
                ->update([
                    'trans_status' => 'pending',
                    'trans_response' => $response
                ]);
        }


        return true;
    }

    public function process_100_percent_discount(Request $request)
    {

        $data = $this->create_transaction($request);
        $subscription_trans = Subscription::join('subscription_transactions as st', 'subscriptions.id', 'st.subscription_id')
            ->where('st.trans_bulk_id', $data->getData()->data->trans_bulk_id)->update([
                'subscriptions.status' => 'active'
            ]);
        SubscriptionTransaction::where('trans_bulk_id', $data->getData()->data->trans_bulk_id)
            ->update([
                'trans_status' => 'approved'
            ]);
        // $subscription_trans = SubscriptionTransaction::where('trans_id', $data->getData()->data->trans_id)->first();
        // $update = Subscription::where('id', $subscription_trans->subscription_id)->update([
        //     'status' => 'active'
        // ]);
        // SubscriptionTransaction::where('trans_id', $data->getData()->data->trans_id)
        //     ->update([
        //         'trans_status' => 'approved'
        //     ]);

        return true;
    }

    public function activeSubscription()
    {
        $sub_school_id = Cookie::get('current_sub_school');
        $subscription = getActiveSubscription($sub_school_id);

        return $subscription;
    }

    public function get_session_term(Request $request)
    {
        $sub_school_id = Cookie::get('current_sub_school');
        $sess_term = SessionTerm::where(['session_id' => $request->sessId, 'term_id' => $request->termId, 'sub_school_id' => $sub_school_id])->get();
        if (count($sess_term) == 0) {
            $created_sess_term = SessionTerm::firstOrNew([
                'session_id' => $request->sessId,
                'term_id' => $request->termId,
            ]);
            $created_sess_term->status =  'inactive';
            $created_sess_term->sub_school_id =  $sub_school_id;

            $created_sess_term->save();

            return $created_sess_term;
        } else {
            return $sess_term;
        }
    }

    // check if school has active subscription
    public function check_school_subscription($session_term = null)
    {
        $subschid = Cookie::get('current_sub_school');
        if ($session_term == null) {
            $sess_term = getActiveTerm($subschid);
        } else {
            $sess_term = SessionTerm::where('id', $session_term)->first();
        }

        $term_id = $sess_term->term->id;

        $school = School::first();

        $check_subscription = Subscription::where([
            'tenant_id' => $school->sch_title, 'sub_school_id' => $subschid,
            'session_id' => $sess_term->session->id,
            'term_id' => $term_id
        ])->first();

        return $check_subscription;
    }

    public function subscription_account_details()
    {
        $tenant_email = tenant('admin_email');
        $auto_credit_url = env('AUTO_CREDIT_URL2', 'https://live-backend.creditpay.ng');
        $merchant_id = env('AUTO_CREDIT_MERCHANT_ID', 'MC884696');

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
        ])
            ->get($auto_credit_url . '/api/customer/' . $merchant_id . '/transactions/' . $tenant_email . '?api_token=$2y$10$Q2d4tKpHORo0fX7z5ZTVCeNs5DhzZefHMTI2e602QEbfpbB8V8uDy', []);

        $res = $response->json();

        if ($res) {
            return $res;
        } else {
            return response()->json([
                'data' => [
                    'balance' => 0,
                    'account_number' => '-'
                ],
                'error' => null
            ]);
        }
    }
}
