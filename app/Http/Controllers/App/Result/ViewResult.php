<?php

namespace App\Http\Controllers\App\Result;

use App\Http\Controllers\Controller;
use App\Tenant\Result\Result;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ViewResult extends Controller
{

    private $subschid;

    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }

    /**
     * Function to view staff result page
     */
    public function view_result($id, $sess_term){
        return Inertia::render('App/Result/View/Index', ['id' => $id, 'ses_term_id' => $sess_term]);
    }

    /**
     * Function to view index result page
     */
    public function index(){
        return Inertia::render('App/Result/Sheet/Index');
    }


    /**
     * Function to view index result page
     */
    public function scoreSheet(){
        return Inertia::render('App/Result/Sheet/Staff/Index');
    }

    /**
     * Function to view result report analytics
     */
    public function analytics_index($name, $id, $sess_term)
    {
        //$sess_term = getActiveTerm($this->subschid);
        $final_allocation = [];
        $allocation = DB::table('staff_subject as stf_subj')
                            ->join('programmes as prog', 'prog.id', '=', 'stf_subj.programme_id')
                            ->join('class_descriptions as cd', 'cd.id', '=', 'stf_subj.class_description_id')
                            // ->join('classes as c', 'c.id', '=', 'cd.class_id')
                            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                            ->join('classes as c', 'c.id', '=', 'pc.class_id')
                            ->join('divisions as d', 'c.division_id', '=', 'd.id')
                            ->join('subjects as subj', 'subj.id', '=', 'stf_subj.subject_id')
                            ->join('session_terms as st', 'st.id', '=', 'stf_subj.session_term_id')
                            ->join('sessions as ss', 'ss.id', '=', 'st.session_id')
                            ->join('terms as tm', 'tm.id', '=', 'st.term_id')
                            ->select('stf_subj.id as id','stf_subj.class_description_id','c.class_name', 'cd.arm_name',
                                    'stf_subj.subject_id as subject_id', 'stf_subj.session_term_id', 'ss.sesname', 'tm.term_name',
                                    'subj.subject_name', 'stf_subj.programme_id as prog_id', 'prog.prog_name', 'prog.prog_code')
                            ->where(['d.sub_school_id'=> $this->subschid, 'stf_subj.session_term_id' => $sess_term, 'stf_subj.id' => $id])->first();

        $result = Result::join('course_registration as cr', 'results.course_reg_id', '=', 'cr.id')
                        ->join('student_registrations as sr', 'sr.id', '=', 'cr.student_reg_id')
                        ->select('results.id')
                        ->where(['cr.subject_id' => $allocation->subject_id,
                                'sr.class_description_id' => $allocation->class_description_id, 'results.session_term_id' => $allocation->session_term_id]);

        array_push(
            $final_allocation,
            [
                'id' => $allocation->id, 'class_description_id' => $allocation->class_description_id, 'class_name' => $allocation->class_name,
                'arm_name' => $allocation->arm_name, 'subject_id' => $allocation->subject_id, 'session_term_id' => $allocation->session_term_id,
                'sesname' => $allocation->sesname, 'term_name' => $allocation->term_name, 'subject_name' => $allocation->subject_name,
                'prog_id' => $allocation->prog_id, 'prog_name' => $allocation->prog_name, 'prog_code' => $allocation->prog_code,
                'result' => json_decode($result->get()),
            ]
        );

        return Inertia::render('App/Result/View/ResultAnalytics', ['componentName' => $name, 'results' => $final_allocation]);
    }

    /**
     * Function to get result
     */
    public function getResult($subject_teacher_id, $sess_term){
        $subschid = Cookie::get('current_sub_school');
        $results = DB::table('results as rs')
                    ->join('users as u','u.id','=','rs.user_id')
                    ->join('course_registration as cr','cr.id','=','rs.course_reg_id')
                    ->join('student_registrations as sr','sr.id','=','cr.student_reg_id')
                    ->join('staff_subject  as ss', function ($join) use ($subject_teacher_id) {
                        $join->on('ss.subject_id','=','cr.subject_id');
                        $join->on('ss.class_description_id','=','sr.class_description_id');
                        $join->where('ss.id', $subject_teacher_id);
                    })
                    ->select('rs.*','u.user_id','u.fname','u.lname','u.mname','u.phone','u.image','u.id as u_id',
                                'ss.id as ssid','sr.programme_id as prog_id', 'sr.id as student_reg_id')
                    ->where('cr.session_term_id', $sess_term)
                    ->orderBy('u.lname', 'ASC')
                    ->orderBy('u.fname', 'ASC')
                    ->get();

        foreach($results as $rep){
            $rep->ca = json_decode($rep->ca,true);
        }

        $subject_teacher_details = DB::table('staff_subject as ss')
                    ->join('session_terms as st','st.id','=','ss.session_term_id')
                    ->join('terms as t','t.id','=','st.term_id')
                    ->join('sessions as s','s.id','=','st.session_id')
                    ->join('subjects as sub','sub.id','=','ss.subject_id')
                    ->join('class_descriptions as cd','cd.id','=','ss.class_description_id')
                    ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                    ->join('programmes as prog', 'prog.id', 'pc.program_id')
                    ->join('classes as c', 'c.id', '=', 'pc.class_id')
                    ->leftJoin('results_publishes as rp', function($ljoin) {
                        return $ljoin->on('rp.programme_class_id', 'pc.id')
                                    ->on('rp.sub_school_id', 'st.sub_school_id')
                                    ->on('rp.session_term_id', 'st.id');
                    })
                    ->select('c.class_name','cd.arm_name','sub.subject_name','t.term_name','s.sesname', 'st.id as ses_term_id',
                            'cd.id as class_desc_id', 'c.id as class_id', 'sub.id as subject_id', 'prog.id as programme_id',
                            'prog.prog_name as programme_name','ss.teacher_submit', 'st.id as ses_term_id', 'rp.spa_publish',
                              'ss.user_id as subject_teacher_id', 'rp.head_of_school_publish', 'rp.id as result_publish_id')
                    ->where(['ss.id' => $subject_teacher_id, 'st.sub_school_id' => $subschid])
                    ->first();

        return response()->json(['results' => $results, 'subject_teacher_details' => $subject_teacher_details]);
    }


     // function to get subject based on the class selected
     public function GetSubjects($id)
     {
         $subschid = Cookie::get('current_sub_school');
             $subjects = DB::table('subjects as s')
                         ->join('programme_subject as ps', 's.id', '=', 'ps.subject_id')
                        //  ->join('program_class as pc', 'pc.program_id', '=', 'ps.programme_id')
                        //  ->join('class_descriptions as cd', 'pc.class_id', '=', 'cd.class_id')
                        //  ->join('classes as c', 'c.id', '=', 'cd.class_id')
                        ->join('program_class as pc', 'pc.program_id', '=', 'ps.programme_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                         ->join('divisions as d', 'c.division_id', '=', 'd.id')
                         ->select('s.id as subject_id','s.subject_name', 's.subject_code')
                         ->where(['d.sub_school_id' => $subschid,
                                 'cd.id'=> $id])->get();

         return $subjects;
     }

     /**
     * Function to fetch result report analytics data
     */
     public function get_result_analytics(Request $request)
     {
        if ($request->has('filters')) {
            if($request->input('filters.score_range') != '')
            {
                $range = $request->input('filters.score_range');
                $range_array = [];
                $total_score_array = [];

                $ca_breakdown = new CaBreakdownController();


                foreach ($request->input('filters.resultData') as $key => $result) {
                    $allca = 0;
                    $total_score = 0;
                    $result = Result::where('id', $result['id'])->first();
                    $ca = ($result->ca)?json_decode($result->ca, true):null;
                    foreach ($ca as $key => $val) {
                        $allca += $ca_breakdown->calculateAllCa($val);
                    }
                    $total_score = $allca + $result->exam_score;
                    array_push($total_score_array, $total_score);
                }
                $max_score = 100;
                $class_distribution = [];
                $class_values = [];
                $cummulative_count = 0;
                $highest_class_interval = $range - 1;
                $lowest_class_interval = 0;

                while($lowest_class_interval <= $max_score)
                {
                    $range_text = $lowest_class_interval. ' - ' . $highest_class_interval;
                    $range_count = 0;
                    foreach ($total_score_array as $key => $value) {
                        if(($value >= $lowest_class_interval) && ($value <= $highest_class_interval))
                        {
                            $range_count++;
                        }
                    }
                    $cummulative_count += $range_count;
                    array_push($range_array, [
                        'range' => $range_text,
                        'range_count' => $range_count,
                        'cummulative' => $cummulative_count,
                        'high_interval' => $highest_class_interval,
                        'low_interval' => $lowest_class_interval
                    ]);
                    array_push($class_distribution, $range_text);
                    array_push($class_values, $range_count);

                    $highest_class_interval += $range;
                    $lowest_class_interval += $range;
                }
                return response()->json(['class_distribution' => $class_distribution, 'class_values' => $class_values, 'range_array' => $range_array]);
            }
        }
     }

     /**
     * Function to fetch result report analytics particiants
     */
     public function get_result_analytics_participants(Request $request)
     {
        $result_data = $request->result_data;
        $high_interval = $request->input('distribution.high_interval');
        $low_interval = $request->input('distribution.low_interval');
        $total_score_array = [];
        $qualified_participants = [];
        $final_result = [];

        $ca_breakdown = new CaBreakdownController();

        foreach($result_data as $key => $res)
        {
            $allca = 0;
            $total_score = 0;
            $result = Result::where('id', $res['id'])->first();
            $ca = ($result->ca)?json_decode($result->ca, true):null;
            foreach ($ca as $key => $val) {
                $allca += $ca_breakdown->calculateAllCa($val);
            }
            $total_score = $allca + $result->exam_score;
            $total_score_array[$res['id']] = $total_score;
            //array_push($total_score_array, $total_score);
        }
        foreach ($total_score_array as $key => $value) {
            if(($value >= $low_interval) && ($value <= $high_interval))
            {
                array_push($qualified_participants, $key);
            }
        }

        $results = Result::join('users as u', 'u.id', 'results.user_id')
                            ->select('u.lname', 'u.user_id as participant_id','u.mname', 'u.fname', 'u.image', 'u.sex', 'results.*')
                            ->whereIn('results.id', $qualified_participants)->get();
        foreach($results as $key => $score)
        {
            $all_ca = 0;
            $totalScore = 0;
            $continuous = ($score->ca)?json_decode($score->ca, true):null;
            foreach ($continuous as $key => $val) {
                $all_ca += $ca_breakdown->calculateAllCa($val);
            }
            $totalScore = $all_ca + $score->exam_score;
            array_push($final_result,
                [
                    'userId' => $score->user_id,
                    'fname' => $score->fname,
                    'lname' => $score->lname,
                    'mname' => $score->mname,
                    'sex' => $score->sex,
                    'image' => $score->image,
                    'score' => $totalScore,
                    'examScore' => $score->exam_score,
                    'allCa' => $all_ca,
                    'participantId' => $score->participant_id
                ]
            );
        }
        return $final_result;
     }
}
