<?php

namespace App\Http\Controllers\App\Transport;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SetupController extends Controller
{
    /**
     * function to show setup page
     */
    public function showPage(){
        return Inertia::render('App/Transport/Setup/Index');
    }

    /**
     * function to show trip page
     */
    public function showTripPage(){
        return Inertia::render('App/Transport/Setup/Trip/Index');
    }
}
