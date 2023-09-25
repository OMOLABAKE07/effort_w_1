<?php

namespace App\Http\Controllers\App\Finance;

use App\Http\Controllers\Controller;
use App\Tenant\Finance\VoucherTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class AccountStatementController extends Controller
{
    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }
    
    //  function to render the homepage
    public function index()
    {
        return Inertia::render('App/Finance/AccountStatement/Index');
    }

    //  function to fetch statement of account
    public function fetch_account_statement(Request $request)
    {
        $data = [];
        $bursary_account =  DB::table('bursary_payment_transactions as bpt')
                                ->join('bursary_schedules as bs', 'bpt.bursary_schedule_id', 'bs.id')
                                ->join('bursary_payment_names as bpn', 'bpn.id', 'bs.bursary_payment_name_id')
                                ->select('bpn.name', DB::raw('SUM(bpt.amount_paid) total_paid'))
                                ->groupByRaw('bpn.name')
                                ->where(['bpt.status' => 'APPROVED', 'bs.sub_school_id' => $this->subschid]);

        $voucher_income_account = VoucherTransaction::join('payment_vouchers as pv', 'pv.id', 'voucher_transactions.voucher_id')
                                                    ->join('chart_of_accounts as ch', 'ch.id', 'pv.chart_of_account_id')
                                                    ->select('ch.title', DB::raw('SUM(voucher_transactions.amount_paid) total_amount'))
                                                    ->groupByRaw('ch.title')
                                                    ->where(['ch.sub_school_id' => $this->subschid, 'ch.category' => 'income']);

        $voucher_expenditure_account = VoucherTransaction::join('payment_vouchers as pv', 'pv.id', 'voucher_transactions.voucher_id')
                                                    ->join('chart_of_accounts as ch', 'ch.id', 'pv.chart_of_account_id')
                                                    ->select('ch.title', DB::raw('SUM(voucher_transactions.amount_paid) total_amount'))
                                                    ->groupByRaw('ch.title')
                                                    ->where(['ch.sub_school_id' => $this->subschid, 'ch.category' => 'expenditure']);
                                
        if ($request->has('filters')) {
            //todo: query for filters

            if (!is_null($request->input('filters.from'))) {
                $from = $request->input('filters.from');
                $to = $request->input('filters.to');
                
                $bursary_account->whereBetween(DB::raw('substr(bpt.trans_date, 1 , 10)'), [$from, $to]);
                $voucher_income_account->whereBetween(DB::raw('substr(voucher_transactions.created_at, 1 , 10)'), [$from, $to]);
                $voucher_expenditure_account->whereBetween(DB::raw('substr(voucher_transactions.created_at, 1 , 10)'), [$from, $to]);
            }

        }

        foreach ($bursary_account->get() as $key => $account) {
          array_push($data, [
              'accountHead' => $account->name,
              'amount' => $account->total_paid,
              'category' => 'income'
          ]);  
        }

        foreach ($voucher_income_account->get() as $key => $account) {
            array_push($data, [
                'accountHead' => $account->title,
                'amount' => $account->total_amount,
                'category' => 'income'
            ]);
        }

        foreach ($voucher_expenditure_account->get() as $key => $account) {
            array_push($data, [
                'accountHead' => $account->title,
                'amount' => $account->total_amount,
                'category' => 'expenditure'
            ]);
        }

        return $data;
    }
}
