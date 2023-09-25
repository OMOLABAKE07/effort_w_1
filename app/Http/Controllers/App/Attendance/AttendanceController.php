<?php

namespace App\Http\Controllers\App\Attendance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AttendanceController extends Controller
{
    //
    public function index()
    {
        return Inertia::render('App/Attendance/Index');
    }
}
