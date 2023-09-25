<?php

namespace App\Http\Controllers;

use App\Permission;
use App\Tenant;
use App\Tenant\Stage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {

        //return view('home');
        return Inertia::render('App/Dashboards/Analytics');
    }

    public function return_school_back_to_live()
    {
        $subschid = Cookie::get('current_sub_school');
        $sess_term = getActiveTerm($subschid);

        $stage = Stage::where('sub_school_id', $subschid)->first();
        return $stage;
    }

}
