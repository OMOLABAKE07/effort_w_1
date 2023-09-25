<?php

namespace App\Http\Controllers\App\Transport;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ScheduleController extends Controller
{
    /**
     * function to show schedule page
     */
    public function showSchedulePage(){
        return Inertia::render('App/Transport/Schedule/Index');
    }
}
