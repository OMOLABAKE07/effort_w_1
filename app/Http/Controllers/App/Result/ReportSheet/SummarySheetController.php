<?php

namespace App\Http\Controllers\App\Result\ReportSheet;

use App\Http\Controllers\App\Result\CaBreakdownController;
use App\Http\Controllers\Controller;
use App\Tenant\Classes;
use App\Tenant\Result\Result;
use App\Tenant\Result\ResultGrade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class SummarySheetController extends Controller
{
    public function summarysheet()
    {
        return Inertia::render('App/Result/Sheet/SummarySheet');
    }

    //get classes
    public function getClasses()
    {
        $subschool_id = Cookie::get('current_sub_school');

        $classes = DB::table('classes as cl')
                    ->join('divisions as d', 'd.id','cl.division_id')
                    ->where(['d.sub_school_id'=> $subschool_id ])
                    ->select('cl.*')
                    ->get();

        return $classes;
    }

    //get subjects
    public function getSubjects(Request $request)
    {
        $subschool_id = Cookie::get('current_sub_school');

        $subjects = DB::table('staff_subject as ss')
                        ->join('subjects as s', 's.id','ss.subject_id')
                        ->join('class_descriptions as cd', 'cd.id','ss.class_description_id')
                        ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
                        ->where(['ss.session_term_id'=>$request->input('filter.sessionTermID'), 'pc.class_id'=> $request->input('filter.classID')])
                        ->get();
        
        return $subjects;
    }

    //get grades
    public function getGrades(Request $request)
    {
        $division = DB::table('program_class as pc')
                        ->join('programmes as p', 'p.id','pc.program_id')
                        ->where('pc.class_id', $request->input('filter.classID'))
                        ->first()->division_id;

        $grades = ResultGrade::where(['session_term_id'=> $request->input('filter.sessionTermID'),'division_id'=> $division])->get(); 
        
        return $grades;
    }
    //get summary
    public function getSummary(Request $request)
    {
        // this to get subschool_id 
        $subschool_id = Cookie::get('current_sub_school');
        
        // initialize the caBreakDown class
        $ca_breakdown = new CaBreakdownController();

        // this is used to get divisions
        $division = DB::table('program_class as pc')
                        ->join('programmes as p', 'p.id','pc.program_id')
                        ->where('pc.class_id', $request->input('filter.classID'))
                        ->first()->division_id;  
                          
        $grades = ResultGrade::where(['session_term_id'=> $request->input('filter.sessionTermID'),'division_id'=> $division])->get(); 
        
        $config =[];
        $conf =[];
        
        
        //get subjects for each class
        $subjects = DB::table('staff_subject as ss')
                        ->join('subjects as s', 's.id','ss.subject_id')
                        ->join('class_descriptions as cd', 'cd.id','ss.class_description_id')
                        ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
                        ->where(['ss.session_term_id'=>$request->input('filter.sessionTermID'), 'pc.class_id'=> $request->input('filter.classID')])
                        ->get();

        
        $resultSubject = [];
        foreach ($subjects as $key => $sub) {
            $results = DB::table('results as r')
                            ->join('course_registration as cr','cr.id','r.course_reg_id')
                            ->join('student_registrations as sr','sr.id','=','cr.student_reg_id')
                            ->join('class_descriptions as cd','cd.id','=','sr.class_description_id')
                            ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
                            // ->join('staff_subject as stf_subj', function ($join){
                            //     $join->on('stf_subj.subject_id', 'cr.subject_id');
                            //     $join->on('stf_subj.class_description_id', 'sr.class_description_id');
                            //     $join->on('stf_subj.session_term_id', 'cr.session_term_id');
                            // })
                            ->select('r.*')
                            ->where(['r.session_term_id' => $request->input('filter.sessionTermID'),
                                        'cr.subject_id' => $sub->subject_id, 
                                        'pc.class_id' => $request->input('filter.classID'), 
                                        ])
                            ->get();
                            
                                $resultSubject[$sub->subject_name] = $results;
                           
         }
            

         
               $totalscore = [];         
               $total_score_array = [];
         $cont = 0;
           
        foreach ($resultSubject as $key => $result) {
            
            foreach ($result as $key => $res) {
                 
                $res->ca = ($res->ca)?json_decode($res->ca, true):null;;
                $res->ca = ($res->ca)?json_decode($res->ca, true):null;;
                

                $allca = 0;
                $total_score = 0;

                    foreach ($res->ca as $key => $val) {
                        $allca += $ca_breakdown->calculateAllCa($val);
                        $total_score = $allca + $res->exam_score;
                        
                    }         
                    $res->totalcore = $total_score;
                    
            }
        }
       
        $num = 0;
        // $allGrade = [];
        // foreach ($grades as $key => $grad) {
        //         $allGrade [$grad->grade] = 0;
        // }

        $allGrade = [];
        $resTotal= [];
        foreach ($resultSubject as $key => $result) {
                $resTotal[]=$result->count();
            foreach ($grades as $keys => $grad) {
                    $allGrade [$key][$grad->grade] = 0;
            }
            if(!empty($result)){
                
                foreach ($result->toArray() as $keyz => $value) {
               
                    $grade_subj =  $this->getGrade( $value->totalcore, $division, $subschool_id, $request->input('filter.sessionTermID'));
                    $value->grade = $grade_subj;
                    $cont = 0;
                    if(array_key_exists($grade_subj, $allGrade[$key])){
                        $allGrade[$key][$grade_subj] += 1;
                    }
                }
                
            }else {
                $allGrade[][] = 0;
            }
            

        }
        

        $subj = [];
        return response()->json(['allGrade'=>$allGrade, 'resTotal'=> $resTotal]);
        
    }

    public function getBreakdown(Request $request)
    {
        // this to get subschool_id 
        $subschool_id = Cookie::get('current_sub_school');
        
        // initialize the caBreakDown class
        $ca_breakdown = new CaBreakdownController();

        // this is used to get divisions
        $division = DB::table('program_class as pc')
                        ->join('programmes as p', 'p.id','pc.program_id')
                        ->where('pc.class_id', $request->input('filter.classID'))
                        ->first()->division_id;  
                          
        $grade = ResultGrade::where(['session_term_id'=> $request->input('filter.sessionTermID'),'division_id'=> $division,
                                        'grade'=> $request->input('gradeIndex')])->first(); 

        $results = DB::table('results as r')
                        ->join('course_registration as cr','cr.id','r.course_reg_id')
                        ->join('users as u','u.id','=','r.user_id')
                        ->join('subjects as s','s.id','cr.subject_id')
                        ->join('student_registrations as sr','sr.id','=','cr.student_reg_id')
                        ->join('class_descriptions as cd','cd.id','=','sr.class_description_id')
                        ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
                        // ->join('staff_subject as stf_subj', function ($join){
                        //     $join->on('stf_subj.subject_id', 'cr.subject_id');
                        //     $join->on('stf_subj.class_description_id', 'sr.class_description_id');
                        //     $join->on('stf_subj.session_term_id', 'cr.session_term_id');
                        // })
                        ->select('u.lname', 'u.user_id as participant_id','u.mname', 'u.fname', 'u.image', 'u.sex', 'r.*')
                        ->where(['r.session_term_id' => $request->input('filter.sessionTermID'),
                                    's.subject_name' => $request->input('subjName'), 
                                    'pc.class_id' => $request->input('filter.classID'), 
                                    ])
                        ->get();

        $breakdown = [];
        foreach ($results as $key => $res) {
            $res->ca = ($res->ca)?json_decode($res->ca, true):null;
                $res->ca = ($res->ca)?json_decode($res->ca, true):null;
                

                $allca = 0;
                $total_score = 0;

                    foreach ($res->ca as $key => $val) {
                        $allca += $ca_breakdown->calculateAllCa($val);
                        $total_score = $allca + $res->exam_score;
                        
                    }  
                    $res->all_ca = $allca;       
                    $res->totalcore = $total_score;

                    if ( ($res->totalcore >= $grade->min_score) && ($res->totalcore <= $grade->max_score)) {
                        array_push($breakdown, $res);
                    }

        }
        return($breakdown);
    } 
    
    public function getGrade($score, $div_id, $sub_sch_id, $ses_term_id){
        $round_score  = round($score, 2);
        $resultGrade = ResultGrade::where('session_term_id', $ses_term_id)
                        ->where('division_id', $div_id)
                        ->whereRaw("$round_score between min_score and max_score")->first();

        if(is_null($resultGrade)){
            return '-';
        }                
        return $resultGrade->grade;
    } 

}
   
