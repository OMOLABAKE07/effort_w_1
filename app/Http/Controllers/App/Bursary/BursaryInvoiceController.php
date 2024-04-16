<?php

namespace App\Http\Controllers\App\Bursary;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BursaryInvoiceController extends Controller
{
    public function view_pay_schedule()
    {
        return Inertia::render('App/Bursary/ManagePayCategory/PayCategoriesDisplay');
    }


    public function fetch_schedule(Request $request)
    {
        dd($request->all());
    }
}
