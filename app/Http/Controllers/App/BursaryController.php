<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Tenant\Bursary\BursaryPaymentName;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\Tenant\Bursary\BursarySchedule;
use App\Tenant\BursaryInvoice;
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

    public function class_ledger()
    {
        return Inertia::render('App/Bursary/NewPaymentList/ClassLedger');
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
    public function pay_cash($studentId = null)
    {
        return Inertia::render('App/Bursary/CashPay/Index', ['studentId' => $studentId]);
    }

    //function to render revenue amount page
    public function RevenueAmount()
    {
        return Inertia::render('App/Bursary/RevenueAmount/Index');
    }


    //function to render settlement reconciliation page
    public function SettlementReconciliation()
    {
        return Inertia::render('App/Bursary/SettlementReconciliation/Index');
    }
    public function paymentType(Request $request)
    {
        $paymentType = BursaryPaymentName::where([
            ['status', 'active']
        ])->select("bursary_payment_names.pay_option")->distinct()->get();

        return $paymentType;
    }

    public function newClassPayment(Request $request)
    {
        $classDescID = $request->filters['classDescId'];

        $progId = $request->filters['progId'];

        $student_registration = StudentRegistration::with('user')
            ->select('user_id')
            ->groupBy('user_id')
            ->where(['programme_id' => $progId, 'class_description_id' => $classDescID])->get();

        foreach ($student_registration as $key => $stu_reg) {
            // dd($stu_reg);
            $compulsory_invoice = BursaryInvoice::whereHas('scheduleInfo.paymentname', function ($q) {
                $q->where('pay_option', 'COMPULSORY');
            })
                ->where('user_id', $stu_reg['user_id']);
            $optional_invoice = BursaryInvoice::whereHas('scheduleInfo.paymentname', function ($q) {
                $q->where('pay_option', 'OPTIONAL');
            })
                ->where('user_id', $stu_reg['user_id']);
            $student_registration[$key]['total_compulsory'] = $compulsory_invoice->sum('schedule_amount');
            $student_registration[$key]['total_optional'] = $optional_invoice->sum('schedule_amount');
            $student_registration[$key]['total_payable'] = $optional_invoice->sum('balance') + $compulsory_invoice->sum('balance');
            $student_registration[$key]['total_balance'] = $optional_invoice->sum('balance') + $compulsory_invoice->sum('balance');
            $student_registration[$key]['total_paid'] = $optional_invoice->sum('paid_amount') + $compulsory_invoice->sum('paid_amount');
        }
        $student = $student_registration->toArray();
        return $student;
        
    }
    public function fetchClassAnalytics(Request $request)
    {
        $classDescId = $request->filters['classDescId'];
        $progId = $request->filters['progId'];

        // Fetch aggregate analytics data for the class
        $classAnalytics = BursarySchedule::selectRaw('
            SUM(CASE WHEN paymentname.pay_option = "COMPULSORY" THEN bursary_invoices.schedule_amount ELSE 0 END) AS totalCompulsory,
            SUM(CASE WHEN paymentname.pay_option = "OPTIONAL" THEN bursary_invoices.schedule_amount ELSE 0 END) AS totalOptional,
            SUM(bursary_invoices.paid_amount) AS totalPaid
        ')
            ->join('schedule_info', 'bursary_invoices.schedule_info_id', '=', 'schedule_info.id')
            ->join('paymentname', 'schedule_info.paymentname_id', '=', 'paymentname.id')
            ->join('student_registration', 'bursary_invoices.user_id', '=', 'student_registration.user_id')
            ->where('student_registration.programme_id', $progId)
            ->where('student_registration.class_description_id', $classDescId)
            ->first();

        // Calculate total balance and outstanding balance
        $totalBalance = $classAnalytics['totalCompulsory'] + $classAnalytics['totalOptional'] - $classAnalytics['totalPaid'];
        $classAnalytics['totalBalance'] = $totalBalance;
        $classAnalytics['outstandingBalance'] = max(0, $totalBalance);

        return $classAnalytics;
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
