<?php

namespace App\Http\Controllers\App\Finance;

use App\Http\Controllers\Controller;
use App\Tenant\Finance\ChartOfAccount;
use App\Tenant\Finance\PaymentVoucher;
use App\Tenant\Finance\VoucherBill;
use App\Tenant\Finance\VoucherTransaction;
use App\Tenant\SubSchool;
use App\Tenant\User;
use App\Tenant\Vendor\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class VoucherController extends Controller
{
    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }

    // display index page
    public function index()
    {
        return Inertia::render('App/Finance/PaymentVoucher/Index');
    }

    //  display voucher transactions page
    public function transaction_index()
    {
        return Inertia::render('App/Finance/VoucherTransactions/Index');
    }

    //  fetch all vendors
    public function fetch_vendors(Request $request)
    {
        $vendors = Vendor::where('sub_school_id', $this->subschid)->get();
        return $vendors;
    }

    //  fetch chart of accounts
    public function fetch_chart_of_account(Request $request)
    {
        $charts = ChartOfAccount::where(['status' => 'active', 'sub_school_id' => $this->subschid])->get();
        return $charts;
    }

    //  function to create a new voucher
    public function create_voucher(Request $request)
    {
        // Transaction creation form field validation
        $validatedData = $request->validate([
            'accountChart' => 'required',
            'vendor' => 'required',
            'purpose' => 'required',
            'amount' => 'required',
        ]);

        $voucher_number = 'VN'.strtotime("now");
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;
        $vendor = Vendor::where('id', $request->vendor)->first();
        $chart = ChartOfAccount::where('id', $request->accountChart)->first();
        $created_by = User::where('id', Auth::user()->id)->first();
        $account_sum = 0;

        $new_voucher = PaymentVoucher::create([
            'voucher_code' => $voucher_number,
            'purpose' => $request->purpose,
            'chart_of_account_id' => $request->accountChart,
            'vendor_id' => $request->vendor,
            'amount' => $request->amount,
            'created_by' => Auth::user()->id
        ]);

        $voucher_trans = VoucherTransaction::where('voucher_id', $new_voucher->id)->get();

        if (count($voucher_trans) == 0){
            $account_sum = 0;
        }else{
            foreach ($voucher_trans as $key => $value) {
                $account_sum += $value->amount_paid;
            }
        }

        $balance = $new_voucher->amount - $account_sum;

        $new_voucher->balance = $balance;
        $new_voucher->save();

        activity()
                ->performedOn($new_voucher)
                ->withProperties([
                    'voucher Code' => $voucher_number,
                    'Bill/Purpose' => $request->purpose,
                    'Chart of Account' => $chart->title,
                    'Vendor' => $vendor->lname.' '.$vendor->fname,
                    'Amount' => $request->amount,
                    'Created By' => $created_by->lname.' '.$created_by->fname,
                    'Date Created' => date('Y-m-d, H:i')
                ])
                ->log('Created a new Voucher at ' . $subschoolname);
        return true;
    }

    //  function to fetch created Vouchers
    public function fetch_vouchers(Request $request)
    {
        $vouchers = PaymentVoucher::join('chart_of_accounts as ch', 'ch.id', 'payment_vouchers.chart_of_account_id')
                                        ->join('vendors as v', 'v.id', 'payment_vouchers.vendor_id')
                                        ->join('users as uc', 'uc.id', 'payment_vouchers.created_by')
                                        ->select('payment_vouchers.*', 'uc.id as created_id', 'uc.fname as created_fname',
                                                'uc.lname as created_lname', 'uc.mname as created_mname', 'v.lname as vendor_lname',
                                                'v.fname as vendor_fname', 'v.mname as vendor_mname', 'v.org_name', 'v.id as vendor_id',
                                                'ch.id as chart_id', 'ch.title')
                                        ->where('ch.sub_school_id', $this->subschid);

        if ($request->has('filters')) {
            //todo: query for filters
            if (!is_null($request->input('filters.chart'))) {
                $searchData = $request->input('filters.chart');
                $vouchers->where('ch.id',  $searchData);
            }

            if (!is_null($request->input('filters.from'))) {
                $from = $request->input('filters.from');
                $to = $request->input('filters.to');
                
                $vouchers->whereBetween(DB::raw('substr(payment_vouchers.created_at, 1 , 10)'), [$from, $to]);
            }

            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $vouchers->where('payment_vouchers.voucher_code', 'like', "%{$searchData}%")
                                ->orWhere('payment_vouchers.purpose', 'like', "%{$searchData}%")
                                ->orWhere('ch.title', 'like', "%{$searchData}%")
                                ->orWhere('v.lname', 'like', "%{$searchData}%")
                                ->orWhere('v.fname', 'like', "%{$searchData}%")
                                ->orWhere('v.mname', 'like', "%{$searchData}%");
            }
        }

        return $vouchers->orderBy('payment_vouchers.created_at')->paginate(20);
    }

    //  function to update voucher details
    public function update_voucher(Request $request)
    {
        // Voucher update form field validation
        $validatedData = $request->validate([
            'accountChart' => 'required',
            'vendor' => 'required',
            'purpose' => 'required',
            'amount' => 'required',
        ]);
        
        $account_sum = 0;
        $voucher = PaymentVoucher::where(['id' => $request->id])->first();
        $log_voucher = PaymentVoucher::where(['id' => $request->id])->first();

        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;
        $vendor = Vendor::where('id', $request->vendor)->first();
        $log_vendor = Vendor::where('id', $log_voucher->vendor_id)->first();
        $chart = ChartOfAccount::where('id', $request->accountChart)->first();
        $log_chart = ChartOfAccount::where('id', $log_voucher->chart_of_account_id)->first();

        $voucher->chart_of_account_id = $request->accountChart;
        $voucher->vendor_id = $request->vendor;
        $voucher->purpose = $request->purpose;
        $voucher->amount = $request->amount;

        $voucher->save();

        $voucher_trans = VoucherTransaction::where('voucher_id', $request->id)->get();

        if (count($voucher_trans) == 0){
            $account_sum = 0;
        }else{
            foreach ($voucher_trans as $key => $value) {
                $account_sum += $value->amount_paid;
            }
        }

        $balance = $request->amount - $account_sum;

        $voucher->balance = $balance;
        $voucher->save();

        activity()
                    ->performedOn($log_voucher)
                    ->withProperties([
                        'Previous Bill / Purpose' => $log_voucher->purpose, 'New Bill / Purpose' => $request->purpose,
                        'Previous Chart of Acount' => $log_chart->title, 'New Chart of Account' => $chart->title,
                        'Previous Vendor' => $log_vendor->lname. ' ' .$log_vendor->fname, 'New Vendor' => $vendor->lname . ' ' . $vendor->fname,
                        'Previous Amount' => $log_voucher->amount, 'New Amount' => $request->amount
                    ])
                    ->log('Updated a Voucher at ' . $subschoolname);

        return true;
    }

    //  function to delete payment voucher
    public function delete_voucher(Request $request)
    {
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;
        $payment_voucher = PaymentVoucher::where('id', $request->id)->first();
        $payment_voucher_transactions = VoucherTransaction::where('voucher_id', $request->id)->get();

        if(count($payment_voucher_transactions) > 0)
        {
            return response()->json(['data' => 'Voucher contains payments made already. Please, delete all payments before deleting Voucher!'], 280);
        }
        else {
            $deleted_voucher = PaymentVoucher::where('id', $request->id)->first()->delete();

            activity()
            ->performedOn($payment_voucher)
            ->withProperties([
                'Voucher ID' => $request->voucher_code,
                'Account Head' => $request->title,
                'Vendor' => $request->vendor_lname . ' ' . $request->vendor_fname,
                'Purpose' => $request->purpose,
                'Amount' => $request->amount,
            ])
            ->log('Deleted a Payment Voucher at ' . $subschoolname);
            return true;
        }
    }

    //  function to make payment
    public function make_payment(Request $request)
    {
        $validatedData = $request->validate([
            'payMethod' => 'required',
        ]);

        $account_sum = 0;
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;

        $new_payment = VoucherTransaction::create([
            'voucher_id' => $request->id,
            'payment_method' => $request->payMethod,
            'amount_paid' => $request->amount,
            'paid_by' => Auth::user()->id
        ]);

        if($new_payment)
        {
            $voucher_trans = VoucherTransaction::where('voucher_id', $request->id)->get();
            $new_voucher = PaymentVoucher::where('id', $request->id)->first();

            if (count($voucher_trans) == 0){
                $account_sum = 0;
            }else{
                foreach ($voucher_trans as $key => $value) {
                    $account_sum += $value->amount_paid;
                }
            }

            $balance = $new_voucher->amount - $account_sum;

            $new_voucher->balance = $balance;
            $new_voucher->save();
        }

        activity()
                ->performedOn($new_payment)
                ->withProperties([
                    'Voucher ID' => $request->id,
                    'Payment Method' => $request->payMethod,
                    'Amount Paid' => $request->amount,
                ])
                ->log('Paid for a Voucher at ' . $subschoolname);
    }

    // function to fetch voucher payment history
    public function view_payment_history(Request $request)
    {
        $transactions = VoucherTransaction::join('payment_vouchers as pv', 'pv.id', 'voucher_transactions.voucher_id')
                                            ->join('users as uc', 'uc.id', 'voucher_transactions.paid_by')
                                            ->join('vendors as v', 'v.id', 'pv.vendor_id')
                                            ->leftJoin('users as ua', 'ua.id', 'voucher_transactions.approved_by')
                                            ->select('voucher_transactions.*', 'uc.id as payer_id', 'uc.fname as payer_fname',
                                                'uc.lname as payer_lname', 'uc.mname as payer_mname', 'ua.lname as approver_lname',
                                                'ua.fname as approver_fname', 'ua.mname as approver_mname', 'ua.id as approver_id',
                                                'pv.voucher_code', 'v.lname as vendor_lname', 'v.mname as vendor_mname', 
                                                'v.fname as vendor_fname')
                                            ->where('voucher_id', $request->voucherId);

        if ($request->has('filters')) {
        //todo: query for filters
            if (!is_null($request->input('filters.from'))) {
                $from = $request->input('filters.from');
                $to = $request->input('filters.to');

                $transactions->whereBetween(DB::raw('substr(payment_vouchers.created_at, 1 , 10)'), [$from, $to]);
            }
        }

        return $transactions->orderBy('voucher_transactions.created_at')->get(); 
    }

    //  function to delete voucher payment history
    public function delete_payment_history(Request $request)
    {
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;
        $account_sum = 0;
        $voucher_history = VoucherTransaction::where('id', $request->id)->first();
        $deleted_history = VoucherTransaction::where('id', $request->id)->first()->delete();

        if($deleted_history)
        {
            $voucher_trans = VoucherTransaction::where('voucher_id', $request->voucher_id)->get();
            $new_voucher = PaymentVoucher::where('id', $request->voucher_id)->first();

            if (count($voucher_trans) == 0){
                $account_sum = 0;
            }else{
                foreach ($voucher_trans as $key => $value) {
                    $account_sum += $value->amount_paid;
                }
            }

            $balance = $new_voucher->amount - $account_sum;

            $new_voucher->balance = $balance;
            $new_voucher->save();
        }

        activity()
            ->performedOn($voucher_history)
            ->withProperties([
                'Voucher ID' => $request->voucher_code,
                'Amount Paid' => $request->amount_paid,
                'Vendor' => $request->vendor_lname . ' ' . $request->vendor_fname
            ])
            ->log('Deleted a Payment Transaction at ' . $subschoolname);
        return true;
    }

    // function to fetch all voucher transaction for approval
    public function fetch_vouchers_for_approval(Request $request)
    {
        $voucher_trans = VoucherTransaction::join('payment_vouchers as pv', 'pv.id', 'voucher_transactions.voucher_id')
                                        ->join('chart_of_accounts as ch', 'ch.id', 'pv.chart_of_account_id')
                                        ->join('vendors as v', 'v.id', 'pv.vendor_id')
                                        ->join('users as uc', 'uc.id', 'voucher_transactions.paid_by')
                                        ->select('pv.voucher_code', 'uc.id as payer_id', 'uc.fname as payer_fname', 'pv.purpose',
                                                'uc.lname as payer_lname', 'uc.mname as payer_mname', 'v.lname as vendor_lname',
                                                'v.fname as vendor_fname', 'v.mname as vendor_mname', 'v.org_name', 'v.id as vendor_id',
                                                'ch.id as chart_id', 'ch.title', 'pv.amount', 'voucher_transactions.*')
                                        ->where('ch.sub_school_id', $this->subschid);

        if ($request->has('filters')) {
            //todo: query for filters
            if (!is_null($request->input('filters.chart'))) {
                $searchData = $request->input('filters.chart');
                $voucher_trans->where('ch.id',  $searchData);
            }

            if (!is_null($request->input('filters.from'))) {
                $from = $request->input('filters.from');
                $to = $request->input('filters.to');
                
                $voucher_trans->whereBetween(DB::raw('substr(voucher_transactions.created_at, 1 , 10)'), [$from, $to]);
            }

            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $voucher_trans->where('payment_vouchers.voucher_code', 'like', "%{$searchData}%")
                                ->orWhere('payment_vouchers.purpose', 'like', "%{$searchData}%")
                                ->orWhere('ch.title', 'like', "%{$searchData}%")
                                ->orWhere('v.lname', 'like', "%{$searchData}%")
                                ->orWhere('v.fname', 'like', "%{$searchData}%")
                                ->orWhere('v.mname', 'like', "%{$searchData}%");
            }
        }

        return $voucher_trans->orderBy('voucher_transactions.created_at')->paginate(20);
    }

    //  function to approve/decline voucher transaction
    public function change_voucher_status(Request $request)
    {
        $voucher_transaction = VoucherTransaction::where('id', $request->get('id'))->first();
        $log_voucher_trans = VoucherTransaction::where('id', $request->get('id'))->first();

        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;
        $user = Auth::user();

        $change_status = $voucher_transaction->update([
            'status' => $request->get('status')
        ]);

        if($request->get('status') == 'approved')
        {
            $voucher_transaction->date_approved = date('Y-m-d H:i:s');
            $voucher_transaction->approved_by = $user->id;
            $voucher_transaction->save();
        }

        if($change_status){
            $approved_trans = VoucherTransaction::where(['voucher_id' => $log_voucher_trans->voucher_id, 'status' => 'approved'])->get();
            $declined_trans = VoucherTransaction::where(['voucher_id' => $log_voucher_trans->voucher_id, 'status' => 'declined'])->get();
            $pay_voucher = PaymentVoucher::where('id', $log_voucher_trans->voucher_id)->first();
            if(count($approved_trans) > 0){
                $pay_voucher->status = 'approved';
                $pay_voucher->save();
            } 
            else if((count($declined_trans) > 0) && (count($approved_trans)  == 0)){
                $pay_voucher->status = 'declined';
                $pay_voucher->save();
            }
            else {
                $pay_voucher->status = 'pending';
                $pay_voucher->save();
            }
        }
        
        activity()
            ->performedOn($log_voucher_trans)
            ->withProperties([
                'Previous Status' => $log_voucher_trans->status, 'New Status' => $request->get('status')
            ])
            ->log('Changed Voucher Transaction Status at '. $subschoolname);

        return true;
    }

    //  function to get voucher statistics
    public function get_voucher_statistics(Request $request)
    {

        $selects = array(
            "SUM(voucher_transactions.amount_paid) as total_amount ",
            "voucher_transactions.payment_method"
        ); 
        
        $cash_voucher_stats = VoucherTransaction::join('payment_vouchers as pv', 'pv.id', 'voucher_transactions.voucher_id')
                                            ->join('chart_of_accounts as ch', 'ch.id', 'pv.chart_of_account_id')
                                            ->selectRaw(implode(',', $selects))
                                            ->groupByRaw('voucher_transactions.payment_method')
                                            ->where(['ch.sub_school_id' => $this->subschid, 'voucher_transactions.payment_method' => 'cash']);
        
        $card_voucher_stats = VoucherTransaction::join('payment_vouchers as pv', 'pv.id', 'voucher_transactions.voucher_id')
                                            ->join('chart_of_accounts as ch', 'ch.id', 'pv.chart_of_account_id')
                                            ->selectRaw(implode(',', $selects))
                                            ->groupByRaw('voucher_transactions.payment_method')
                                            ->where(['ch.sub_school_id' => $this->subschid, 'voucher_transactions.payment_method' => 'card']);

        $transfer_voucher_stats = VoucherTransaction::join('payment_vouchers as pv', 'pv.id', 'voucher_transactions.voucher_id')
                                            ->join('chart_of_accounts as ch', 'ch.id', 'pv.chart_of_account_id')
                                            ->selectRaw(implode(',', $selects))
                                            ->groupByRaw('voucher_transactions.payment_method')
                                            ->where(['ch.sub_school_id' => $this->subschid, 'voucher_transactions.payment_method' => 'transfer']);
        
        $cheque_voucher_stats = VoucherTransaction::join('payment_vouchers as pv', 'pv.id', 'voucher_transactions.voucher_id')
                                            ->join('chart_of_accounts as ch', 'ch.id', 'pv.chart_of_account_id')
                                            ->selectRaw(implode(',', $selects))
                                            ->groupByRaw('voucher_transactions.payment_method')
                                            ->where(['ch.sub_school_id' => $this->subschid, 'voucher_transactions.payment_method' => 'cheque']);

        
        if ($request->has('filters')) {
            //todo: query for filters
            if (!is_null($request->input('filters.chart'))) {
                $searchData = $request->input('filters.chart');
                $cash_voucher_stats->where('ch.id',  $searchData);
                $card_voucher_stats->where('ch.id',  $searchData);
                $transfer_voucher_stats->where('ch.id',  $searchData);
                $cheque_voucher_stats->where('ch.id',  $searchData);
            }

            if (!is_null($request->input('filters.from'))) {
                $from = $request->input('filters.from');
                $to = $request->input('filters.to');
                
                $cash_voucher_stats->whereBetween(DB::raw('substr(voucher_transactions.created_at, 1 , 10)'), [$from, $to]);
                $card_voucher_stats->whereBetween(DB::raw('substr(voucher_transactions.created_at, 1 , 10)'), [$from, $to]);
                $transfer_voucher_stats->whereBetween(DB::raw('substr(voucher_transactions.created_at, 1 , 10)'), [$from, $to]);
                $cheque_voucher_stats->whereBetween(DB::raw('substr(voucher_transactions.created_at, 1 , 10)'), [$from, $to]);
            }

            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $cash_voucher_stats->where('payment_vouchers.voucher_code', 'like', "%{$searchData}%")
                                ->orWhere('payment_vouchers.purpose', 'like', "%{$searchData}%")
                                ->orWhere('ch.title', 'like', "%{$searchData}%")
                                ->orWhere('v.lname', 'like', "%{$searchData}%")
                                ->orWhere('v.fname', 'like', "%{$searchData}%")
                                ->orWhere('v.mname', 'like', "%{$searchData}%");

                $card_voucher_stats->where('payment_vouchers.voucher_code', 'like', "%{$searchData}%")
                                ->orWhere('payment_vouchers.purpose', 'like', "%{$searchData}%")
                                ->orWhere('ch.title', 'like', "%{$searchData}%")
                                ->orWhere('v.lname', 'like', "%{$searchData}%")
                                ->orWhere('v.fname', 'like', "%{$searchData}%")
                                ->orWhere('v.mname', 'like', "%{$searchData}%");

                $transfer_voucher_stats->where('payment_vouchers.voucher_code', 'like', "%{$searchData}%")
                                ->orWhere('payment_vouchers.purpose', 'like', "%{$searchData}%")
                                ->orWhere('ch.title', 'like', "%{$searchData}%")
                                ->orWhere('v.lname', 'like', "%{$searchData}%")
                                ->orWhere('v.fname', 'like', "%{$searchData}%")
                                ->orWhere('v.mname', 'like', "%{$searchData}%");

                $cheque_voucher_stats->where('payment_vouchers.voucher_code', 'like', "%{$searchData}%")
                                ->orWhere('payment_vouchers.purpose', 'like', "%{$searchData}%")
                                ->orWhere('ch.title', 'like', "%{$searchData}%")
                                ->orWhere('v.lname', 'like', "%{$searchData}%")
                                ->orWhere('v.fname', 'like', "%{$searchData}%")
                                ->orWhere('v.mname', 'like', "%{$searchData}%");
            }


        }

        $data = [
            'cashPayment' => $cash_voucher_stats->get(),
            'cardPayment' => $card_voucher_stats->get(),
            'transferPayment' => $transfer_voucher_stats->get(),
            'chequePayment' => $cheque_voucher_stats->get()
        ];

        return response()->json(['data' => $data], 200);
    }
}