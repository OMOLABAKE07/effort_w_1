<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SessionWeekTermController extends Controller
{
    public function __construct()
    {
    }


    public function index()
    {
        return Inertia::render('App/Academic/SessionWeekTerm');
    }
}
