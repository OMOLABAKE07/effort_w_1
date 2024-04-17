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

    //function to render invoice page created on 04/15/2024
    public function school_invoice()
    {
        return Inertia::render('App/Bursary/InvoiceGeneral/Index');
    }


    public function fetch_categories(Request $request)
    {
        dd($request->all());
    }
}
