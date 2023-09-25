<?php

namespace App\Http\Controllers\App\Finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FinanceController extends Controller
{
    //  function to display the finance index (tiles) page
    public function index()
    {
        return Inertia::render('App/Finance/Index');
    }
}
