<?php

namespace App\Http\Controllers\App\Result\ConsiderResult;

use App\Http\Controllers\Controller;
use App\Tenant\Result\Result;
use App\Tenant\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ConsiderResultController extends Controller
{
    private $subschid;

    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }

    public function view()
    {
        return Inertia::render('App/Result/ConsiderResult/Index');
    }

    public function getResult(Request $request)
    {
        $results = DB::table('results as rs')
                    ->join('users as u','u.id','=','rs.user_id')
                    ->join('course_registration as cr','cr.id','=','rs.course_reg_id')
                    ->join('student_registrations as sr','sr.id','=','cr.student_reg_id')
                    ->join('staff_subject as stf_subj', function ($join){
                        $join->on('stf_subj.subject_id', 'cr.subject_id');
                        $join->on('stf_subj.class_description_id', 'sr.class_description_id');
                        $join->on('stf_subj.session_term_id', 'cr.session_term_id');
                    })
                    ->select('rs.*','u.user_id','u.fname','u.lname','u.mname','u.phone','u.image','u.id as u_id', 'stf_subj.id as allocation_id')
                    ->where(['rs.session_term_id' => $request->input('filters.sessionTermID'),
                                'cr.subject_id' => $request->input('filters.selectedSubj'), 
                                'sr.class_description_id' => $request->input('filters.classDescId'), 
                                ])
                    ->orderBy('u.lname', 'ASC')
                    ->orderBy('u.fname', 'ASC')
                    ->get();
            foreach($results as $rep){
                $rep->ca = json_decode($rep->ca,true);
        
                }
        return $results;   

    }

    public function changeStatus(Request $request)
    {
        foreach ($request->input('results') as $key => $result) {
            $result = Result::where('id', $result['id'])
            ->update([
                'status' => $request->input('status'),
            ]);
        }
        return $result;
    }

    public function getCAType(Request $request)
    {
        $ses_term_id = getActiveTerm($this->subschid)->id;
        $result_marks_config = DB::table('class_descriptions as cd') 
                                    ->join('classes as c', 'c.id','=','cd.class_id')
                                    ->join('divisions as d', 'c.division_id','=','d.id')
                                    ->join('result_marks_configurations as rmc', 'rmc.division_id','=','d.id')
                                    ->where(['cd.id'=>$request->input('filter'), 'rmc.session_term_id'=>$request->input('ses_id')])
                                    ->get();
        // ResultMarksConfiguration::where('session_term_id', $ses_term_id)->get();
        
        return $result_marks_config;
    }

    // function to get subject based on the class selected
    public function GetSubjects($id, $ses_id)
    {
        $subschid = Cookie::get('current_sub_school');
        $user = Auth::user();
        if ($user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])){
            $subjects = DB::table('staff_subject as ss')
                        ->join('class_descriptions as cd', 'cd.id', '=', 'ss.class_description_id')
                        ->join('subjects as s', 's.id', '=', 'ss.subject_id')
                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                        ->join('divisions as d', 'c.division_id', '=', 'd.id')
                        ->select('s.id as subject_id','s.subject_name', 's.subject_code')
                        ->where(['d.sub_school_id'=> $subschid, 'ss.class_description_id'=> $id, 'ss.session_term_id'=> $ses_id ])->distinct()->get();
        }else if (($user->is_admin == null) && $user->hasRole('subject_teacher')){
            $teacher_id = $user->id;
            $subjects = DB::table('staff_subject as ss')
                        ->join('class_descriptions as cd', 'cd.id', '=', 'ss.class_description_id')
                        ->join('subjects as s', 's.id', '=', 'ss.subject_id')
                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                        ->join('divisions as d', 'c.division_id', '=', 'd.id')
                        ->select('s.id as subject_id','s.subject_name', 's.subject_code')
                        ->where(['ss.user_id' => $teacher_id, 'd.sub_school_id' => $subschid, 'ss.session_term_id'=> $ses_id,
                                'ss.class_description_id'=> $id])->distinct()->get();
        }
        return $subjects;
    }
}
