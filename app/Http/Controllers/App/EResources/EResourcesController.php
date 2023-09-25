<?php

namespace App\Http\Controllers\App\EResources;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class EResourcesController extends Controller
{
    private $subschool_id; 

    public function __construct() 
    { 
        $this->subschool_id = Cookie::get('current_sub_school'); 
    } 

    public function EResources()
    {
        return Inertia::render('App/E-Resources/Index'); 
    }

     /**
     *  func to get eresources from scheme of works table
    */
    public function getEResources(Request $request) {
        $scheme = DB::table('weeks')    
                    ->leftJoin('scheme_of_works', function ($join) use ($request){
                          $join->on('scheme_of_works.week_id', '=', 'weeks.id')
                          ->where('scheme_of_works.classes_id', '=', $request->input('filters.class_id'))
                          ->where('scheme_of_works.term_id', '=', $request->input('filters.term_id'))
                          ->where('scheme_of_works.subject_id', '=', $request->input('filters.subject_id'))
                          ->where('scheme_of_works.sub_school_id', '=', $this->subschool_id);
                      })  
                    ->select('weeks.id as wk_id','weeks.week_name','scheme_of_works.*' );
                      
        return $scheme->get();
        
      } 

    //function to get student subjects
    public function getStudentSubjects()
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid)->id;
        $student_id = Auth::user()->id;
            $subjects = DB::table('programme_subject as ps')
                        ->join('student_registrations as sr', 'sr.programme_id', '=', 'ps.programme_id')
                        ->join('class_descriptions as cd', 'cd.id', '=', 'sr.class_description_id')
                        ->join('subjects as s', 's.id', '=', 'ps.subject_id')
                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                        // ->join('classes as c', 'c.id', '=', 'cd.class_id')
                        ->join('divisions as d', 'c.division_id', '=', 'd.id')
                        ->select('s.id as subject_id','s.subject_name', 's.subject_code','c.id as class_id')
                        ->where(['sr.user_id' => $student_id, 'd.sub_school_id' => $subschid,'sr.session_term_id' => $ses_term])->get();

        return $subjects;
    } 

     /**
     *  func to get eresources from scheme of works table for student
    */
    public function getStudentEResources(Request $request) {
        $scheme = DB::table('weeks')    
                    ->leftJoin('scheme_of_works', function ($join) use ($request){
                          $join->on('scheme_of_works.week_id', '=', 'weeks.id')
                          ->where('scheme_of_works.classes_id', '=', $request->input('filters.class_id'))
                          ->where('scheme_of_works.term_id', '=', $request->input('filters.term_id'))
                          ->where('scheme_of_works.subject_id', '=', $request->input('filters.subject_id'))
                          ->where('scheme_of_works.sub_school_id', '=', $this->subschool_id);
                      })  
                    ->select('weeks.id as wk_id','weeks.week_name','scheme_of_works.*' );
                      
        return $scheme->get();
        
      } 
}
