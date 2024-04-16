<?php

namespace App\Http\Controllers\App\Bursary;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BursaryInvoiceController extends Controller
{
    public function view_pay_category()
    {
        return Inertia::render('App/Bursary/ManagePayCategory/PayCategoriesDisplay');
    }


    public function fetch_categories(Request $request)
    {
        dd($request->all());
    }
}
