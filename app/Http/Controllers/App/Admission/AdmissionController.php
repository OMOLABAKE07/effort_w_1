<?php

namespace App\Http\Controllers\App\Admission;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdmissionController extends Controller
{
    //  function to render admission dashboard page
    public function dashboard()
    {
        return Inertia::render('App/Admission/Index');
    }
    public function index()
    {
        return Inertia::render('App/Admission/Admin/Overview/Index');
    }

    public function open_admission()
    {
        return Inertia::render('App/Admission/Client/open-admission.vue');
    }

    public function setup_index()
    {
        return Inertia::render('App/Admission/Admin/Setup/Index');
    }
}
