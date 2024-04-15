<?php

namespace App\Http\Controllers\App\Bursary\Setup;

use App\Http\Controllers\Controller;
use App\Tenant\Bursary\BursaryPaymentCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoryController extends Controller
{
    //function to get payment category
    public function getCategory()
    {
        $getcategory = BursaryPaymentCategory::orderBy('updated_at', 'desc')->paginate(10);
        return $getcategory;
    }

    //function to create payment category
    public function createCategory(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'status' => 'required'
        ]);
        $create = BursaryPaymentCategory::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'status' => $request->input('status'),

        ]);
        activity()
            // ->performedOn($create)
            ->withProperties(['Category name' => $request->input('name'), 'Description' => $request->input('description'), 'status' => $request->input('status'),])
            ->log('Created a Payment Category');

        return true;
    }

    //function to edit payment category
    public function editCategory(Request $request)
    {
        $EditCategory = BursaryPaymentCategory::where('id', $request->input('id'));
        $validatedData = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'status' => 'required'
        ]);
        $EditCategory->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'status' => $request->input('status'),

        ]);

        activity()
            // ->performedOn($EditCategory)
            ->withProperties(['Category name' => $request->input('name'), 'Description' => $request->input('description'), 'status' => $request->input('status'),])
            ->log('Updated a Payment Category');
        return true;
    }

    /*
        ** function to change category status 
    */
    public function manage_status(Request $request)
    {
        return $this->switch_category_status($request->get('id'), $request->get('status'));
    }

    private function switch_category_status($id, $status)
    {
        return BursaryPaymentCategory::where('id', $id)
            ->update([
                'status' => $status,
            ]);
    }

    public function view_pay_category()
    {
        return Inertia::render('App/Bursary/ManagePayCategory/PayCategoriesDisplay');
    }


    public function fetch_categories(Request $request)
    {
        dd($request->all());
    }
}
