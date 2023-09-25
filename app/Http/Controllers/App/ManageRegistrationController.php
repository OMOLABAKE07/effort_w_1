<?php

namespace App\Http\Controllers\App;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Tenant\ClassDescription;
use Illuminate\Support\Facades\DB;
use App\Tenant\StudentRegistration;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cookie;

class ManageRegistrationController extends Controller
{
    public function index()
    {
        return Inertia::render('App/StudentsRegistration/Student/Index');
    }

    //get students
    public function getStudents(Request $request)
    {
        $ses_id = $request->sessTermId;

        // $reg = DB::table('students as s')
        //             ->join('users as u','u.id','s.user_id')
        //             ->leftJoin('student_registrations as sr', function ($join) use($ses_id) {
        //                 $join->on('s.user_id', '=', 'sr.user_id');
        //                 $join->where('sr.session_term_id',$ses_id);
        //             })
        //             // ->leftJoin('student_registrations as sr', 's.user_id','sr.user_id')
        //             ->leftJoin('programmes as p', 'p.id', 'sr.programme_id')
        //             ->leftJoin('divisions as d', 'd.id', 'p.division_id')
        //             ->leftJoin('class_descriptions as cd', 'cd.id', '=', 'sr.class_description_id')
        //             ->leftJoin('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
        //             ->leftJoin('classes as c', 'c.id', '=', 'pc.class_id')

        //             // ->where('sr.session_term_id',$request->sessTermId)
        //             ->get();

        $reg = DB::table('student_registrations as sr')
                    ->join('users as u','u.id','sr.user_id')
                    // ->leftJoin('student_registrations as sr', 's.user_id','sr.user_id')
                    ->leftJoin('programmes as p', 'p.id', 'sr.programme_id')
                    ->leftJoin('divisions as d', 'd.id', 'p.division_id')
                    ->leftJoin('class_descriptions as cd', 'cd.id', '=', 'sr.class_description_id')
                    ->leftJoin('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                    ->leftJoin('classes as c', 'c.id', '=', 'pc.class_id')
                    ->where('sr.session_term_id',$request->sessTermId)
                    ->select('sr.id as sr_id','u.lname','u.fname', 'd.id as div_id', 'cd.id as cd_id', 'pc.id as pc_id', 'c.id as class_id',
                                'u.user_id as reg_id','sr.session_term_id','p.id as prog_id')
                    ->orderBy('sr.programme_id','asc')
                    ->get();

        return $reg;
    }

    //get class desc
    public function getClasses(Request $request)
    {
        $subSchoolId = Cookie::get('current_sub_school');

        $classes = DB::table('class_descriptions as cd')
                        ->leftJoin('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->leftJoin('classes as c', 'c.id', '=', 'pc.class_id')
                        ->leftJoin('programmes as p', 'p.id', 'pc.program_id')
                        ->leftJoin('divisions as d', 'd.id', 'c.division_id')
                        ->select('cd.id', 'p.id as prog_id', 'c.id as class_id','cd.arm_name','p.prog_name','c.class_name')
                        ->where('d.sub_school_id', $subSchoolId)
                        ->orderBy('c.order','asc')
                        ->get();
    
        return $classes;
    }

    //change classes
    public function changeClasses(Request $request)
    {
        $class =  DB::table('class_descriptions as cd')
                    ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                    ->join('classes as c', 'c.id', '=', 'pc.class_id')
                    ->join('programmes as p', 'p.id', 'pc.program_id')
                    ->where('cd.id',$request->reg['cd_id'])
                    ->select('p.id as prog_id')
                    ->first();

        $registration = StudentRegistration::findOrFail($request->reg['sr_id']);

        $registration->update([
            'programme_id'=>$class->prog_id,
            'class_description_id'=>$request->reg['cd_id'],
        ]);

        return true;
    }
}
