<?php

namespace App\Http\Controllers\App\Bursary;

use App\Http\Controllers\Controller;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\Tenant\Bursary\BursarySchedule;
use App\Tenant\BursaryInvoice;
use App\Tenant\SessionTerm;
use App\Tenant\StudentRegistration;
use App\Tenant\User;
use App\TenantGateway;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class PayInfo extends Controller
{

    public function __construct() {}


    /*************************************
     * Function to get student due schedule
     */
    public function getStudentSchedule(Request $request)
    {
        /*************
         * //////declaration of variables
         */
        $subschool_id = Cookie::get('current_sub_school');
        $activeBursaryST = $request->input('sesTermID') == null ? getActiveBursarySesTerm($subschool_id)->value : $request->input('sesTermID');
        $activeST = getActiveTerm($subschool_id)->id;
        $user_id = $request->input('id');
        $instSetting = bursaryInstSetting($subschool_id);

        if ($request->input('purpose') == 'admission') {
            $get_schedule = DB::table('adm_prospectives as ap')
                ->join('adm_admission_batches as aab', 'aab.id', 'ap.admission_batch_id')
                ->join('adm_pay_schedules as aps', 'aps.admission_batch_id', 'ap.admission_batch_id')
                ->select('aps.*')
                ->where([['ap.user_id', $user_id], ['aab.status', 'open']])
                ->get();
            $schedule = [];
            foreach ($get_schedule as $key => $sch) {
                $schedules = BursarySchedule::where(['id' => $sch->payment_schedule_id, 'status' => 'active'])->with('paymentname', 'payinstalment')->first();
                array_push($schedule, $schedules);
            }

            $owingST = $activeBursaryST;
            $sessionTerm = getSessionTermDetails($subschool_id, $owingST);


            $owingStatus = 'current';

            $scheduleData = [];

            foreach ($schedule as $key => $sche) {
                /*********
                 * //////get the sum of all amount paid for taht schedule
                 */
                $scheTrans = checkPaid($user_id, $sche->id);

                /********
                 * /////if the amount paid is less than the schedule amount, then the student is still owing. break the loop
                 */
                if ($scheTrans < $sche->amount) {

                    $fee_bearer = bursaryFeeBearerSetting();
                    $schedules = BursarySchedule::where(['id' => $sche->id, 'status' => 'active'])->whereHas('paymentname', function (Builder $query) {
                        $query->where('status', 'active')->whereNotNull(['account_number', 'rev_code', 'bank_name']);
                    })->with(['paymentname', 'payinstalment'])->get()->toArray();

                    foreach ($schedules as $key => $Sche) {
                        $scheTransAmount = checkPaid($user_id, $Sche['id']);

                        $Sche['payable'] = $Sche['amount'] - $scheTransAmount;
                        $Sche['bulk_fee_bearer'] = $fee_bearer;

                        if ($scheTransAmount < $Sche['amount']) {
                            $Sche['paid'] = $scheTransAmount;

                            array_push($scheduleData, $Sche);
                        }
                    }
                }
            }

            return response()->json(['compulsorySchedule' => $scheduleData, 'optionalSchedule' => [], 'sessionTerm' => $sessionTerm, 'instSetting' => $instSetting, 'owingStatus' =>  $owingStatus]);
        } else {

            $owingST = $activeBursaryST;
            $class_id = '';
            $pay_cat = '';
            /******************************************
             * get all student previous student registration
             */
            $registrations = StudentRegistration::where('user_id', $user_id)->whereHas('class_description.myClass.myProgramme.division', function (Builder $query) use ($subschool_id) {
                $query->where('sub_school_id', $subschool_id);
            })
                // ->where('session_term_id', '!=', $owingST)
                ->get();




            if ($registrations->count() == 0) {
                return response()->json(['message' => 'You have no registration in this school'], 422);
            }
            /***************
             * //for each of the registration get the compulsory schedule and check if the student is owing.
             */
            $test = [];
            foreach ($registrations as $key => $reg) {
                /***********
                 * //////get the compulsory schedule
                 */
                $schedule = BursarySchedule::where(
                    [
                        ['sub_school_id', $subschool_id],
                        ['class_id', $reg->class_description->myClass->class_id],
                        ['status', 'active'],
                        ['session_term_id', $reg->session_term_id],
                        ['bursary_payment_category_id', $reg->bursary_payment_category_id]
                    ]
                )
                    ->whereHas('paymentname', function (Builder $query) {
                        $query->where('pay_option', 'COMPULSORY');
                        $query->where('status', 'active');
                    })
                    ->get();

                /*******************
                 * ///for each of the schedule, check if the student is not owing
                 ////declear the default owing session term as the bursary active paymant term
                 */

                $owingStatus = 'current';
                foreach ($schedule as $key => $sche) {
                    /*********
                     * //////get the sum of all amount paid for taht schedule
                     */
                    $scheTrans = checkPaid($user_id, $sche->id);

                    // dd($scheTrans, $sche->amount);
                    //get session term of all required variables
                    $owingSes = SessionTerm::where('id', $owingST)->first();
                    $regSes = SessionTerm::where('id', $reg->session_term_id)->first();

                    $activeSes = SessionTerm::where('id', $activeBursaryST)->first();
                    //get the total to compare
                    // $owingSesTotal = $owingSes->session_id + $owingSes->term_id;
                    // $regSesTotal = $regSes->session_id + $regSes->term_id;
                    // $activeSesTotal = $activeSes->session_id + $activeSes->term_id;

                    /********
                     * /////if the amount paid is less than the schedule amount, then the student is still owing. break the loop
                     */
                    if ($scheTrans < $sche->amount) {

                        // dd($owingSes->term_id > $regSes->term_id, $owingSes->session_id > $regSes->session_id);
                        if ($owingSes->term_id > $regSes->term_id || $owingSes->session_id > $regSes->session_id) {
                            $owingStatus = 'owing';
                        }
                        $owingST = $reg->session_term_id;
                        $class_id =  $reg->class_description->myClass->class_id;
                        $pay_cat =  $reg->bursary_payment_category_id;

                        // dd($owingST, $class_id, $pay_cat);
                        break 2;
                    } else {
                        //$owingST = $reg->session_term_id;
                        $class_id =  $reg->class_description->myClass->class_id;
                        $pay_cat =  $reg->bursary_payment_category_id;
                        //break;

                        // dd($class_id, $pay_cat);
                    }

                    // if (($owingSes->session_id != $regSes->session_id) && ($scheTrans < $sche->amount)) {
                    //     if ($owingSes->session_id > $regSes->session_id) {
                    //         $owingStatus = 'owing';
                    //     }
                    //     $owingST = $reg->session_term_id;
                    //     $class_id =  $reg->class_description->myClass->class_id;
                    //     $pay_cat =  $reg->bursary_payment_category_id;
                    //     break 2;
                    // } else {
                    //     //$owingST = $reg->session_term_id;
                    //     $class_id =  $reg->class_description->myClass->class_id;
                    //     $pay_cat =  $reg->bursary_payment_category_id;
                    //     //break;
                    // }
                }


                /****************
                 * //////if there is a change in the default owing session term. break the loop
                 */
                // if ($owingST != $activeBursaryST) {

                // if ($owingSesTotal < $activeSesTotal) {
                //     $owingStatus = 'owing';
                //     break;
                // }


            }

            /******************
             * get owing session term details
             */
            $sessionTerm = getSessionTermDetails($subschool_id, $owingST);


            /*************
             * check if student is registered for the owing bursary term
             */
            $stuReg = StudentRegistration::where('session_term_id', $owingST)->where('user_id', $user_id)->first();

            // dd($stuReg);
            $class_id =  $stuReg->class_description->myClass->class_id;
            $pay_cat =  $stuReg->bursary_payment_category_id;

            if ($stuReg->count() > 0) {
                /**************
                 * ////now that you have gotten the owing session term, get the payment scheduled for that session term
                 */

                // dd($subschool_id, $class_id, $owingST, $pay_cat, 'COMPULSORY', $user_id);
                $compulsorySchedule =  getSchedule($subschool_id, $class_id, $owingST, $pay_cat, 'COMPULSORY', $user_id);

                $optionalSche =  getSchedule($subschool_id, $class_id, $owingST, $pay_cat, 'OPTIONAL', $user_id);
                dd($compulsorySchedule, $optionalSche);
            } else {
                /*****************
                 * return that student is not registeres for the owing session term
                 */
                return response()->json(['compulsorySchedule' => [], 'optionalSchedule' => [], 'sessionTerm' => $sessionTerm, 'instSetting' => $instSetting, 'owingStatus' =>  'not_registered']);
            }
            return response()->json(['compulsorySchedule' => $compulsorySchedule, 'optionalSchedule' => $optionalSche, 'sessionTerm' => $sessionTerm, 'instSetting' => $instSetting, 'owingStatus' =>  $owingStatus]);
        }
    }

    /*****************
     * function to record pending payment
     */
    public function pendingPayment(Request $request)
    {
        $tenant_gateway = TenantGateway::where('tenant_id', tenant('id'))->with('gateway')->first();
        $public_key = $tenant_gateway->gateway_public_key;

        $data = $request->all();
        $data[0]['merchant_id'] = $tenant_gateway->gateway_merchant_id;
        ///generate hash value for express
        $options = array(
            "amount" => $data[0]['instValue'],
            "email" => $data[0]['admin_email'],
            "firstName" => $data[0]['fname'],
            "transactionId" => $data[0]['bulk_orderid'],
            "lastName" => $data[0]['lname'],
            "country" => 'NG',
            "currency" => 'NGN',
            "phoneNumber" => $data[0]['admin_phone'],
            "callbackUrl" => url('/') . "/bursary/confirm/cardpay?transref=" . $data[0]['bulk_orderid'] . "&user_id=" . $data[0]['user_id'],
        );
        ksort($options);

        $hashedPayload = '';
        foreach ($options as $key => $value) {
            $hashedPayload .= $value;
        }


        $hash = hash('sha256', $public_key . $hashedPayload); #$hash = '';

        if (is_null($data[0]['admin_email'])) {
            $user = User::where('id', $data[0]['user_id'])->first();
            $payment_email = createPaymentEmail($user);
            $data[0]['admin_email'] = $payment_email;
        }
        if (request()->user()->phone) {
            $data[0]['admin_phone'] = request()->user()->phone;
        }
        foreach ($request->all() as $key => $datas) {
            /////first check if user has made complete payment previously
            $scheTrans = checkPaid($datas['user_id'], $datas['id']);
            $checkExistingCompulsoryInvoiceNumber = BursaryInvoice::where(['user_id' => $datas['user_id'], 'session_term_id' => $datas['session_term_id']])->first();

            if ($scheTrans < $datas['amount']) {
                if ($datas['instValue'] < 0) {
                    return response()->json(['message' => 'You can not pay less than 50 NGN'], 422);
                }

                creatPendingTransaction($datas);
                BursaryInvoice::updateOrCreate([
                    'user_id' => $datas['user_id'],
                    'bursary_schedule_id' => $datas['id'],
                    'schedule_amount' => $datas['amount'],
                    'session_term_id' => $datas['session_term_id'],
                    'invoice_number' => is_null($checkExistingCompulsoryInvoiceNumber) ? 0 : $checkExistingCompulsoryInvoiceNumber->invoice_number,

                ]);
            } else {
                return response()->json(['message' => 'You do not owe'], 422);
            }
        }

        return response()->json(['data' => $data, 'xpress' => $hash]);
    }

    public function BursaryInvoicePaymentForOptional(Request $request)
    {
        // dd($request->all());
        $checkedPayload = $request->input('checkedPayload') ? $request->input('checkedPayload') : [];
        $uncheckedPayload = $request->input('uncheckedPayload') ? $request->input('uncheckedPayload') : [];

        // if (count($checkedPayload) > 0 && count($uncheckedPayload) == 0) {
        // }
        // Save checked items
        foreach ($checkedPayload as $item) {
            // Create a new record
            $checkExistingCompulsoryInvoiceNumber = BursaryInvoice::where(['user_id' => $item['user_id'], 'session_term_id' => $item['session_term_id']])->first();

            BursaryInvoice::updateOrCreate([
                'user_id' => $item['user_id'],
                'bursary_schedule_id' => $item['schedule_id'],
                'schedule_amount' => $item['amount'],
                'session_term_id' => $item['session_term_id'],
                'balance' => $item['amount'],
                'invoice_number' => is_null($checkExistingCompulsoryInvoiceNumber) ? 0 : $checkExistingCompulsoryInvoiceNumber->invoice_number,
            ]);
        }


        // Delete unchecked items
        foreach ($uncheckedPayload as $item) {
            // Delete the corresponding record if it exists
            BursaryInvoice::where('user_id', $item['user_id'])
                ->where('bursary_schedule_id', $item['schedule_id'])
                ->delete();
        }

        return response()->json(['message' => 'Invoices saved successfully']);
    }

    public function removeInvoice(Request $request)
    {
        $schedule_Id = $request->schedule_Id;
        $session_term_id = $request->session_Id;

        BursaryInvoice::where('session_term_id', $session_term_id)
            ->where('bursary_schedule_id', $schedule_Id)
            ->delete();
    }

    /***********************
     * function to confirm and approve card payment
     */
    public function confirmCardPayment(Request $request)
    {
        $gatewayname = TenantGateway::where('tenant_id', tenant('id'))->with('gateway')->first()->gateway->code;
        switch ($gatewayname) {
            case 'auto_credit':
                $gatewayResponse = verifyAutocreditPayment($request->get('transref'), $request->get('user_id'));
                break;
            case 'skoolpay':
                $gatewayResponse = verifySkoolPayPayment($request->get('transref'), $request->get('user_id'));
                break;
            case 'xpress_pay':
                $gatewayResponse = verifyXpressPay($request->get('transref'), $request->get('user_id'));
                break;
            default:
                $gatewayResponse = verifyAutocreditPayment($request->get('transref'), $request->get('user_id'));
        }

        saveGatewayResponse($gatewayResponse);


        $gatewayname = TenantGateway::where('tenant_id', tenant('id'))->with('gateway')->first()->gateway->code;
        if ($gatewayname == "xpress_pay") {
            return Redirect::route('bursary.payment.info');
        } else {
            return true;
        }
    }


    public function registerCashpay(Request $request)
    {

        /////first check if user has made complete payment previously
        $scheTrans = checkPaid($request->input('user_id'), $request->input('id'));


        if ($scheTrans < $request->input('amount')) {
            if ($request->input('instValue') < 0) {
                return response()->json(['message' => 'You can not pay less than 50 NGN'], 422);
            }
            $createdTransaction = creatPendingTransaction($request->all());
            $checkExistingCompulsoryInvoiceNumber = BursaryInvoice::where(['user_id' => $createdTransaction['user_id'], 'session_term_id' => $createdTransaction['session_term_id']])->first();

            BursaryInvoice::updateOrCreate([
                'user_id' => $createdTransaction['user_id'],
                'bursary_schedule_id' => $createdTransaction['bursary_schedule_id'],
                'schedule_amount' => $createdTransaction['amount_paid'],
                'session_term_id' => $createdTransaction['session_term_id'],
                'invoice_number' => is_null($checkExistingCompulsoryInvoiceNumber) ? 0 : $checkExistingCompulsoryInvoiceNumber->invoice_number,

            ]);
        }


        $scheTrans = checkPaid($request->input('user_id'), $request->input('id'));
        $transaction = BursaryPaymentTransaction::where('id', $createdTransaction->id)->first();
        if ($scheTrans < $request->input('amount')) {
            $transaction->status = 'APPROVED';
            $transaction->save();

            UpdateInvoicePayment($transaction->user_id, $transaction->bursary_schedule_id, $transaction->amount_paid);
        }

        $user = User::where('id', $request->input('user_id'))->first();
        activity()->performedOn($transaction)->withProperties($transaction)->log('APPROVED transacton ' . $createdTransaction['description'] . ' for ' . $user->fname . ' ' . $user->lname);
    }

    public function registerCashpayBulk(Request $request)
    {

        foreach ($request->all() as $key => $datas) {

            /////first check if user has made complete payment previously
            $scheTrans = checkPaid($datas['user_id'], $datas['id']);
            $checkExistingCompulsoryInvoiceNumber = BursaryInvoice::where(['user_id' => $datas['user_id'], 'session_term_id' => $datas['session_term_id']])->first();

            if ($scheTrans < $datas['amount']) {
                if ($datas['instValue'] < 0) {
                    return response()->json(['message' => 'You can not pay less than 50 NGN'], 422);
                }
                $createdTransaction = creatPendingTransaction($datas);
                BursaryInvoice::updateOrCreate([
                    'user_id' => $datas['user_id'],
                    'bursary_schedule_id' => $datas['id'],
                    'schedule_amount' => $datas['amount'],
                    'session_term_id' => $datas['session_term_id'],
                    'invoice_number' => is_null($checkExistingCompulsoryInvoiceNumber) ? 0 : $checkExistingCompulsoryInvoiceNumber->invoice_number,

                ]);
            }

            $scheTrans = checkPaid($datas['user_id'], $datas['id']);
            if ($scheTrans < $datas['amount']) {
                $transaction = BursaryPaymentTransaction::where('id', $createdTransaction->id)->first();
                $transaction->status = 'APPROVED';
                $transaction->save();
                UpdateInvoicePayment($transaction->user_id, $transaction->bursary_schedule_id, $transaction->amount_paid);
            }

            $user = User::where('id', $datas['user_id'])->first();
            activity()->performedOn($transaction)->withProperties($transaction)->log('APPROVED transacton ' . $createdTransaction['description'] . ' for ' . $user->fname . ' ' . $user->lname);
        }

        return true;
    }
}
