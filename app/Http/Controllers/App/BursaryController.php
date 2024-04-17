<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Tenant\Bursary\BursaryPaymentName;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\Tenant\Bursary\BursarySchedule;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use App\Tenant\User;
use App\TenantGateway;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;

class BursaryController extends Controller
    {
    public function bursary()
    {
        return Inertia::render('App/Bursary/Index');
    }

    //function to render pay info page
    public function payment_info()
    {
        return Inertia::render('App/Bursary/PayInfo/Index');
    }

    public function showSetup()
    {
        return Inertia::render('App/Bursary/BursarySetup/Index');
    }

    public function config()
    {
        return Inertia::render('App/Bursary/BursarySetup/BursarySettings/Index');
    }

    //function to render pay history page
    public function payment_history(Request $request, $id = null)
    {
        $type = '';

        if ($request->has('type')) {
            $type = $request->type;
        }

        if ($id == null) {
            $id = Auth::user()->id;
        } else {
            $id = $id;
        }

        return Inertia::render('App/Bursary/PayHistory/Index', ['id' => $id, 'type' => $type]);
    }

    //function to render pay overview page
    public function payment_overview()
    {
        return Inertia::render('App/Bursary/PayOverview/Index');
    }

    //function to render pay list page
    public function payment_list()
    {
        return Inertia::render('App/Bursary/PayList/Index');
    }

    //function to render class payment list page **(**&*&*&*(**))
    public function studentPay()
    {
        return Inertia::render('App/Bursary/NewPaymentList/StudentPay');
    }


    public function newPaymentList()
    {
        return Inertia::render('App/Bursary/NewPaymentList/ClassPayment');
    }

    //function to render invoice mail
    public function invoiceMail()
    {
        return Inertia::render('App/Bursary/InvoiceMessage/Index');
    }

    //function to render debtors list page
    public function debtor_list()
    {
        return Inertia::render('App/Bursary/DebtorList/Index');
    }

    //function to render Online Transaction page
    public function onlineTransaction()
    {
        return Inertia::render('App/Bursary/OnlineTransactions/Index');
    }
    public function onlineTransaction2()
    {
        return Inertia::render('App/Bursary/OnlineTransactions2/Index');
    }

    public function settlements()
    {
        return Inertia::render('App/Bursary/Settlements/Index');
    }

    public function settlements2()
    {
        return Inertia::render('App/Bursary/Settlements2/Index');
    }

    //function to render pay schedule page
    public function pay_schedule()
    {
        return Inertia::render('App/Bursary/PaySchedule/Index');
    }

    //function to render edit payment page
    public function pay_edit()
    {
        return Inertia::render('App/Bursary/EditPay/Index');
    }

    //function to render cash payment page
    public function pay_cash()
    {
        return Inertia::render('App/Bursary/CashPay/Index');
    }

    public function paymentType(Request $request){
        $paymentType = BursaryPaymentName::where([
            ['status', 'active']
        ])->select("bursary_payment_names.pay_option")->distinct()->get();

        return $paymentType;
    }

    public function newClassPayment(Request $request)
    {
        $subschool_id = Cookie::get('current_sub_school');
        $user_id = Auth::user()->id;
        $ses_term = $request->filters['sessionTermID'];
        $paymentType = $request->filters['paymentType'];
        $classDescID = $request->filters['classDescId'];
        $divisionID = $request->filters['progId'];
        $status = $request->filters['status'];

        // Get the total amount of compulsory schedule
        $Compschedule = BursarySchedule::where([
            ['sub_school_id', $subschool_id],
            // ['class_id', $classDescID],
            ['session_term_id', $ses_term],
            ['status', 'active']
        ])->whereHas('paymentname', function (Builder $query) {
            $query->where(['pay_option' => 'COMPULSORY', 'status' => 'active']);
        })->sum('amount');

        // Get the total amount of optional schedule
        $Optionschedule = BursarySchedule::where([
            ['sub_school_id', $subschool_id],
            // ['class_id', $classDescID],
            ['session_term_id', $ses_term],
            ['status', 'active']
        ])->whereHas('paymentname', function (Builder $query) {
            $query->where(['pay_option' => 'OPTIONAL', 'status' => 'active']);
        })->sum('amount');

        // Get the total amount paid for compulsory transactions
        $Comptransaction = DB::table('bursary_payment_transactions')
            ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
            ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
            ->where([
                'bursary_schedules.sub_school_id' => $subschool_id,
                'bursary_payment_names.pay_option' => 'COMPULSORY',
                'bursary_payment_transactions.session_term_id' => $ses_term,
                'bursary_payment_transactions.status' => 'APPROVED'
            ])
            ->sum('amount_paid');

        // Get the total amount paid for optional transactions
        $Optransaction = DB::table('bursary_payment_transactions')
            ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
            ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
            ->where([
                'bursary_schedules.sub_school_id' => $subschool_id,
                'bursary_payment_names.pay_option' => 'OPTIONAL',
                'bursary_payment_transactions.session_term_id' => $ses_term,
                'bursary_payment_transactions.status' => 'APPROVED'
            ])
            ->sum('amount_paid');

            $transactions = BursaryPaymentTransaction::with(['user', 'bursary_schedules'])
            ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')

            ->join('session_terms', function (JoinClause $join) {
                $join->on('session_terms.id', '=', 'bursary_schedules.session_term_id')
                ->on('session_terms.id', '=', 'bursary_payment_transactions.session_term_id');
        })
            ->join('sessions', 'sessions.id', '=', 'session_terms.session_id')
            ->join('terms', 'terms.id', '=', 'session_terms.term_id')
            ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
            ->join('program_class', 'program_class.class_id', '=', 'bursary_schedules.class_id')
            ->join('class_descriptions as cd', 'cd.class_id', '=', 'program_class.class_id')
            ->join('users', 'bursary_payment_transactions.user_id', '=', 'users.id')
            ->where([
                'bursary_schedules.sub_school_id' => $subschool_id,
<<<<<<< HEAD
                'cd.id' => $classDescID,
                // 'bursary_payment_transactions.session_term_id' => $ses_term
            ])   
            // 'bursary_payment_transactions.session_term_id' => $ses_term,

=======
                'bursary_payment_transactions.session_term_id' => $ses_term,
                'cd.id' => $classDescID
            ])
>>>>>>> develop
            // ->select('bursary_payment_transactions.*', 'bursary_payment_transactions.status as transaction_status')
            ->where(['bursary_payment_names.pay_option' => $status])
            ->where(['bursary_payment_transactions.status' => 'APPROVED'])
            ->paginate(10);

            $groupedTransactions = [];
            $index = 0;
            foreach ($transactions as $transaction) {
                $userId = $transaction->user_id;
            
                if (!isset($groupedTransactions[$userId])) {
                    $groupedTransactions[$userId] = [
                        'user' => $transaction->user,
                        'session_terms' => [], // Initialize session_terms array
                        'total_schedule_amount_expected' => 0
                    ];
                }
            
                $sessionTermId = $transaction->bursary_schedules->session_term_id;
            
                if (!isset($groupedTransactions[$userId]['session_terms'][$sessionTermId])) {
                    $groupedTransactions[$userId]['session_terms'][$sessionTermId] = [
                        'session' => $transaction->bursary_schedules->sesterm->session,
                        'term' => $transaction->bursary_schedules->sesterm->term,
                        'session_term_id' => $transaction->bursary_schedules->session_term_id,
                        'transactions' => [],
                        'bursary_schedules' => [],
                        'total_schedule_amount_expected' => 0
                    ];

<<<<<<< HEAD
=======
                // Push transaction to the user's transactions array if it doesn't already exist
                if (!in_array($transaction, $groupedTransactions[$userId]['transactions'], true)) {
                    $groupedTransactions[$userId]['transactions'][] = $transaction;
                }

                // Push associated bursary_schedule to the user's bursary_schedules array if it doesn't already exist
                if (!in_array($transaction->bursary_schedules, $groupedTransactions[$userId]['bursary_schedules'], true)) {
                    $groupedTransactions[$userId]['bursary_schedules'][] = $transaction->bursary_schedules;
                }
                foreach ($groupedTransactions[$userId]['bursary_schedules'] as $schedule) {
                    // return $schedule;
                    $groupedTransactions[$userId]['total_schedule_amount_expected'] += $schedule->amount;
>>>>>>> develop
                }
            
                // Push transaction to the user's transactions array under the session term
                $groupedTransactions[$userId]['session_terms'][$sessionTermId]['transactions'][] = $transaction;
            
                // Push associated bursary_schedule to the user's bursary_schedules array under the session term
                $groupedTransactions[$userId]['session_terms'][$sessionTermId]['bursary_schedules'][] = $transaction->bursary_schedules;
            
                // Calculate total schedule amount expected for the session term
                $groupedTransactions[$userId]['session_terms'][$sessionTermId]['total_schedule_amount_expected'] += $transaction->bursary_schedules->amount;
            
                // Calculate total transaction amount for the session term
                $groupedTransactions[$userId]['session_terms'][$sessionTermId]['total_transaction_amount'] = array_sum(array_column($groupedTransactions[$userId]['session_terms'][$sessionTermId]['transactions'], 'amount_paid'));
            
                // Calculate total schedule amount expected for all session terms
                $groupedTransactions[$userId]['total_schedule_amount_expected'] += $transaction->bursary_schedules->amount;

                $groupedTransactions[$userId]['total_transaction_amount'] = array_sum(array_column($groupedTransactions[$userId]['session_terms'], 'total_transaction_amount'));
            }

            // Convert the grouped data to array and paginate if needed
            $paginatedGroupedTransactions = new \Illuminate\Pagination\LengthAwarePaginator(
                array_values($groupedTransactions),
                $transactions->total(),
                3,
                // $transactions->perPage(),
                $transactions->currentPage(),
                ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()]
            );


      // Calculate the outstanding balances
        $Compbalance = $Compschedule - $Comptransaction;
        $Optbalance = $Optionschedule - $Optransaction;

        // Calculate the total outstanding balance
        $totalOutstandingBalance = $Compbalance + $Optbalance - $Optransaction + $Comptransaction;
        // Return JSON response with all relevant data
        return response()->json([
            'Compschedule' => $Compschedule,
            'Optionschedule' => $Optionschedule,
            'Comptransaction' => $Comptransaction,
            'Optransaction' => $Optransaction,
            'Compbalance' => $Compbalance,
            'Optbalance' => $Optbalance,
            'totalOutstandingBalance' => $totalOutstandingBalance,
            'sesTermID' => $ses_term,
            'classDescID' => $classDescID,
            'student_details' =>  $paginatedGroupedTransactions
        ]);
    }





    // return Inertia::render('App/Bursary/NewPaymentList/ClassPayment'); // This line seems unreachable



    ///function to print receipt
    public function printReceipt(Request $request)
    {
        $id = $request->get('id');
        $user_id = $request->get('user_id');
        $stid = $request->get('stid');
        $subschid = Cookie::get('current_sub_school');
        // $shortname = tenant('id');
        $shortname = SubSchool::where('id', $subschid)->first();
        $total = 0;



        $subschid = Cookie::get('current_sub_school');
        $getTransaction = DB::table('bursary_payment_transactions')
            ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
            ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
            ->where('bursary_schedules.sub_school_id', $subschid)
            ->where('bursary_payment_transactions.orderid', $id)
            ->where('bursary_payment_transactions.user_id', $user_id)
            ->where('bursary_payment_transactions.status', 'APPROVED')
            ->select('bursary_payment_transactions.*', 'bursary_payment_names.name', 'bursary_payment_names.id as pnid')->latest()->get();

        foreach ($getTransaction as $key => $tran) {
            $tran->invoiceno = $shortname->sub_sch_title . '-' . substr($tran->trans_date, 0, 4) . '-' . substr($tran->orderid, -6);
            $total += intval($tran->amount_paid);
        }

        $user = User::where('id', $user_id)->first();
        $sessionDetails = getSessionTermDetails($subschid, $stid);

        return Inertia::render('App/Bursary/PayHistory/PrintReceipt', [
            'getTransaction' => $getTransaction,
            'user' => $user, 'session' => $sessionDetails, 'total_paid' => $total
        ]);
    }

    ///function to print bulk receipt
    public function printBulkReceipt(Request $request)
    {
        $user_id = $request->get('user_id');
        $stid = $request->get('stid');
        $subschid = Cookie::get('current_sub_school');
        $shortname = SubSchool::where('id', $subschid)->first();
        $total = 0;
        // $shortname = tenant('id');


        $subschid = Cookie::get('current_sub_school');
        $getTransaction = DB::table('bursary_payment_transactions')
            ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
            ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
            ->where('bursary_schedules.sub_school_id', $subschid)
            ->where('bursary_payment_transactions.user_id', $user_id)
            ->where('bursary_payment_transactions.session_term_id', $stid)
            ->where('bursary_payment_transactions.status', 'APPROVED')
            ->select('bursary_payment_transactions.*', 'bursary_payment_names.name', 'bursary_payment_names.id as pnid')->get();
        // ->latest()

        foreach ($getTransaction as $key => $tran) {
            $tran->invoiceno = $shortname->sub_sch_title . '-' . substr($tran->trans_date, 0, 4) . '-' . substr($tran->orderid, -5);
            $total += intval($tran->amount_paid);
        }

        $user = User::where('id', $user_id)->first();
        $sessionDetails = getSessionTermDetails($subschid, $stid);

        return Inertia::render('App/Bursary/PayHistory/PrintBulkReceipt', [
            'getTransaction' => $getTransaction, 'user' => $user, 'session' => $sessionDetails,
            'total_paid' => $total
        ]);
    }

    ///function to show registered students for bursar
    public function bursary_pay_category()
    {
        return Inertia::render('App/Bursary/ManagePayCategory/Index');
    }


    public function getAllOnlineTransactions()
    {

        $tenant_id = tenant('id');
        $tenant = TenantGateway::where('tenant_id', $tenant_id)->firstOrFail();
        $gateway_merchant_id = $tenant->gateway_merchant_id;

        $page = request()->page;

        $response = Http::get("https://test.creditpay.ng/api/transactions", [
            'api_token' => '$2y$10$Q2d4tKpHORo0fX7z5ZTVCeNs5DhzZefHMTI2e602QEbfpbB8V8y',
            'merchant_id' => $gateway_merchant_id,
            'page' => $page,
        ]);

        $data = $response->body();
        return $data;
    }


    public function getAllSettlements()
    {

        $tenant_id = tenant('id');
        $tenant = TenantGateway::where('tenant_id', $tenant_id)->firstOrFail();
        $gateway_merchant_id = $tenant->gateway_merchant_id;
        $page = request()->page;


        $response = Http::get('https://test.creditpay.ng/api/settlements', [
            'api_token' => '$2y$10$Q2d4tKpHORo0fX7z5ZTVCeNs5DhzZefHMTI2e602QEbfpbB8V8y',
            'merchant_id' => $gateway_merchant_id,
            'page' => $page
        ]);


        $data = $response->body();

        return $data;
    }
}
