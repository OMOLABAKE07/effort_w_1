<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Plan;
use App\Tenant;
use App\Tenant\Guardian;
use App\Tenant\School;
use App\Tenant\Staff;
use App\Tenant\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Inertia\Inertia;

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
        //$this->middleware(['auth', 'can:admin.user']);


    }


    /**
     *
     */
    public function index(Request $request)
    {
        // return 11111;
        //dd($request->user()->getAllPermissions());
        $subschool_id = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschool_id);

        $staff = Staff::count(); ///get all staff in the school
        $student = Student::join('student_registrations', 'student_registrations.user_id', 'students.user_id')->where('student_registrations.session_term_id', $ses_term->id ?? -1)->count(); ///get all student in the school
        $parent = Guardian::count(); ///get all parent in the school
        $user = ['staff' => $staff, 'student' => $student, 'parent' => $parent];
        return Inertia::render('App/Dashboards/Analytics', ['school' => tenant('schname'), 'user' => $user]);
    }


    /**
     *
     */
    public function get_plan(Request $request, $id)
    {
        return Plan::where('id', $id)->get();
    }


    /**
     *
     */
    public function get_color($id)
    {
        $sch = School::first();
        $color = Tenant::where('id', strtolower($sch->sch_title))->first('color');
        return $color->color;
        // return tenant('color');
    }

    public function unidentified_tenant()
    {
        return view('tenant.unidentified');
    }
}
