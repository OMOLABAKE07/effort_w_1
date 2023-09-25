<?php

namespace App\Http\Controllers\App\Finance;

use App\Http\Controllers\Controller;
use App\Tenant\Finance\VoucherBill;
use App\Tenant\SubSchool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Inertia\Inertia;

class VoucherBillController extends Controller
{
    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }

    // display index page
    public function index()
    {
        return Inertia::render('App/Finance/VoucherBill/Index');
    }

    //  function to fetch all bills
    public function fetch_bill(Request $request)
    {
        $bills = VoucherBill::where('sub_school_id', $this->subschid);
        
        if ($request->has('filters')) {
            //todo: query for filters
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $bills->where('purpose', 'like', "%{$searchData}%");
            }
        }

        return $bills->paginate(10);
    }

    //  function to create new bill
    public function create_bill(Request $request)
    {
        // Payment Bill creation form field validation
        $validatedData = $request->validate([
            'purpose' => 'required',
            'amount' => 'required'
        ]);

        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;

        $created_bill = VoucherBill::create([
            'purpose' => $request->purpose,
            'amount' => $request->amount,
            'status' => $request->status,
            'sub_school_id' => $this->subschid
        ]);

        activity()
                ->performedOn($created_bill)
                ->withProperties([
                    'Bill / Purpose' => $request->purpose,
                    'Amount' => $request->amount,
                    'Status' => $request->status,
                ])
                ->log('Created a new Bill of Account at ' . $subschoolname);
        return true;
    }

    //  function to update Bill details
    public function update_bill(Request $request)
    {
        // Payment Bill update form field validation
        $validatedData = $request->validate([
            'purpose' => 'required',
            'amount' => 'required'
        ]);

        $bill = VoucherBill::where(['sub_school_id' => $this->subschid, 'id' => $request->id])->first();
        $bill_two = VoucherBill::where(['sub_school_id' => $this->subschid, 'id' => $request->id])->first();
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;

        $bill->purpose = $request->purpose;
        $bill->amount = $request->amount;
        $bill->status = $request->status;
        
        $bill->save();

        activity()
            ->performedOn($bill_two)
            ->withProperties([
                'Previous Purpose' => $bill_two->purpose, 'New Purpose' => $request->purpose,
                'Previous Amount' => $bill_two->amount, 'New Amount' => $request->amount,
                'Previous Status' => $bill_two->status, 'New Status' => $request->status,
            ])
            ->log('Updated a Payment Bill at ' . $subschoolname);
    }

    //  function to delete payment Bill
    public function delete_bill(Request $request)
    {
        $bill = VoucherBill::where(['sub_school_id' => $this->subschid, 'id' => $request->id])->first();
        $deleted_bill = VoucherBill::where(['sub_school_id' => $this->subschid, 'id' => $request->id])->first()->delete();
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name; 

        activity()
            ->performedOn($bill)
            ->withProperties([
                'Purpose' => $request->purpose,
                'Amount' => $request->amount
            ])
            ->log('Deleted a Payment Bill at ' . $subschoolname);
    }
}
