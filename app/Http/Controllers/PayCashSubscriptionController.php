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
        // dd($request->input('bank_amount'));
        $trans_id = $request->trans_ref_no;

        $checkSubscriptionTransaction = SubscriptionTransaction::where('trans_id', $trans_id)->first();

        $subscription_id = $checkSubscriptionTransaction->subscription_id;

        if (!$checkSubscriptionTransaction) {
            return response()->json(['error' => 'No Transaction Reference For Transaction ID "' . $trans_id . '"'], 409);
        }

        $checkSubscriptionTransaction = SubscriptionTransaction::where('trans_id', $trans_id)->update([
            'payment_method' => 'cash',
            'bank_paid_amount' => $request->input('bank_amount'),
            'bank_ref_no' => $request->input('bank_ref_no'),
            'bank_pay_date' => $request->input('bank_pay_date'),
        ]);

        // Update the Subscription table
        Subscription::where('id', $subscription_id)->update(['status' => 'active']);

        return response()->json(['success' => 'Pay Cash Subscription Created successfully'], 200);
    }


    public function get_pay_cash_transaction(Request $request)
    {
        $get_pay_cash_transactions = SubscriptionTransaction::join('subscriptions as sub', 'sub.id', 'subscription_transactions.subscription_id')
            ->join('tenants', 'tenants.id', 'sub.tenant_id')
            ->where('payment_method', 'cash')
            ->select('subscription_transactions.*', 'tenants.tenant_name')->paginate(10);


        $totalCashTransactions = $get_pay_cash_transactions->count(); // Count the total transactions
        $totalCashAmount = $get_pay_cash_transactions->sum('bank_paid_amount'); // Calculate the total amount

        return response()->json([
            'total_count' => $totalCashTransactions,
            'total_amount' => $totalCashAmount,
            'transactions' => $get_pay_cash_transactions, // Optionally, you can return the transaction details
        ]);
        // return $get_pay_cash_transactions;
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
        // dd($request->all());

        $deleteTransaction = SubscriptionTransaction::where('trans_id', $request->get('id'))->delete();

        return response()->json(['success' => 'Subscription Transaction Deleted Successfully'], 200);
    }
}
