<?php

namespace App\Http\Controllers\App\Finance;

use App\Http\Controllers\Controller;
use App\Tenant\Finance\ChartOfAccount;
use App\Tenant\SubSchool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Inertia\Inertia;

class ChartOfAccountController extends Controller
{
    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }

    // display index page
    public function index()
    {
        return Inertia::render('App/Finance/ChartofAccount/Index');
    }

    //  function to fetch all chart of accounts
    public function fetch_chart(Request $request)
    {
        $charts = ChartOfAccount::where('sub_school_id', $this->subschid);
        
        if ($request->has('filters')) {
            //todo: query for filters
            if (!is_null($request->input('filters.category'))) {
                $searchData = $request->input('filters.category');
                $charts->where('category', 'like', "%{$searchData}%");
            }

            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $charts->where('title', 'like', "%{$searchData}%")
                    ->orWhere('account_no', 'like', "%{$searchData}%");
            }
        }

        return $charts->orderBy('account_no')->paginate(10);
    }

    //  function to create new chart of account
    public function create_chart(Request $request)
    {
        // Chart of Account creation form field validation
        $validatedData = $request->validate([
            'accountNumber' => 'required',
            'accountTitle' => 'required',
            'category' => 'required'
        ]);

        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;

        $created_chart = ChartOfAccount::create([
            'account_no' => $request->accountNumber,
            'title' => $request->accountTitle,
            'description' => $request->description,
            'category' => $request->category,
            'status' => $request->status,
            'sub_school_id' => $this->subschid
        ]);

        activity()
                ->performedOn($created_chart)
                ->withProperties([
                    'Account Number' => $request->accountNumber,
                    'Acoount Title' => $request->accountTitle,
                    'Description' => $request->description,
                    'Account Category' => $request->category,
                    'Status' => $request->status,
                ])
                ->log('Created a new Chart of Account at ' . $subschoolname);
        return true;
    }

    //  function to update chart of account details
    public function update_chart(Request $request)
    {
        // Chart of Account update form field validation
        $validatedData = $request->validate([
            'accountNumber' => 'required',
            'accountTitle' => 'required'
        ]);

        $chart_of_account = ChartOfAccount::where(['id' => $request->id, 'sub_school_id' => $this->subschid])->first();
        $chart = ChartOfAccount::where(['id' => $request->id, 'sub_school_id' => $this->subschid])->first();
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;

        $chart_of_account->account_no =  $request->accountNumber;
        $chart_of_account->title = $request->accountTitle;
        $chart_of_account->description = $request->description;
        $chart_of_account->category = $request->category;
        $chart_of_account->status = $request->status;

        $chart_of_account->save();

        activity()
                ->performedOn($chart)
                ->withProperties([
                    'Previous Account Number' => $chart->account_no, 'New Account Number' => $request->accountNumber,
                    'Previous Account Title' => $chart->title, 'New Acoount Title' => $request->accountTitle,
                    'Previous Description' => $chart->description, 'New Description' => $request->description,
                    'Previous Account Category' => $chart->category, 'New Accout Category' => $request->category,
                    'Previous Status' => $chart->status, 'New Status' => $request->status,
                ])
                ->log('Updated a Chart of Account at ' . $subschoolname);
        return true;

    }

    //  function to delete chart of account
    public function delete_chart(Request $request)
    {
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;
        $chart_of_account = ChartOfAccount::where(['id' => $request->id, 'sub_school_id' => $this->subschid])->first();
        $chart = ChartOfAccount::where(['id' => $request->id, 'sub_school_id' => $this->subschid])->first()->delete();
        
        activity()
        ->performedOn($chart_of_account)
        ->withProperties([
            'Account Number' => $request->account_no,
            'Account Title' => $request->title
            ])
            ->log('Deleted a Chart of Account at ' . $subschoolname);
            
        return true;
    }
}
