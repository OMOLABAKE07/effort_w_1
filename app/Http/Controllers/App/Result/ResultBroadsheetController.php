<?php

namespace App\Http\Controllers\App\Result;

use Inertia\Inertia;
use App\Tenant\School;
use App\ResultsPublish;
use App\Tenant\Classes;
use App\Tenant\Programme;
use App\Tenant\SubSchool;
use App\Tenant\SessionTerm;
use App\Tenant\StaffSubject;
use App\Tenant\SubjectGroup;
use Illuminate\Http\Request;
use App\Tenant\ProgrammeClass;
use App\Tenant\ProgrammeSubject;
use App\Tenant\Result\ResultGrade;
use Illuminate\Support\Facades\DB;
use App\Tenant\StudentRegistration;
use App\Http\Controllers\Controller;
use App\Tenant\ClassDescription;
use App\Tenant\Result\CommentBank;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use App\Tenant\Result\SubjectGroupResult;
use Illuminate\Database\Eloquent\Builder;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Calculation\MathTrig\Base;

class ResultBroadsheetController extends Controller
{
    private $subschid;

    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }

    public function broadsheet(){
        return Inertia::render('App/Result/Sheet/Student/Broad');
    }

    public function fetch_broad_sheet_data(Request $request)
    {
        $schtitle =  tenant('id');
        $class_id = $request->classId;
        $prog_id = $request->programme_id;
        $session_term_id = $request->has('session_term_id')? $request->session_term_id : getActiveTerm($this->subschid)->id;
        $sub_school_id = $this->subschid;
        $check_term = SessionTerm::where(['id' => $session_term_id])->first();

        //  check if allocation subject belongs to a subject group
        $subject_group = DB::table('subject_groups')->select('*')->where('programme_id', $prog_id)->get();

        $marks = DB::table('result_marks_configurations as rm')
                            ->join('divisions as d', 'rm.division_id', '=', 'd.id')
                            ->join('programmes as prog', 'prog.division_id', '=', 'd.id')
                            ->where(['rm.session_term_id' => $session_term_id, 'prog.id' => $prog_id])->first();

        $subject_id_group_array= [];
        $total_group_point = 0;
        $total_group_unit = 0;
        if(count($subject_group) > 0){
            foreach($subject_group as $sub) {
                $subject_ids = json_decode($sub->subject_id, true);
                foreach ($subject_ids as $key) {
                    array_push($subject_id_group_array, $key);
                }
                $total_group_point += $sub->unit * $marks->max_point;
                $total_group_unit += $sub->unit;
            }
        }

        $where = "";

        $division_id = Programme::where('id', $prog_id)->first()->division_id;
        $school_info = School::where('sch_title', $schtitle)->first();
        $sub_school_info = SubSchool::where('id', $sub_school_id)->first();


        $c_prog_query = ProgrammeClass::join('classes as cls', 'cls.id', 'program_class.class_id')
                                        ->join('divisions as div', 'div.id', 'cls.division_id')
                                        ->join('class_descriptions as cd', 'cd.program_class_id', 'program_class.id')
                                        ->select('program_class.*')->where('div.sub_school_id', $this->subschid);

        if($request->has('class_desc_id') && $request->class_desc_id > 0 ){
            $where = "AND cd.id = $request->class_desc_id ";
            $c_prog_query->where('cd.id', $request->class_desc_id);
        }else{
            $where = "AND pc.class_id = $class_id AND pc.program_id = $prog_id";
            $c_prog_query->where(['program_class.class_id' => $class_id, 'program_class.program_id' => $prog_id]);
        }

        $class_prog = $c_prog_query->first();


        //Get unsubmited result
        $unsubmiteedResult = DB::select("SELECT st.id, st.teacher_submit, s.subject_code, s.subject_name, c.class_name,
                                        cd.arm_name, COUNT(cr.id)
                                        FROM staff_subject st
                                        JOIN course_registration cr ON cr.subject_id = st.subject_id
                                        JOIN student_registrations r ON r.id =  cr.student_reg_id
                                        JOIN class_descriptions cd ON cd.id = st.class_description_id
                                        JOIN program_class pc ON pc.id = cd.program_class_id
                                        JOIN session_terms sess_term ON sess_term.id = st.session_term_id
                                        AND st.session_term_id = r.session_term_id
                                        AND cr.session_term_id AND st.programme_id = pc.program_id
                                        JOIN subjects s ON s.id = cr.subject_id
                                        JOIN classes c ON c.id = pc.class_id
                                        WHERE st.session_term_id = $session_term_id
                                        AND sess_term.sub_school_id = $sub_school_id
                                        $where
                                        GROUP BY st.id, st.teacher_submit, s.subject_code, s.subject_name, c.class_name,
                                        cd.arm_name HAVING COUNT(cr.id) > 0 AND st.teacher_submit = 'no'
                                        ORDER BY s.id, cd.arm_name");

        //get or create publish status of this broadsheet
        $result_published = ResultsPublish::firstOrCreate(
            ['sub_school_id' => $sub_school_id,
            'programme_class_id' => $class_prog->id,
            'session_term_id' => $session_term_id],
            ['spa_publish' => 'no', 'head_of_school_publish' => 'no']
        );

        //Get School Programme Subject
        $school_programme_subjects = ProgrammeSubject::join('subjects as subj', 'subj.id', 'programme_subject.subject_id')
                                    ->where('programme_id', $prog_id)
                                    ->whereNotIn('programme_subject.subject_id', $subject_id_group_array)
                                    ->get();

        //  Get School Programme Subject groups
        $school_group_subjects = SubjectGroup::select('name as subject_name', 'id as group_id', 'id as curriculum_id',
                                                        'programme_id', 'status', 'unit', 'pass_mark')
                                                ->where('programme_id', $prog_id)->get();

        if (count($school_group_subjects) > 0) {
            $merged = $school_programme_subjects->push(...$school_group_subjects);
        } else {
            $merged = $school_programme_subjects;
        }

        $sub = $merged->map(function($item, $key) use($marks){
             $item['obtainable_ca'] = $marks->ca_max_score;
             $item['obtainable_exam'] = $marks->exam_max_score;
             $item['obtainable_total'] = $marks->exam_max_score + $marks->ca_max_score;

             return $item;
        });

        // return $sub;
        //Get session Term name
        $session = SessionTerm::where('id', $session_term_id)->first();

        //Get All registration for the selected class in the school
        $reg_query = StudentRegistration::with(['users', 'attendanceAffectivePsychomotor'])->with(['subjects' => function($query) use ($subject_id_group_array) {
                            $query->whereNotIn('subject_id', $subject_id_group_array);
                        }])
                        ->withCount('subjects')
                        ->join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
                        ->leftjoin('bmi_parameters as bmi', function($ljoin) use ($session_term_id) {
                            $ljoin->on('bmi.user_id','student_registrations.user_id');
                            $ljoin->where('bmi.session_term_id', $session_term_id);
                        })
                        ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
                        ->join('users as u', 'u.id', 'student_registrations.user_id')
                        ->join('session_terms as sess_term', 'sess_term.id', 'student_registrations.session_term_id')
                        ->where('student_registrations.session_term_id', $session_term_id)
                        ->where('pc.program_id', $prog_id)
                        ->where('sess_term.sub_school_id',  $sub_school_id);

        if($request->has('class_desc_id') && $request->class_desc_id > 0 ){
            $reg_query->where('cd.id',$request->class_desc_id );
        }else{
            $reg_query->where('pc.class_id',  $class_id);
        }

        if($request->has('perf_range') && $request->perf_range > 0 ){
            if($check_term->term_id == 3) {
                $reg_query->where('all_term_overall_class_position', '<=', $request->perf_range)->orderBy('all_term_overall_class_position', 'asc');
            } else {
                $reg_query->where('overall_class_position', '<=', $request->perf_range)->orderBy('overall_class_position', 'asc');
            }
        }

        $registrations = $reg_query->orderBy('u.lname')->get();

        $reg = [];
        //Loop through thr registration to get student details
        foreach($registrations as $reg_key => $registration){
            $next_class_desc =  $this->getNextClassDescId($registration->class_description_id, $prog_id);
            $reg[$reg_key]['next_class_desc_id'] = $next_class_desc;
            $reg[$reg_key]['id'] =  $registration->id;
            $reg[$reg_key]['user_id'] = $registration->user_id;
            $reg[$reg_key]['session_term_id'] = $registration->session_term_id;
            $reg[$reg_key]['class_description_id'] = $registration->class_description_id;
            $reg[$reg_key]['user'] = $registration->users;
            $reg[$reg_key]['total_subjects'] = ($registration->subjects_count - count($subject_id_group_array)) + count($subject_group);
            $reg[$reg_key]['total_score'] = $registration->total_score;
            $reg[$reg_key]['student_average'] = $registration->student_average;
            $reg[$reg_key]['overall_class_position'] = $registration->overall_class_position;
            $reg[$reg_key]['overall_arm_position'] = $registration->overall_arm_position;
            $reg[$reg_key]['subjects_taken'] = ($registration->subjects_taken - count($subject_id_group_array))+ count($subject_group);
            $reg[$reg_key]['promotion_recommendation'] = $registration->promotion_recommendation;
            $reg[$reg_key]['class_teachers_comment'] = $registration->class_teachers_comment;
            $reg[$reg_key]['hos_comment'] = $registration->hos_comment;
            $reg[$reg_key]['aff_psy_domain'] = $registration->attendanceAffectivePsychomotor ? $registration->attendanceAffectivePsychomotor->average_domain:0;

            $reg[$reg_key]['bmi_params'] = [
                'startTermWeight' => $registration->startTermWeight,
                'endTermWeight' => $registration->endTermWeight,
                'startTermHeight' => $registration->startTermHeight,
                'endTermHeight' => $registration->endTermHeight,
                'cleanliness' => $registration->cleanliness,
            ];

            $result = [];
            $sum_of_all_score = 0;
            $sum_of_all_term_score = 0;
            $sum_of_all_group_score = 0;
            $sum_of_all_term_group_score = 0;
            $total_point = 0;
            $total_unit = 0;
            $total_obtained_point = 0;
            $all_term_total_obtained_point = 0;
            $total_group_obtained_point = 0;
            $all_term_total_group_obtained_point = 0;
            $obtained_group_score = 0;
            $all_term_obtained_group_score = 0;
            $obtainable_group_score = 0;
            // $total_obtained_unit = 0;

            foreach($merged as $sub_key => $sch_prog_subj){
                $result[$sub_key] = array(
                    'subject_id' => $sch_prog_subj->subject_id,
                    'subject_code' => $sch_prog_subj->subject_code?$sch_prog_subj->subject_code: explode(' ', $sch_prog_subj->subject_name)[0],
                    'subject_name' => $sch_prog_subj->subject_name,
                    'score' => array(
                        'course_reg_id' =>  '-',
                        'ca_total' =>  '-',
                        'exam_score' => '-',
                        'overall_total' =>  '-',
                        'arm_pos' =>  '-',
                        'class_pos' =>  '-',
                        'submit_status' =>  '-',
                        'spa_approval' =>  '-',
                        'principal_approval' =>  '-',
                        'grade' =>  '-',
                        'first_term_score' => '-',
                        'second_term_score' => '-',
                        'third_term_score' => '-',
                        'all_term_total' => '-'
                    )

                );

                $score = [];
                $group_score = [];


                //  get subject group results and format it into array to be presented
                $subject_group_res = SubjectGroupResult::join('subject_groups as sgrp', 'sgrp.id', 'subject_group_results.subject_group_id')
                                        ->select('subject_group_results.*', 'sgrp.unit', 'sgrp.pass_mark')
                                        ->where(['subject_group_results.student_reg_id' => $registration->id,
                                        'subject_group_results.subject_group_id' => $sch_prog_subj->group_id])
                                        ->get();

                if(count($subject_group_res) > 0) {
                    foreach($subject_group_res as $subject_grp) {
                        $group_score = array(
                            'group_id' => $subject_grp ? $subject_grp->subject_group_id : '-',
                            'ca_total' => $subject_grp ?round($subject_grp->ca_total) : '',
                            'exam_score' => $subject_grp ? round($subject_grp->exam_score) : '-',
                            'overall_total' => $subject_grp ? round($subject_grp->overall_total) : '-',
                            'arm_pos' => $subject_grp ? $subject_grp->arm_pos : '-',
                            'class_pos' => $subject_grp ? $subject_grp->class_pos : '-',
                            'grade' => ($subject_grp && !is_null($subject_grp->overall_total)) ? getGrade(round($subject_grp->overall_total, 2), $division_id, $session_term_id, 'grade') : '-',
                            'first_term_score' => $subject_grp ? round($subject_grp->first_term_score) : '-',
                            'second_term_score' => $subject_grp ? round($subject_grp->second_term_score) : '-',
                            'third_term_score' => $subject_grp ? round($subject_grp->third_term_score) : '-',
                            'all_term_total' => $subject_grp ? round($subject_grp->overall_third_term_total) : '-',
                        );
                        $group_grade_point = ($subject_grp && !is_null($subject_grp->overall_total)) ? getGrade(round($subject_grp->overall_total, 2), $division_id, $session_term_id, 'point') : 0;
                        $total_group_obtained_point  = $subject_grp->unit * (int)$group_grade_point;
                        $result[$sub_key]['score'] = $group_score;
                        $sum_of_all_group_score += (int)$subject_grp->overall_total;

                        if($check_term->term_id == 3) {
                            $all_term_group_grade_point = ($subject_grp && !is_null($subject_grp->overall_third_term_total)) ? getGrade(round($subject_grp->overall_third_term_total, 2), $division_id, $session_term_id, 'point') : 0;
                            $all_term_total_group_obtained_point  = (int)$subject_grp->unit * (int)$all_term_group_grade_point;
                            $sum_of_all_term_group_score += (int)$subject_grp->overall_third_term_total;
                        }
                    }
                    $obtainable_group_score = round(($total_group_point/$total_group_unit),2);
                    $obtained_group_score = round(($total_group_obtained_point/$total_group_unit),2);
                    if($check_term->term_id == 3) {
                        $all_term_obtained_group_score = round(($all_term_total_group_obtained_point/$total_group_unit),2);
                    }
                }

                //  loop through non group subject and format into arry for presentation
                foreach($registration->subjects as $sub_reg){
                    if($sch_prog_subj->subject_id == $sub_reg->subject_id){
                        $score = array(
                            'course_reg_id' => $sub_reg->result ?  $sub_reg->result->course_reg_id : '-',
                            'ca_total' => $sub_reg->result ?  $sub_reg->result->ca_total : '-',
                            'exam_score' => $sub_reg->result ? $sub_reg->result->exam_score : '-',
                            'overall_total' => $sub_reg->result ? $sub_reg->result->overall_total : '-',
                            'arm_pos' => $sub_reg->result ? $sub_reg->result->arm_pos : '-',
                            'class_pos' => $sub_reg->result ? $sub_reg->result->class_pos : '-',
                            'submit_status' => $sub_reg->result ? $sub_reg->result->submit_status : '-',
                            'spa_approval' => $sub_reg->result ? $sub_reg->result->spa_approval : '-',
                            'principal_approval' => $sub_reg->result ? $sub_reg->result->principal_approval : '-',
                            'grade' => ($sub_reg->result && !is_null($sub_reg->result->overall_total)) ? getGrade(round($sub_reg->result->overall_total, 2), $division_id, $session_term_id, 'grade') : '-',
                            'first_term_score' => $sub_reg->result ? round($sub_reg->result->first_term_score) : '-',
                            'second_term_score' => $sub_reg->result ? round($sub_reg->result->second_term_score) : '-',
                            'third_term_score' => $sub_reg->result ? round($sub_reg->result->third_term_score) : '-',
                            'all_term_total' => $sub_reg->result ? round($sub_reg->result->overall_third_term_total) : '-',
                        );
                        $result[$sub_key]['score'] = $score;
                        $sum_of_all_score += is_numeric($score['overall_total']) ? $score['overall_total'] : 0;

                        $grade_point = ($sub_reg->result && !is_null($sub_reg->result->overall_total)) ? getGrade(round($sub_reg->result->overall_total, 2), $division_id, $session_term_id, 'point') : 0;
                        $total_point += $sch_prog_subj->unit * $marks->max_point;
                        $total_unit += (int)$sch_prog_subj->unit;

                        $total_obtained_point += (int)$sch_prog_subj->unit * (int)$grade_point;

                        if($check_term->term_id == 3) {
                            $sum_of_all_term_score += is_numeric($score['all_term_total']) ? $score['all_term_total'] : 0;
                            $all_term_grade_point = ($sub_reg->result && !is_null($sub_reg->result->overall_third_term_total)) ? getGrade(round($sub_reg->result->overall_third_term_total, 2), $division_id, $session_term_id, 'point') : 0;
                            $all_term_total_obtained_point += (int)$sch_prog_subj->unit * (int)$all_term_grade_point;
                        }
                        // $total_obtained_unit += $sch_prog_subj->unit;
                        break;
                    }
                }
            }
            $total_unit = $total_unit==0 ? 1 : $total_unit;
            $obtainable_score = round(($total_point/$total_unit),2);
            $obtained_score = round(($total_obtained_point/$total_unit),2);
            $all_term_obtained_score = round(($all_term_total_obtained_point/$total_unit),2);

            $reg[$reg_key]['results'] = $result;
            $reg[$reg_key]['sum_of_all_score'] = $sum_of_all_score + $sum_of_all_group_score;
            $reg[$reg_key]['obtainable_gpa_score'] = $obtainable_group_score > 0 ? round((($obtainable_score + $obtainable_group_score) / 2), 2) : round($obtainable_score, 2);
            $reg[$reg_key]['obtained_gpa_score'] = $obtainable_group_score > 0 ? round((($obtained_score + $obtained_group_score)/2), 2) : round($obtained_score, 2);
            $reg[$reg_key]['comp_average_score'] = ($reg[$reg_key]['total_subjects'] > 0)?  ($sum_of_all_score + $sum_of_all_group_score) / $reg[$reg_key]['total_subjects'] : 0 ;

            if($check_term->term_id == 3) {
                $reg[$reg_key]['sum_of_all_term_score'] = $sum_of_all_term_score + $sum_of_all_term_group_score;
                $reg[$reg_key]['all_term_obtained_gpa_score'] = round(($all_term_obtained_score + $all_term_obtained_group_score), 2);
                $reg[$reg_key]['all_term_comp_average_score'] = ($reg[$reg_key]['total_subjects'] > 0)?  ($sum_of_all_term_score + $sum_of_all_term_group_score) / $reg[$reg_key]['total_subjects'] : 0 ;
                $reg[$reg_key]['first_term_average'] = $registration->first_term_average ? round($registration->first_term_average, 2) : NULL;
                $reg[$reg_key]['second_term_average'] = $registration->second_term_average ? round($registration->second_term_average, 2) : NULL;
                $reg[$reg_key]['third_term_average'] = $registration->third_term_average ? round($registration->third_term_average, 2) : NULL;
                $reg[$reg_key]['all_term_average'] = $registration->all_term_average ? round($registration->all_term_average, 2) : NULL;
                $reg[$reg_key]['all_term_overall_class_position'] = $registration->all_term_overall_class_position;
            }
        }

        $data = array('registrations' => $reg,
                        'subjects' => $sub->all(),
                        'school' => $school_info,
                        'sub_school' => $sub_school_info,
                        'session_term' => $session,
                        'result_publish' => $result_published,
                        'unsubmited_results' => $unsubmiteedResult);
        return response()->json($data);
    }

    public function fetch_class_arm(Request $request) {
        $prog_id = $request->programme_id;
        $inputsesterm = $request->session_term_id;

        $class_arm = DB::table('class_descriptions as cd')
                                ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
                                ->join('class_teachers as class_tch', 'class_tch.class_description_id', 'cd.id')
                                ->join('classes as cls', 'cls.id', 'pc.class_id')
                                ->select('cd.*', 'cls.class_name')
                                ->where(['class_tch.user_id' => Auth::user()->id, 'pc.program_id' => $prog_id,
                                    'class_tch.session_term_id' => $inputsesterm])
                                ->get();
        return $class_arm;
    }

    public function hos_broadsheet_approve(Request $request)
    {
        $result_pub_id = $request->input('id');
        ResultsPublish::where('id', $result_pub_id)->update(['head_of_school_publish' => 'yes']);
        return response()->json(['status'=> true, 'message' => 'Broadsheet publish successfully']);
    }

    public function download_broadsheet(Request $request)
    {
        // return $request->all();
        $class_id =  $request->input('reg.classId');
        $subjects = $request->input('reg.subjects');
        // $score = $request->input('reg.marks');
        $ca = $subjects[0]["obtainable_ca"];
        $exam = $subjects[0]["obtainable_exam"];
        $total = $subjects[0]["obtainable_total"];

        $score = ["C.A (".$ca.")", "Exam (".$exam.")", "Total (".$total.")", "grade"];
        $registration = $request->input('reg.registrations');                                     //  get current subschool Id
        $school = $request->input('reg.school');
        $sub_school = $request->input('reg.sub_school');
        $ses_term = $request->input('reg.session_term');
        $ses_term_name = $ses_term['session']['sesname'].' - '.$ses_term['term']['term_name'];      //  get the session-term name from session and term
        $subschoolname = $sub_school ? $sub_school['sub_sch_name'] :  $sub_school['sch_name'];         //  get subschool name
        $class_name = Classes::where('id', $class_id)->first()->class_name;
        $subject_count = count($subjects);
        $no_of_count = ($subject_count * 4) - 1;
        $no_of_students =  count($registration);                          //  get the count/ number of applicants
        $row_number = ($no_of_students + 8) - 1;                       //  calculate the max row number for the selected class to be uploaded

        $cas = [];

        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        $alphabet = array(
            'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z',
            'AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN', 'AO', 'AP', 'AQ', 'AR', 'AS', 'AT', 'AU', 'AV', 'AW', 'AX', 'AY', 'AZ',
            'BA', 'BB', 'BC', 'BD', 'BE', 'BF', 'BG', 'BH', 'BI', 'BJ', 'BK', 'BL', 'BM', 'BN', 'BO', 'BP', 'BQ', 'BR', 'BS', 'BT', 'BU', 'BV', 'BW', 'BX', 'BY', 'BZ',
            'CA', 'CB', 'CC', 'CD', 'CE', 'CF', 'CG', 'CH', 'CI', 'CJ', 'CK', 'CL', 'CM', 'CN', 'CO', 'CP', 'CQ', 'CR', 'CS', 'CT', 'CU', 'CV', 'CW', 'CX', 'CY', 'CZ',
            'DA', 'DB', 'DC', 'DD', 'DE', 'DF', 'DG', 'DH', 'DI', 'DJ', 'DK', 'DL', 'DM', 'DN', 'DO', 'DP', 'DQ', 'DR', 'DS', 'DT', 'DU', 'DV', 'DW', 'DX', 'DY', 'DZ',
            'EA', 'EB', 'EC', 'ED', 'EE', 'EF', 'EG', 'EH', 'EI', 'EJ', 'EK', 'EL', 'EM', 'EN', 'EO', 'EP', 'EQ', 'ER', 'ES', 'ET', 'EU', 'EV', 'EW', 'EX', 'EY', 'EZ',
            'FA', 'FB', 'FC', 'FD', 'FE', 'FF', 'FG', 'FH', 'FI', 'FJ', 'FK', 'FL', 'FM', 'FN', 'FO', 'FP', 'FQ', 'FR', 'FS', 'FT', 'FU', 'FV', 'FW', 'FX', 'FY', 'FZ',
            'GA', 'GB', 'GC', 'GD', 'GE', 'GF', 'GG', 'GH', 'GI', 'GJ', 'GK', 'GL', 'GM', 'GN', 'GO', 'GP', 'GQ', 'GR', 'GS', 'GT', 'GU', 'GV', 'GW', 'GX', 'GY', 'GZ',
            'HA', 'HB', 'HC', 'HD', 'HE', 'HF', 'HG', 'HH', 'HI', 'HJ', 'HK', 'HL', 'HM', 'HN', 'HO', 'HP', 'HQ', 'HR', 'HS', 'HT', 'HU', 'HV', 'HW', 'HX', 'HY', 'HZ'
        );

        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!OgunMoest2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
                    ->setCreator($subschoolname . ' Broadsheet')
                    ->setLastModifiedBy($subschoolname ." Admin")
                    ->setTitle("Broadsheet for ". $ses_term_name )
                    ->setSubject("broadsheet")
                    ->setManager("8ukkjkii")
                    ->setDescription("Generated Broadsheet for ".$subschoolname)
                    ->setKeywords("office 2007 openxml '.$subschoolname. ' Result Broadsheet ")
                    ->setCategory("Broadsheet format ");

        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->protectCells('A1:GZ150', 'crownbirth');     //  protect cell A1 to F7 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        // Array containing Bold fomatting for defined cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];
        $sizeArray = [
            'font' => [
                'bold' => true,
                'size' => 18
            ]
        ];
        //  Array containing border outline for defined cells
        $outlineArray = [
            'borders' => [
                'outline' => [
                    'borderStyle' => Border::BORDER_THIN,
                    //'color' => ['argb' => 'FFFF0000'],
                ],
            ],
        ];
        $sheet->getStyle('A1:' . $alphabet[$no_of_count] . '6')->applyFromArray($styleArray);
        $sheet->getStyle('A1:'. $alphabet[$no_of_count] . '6')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to F1

        $sheet->getRowDimension('1')->setRowHeight(30);            //  set row height for row
        $sheet->getRowDimension('4')->setRowHeight(40);            //  set row height for row
        $sheet->getRowDimension('5')->setRowHeight(40);            //  set row height for row
        $sheet->getRowDimension('6')->setRowHeight(40);            //  set row height for row
        $sheet->getRowDimension('7')->setRowHeight(90);            //  set row height for row

        for ($cell = 0; $cell <= ($no_of_students - 1); $cell++) {
            $sheet->getRowDimension($cell+8)->setRowHeight(20);            //  set row height for row
        }

        $sheet->mergeCells('A1:' . $alphabet[$no_of_count] . '3');
        $sheet->getStyle('A1:AA3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle('A1:AA3')->applyFromArray($sizeArray);
        $sheet->getCell('A1')->setValue("RESULT BROADSHEET");

        //  Add Ogunstate Logo to cell A1
        // $drawing = new Drawing;
        // $drawing->setName('Ogunstate Logo');
        // $drawing->setDescription('Ogunstate, Ministry of science and Technology Logo');
        // $drawing->setPath('images/Ogun-State-logox80.png'); /* put your path and image here */
        // $drawing->setCoordinates('A1');
        // $drawing->setOffsetX(110);
        // $drawing->setRotation(0);
        // $drawing->getShadow()->setVisible(true);
        // $drawing->getShadow()->setDirection(45);
        // $drawing->setWorksheet($spreadsheet->getActiveSheet());



        $sheet->setCellValue('A4', '');
        $sheet->mergeCells('B4:c4');
        $sheet->setCellValue('B4', 'NAME OF SCHOOL');
        $sheet->getStyle('B4:C4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->mergeCells('B5:C5');
        $sheet->getStyle('B5:C5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('B5', 'TERM');
        $sheet->mergeCells('D4:AP4');
        $sheet->getStyle('D4:AP4')->applyFromArray($styleArray);
        // $sheet->getStyle('D4:AP4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('D4', strtoupper($subschoolname));
        $sheet->mergeCells('D5:N5');
        $sheet->getStyle('D5:N5')->applyFromArray($styleArray);
        $sheet->getStyle('D5:N5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('D5', $ses_term['term']['term_name']);
        $sheet->mergeCells('O5:R5');
        $sheet->getStyle('O5:R5')->applyFromArray($styleArray);
        $sheet->getStyle('O5:R5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('O5', 'SESSION');
        $sheet->mergeCells('S5:AP5');
        $sheet->getStyle('S5:AP5')->applyFromArray($styleArray);
        $sheet->getStyle('S5:AP5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('S5', $ses_term['session']['sesname']);
        $sheet->mergeCells('AQ5:AR5');
        $sheet->getStyle('A1:GZ150')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        // $sheet->getStyle('AQ5:AR5')->applyFromArray($styleArray);
        $sheet->getStyle('AQ5:AR5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('AQ5', 'CLASS');
        $sheet->mergeCells('AS5:AU5');
        $sheet->getStyle('AS5:AU5')->applyFromArray($styleArray);
        $sheet->getStyle('AS5:AU5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('AS5', $class_name);
        $sheet->mergeCells('A6:C6');
        $sheet->setCellValue('A6', '');
        $sheet->getStyle('A7:C7')->applyFromArray($styleArray);
        $sheet->getStyle('A7:C7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle('A7:C7')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('A7:C7')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to F1
        $sheet->getStyle('A7:C7')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to F1
        $sheet->getStyle('A7:C7')->getFill()->getStartColor()->setARGB('FF9152');       //  set red background color for cell A1 to F1
        $sheet->getStyle('A7')->applyFromArray($outlineArray);
        $sheet->getStyle('B7')->applyFromArray($outlineArray);
        $sheet->getStyle('C7')->applyFromArray($outlineArray);
        $sheet->setCellValue('A7', 'S/N');
        $sheet->setCellValue('B7', 'NAME OF STUDENTS');
        $sheet->setCellValue('C7', 'GENDER (M/F)');

        // $sheet->getStyle('A1:F1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to F1
        $sheet->getStyle('A6:' . $alphabet[$no_of_count] . '6')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to F1
        $sheet->getStyle('A6:' . $alphabet[$no_of_count] . '6')->getFill()->getStartColor()->setARGB('FFC003');       //  set red background color for cell A1 to F1

        $summary_cell = $ses_term['term']['id'] == 3 ? 7 : 3;
        //  fill subject names/codes to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            $sheet->mergeCells($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6');           //  merge cells that contains each subject name starting from D
            $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);  //  center align texts in cells containing each subject name starting from D                           //  merge cells in 3s to prefil subjects
            $sheet->setCellValue($alphabet[$cell_count] . '6', $subjects[$cell]['subject_name']);             //  Autofill subject names into appropriate columns starting from D
            $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->applyFromArray($outlineArray);                  //  apply outline from array to subject name cells from D
            $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + 3)] . '7')->applyFromArray($outlineArray);                  //  apply outline from array to CA cells from D
            // for ($i = 0; $i <= ($no_of_applicants - 1); $i++) {
            //     $sheet->getStyle($alphabet[$cell_count] . ($i + 7) . ':' . $alphabet[($cell_count + 2)] . ($i + 7))->applyFromArray($outlineArray);
            //     $sheet->getStyle($alphabet[$cell_count] . ($i + 7) . ':' . $alphabet[($cell_count + 2)] . ($i + 7))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            // }
            $cell_count += 4;
        }

        $sheet->mergeCells($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + $summary_cell)] . '6');
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + $summary_cell)] . '6')->applyFromArray($outlineArray);
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->applyFromArray($styleArray);
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getFill()->getStartColor()->setARGB('FFC003');

        $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + $summary_cell)] . '7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + $summary_cell)] . '7')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + $summary_cell)] . '7')->applyFromArray($outlineArray);
        $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + $summary_cell)] . '7')->applyFromArray($styleArray);

        for ($cell = $cell_count; $cell < ($cell_count + 4); $cell++) {
            $sheet->getStyle($alphabet[$cell] . '7')->getAlignment()->setTextRotation(90);
            $sheet->getColumnDimension($alphabet[$cell])->setWidth(8);
        }

        $sheet->setCellValue($alphabet[$cell_count] . '6', 'SUMMARY');
        if ($ses_term['term']['id'] == 3) {
            $sheet->setCellValue($alphabet[$cell_count] . '7', 'FIRST TERM AVERAGE SCORE');
            $sheet->setCellValue($alphabet[$cell_count + 1] . '7', 'SECOND TERM AVERAGE SCORE');
            $sheet->setCellValue($alphabet[$cell_count + 2] . '7', 'THIRD TERM AVERAGE SCORE');
            $sheet->setCellValue($alphabet[$cell_count + 3] . '7', 'CUMM. WEIGHTED AVERAGE');
            $sheet->setCellValue($alphabet[$cell_count + 4] . '7', 'POSITION');
            $sheet->setCellValue($alphabet[$cell_count + 5] . '7', 'NUMBER
            OF SUBJECT TAKEN');
            $sheet->setCellValue($alphabet[$cell_count + 6] . '7', 'REMARKS');
            $sheet->setCellValue($alphabet[$cell_count + 7] . '7', 'RECOMMENDATION');
        } else {
            $sheet->setCellValue($alphabet[$cell_count] . '7', 'CUMM. WEIGHTED
            AVERAGE');
            $sheet->setCellValue($alphabet[$cell_count + 1] . '7', 'POSITION');
            $sheet->setCellValue($alphabet[$cell_count + 2] . '7', 'NUMBER
            OF SUBJECT TAKEN');
            $sheet->setCellValue($alphabet[$cell_count + 3] . '7', 'REMARKS');
        }

        // auto generate serial numbers and fill into column A, starting from cell A11
        $number = 0;
        for ($cell = 8; $cell <= $row_number; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }

        //   push marks config into array
        foreach ($subjects as $subj) {
            foreach ($score as $sc) {
                array_push($cas, $sc);
            }
        }

        //  auto fill applicants Details to appropriate column
        for ($cell = 0; $cell <= ($no_of_students - 1); $cell++) {
            $sheet->getStyle('A' . ($cell + 8))->applyFromArray($outlineArray);
            $sheet->setCellValue('B' . ($cell + 8), ($registration[$cell]['user']['user_id'] ? "(" . $registration[$cell]['user']['user_id'] . ") - " : "") . $registration[$cell]['user']['lname'] . " " . $registration[$cell]['user']['fname'] . " ". $registration[$cell]['user']['mname']);     //  auto fill student name starting from column B
            $sheet->getStyle('B' . ($cell + 8))->applyFromArray($outlineArray);
            $sheet->setCellValue('C' . ($cell + 8), $registration[$cell]['user']['sex'] == 'female' ? 'F' : 'M');               //  auto fill applicant fullname starting from column C
            $sheet->getStyle('C' . ($cell + 8))->applyFromArray($outlineArray);

            $cell_count = 0;
            foreach ($registration[$cell]['results'] as $regs) {
                $temp_array = [];
                for ($i = $cell_count; $i < ($cell_count + 4); $i++) {
                    array_push($temp_array, $alphabet[$i]);
                }
                $sheet->getStyle($temp_array[0] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($temp_array[1] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($temp_array[2] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($temp_array[3] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                if($regs['score'] == null) {
                    //  $no_of_subject_taken += 1;
                    $sheet->setCellValue($temp_array[0] . ($cell + 8), '');
                    $sheet->setCellValue($temp_array[1] . ($cell + 8), '');
                    $sheet->setCellValue($temp_array[2] . ($cell + 8), '');
                    $sheet->setCellValue($temp_array[3] . ($cell + 8), '');
                }
                else {
                    $sheet->setCellValue($temp_array[0] . ($cell + 8), $regs['score'] ? $regs['score']['ca_total'] : '');
                    $sheet->setCellValue($temp_array[1] . ($cell + 8), $regs['score'] ? round((int)$regs['score']['exam_score'], 2) : '');
                    $sheet->setCellValue($temp_array[2] . ($cell + 8), round((int)$regs['score']['overall_total'], 2));
                    $sheet->setCellValue($temp_array[3] . ($cell + 8), $regs['score'] ? $regs['score']['grade'] : '');
                }
                $cell_count += 4;
            }
            $last_column = array_search($temp_array[3], $alphabet);
            $unused_column = array_slice($alphabet, $last_column + 1);

            $sheet->getStyle($unused_column[0] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($unused_column[1] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($unused_column[2] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($unused_column[3] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($unused_column[4] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($unused_column[5] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($unused_column[7] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            if ($ses_term['term']['id'] == 3) {
                $sheet->setCellValue($unused_column[0] . ($cell + 8), $registration[$cell]['first_term_average']);
                $sheet->setCellValue($unused_column[1] . ($cell + 8), $registration[$cell]['second_term_average']);
                $sheet->setCellValue($unused_column[2] . ($cell + 8), $registration[$cell]['third_term_average']);

                $sheet->setCellValue($unused_column[3] . ($cell + 8), $registration[$cell]['all_term_average']);
                $sheet->setCellValue($unused_column[4] . ($cell + 8), $registration[$cell]['all_term_overall_class_position']);
                $sheet->setCellValue($unused_column[5] . ($cell + 8), $registration[$cell]['total_subjects']);
                $sheet->setCellValue($unused_column[7] . ($cell + 8), $registration[$cell]['promotion_recommendation']);

                $sheet->getColumnDimension($unused_column[7])->setWidth(15);

            } else {
                $sheet->setCellValue($unused_column[0] . ($cell + 8), $registration[$cell]['student_average']);
                $sheet->setCellValue($unused_column[1] . ($cell + 8), $registration[$cell]['overall_class_position']);
                $sheet->setCellValue($unused_column[2] . ($cell + 8), $registration[$cell]['total_subjects']);
            }
        }

        //  fill CA anxd Exam to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            for ($i = $cell_count; $i < ($cell_count + 4); $i++) {
                $sheet->setCellValue($alphabet[$i] . '7', strtoupper($cas[$i]));
                $sheet->getStyle($alphabet[$i] . '7')->getAlignment()->setTextRotation(90);
                $sheet->getColumnDimension($alphabet[$i])->setWidth(5);
            }
            $cell_count += 4;
        }

        $sheet->getColumnDimension('A')->setWidth(7);
        $sheet->getStyle('A')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getColumnDimension('B')->setWidth(55);
        $sheet->getColumnDimension('C')->setWidth(8);
        $sheet->getStyle('C')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle('D7:' . $alphabet[$no_of_count] . '7')->applyFromArray($styleArray);
        $sheet->getStyle('D7:' . $alphabet[$no_of_count] . '7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }

    public function getProgramme(Request $request)
    {
        $user = Auth::user();
        if($request->session_term_id) {
            $active_session_term_id = $request->session_term_id;
        } else {
            $sess_term = getActiveTerm($this->subschid);
            $active_session_term_id = $sess_term->id;
        }

        // $user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])
        if ($user->hasPermissionTo('broadsheet.view.admin.features')){
            $programme = Programme::join('divisions as d', 'programmes.division_id', '=', 'd.id')
                                    ->select('programmes.*')
                                    ->where('d.sub_school_id', $this->subschid)->get();
        }else if (($user->is_admin == null) && $user->hasRole('classteacher')){
            $teacher_id = $user->id;
            $programme = DB::table('class_teachers as ct')
                    ->join('class_descriptions as cd', 'cd.id', 'ct.class_description_id')
                    ->join('program_class as pc', 'pc.id', 'program_class_id')
                    ->join('programmes as prog', 'prog.id', '=', 'pc.program_id')
                    ->join('divisions as d', 'prog.division_id', '=', 'd.id')
                    ->select('prog.*')
                    ->where(['ct.user_id' => $teacher_id,
                            'ct.session_term_id' => $active_session_term_id,
                            'd.sub_school_id' => $this->subschid])->distinct()->get();
        }
        return $programme;
    }

    public function getClasses(Request $request)
    {
        $user = Auth::user();
        if($request->session_term_id) {
            $active_session_term_id = $request->session_term_id;
        } else {
            $sess_term = getActiveTerm($this->subschid);
            $active_session_term_id = $sess_term->id;
        }
        $prog_id = $request->progId;

        // $user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])
        if ($user->hasPermissionTo('broadsheet.view.admin.features')){
            $classes = DB::table('program_class as pc')
                            // ->join('class_descriptions as cd', 'cd.class_id', '=', 'pc.class_id')
                            ->join('classes as c', 'c.id', '=', 'pc.class_id')
                            ->join('divisions as d', 'c.division_id', '=', 'd.id')
                            ->select('c.*')
                            ->where(['pc.program_id' => $prog_id, 'd.sub_school_id' => $this->subschid])->orderBy('c.class_name')->get();
        } else if (($user->is_admin == null) && $user->hasRole('classteacher')){
            $teacher_id = $user->id;
            $classes = DB::table('class_teachers as ct')
                    ->join('class_descriptions', 'class_descriptions.id', '=', 'ct.class_description_id')
                    ->join('program_class as pc', 'pc.id', 'class_descriptions.program_class_id')
                    ->join('classes', 'classes.id', '=', 'pc.class_id')
                    ->join('divisions', 'classes.division_id', '=', 'divisions.id')
                    ->select('classes.*')
                    ->where(['ct.user_id' => $teacher_id,
                            'divisions.sub_school_id' => $this->subschid,
                            'ct.session_term_id' => $active_session_term_id,
                            'pc.program_id' => $prog_id])->distinct()->orderBy('classes.class_name')->get();
        }
        return $classes;
    }

    public function hos_broadsheet_disapprove(Request $request)
    {
        $result_pub_id = $request->input('id');
        ResultsPublish::where('id', $result_pub_id)->update(['head_of_school_publish' => 'no', 'spa_publish' => 'no']);
        return response()->json(['status'=> true, 'message' => 'Broadsheet unpublish successfully']);
    }

    public function spa_broadsheet_approve(Request $request)
    {

        DB::transaction(function() use ($request) {
            $data_for_class_position_calculator = [];
            $all_term_class_position_calculator = [];
            $reg_collections = collect($request->data[0]['registrations']);
            $ses_term_id = $request->data[1]['session_term_id'];

            $check_term = SessionTerm::where(['id' => $ses_term_id])->first();
            $session_id = $check_term->session_id;

            foreach($reg_collections->chunk(200) as $chunk){
                foreach($chunk as $reg){
                    $data_for_class_position_calculator[$reg['id']] = $reg['comp_average_score'];
                    StudentRegistration::where('id', $reg['id'])->update(
                        ['total_score' => $reg['sum_of_all_score'],
                        'student_average' => $reg['comp_average_score'],
                        'subjects_taken' => $reg['total_subjects'],
                        'obtained_point' => $reg['obtained_gpa_score'],
                        'obtainable_point' => $reg['obtainable_gpa_score']]);

                    if($check_term->term_id == 3) {
                        $all_term_class_position_calculator[$reg['id']] = $reg['all_term_comp_average_score'];
                        $firstTermreg = StudentRegistration::join('session_terms as st', 'student_registrations.session_term_id', 'st.id')
                                                        ->select('student_registrations.student_average')
                                                        ->where(['user_id' => $reg['user_id'], 'st.session_id' => $session_id, 'st.term_id' => 1])
                                                        ->first();
                        $secondTermreg = StudentRegistration::join('session_terms as st', 'student_registrations.session_term_id', 'st.id')
                                                        ->select('student_registrations.student_average')
                                                        ->where(['user_id' => $reg['user_id'], 'st.session_id' => $session_id, 'st.term_id' => 2])
                                                        ->first();
                        $thirdTermreg = StudentRegistration::join('session_terms as st', 'student_registrations.session_term_id', 'st.id')
                                                        ->select('student_registrations.student_average')
                                                        ->where(['user_id' => $reg['user_id'], 'st.session_id' => $session_id, 'st.term_id' => 3])
                                                        ->first();

                        StudentRegistration::where('id', $reg['id'])->update(
                            [
                                'all_term_total_score' => $reg['sum_of_all_term_score'],
                                'first_term_average' => $firstTermreg ? $firstTermreg->student_average : NULL,
                                'second_term_average' => $secondTermreg ? $secondTermreg->student_average : NULL,
                                'third_term_average' => $thirdTermreg ? $thirdTermreg->student_average : NULL,
                                'all_term_average' => $reg['all_term_comp_average_score'],
                                'all_term_obtained_point' => $reg['all_term_obtained_gpa_score'],
                            ]);
                        // dd($allTermreg->sum('student_average'));
                    }
                }
            }

            $class_position = position_calculator($data_for_class_position_calculator);
            if($check_term->term_id == 3) {
                $all_term_class_position = position_calculator($all_term_class_position_calculator);
            }
            // $class_position_collection = collect($class_position);

            foreach($reg_collections->chunk(200) as $chunk2){
                foreach($chunk2 as $reg){
                    $student_reg = StudentRegistration::where('id', $reg['id'])->first();

                    $class_arm_position = $this->generate_student_arm_position($student_reg->class_description_id, $student_reg->session_term_id);

                    if($check_term->term_id == 3) {
                        $all_term_class_arm_position = $this->generate_all_term_student_arm_position($student_reg->class_description_id, $student_reg->session_term_id);
                        $student_reg->all_term_overall_class_position = $all_term_class_position[$student_reg->id];
                        $student_reg->all_term_overall_arm_position = $all_term_class_arm_position[$student_reg->id];
                    }

                    $student_reg->overall_class_position = $class_position[$student_reg->id];
                    $student_reg->overall_arm_position = $class_arm_position[$student_reg->id];
                    $student_reg->save();
                }
            }

            // foreach($class_position_collection->chunk(200) as $chunk2){
            //     foreach($chunk2 as $key => $value){
            //         StudentRegistration::where('id', $key)->update(['overall_class_position' => $value]);
            //     }
            // }

            ResultsPublish::where('id', $request->data[0]['result_publish']['id'])->update(['spa_publish' => 'yes']);
        });

        return response()->json(['status'=> 'true', 'message' => 'Broadsheet publish successfully']);
    }

    public function spa_broadsheet_disapprove_all(Request $request)
    {
        $result_pub_id = $request->input('id');
        $sub_school_id = $this->subschid;
        DB::statement("UPDATE staff_subject st
                    JOIN class_descriptions cd ON st.class_description_id = cd.id
                    JOIN results_publishes rp ON rp.programme_class_id = cd.program_class_id
                    JOIN session_terms sess_term ON sess_term.id = st.session_term_id
                    AND st.session_term_id = rp.session_term_id
                    AND sess_term.sub_school_id = $sub_school_id
                    SET st.teacher_submit = 'no', rp.spa_publish = 'no'
                    WHERE rp.id = $result_pub_id");

        return response()->json(['status'=> true, 'message' => 'Broadsheet publish successfully']);
    }

    public function spa_broadsheet_disapprove_selected(Request $request)
    {
        $sub_school_id = $request->result_publish['sub_school_id'];
        $class_programme_id = $request->result_publish['programme_class_id'];
        $session_term_id = $request->result_publish['session_term_id'];
        // dd($request->groupFilter);
        $sub_filt = '('.implode(',', $request->filters).')';
        $sub_school_id = $this->subschid;

        DB::transaction(function () use ($request, $sub_school_id, $class_programme_id, $session_term_id, $sub_filt ) {
            if(count($request->filters) > 0) {
                DB::statement("UPDATE staff_subject st
                            JOIN class_descriptions cd ON st.class_description_id = cd.id
                            JOIN results_publishes rp ON rp.programme_class_id = cd.program_class_id
                            JOIN session_terms sess_term ON sess_term.id = st.session_term_id
                            AND st.session_term_id = rp.session_term_id
                            AND sess_term.sub_school_id = $sub_school_id
                            SET st.teacher_submit = 'no', rp.spa_publish = 'no'
                            WHERE cd.program_class_id = $class_programme_id and st.session_term_id = $session_term_id AND st.subject_id IN $sub_filt ");
            }

            if(count($request->groupFilter) > 0) {
                $group_sub = SubjectGroup::whereIn('id', $request->groupFilter)->get();
                foreach($group_sub as $grp) {
                    $update = StaffSubject::join('class_descriptions as cd', 'cd.id', 'staff_subject.class_description_id')
                                ->join('session_terms as sess_term', 'sess_term.id', 'staff_subject.session_term_id')
                                ->join('results_publishes as rp', function($join) {
                                    $join->on('rp.programme_class_id', 'cd.program_class_id');
                                    $join->on('staff_subject.session_term_id', 'rp.session_term_id');
                                })
                                ->where(['cd.program_class_id' => $class_programme_id, 'staff_subject.session_term_id' => $session_term_id,
                                        'sess_term.sub_school_id' => $sub_school_id])
                                ->whereIn('staff_subject.subject_id', json_decode($grp->subject_id, true))
                                ->update([
                                    'staff_subject.teacher_submit' => 'no',
                                    'rp.spa_publish' => 'no'
                                ]);
                }
            }
        });

         return response()->json(['status'=> true, 'message' => 'Broadsheet disaprove successfully']);
    }

    public function spa_calculate_all_term_cummulative(Request $request)
    {
        DB::transaction(function() use ($request) {
            $ses_term_id = $request->data[1]['session_term_id'];
            $prog_id = $request->data[1]['programme_id'];

            $subject_id_group_array= [];
            $total_group_point = 0;
            $total_group_unit = 0;

            $check_term = SessionTerm::where(['id' => $ses_term_id])->first();
            $session_id = $check_term->session_id;
            $first_term_sess_id = SessionTerm::where(['session_id' => $session_id, 'term_id' => 1, 'sub_school_id' => $this->subschid])->first()->id;
            $second_term_sess_id = SessionTerm::where(['session_id' => $session_id, 'term_id' => 2, 'sub_school_id' => $this->subschid])->first()->id;
            $third_term_sess_id = $check_term->id;

            $marks = DB::table('result_marks_configurations as rm')
                            ->join('divisions as d', 'rm.division_id', '=', 'd.id')
                            ->join('programmes as prog', 'prog.division_id', '=', 'd.id')
                            ->where(['rm.session_term_id' => $ses_term_id, 'prog.id' => $prog_id])->first();

            $data_for_class_position_calculator = [];
            $reg_collections = collect($request->data[0]['registrations']);

            foreach($reg_collections->chunk(200) as $chunk){
                foreach($chunk as $reg){
                    // $data_for_class_position_calculator[$reg['id']] = $reg['comp_average_score'];
                    StudentRegistration::where('id', $reg['id'])->update(
                        ['total_score' => $reg['sum_of_all_score'],
                        'student_average' => $reg['comp_average_score'],
                        'subjects_taken' => $reg['total_subjects'],
                        'obtained_point' => $reg['obtained_gpa_score'],
                        'obtainable_point' => $reg['obtainable_gpa_score']]);
                }
            }

            $class_position = position_calculator($data_for_class_position_calculator);
            // $class_position_collection = collect($class_position);

            foreach($reg_collections->chunk(200) as $chunk2){
                foreach($chunk2 as $reg){
                    $student_reg = StudentRegistration::where('id', $reg['id'])->first();

                    $class_arm_position = $this->generate_student_arm_position($student_reg->class_description_id, $student_reg->session_term_id);

                    $student_reg->overall_class_position = $class_position[$student_reg->id];
                    $student_reg->overall_arm_position = $class_arm_position[$student_reg->id];
                    $student_reg->save();
                }
            }

            // foreach($class_position_collection->chunk(200) as $chunk2){
            //     foreach($chunk2 as $key => $value){
            //         StudentRegistration::where('id', $key)->update(['overall_class_position' => $value]);
            //     }
            // }

            ResultsPublish::where('id', $request->data[0]['result_publish']['id'])->update(['spa_publish' => 'yes']);
        });

        return response()->json(['status'=> 'true', 'message' => 'Broadsheet publish successfully']);
    }

    private function generate_student_arm_position($class_desc_id, $sess_term_id)
    {
        $class_desc_array = [];
        $class_desc_registered =  StudentRegistration::join('class_descriptions as cd', 'student_registrations.class_description_id', 'cd.id')
                                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                                        ->join('divisions as div', 'div.id', 'c.division_id')
                                        ->select('student_registrations.*')
                                        ->where(['student_registrations.session_term_id' => $sess_term_id,
                                                'cd.id' => $class_desc_id, 'div.sub_school_id' => $this->subschid])
                                        ->get();
        foreach($class_desc_registered as $reg) {
            $class_desc_array[$reg->id] = $reg->student_average;
        }

        $class_arm_position = position_calculator($class_desc_array);

        return $class_arm_position;
    }

    private function generate_all_term_student_arm_position($class_desc_id, $sess_term_id)
    {
        $class_desc_array = [];
        $class_desc_registered =  StudentRegistration::join('class_descriptions as cd', 'student_registrations.class_description_id', 'cd.id')
                                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                                        ->join('divisions as div', 'div.id', 'c.division_id')
                                        ->select('student_registrations.*')
                                        ->where(['student_registrations.session_term_id' => $sess_term_id,
                                                'cd.id' => $class_desc_id, 'div.sub_school_id' => $this->subschid])
                                        ->get();
        foreach($class_desc_registered as $reg) {
            $class_desc_array[$reg->id] = $reg->all_term_average;
        }

        $class_arm_position = position_calculator($class_desc_array);

        return $class_arm_position;
    }


    public function generateResultComment(Request $request){
        // dd($request->all());
        $session_term_id = SessionTerm::where(['id' => $request->filter['session_term_id']])->first();
        $comments = CommentBank::with('CommentGrade')
            ->where('user_id', auth::user()->id)->get()->toArray();
            if(count($comments)==0){
                return response()->json(['message'=>'You have no comments in the bank']);
            }

        foreach($request['reg'] as $regs ){
            $student_score = $regs['student_average'];
            $student_average_psychomotor = $regs['aff_psy_domain'];
            $selected_comment = NULL;
            $student_comment = '';
            $student_gender = $regs['user']['sex'];

            if($session_term_id->term_id==3){
                $student_score = $regs['all_term_average'];
            }


            if ($session_term_id->term_id == 3) {
                $student_score = $regs['all_term_average'];
            }
            if($student_score) {
                $selected_comment = array_values(array_filter($comments, function($k) use ($student_score) {
                    return $student_score > $k['comment_grade']['min_score'] && $student_score < $k['comment_grade']['max_score'];
                }));

                if ($student_average_psychomotor > 0 && $student_average_psychomotor <= 2) {
                    $student_comment = $selected_comment[0]['0-2'];
                }

                if ($student_average_psychomotor >= 3 && $student_average_psychomotor <= 4) {
                    $student_comment = $selected_comment[0]['3-4'];
                }

                if ($student_average_psychomotor == 5) {
                    $student_comment = $selected_comment[0]['=5'];
                }

                $student_comment = getSentences($student_gender, $student_comment);
                if($request->type == 'class_teacher') {
                    StudentRegistration::where('id', $regs['id'])->update(['class_teachers_comment' => $student_comment]);
                }
                if($request->type == 'head_of_school') {
                    StudentRegistration::where('id', $regs['id'])->update(['hos_comment' => $student_comment]);
                }
            }
        }
        return response()->json(['message' => 'Comments generated successfully'], 200);
    }

    private function getNextClassDescId($class_desc_id, $prog_id)
    {
        $currentclass  = ClassDescription::join('program_class as pc', 'pc.id', 'class_descriptions.program_class_id')
                                    ->join('classes as cls', 'cls.id', 'pc.class_id')
                                    ->select('cls.order', 'class_descriptions.arm_name')
                                    ->where('class_descriptions.id', $class_desc_id)
                                    ->first();
        if ($currentclass) {
            $nextclassorder= $currentclass->order + 1;

            $next_class_desc_id = DB::table('class_descriptions as cd')
                                        ->join('program_class', 'cd.program_class_id', 'program_class.id')
                                        ->join('classes as cls', 'cls.id', 'program_class.class_id')
                                        ->join('divisions as div', 'div.id', 'cls.division_id')
                                        ->select('cd.id')
                                        ->where(['div.sub_school_id' => $this->subschid,
                                                    'cls.order'=> $nextclassorder, 'program_class.program_id' => $prog_id,
                                                    'cd.arm_name' => $currentclass->arm_name])
                                        ->first();
            return $next_class_desc_id->id ?? NULL;
        }
    }
}
