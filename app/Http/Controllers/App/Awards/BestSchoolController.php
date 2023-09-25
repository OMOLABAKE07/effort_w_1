<?php

namespace App\Http\Controllers\App\Awards;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BestSchoolController extends Controller
{
    public function index()
    {
       return Inertia::render('App/Awards/ManageAwardsAndApplicants/BestSchool/Index.vue');
    }
}
