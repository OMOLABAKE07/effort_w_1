<?php

namespace App\Http\Controllers\App\Hostel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SetupController extends Controller
{
    //
    public function index()
    {
        return Inertia::render('App/Hostel/Setup/Index');
    }
}
