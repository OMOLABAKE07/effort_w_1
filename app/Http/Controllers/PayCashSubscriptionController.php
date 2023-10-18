<?php

namespace App\Http\Controllers;

use App\Subscription;
use App\SubscriptionTransaction;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PayCashSubscriptionController extends Controller
{
    //

    public function pay_cash_index()
    {
        return Inertia::render('Agent/ManagePayCashSubscription/Index');
    }

    public function create_pay_cash_transaction(Request $request)
    {
        $trans_id = $request->trans_ref_no;

        $checkSubscriptionTransaction = SubscriptionTransaction::where('trans_id', $trans_id)->first();

        $subscription_id = $checkSubscriptionTransaction->subscription_id;

        if (is_null($checkSubscriptionTransaction)) {
            return response()->json(['error' => 'No Transaction Record found for Transaction ID "' . $trans_id . '"'], 409);
        }

        $checkSubscriptionTransaction->payment_method = 'cash';
        $checkSubscriptionTransaction->bank_paid_amount = $request->bank_amount;
        $checkSubscriptionTransaction->bank_ref_no = $request->bank_ref_no;
        $checkSubscriptionTransaction->bank_pay_date = $request->bank_pay_date;
        $checkSubscriptionTransaction->trans_status = 'approved';

        $checkSubscriptionTransaction->save();

        // Update the Subscription table
        Subscription::where('id', $subscription_id)->update(['status' => 'active']);

        return response()->json(['success' => 'Pay Cash Subscription Created successfully'], 200);
    }


    public function get_pay_cash_transaction(Request $request)
    {
        $from_date = $request->input('filters.fromDate');
        $to_date = $request->input('filters.toDate');

        $get_pay_cash_transactions = SubscriptionTransaction::join('subscriptions as sub', 'sub.id', 'subscription_transactions.subscription_id')
            ->join('tenants', 'tenants.id', 'sub.tenant_id')
            ->join('app_sessions as aps', 'aps.id', 'sub.session_id')
            ->join('app_terms as apt', 'apt.id', 'sub.term_id')
            ->where('payment_method', 'cash')
            ->select('subscription_transactions.*', 'tenants.tenant_name', 'aps.sesname', 'apt.term_name');

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.session'))) {
                $get_pay_cash_transactions->where('sub.session_id', $request->input('filters.session'));
            }
            if (!is_null($request->input('filters.term'))) {
                $get_pay_cash_transactions->where('sub.term_id', $request->input('filters.term'));
            }
            if (!is_null($request->input('filters.search'))) {
                $get_pay_cash_transactions->where('subscription_transactions.trans_id', $request->input('filters.search'));
            }
            if (!is_null($from_date) && !is_null($to_date)) {
                $get_pay_cash_transactions->whereBetween('subscription_transactions.trans_date', [$from_date, $to_date]);
            }
        }


        $totalCashTransactions = $get_pay_cash_transactions->count(); // Count the total transactions
        $totalCashAmount = $get_pay_cash_transactions->sum('bank_paid_amount'); // Calculate the total amount

        return response()->json([
            'total_count' => $totalCashTransactions,
            'total_amount' => $totalCashAmount,
            'transactions' => $get_pay_cash_transactions->paginate(20), // Optionally, you can return the transaction details
        ]);
    }


    public function edit_pay_cash_transaction(Request $request)
    {

        $trans_id = $request->trans_id;

        $updateSubscriptionTransaction = SubscriptionTransaction::where('trans_id', $trans_id)->update([

            'bank_paid_amount' => $request->input('bank_paid_amount'),
            'bank_ref_no' => $request->input('bank_ref_no'),
            'bank_pay_date' => $request->input('bank_pay_date'),
        ]);

        return response()->json(['success' => 'Subscription Transaction Updated Successfully'], 200);
    }


    public function delete_pay_cash_transaction(Request $request)
    {
        dd($request->all());

        $deleteTransaction = SubscriptionTransaction::where('trans_id', $request->get('id'))->delete();

        return response()->json(['success' => 'Subscription Transaction Deleted Successfully'], 200);
    }
}
