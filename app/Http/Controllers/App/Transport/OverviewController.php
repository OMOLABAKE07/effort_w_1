<?php

namespace App\Http\Controllers\App\Transport;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OverviewController extends Controller
{
    /**
     * function to show overview page
     */
    public function showOverviewePage(){
        return Inertia::render('App/Transport/Overview/Index');
    }
}
