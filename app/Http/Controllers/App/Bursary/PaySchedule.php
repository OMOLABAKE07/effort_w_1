<?php

namespace App\Http\Controllers\App\Bursary;

use App\Http\Controllers\Controller;
use App\Tenant\Bursary\BursaryInstalment;
use App\Tenant\Bursary\BursaryPaymentCategory;
use App\Tenant\Bursary\BursaryPaymentName;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\Tenant\Bursary\BursarySchedule;
use App\Tenant\Classes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class PaySchedule extends Controller
{
    /****************************
     * Function to get all seseeion term and bursary active session term
     */
    public function getAllSesTerm()
    {

        $subschid = Cookie::get('current_sub_school');
        $burActiveSesTerm = getActiveBursarySesTerm($subschid);
        $sesterm = getAllSesTerm($subschid);

        return response()->json(['burActiveSesTerm' => $burActiveSesTerm, 'sesterm' => $sesterm]);
    }


    /*********************************
     * Function to get all payschedule
     */
    public function getAllPayCategory()
    {
        $getcategory = BursaryPaymentCategory::get();
        return $getcategory;
    }

    /**************************
     * Function to get all schedule
     */
    public function getAllPaySchedules(Request $request)
    {

        $subschid = Cookie::get('current_sub_school');

        $payschedules = BursaryPaymentName::with(['payschedules' => function ($query) use ($subschid, $request) {
            $query->where([['sub_school_id', $subschid], ['session_term_id', $request->input('sesterm')], ['bursary_payment_category_id', $request->input('paycat')]])->with('myClass');
        }])->where('applicable_to_prospective', 'NO')->where('status', 'active')->get();

        return $payschedules;
    }

    /*****************************************
     * Function to get all data required to attach amount to schedule
     */
    public function getAttachScheduleData()
    {

        $subschid = Cookie::get('current_sub_school');
        $classes = Classes::whereHas('division', function (Builder $query) use ($subschid) {
            $query->where('sub_school_id', $subschid);
        })->get();

        $instalments = BursaryInstalment::get();

        return response()->json(['instalments' => $instalments, 'classes' => $classes]);
    }


    /*****************************************
     * Function to attach amount
     */
    public function attachAmount(Request $request)
    {

        $instid = BursaryInstalment::where('code', '100')->first()->id;

        foreach ($request->input('class') as $key => $class) {
            if ($class['amount'] > 0) {

                $schedule = BursarySchedule::where('id', $class['scheid'])->first();
                if ($schedule) {

                    $schedule->update([
                        'sub_school_id' => $request->input('sub_school_id'),
                        'class_id' => $class['id'],
                        'session_term_id' => $request->input('session_term_id'),
                        'bursary_payment_category_id' => $request->input('paycategoryid'),
                        'bursary_instalment_id' => $class['inst'] == "" ? $instid : $class['inst'],
                        'bursary_payment_name_id' => $request->input('paynameid'),
                        'amount' => $class['amount']
                    ]);

                    activity()
                        ->withProperties([
                            'Class' => $class['class_name'],
                            'Payment Name' => $request->input('payname'),
                            'Old Amount' => $schedule->getOriginal('amount'),
                            'New Amount' => $class['amount'],
                        ])->log('Amount attached to ' . $request->input('payname') . ' for ' . $class['class_name']);
                } else {

                    BursarySchedule::create([
                        'sub_school_id' => $request->input('sub_school_id'),
                        'class_id' => $class['id'],
                        'session_term_id' => $request->input('session_term_id'),
                        'bursary_payment_category_id' => $request->input('paycategoryid'),
                        'bursary_instalment_id' => $class['inst'] == "" ? $instid : $class['inst'],
                        'bursary_payment_name_id' => $request->input('paynameid'),
                        'amount' => $class['amount']
                    ]);

                    activity()
                        ->withProperties([
                            'Class' => $class['class_name'],
                            'Payment Name' => $request->input('payname'),
                            'Amount' => $class['amount'],
                        ])->log('Amount attached to ' . $request->input('payname') . ' for ' . $class['class_name']);
                }
            }
        }
    }

    /***********************************
     * function to get installment settings
     */
    public function getBursaryInstSetting()
    {
        $subschid = Cookie::get('current_sub_school');
        return bursaryInstSetting($subschid);
    }


    /******************************
     * function to get fee collection settings
     */
    public function getBursaryFeeCollectSetting()
    {
        $subschid = Cookie::get('current_sub_school');
        return bursaryFeeCollectSetting($subschid);
    }

    /**********
     * Function to delete pay schedule
     */
    public function deleteSchedule(Request $request)
    {
        $id = $request->get('id');

        $trans = BursaryPaymentTransaction::where('bursary_schedule_id', $id)->count();

        if ($trans == 0) {
            BursarySchedule::where('id', $id)->delete();

            activity()
                ->withProperties([])->log('Deleted a payment schedule');
        } else {
            return response()->json(['message' => 'Cannot delete. This schedule already have a payment made on it'], 422);
        }
    }
    /**********
     * Function to deactivate pay schedule
     */
    public function deactivateSchedule(Request $request)
    {
        $id = $request->get('id');
        $action = $request->get('action');

        $schedule = BursarySchedule::find($id);

        if ($schedule) {
            if ($action === 'activate' || $action === 'deactivate') {
                $schedule->status = $action === 'activate' ? 'active' : 'inactive';
                $schedule->save();

                activity()->withProperties([])->log(ucfirst($action) . 'd a payment schedule');

                return response()->json(['message' => 'Schedule ' . $action . 'd successfully']);
            } else {
                return response()->json(['message' => 'Invalid action specified'], 422);
            }
        } else {
            return response()->json(['message' => 'Schedule not found'], 404);
        }
    }
}
