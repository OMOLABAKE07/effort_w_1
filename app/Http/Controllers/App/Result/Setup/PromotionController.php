<?php

namespace App\Http\Controllers\App\Result\Setup;

use App\Subscription;
use App\Tenant\Classes;
use App\Tenant\Session;
use App\Tenant\Subject;
use App\Tenant\SessionTerm;
use Illuminate\Http\Request;
use App\Tenant\ClassDescription;
use Illuminate\Support\Facades\DB;
use App\Tenant\StudentRegistration;
use App\Http\Controllers\Controller;
use App\Tenant\Result\ResultPromotion;
use Illuminate\Support\Facades\Cookie;
use App\Http\Controllers\App\Result\ReportSheet\ReportSheetController;
use App\Tenant\Result\Result;

class PromotionController extends Controller
{
    private $subschid;

    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }

    //get sessions
    public function getSessions()
    {
        $sessions = Session::all();

        return $sessions;
    }

    //get promotion settings for the result setup homepage
    public function getPromotionConfig(Request $request)
    {

        if ($request->form['use_mark'] == 'no') {
            //get compulsory settings
            $compulsory = ResultPromotion::where(['session_id'=>$request->form['ses_id'],
                                                'program_id'=>$request->form['prog_id'],
                                                'subject_type'=>'compulsory'])
                                                ->first();
            $subjects = [];

            if ($compulsory) {
                if ($compulsory->subjects != null) {
                    $subject = json_decode($compulsory->subjects);
                    foreach ($subject as $key => $subj) {
                        $subj_id = Subject::where('id', $subj)->first();
                        array_push($subjects, $subj_id);
                    }
                    $compulsory->subjects = $subjects;
                }
            }

            //get elective settings
            $elective = ResultPromotion::where(['session_id'=>$request->form['ses_id'],
                                                'program_id'=>$request->form['prog_id'],
                                                'subject_type'=>'elective'])
                                                ->first();
            $subjects = [];

            if ($elective) {
                if ($elective->subjects != null) {
                    $subject = json_decode($elective->subjects);
                    foreach ($subject as $key => $subj) {
                        $subj_id = Subject::where('id', $subj)->first();
                        array_push($subjects, $subj_id);
                    }
                    $elective->subjects = $subjects;
                }
            }

            //get trade settings
            $trade = ResultPromotion::where(['session_id'=>$request->form['ses_id'],
                                                'program_id'=>$request->form['prog_id'],
                                                'subject_type'=>'trade'])
                                                ->first();
            $subjects = [];

            if ($trade) {
                if ($trade->subjects != null) {
                    $subject = json_decode($trade->subjects);
                    foreach ($subject as $key => $subj) {
                        $subj_id = Subject::where('id', $subj)->first();
                        array_push($subjects, $subj_id);
                    }
                    $trade->subjects = $subjects;
                }
            }
        return response()->json(['compulsory'=>$compulsory, 'elective'=>$elective, 'trade'=>$trade]);

        }elseif ($request->form['use_mark'] == 'yes') {
            //get cummulative mark settings
            $cummulative_mark = ResultPromotion::where(['session_id'=>$request->form['ses_id'],
                                                        'program_id'=>$request->form['prog_id'],
                                                        ['cummulative_mark','!=',null]
                                                        ])->first();
        }

        return response()->json(['cummulative_mark'=>$cummulative_mark]);


    }

    //search subject based on programme
    public function searchsubject(Request $request)
    {
        $curid = getActiveCurriculum();

        $subjects = DB::table('programme_subject as ps')
                            ->join('programmes as p', 'ps.programme_id','p.id')
                            ->join('subjects as s', 's.id','ps.subject_id')
                            ->where('s.curriculum_id', $curid->id)
                            ->where('p.id', $request->prog_id)
                            ->where('s.subject_name', 'like', "%$request->qry%")
                            ->select('s.*')
                            ->limit(5)->get();

        return $subjects;
    }

    //get promotion settings for edit view based on subject type
    public function getEditPromotion(Request $request)
    {
        $settings = ResultPromotion::where(['session_id'=>$request->ses_id,
                                            'program_id'=>$request->prog_id,
                                            'subject_type'=>$request->subj_type])
                                            ->first();
        $subjects = [];

        if ($settings) {
            if ($settings->subjects != null) {
                $subject = json_decode($settings->subjects);
                foreach ($subject as $key => $subj) {
                    $subj_id = Subject::where('id', $subj)->first();
                    array_push($subjects, $subj_id);
                }
                $settings->subjects = $subjects;
            }
        }

        return $settings;
    }

    //save promotion settings
    public function EditPromotion(Request $request)
    {
        $validatedData = $request->validate([
            'prog_id' => 'required',
            'ses_id' => 'required',
            'form.total_subj' => 'required',
            'form.pass_mark' => 'required',
        ]);
        if ($request->has('subject')) {

            //delete cummulative mark if it exists
            $cum_mark = ResultPromotion::where(['program_id'=> $request->prog_id, 'session_id' => $request->ses_id,
                                                ['cummulative_mark','!=', null ]])->first();

            if ($cum_mark) {
                $cum_mark->delete();
            }
            //create record in DB
            $subj_id = [];
            foreach ($request->input('subject') as $key => $subj) {
                array_push($subj_id, (int)$subj['id']);
            }

            //check if the total no of subjects is not more than the subjects selected
            if (count($subj_id) < $request->form['total_subj']) {
                return response()->json(['message' => 'Not enough subjects selected'], 422);
            }

            $settings = ResultPromotion::firstOrNew([
                'program_id' => $request->prog_id,
                'session_id' => $request->ses_id,
                'subject_type' => $request->subj_type,
            ]);
            $settings->total_subj = $request->form['total_subj'];
            $settings->pass_mark = $request->form['pass_mark'];
            $settings->subjects = json_encode($subj_id);
            $settings->save();
            return true;
        }
        else {
            return response()->json(['message' => 'No subject was selected'], 422);
        }
    }

    //save cummulative mark
    public function saveCummulative(Request $request)
    {
        $validatedData = $request->validate([
            'form.prog_id' => 'required',
            'form.ses_id' => 'required',
            'cummulative_mark' => 'required',
        ]);

        //delete settings if it exists
        $cum_mark = ResultPromotion::where(['program_id'=> $request->form['prog_id'], 'session_id' => $request->form['ses_id'],
                                            ['cummulative_mark', null]])->get();

        if ($cum_mark) {
            foreach ($cum_mark as $key => $cum) {
                $cum->delete();
            }
        }

        $settings = ResultPromotion::firstOrNew([
            'program_id' => $request->form['prog_id'],
            'session_id' => $request->form['ses_id'],
        ]);
        $settings->cummulative_mark = $request->cummulative_mark;
        $settings->save();


        return true;
    }

     //  function to get promotion list
     public function get_promotion_list(Request $request)
     {

         $ses_term = $request->session_term_id;
         $check_term = SessionTerm::where('id',$ses_term)->first();
         $prog_id = $request->progId;
         $class_id = $request->classId;
         $classIds = getClassIds($this->subschid);
         $statusz = in_array($class_id, $classIds) ? 'graduated' : 'promoted';

         //get promotion settings

         //for cummulative
         $cum_mark = ResultPromotion::where(['session_id'=>$check_term->session_id,
                                             'program_id'=>$prog_id,
                                             ['cummulative_mark','!=',null]
                                             ])->first();

         //for compulsory
         $compulsory = ResultPromotion::where(['session_id'=>$check_term->session_id,
                                             'program_id'=>$prog_id,
                                             'subject_type'=>'compulsory'
                                             ])->first();

         //for elective
         $elective = ResultPromotion::where(['session_id'=>$check_term->session_id,
                                             'program_id'=>$prog_id,
                                             'subject_type'=>'elective'
                                             ])->first();

         //for trade
         $trade = ResultPromotion::where(['session_id'=>$check_term->session_id,
                                             'program_id'=>$prog_id,
                                             'subject_type'=>'trade'
                                             ])->first();




         $marks = DB::table('result_marks_configurations as rm')
                     ->join('divisions as d', 'rm.division_id', '=', 'd.id')
                     ->join('programmes as prog', 'prog.division_id', '=', 'd.id')
                     ->where(['rm.session_term_id' => $ses_term, 'prog.id' => $prog_id])->first();


         $students = StudentRegistration::join('class_descriptions as cd', 'student_registrations.class_description_id', 'cd.id')
                                        ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
                                         ->where(['student_registrations.session_term_id' => $ses_term,
                                                  'student_registrations.programme_id' => $prog_id, 'pc.class_id' => $class_id])
                                         ->select('student_registrations.*')
                                         ->get();

         foreach($students as $student => $value){
             $student_result =  Result::join('course_registration as cr', 'cr.id', 'results.course_reg_id')
                                ->where('cr.student_reg_id', $value['id']);


             //check based on the promotion setting
             if($cum_mark){
                 $total_score = $student_result->sum('overall_third_term_total');
                 $obtainable_score = $student_result->count() * 100;
                 $obtainable_score ? $student_average = $total_score / $obtainable_score * 100: $student_average = 0;

                 if ($student_average < $cum_mark->cummulative_mark) {
                     $value->update([
                         'promotion_recommendation'=> 'not promoted'
                     ]);
                 } else {
                    $value->update([
                        'promotion_recommendation'=> $statusz
                    ]);
                 }

             }else{
                 $promotion_status = [];
                 //for compulsory settings
                 if ($compulsory) {
                     if ($compulsory->subjects != null) {
                         $num = 0;
                         $subject = json_decode($compulsory->subjects);
                         foreach ($subject as $key => $subj) {
                            $student_single_subject = Result::join('course_registration as cr', 'cr.id', 'results.course_reg_id')
                                        ->where(['cr.student_reg_id' => $value['id'], 'cr.subject_id' => $subj])->first();
                            if($student_single_subject->overall_third_term_total >= $compulsory->pass_mark) {
                                $num++;
                            }
                         }

                         if ($num >= $compulsory->total_subj) {
                             array_push($promotion_status, true);
                         }else{
                             array_push($promotion_status, false);
                         }
                     }
                 }

                 //for elective settings
                 if ($elective) {
                     if ($elective->subjects != null) {
                         $num = 0;
                         $subject = json_decode($elective->subjects);
                         foreach ($subject as $key => $subj) {
                            $student_single_subject = Result::join('course_registration as cr', 'cr.id', 'results.course_reg_id')
                                        ->where(['cr.student_reg_id' => $value['id'], 'cr.subject_id' => $subj])->first();
                            if($student_single_subject->overall_third_term_total >= $elective->pass_mark) {
                                $num++;
                            }
                         }

                         if ($num >= $elective->total_subj) {
                             array_push($promotion_status, true);
                         }else{
                             array_push($promotion_status, false);
                         }


                     }

                 }

                 //for trade settings
                 if ($trade) {
                     if ($trade->subjects != null) {
                         $num = 0;
                         $subject = json_decode($trade->subjects);
                         foreach ($subject as $key => $subj) {
                            $student_single_subject = Result::join('course_registration as cr', 'cr.id', 'results.course_reg_id')
                                        ->where(['cr.student_reg_id' => $value['id'], 'cr.subject_id' => $subj])->first();
                            if($student_single_subject->overall_third_term_total >= $trade->pass_mark) {
                                $num++;
                            }
                         }

                         if ($num >= $trade->total_subj) {
                             array_push($promotion_status, true);
                         }else{
                             array_push($promotion_status, false);
                         }
                     }

                 }

                 //recommend based on performance
                 if (in_array(false, $promotion_status)) {
                     $value->update([
                         'promotion_recommendation'=> 'not promoted'
                     ]);
                 }else{
                    $value->update([
                        'promotion_recommendation'=> $statusz
                    ]);
                 }
             }
         }
     }

     //function to edit promotion status for a student
     public function edit_promotion(Request $request)
     {
         $reg = StudentRegistration::findOrFail($request->input('reg.id'));
         $reg->update([
             'promotion_recommendation'=> $request->input('status'),
         ]);

         return $request->input('status');
     }

     //func to use recommendation
     public function use_recommendation(Request $request)
     {

         //get current session
         $cur_ses = SessionTerm::findOrFail($request->input('filter.session_term_id'));

         //check if next session has been created
         $next_ses = $cur_ses->session_id + 1;

         $next_ses_term = SessionTerm::where(['session_id'=>$next_ses, 'term_id'=>1, 'sub_school_id' => $this->subschid])->first();

        //check if next term exists and create it if its hasnt
         if (!$next_ses_term) {
            $next_ses_term = SessionTerm::create([
                'session_id'=> $next_ses,
                'term_id'=> 1,
                'status'=> 'inactive',
                'sub_school_id'=> $this->subschid,
            ]);
        }

        //check if subscription has been created and create if it hasnt
        $subscription = Subscription::where([
            'sub_school_id' => $next_ses_term->sub_school_id,
            'tenant_id' => tenant('id'),
            'session_id' => $next_ses_term->session_id,
            'term_id' => $next_ses_term->term_id,
            // 'status' => 'active'
        ])
        ->with(['my_plans.plan', 'sessions', 'terms'])
        ->first();

        //create if it doesnt exist
        if (!$subscription) {
            //get previous subscription
            $prev_subscription = $subscription = Subscription::where([
                'sub_school_id' => $cur_ses->sub_school_id,
                'tenant_id' => tenant('id'),
                'session_id' => $cur_ses->session_id,
                'term_id' => $cur_ses->term_id,
            ])
            ->with(['my_plans.plan', 'sessions', 'terms'])
            ->first();

            $subscription =Subscription::create([
                'sub_school_id' => $prev_subscription->sub_school_id,
                'tenant_id' => tenant('id'),
                'session_id' => $next_ses_term->session_id,
                'term_id' => $next_ses_term->term_id,
                'plan_id' => $prev_subscription->plan_id,
                'discount' => $prev_subscription->discount,
                'agent_plan_id' => $prev_subscription->agent_plan_id,
                'amount' => $prev_subscription->amount,
                'previous_plan_id' => $prev_subscription->previous_plan_id,
                'status' => 'pending',
            ]);
        }


        $prev_reg = $request->reg;

        //register promoted students for next session term
        foreach ($request->input('nextclass') as $key => $class) {
            if ($class) {
                //getnext programme
                $prog = DB::table('class_descriptions as cd')
                            ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
                            ->join('classes as c', 'c.id','pc.class_id')
                            ->join('divisions as d', 'd.id','c.division_id')
                            ->where('cd.id', $class)
                            ->select('pc.program_id')
                            ->first();
                $stud_details = StudentRegistration::where('id', $prev_reg[$key]['id'])->first();
                $next_reg =StudentRegistration::firstOrNew([
                    'user_id' => $stud_details->user_id,
                    'session_term_id' => $next_ses_term->id,
                ]);
                $next_reg->study_mod_id = $stud_details->study_mod_id;
                $next_reg->curriculum_id = $stud_details->curriculum_id;
                $next_reg->programme_id = $prog->program_id;
                $next_reg->class_description_id = $class;
                $next_reg->bursary_payment_category_id = $stud_details->bursary_payment_category_id;
                $next_reg->save();

            }

        }
        return true;
     }

     //get next class of students
     public function next_class(Request $request)
     {
         $currentclass  = Classes::findOrFail($request->classId);
         if ($currentclass) {
             $nextclassorder= $currentclass->order + 1;

             $nextclass = DB::table('classes as c')
                            ->join('divisions as d', 'd.id', 'c.division_id')
                            ->where(['d.sub_school_id'=> $this->subschid, 'order'=> $nextclassorder])
                            ->select('c.id')
                            ->first();
            //  Classes::where('order', $nextclassorder)->firstOrFail();

             if ($nextclass) {
                $classDesc = DB::table('class_descriptions as cd')
                                ->join('program_class as pc', 'cd.program_class_id', 'pc.id')
                                ->join('programmes as p', 'p.id', 'pc.program_id')
                                ->join('classes as c', 'pc.class_id', 'c.id')
                                ->select('cd.*', 'c.class_name', 'p.prog_name')
                                ->where(['c.id' => $nextclass->id])
                                ->get();

                return $classDesc;
             }
         }
     }
}
