<?php

namespace App\Http\Controllers\App\HomeWork;

use App\Tenant\Term;
use App\Tenant\User;
use Inertia\Inertia;
use App\Tenant\Rating;
use App\Tenant\Session;
use App\Tenant\Subject;
use App\Tenant\SubSchool;
use App\Tenant\SessionTerm;
use Illuminate\Http\Request;
use App\Tenant\Result\Result;
use App\Tenant\Homework\Homework;
use App\Tenant\CourseRegistration;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use App\Tenant\Homework\HomeworkAnswer;
use Illuminate\Support\Facades\Redirect;
use App\Tenant\Homework\HomeworkQuestion;

class HomeworkReportController extends Controller
{
    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }
    /**
     * function to return homework report page for who took homework
     */
    public function show_report($user_id, $homework_id) 
    { 
        $homework = Homework::where('id', $homework_id)->first(); 

        $examined = DB::table('homeworks as h')
                        ->join('homework_questions as hq', 'hq.homework_id', 'h.id')
                        ->join('homework_answers as ha', 'ha.homework_question_id', 'hq.id')
                        ->where(['h.id'=>$homework_id, 'ha.user_id'=>$user_id])
                        ->select('hq.*','ha.answer','ha.id as ha_id','ha.score','ha.user_id as examinee_id')
                        ->get();
        
        $question_count = HomeworkQuestion::where('homework_id', $homework_id)->count(); 
        $total_mark = HomeworkQuestion::where('homework_id', $homework_id)->sum('mark');        

        return Inertia::render('App/HomeWork/Attempt/ReportIndex', ['homeworkData' => $homework, 'examinedData' => $examined, 'questionCount' => $question_count, 'totalMark' => round($total_mark)]);
    }

    //func to get rating categories
    public function GetRatingCat()
    {
        $ratingCat = Rating::where('package_code', 'homework')->get();

        return $ratingCat;
    }

    //func to save rating for a homework
    public function SaveStudentRating(Request $request)
    {
        $class = Homework::find($request->input('homework_id'));
        foreach($request->input('rateCat') as $data){
            $ratings = $class->HomeworkRatings()
                    ->firstOrNew([
                        'user_id' => Auth::user()->id,
                        'rating_id' => $data['id'],
                    ]);
                    $ratings->score = $data['rate'];
            $ratings->save();
        }
    }

    /**
     * get homework for the homework score breakdown
     */
    public function score_breakdown($homework, $id)
    {
        $breakdown = DB::table('homeworks as h')
                        ->join('homework_questions as hq', 'hq.homework_id', 'h.id')
                        ->join('homework_answers as ha', 'ha.homework_question_id', 'hq.id')
                        ->where(['h.id'=>$homework , 'ha.user_id'=>$id])
                        ->select('hq.*','ha.answer','ha.id as ha_id','ha.score')
                        ->get();

        $user = User::where('id',$id)->first();

        $tot_score = DB::table('homeworks as h')
                                    ->join('homework_questions as hq', 'hq.homework_id', 'h.id')
                                    ->join('homework_answers as ha', 'ha.homework_question_id', 'hq.id')
                                    ->where(['h.id'=>$homework , 'ha.user_id'=>$id])
                                    ->sum('ha.score');

        return response()->json(['breakdown'=>$breakdown, 'user'=>$user, 'tot_score'=>$tot_score]);
    }

    /**
     * function to return admin homework report index page
     */
    public function HomeworkReportIndex($id)
    {
        $homework = Homework::where('id', $id)->first();
        $question_count = HomeworkQuestion::where('homework_id', $id)->count(); 
        $total_mark = HomeworkQuestion::where('homework_id', $id)->sum('mark');

        $answers = DB::table('homework_answers as ha')
                        ->join('users as u', 'u.id', 'ha.user_id')
                        ->join('homework_questions as hq', 'hq.id', 'ha.homework_question_id')
                        ->join('homeworks as h', 'h.id',DB::raw($id))
                        ->leftJoin('student_registrations as sr', function ($join){
                            $join->on('sr.user_id', 'u.id');
                            $join->on('sr.session_term_id', 'h.session_term_id');
                        })
                        ->leftJoin('class_descriptions as cd', 'cd.id', 'sr.class_description_id')
                        ->leftJoin('classes as c', 'c.id', 'cd.class_id')
                        ->select('u.*', 'c.class_name', 'cd.arm_name', 'h.applicable_to', 'h.id as h_id','h.title')
                        ->distinct()
                        ->get();

        foreach ($answers as $key => $ans) {
            $mark_status = false;
            $scores = DB::table('homework_answers as ha')
                        ->join('homework_questions as hq', 'hq.id', 'ha.homework_question_id')
                        ->join('homeworks as h', 'h.id', DB::raw($id))
                        ->where('ha.user_id', $ans->id)
                        ->select('ha.score')
                        ->get();

            $sum =  DB::table('homework_answers as ha')
                        ->join('homework_questions as hq', 'hq.id', 'ha.homework_question_id')
                        ->join('homeworks as h', 'h.id', DB::raw($id))
                        ->where('ha.user_id', $ans->id)
                        ->sum('ha.score');
            
            $count =  DB::table('homework_answers as ha')
                        ->join('homework_questions as hq', 'hq.id', 'ha.homework_question_id')
                        ->join('homeworks as h', 'h.id', DB::raw($id))
                        ->where('ha.user_id', $ans->id)
                        ->count();
            
            foreach ($scores as $key => $sc) {
                if ($sc->score == null) {
                    $mark_status = true;
                }
            }

            $ans->mark_status = $mark_status;
            $ans->sum = $sum;
            $ans->count = $count;
        }
        
        if($homework){
            return Inertia::render('App/HomeWork/Report/AdminReportIndex', ['answers' => $answers, 'total_mark'=>$total_mark, 'question_count'=>$question_count]);
        } else {
            return Redirect::route('homework.admin.bank');
        }
        
    }

    /**
     * function to return admin homework report index page
     */
    public function HomeworkExportReport($id)
    {
        $homework = Homework::where('id', $id)->first();
        $question_count = HomeworkQuestion::where('homework_id', $id)->count(); 
        $total_mark = HomeworkQuestion::where('homework_id', $id)->sum('mark');

        $answers = DB::table('homework_answers as ha')
                        ->join('users as u', 'u.id', 'ha.user_id')
                        ->join('homework_questions as hq', 'hq.id', 'ha.homework_question_id')
                        ->join('homeworks as h', 'h.id',DB::raw($id))
                        ->leftJoin('student_registrations as sr', function ($join){
                            $join->on('sr.user_id', 'u.id');
                            $join->on('sr.session_term_id', 'h.session_term_id');
                        })
                        ->leftJoin('class_descriptions as cd', 'cd.id', 'sr.class_description_id')
                        ->leftJoin('classes as c', 'c.id', 'cd.class_id')
                        ->select('u.*', 'c.class_name', 'cd.arm_name', 'h.applicable_to', 'h.id as h_id','h.title','sr.programme_id as progId',
                                    'sr.session_term_id as sess_term')
                        ->distinct()
                        ->get();

        foreach ($answers as $key => $ans) {
            $mark_status = false;
            $scores = DB::table('homework_answers as ha')
                        ->join('homework_questions as hq', 'hq.id', 'ha.homework_question_id')
                        ->join('homeworks as h', 'h.id', DB::raw($id))
                        ->where('ha.user_id', $ans->id)
                        ->select('ha.score')
                        ->get();

            $sum =  DB::table('homework_answers as ha')
                        ->join('homework_questions as hq', 'hq.id', 'ha.homework_question_id')
                        ->join('homeworks as h', 'h.id', DB::raw($id))
                        ->where('ha.user_id', $ans->id)
                        ->sum('ha.score');
            
            $count =  DB::table('homework_answers as ha')
                        ->join('homework_questions as hq', 'hq.id', 'ha.homework_question_id')
                        ->join('homeworks as h', 'h.id', DB::raw($id))
                        ->where('ha.user_id', $ans->id)
                        ->count();
            
            foreach ($scores as $key => $sc) {
                if ($sc->score == null) {
                    $mark_status = true;
                }
            }

            $ans->mark_status = $mark_status;
            $ans->sum = $sum;
            $ans->count = $count;
        }
        
        if($homework){
            return Inertia::render('App/HomeWork/Report/ExportReportIndex', ['answers' => $answers, 'total_mark'=>$total_mark, 'question_count'=>$question_count]);
        } else {
            return Redirect::route('homework.admin.bank');
        }
        
    }

    //  function to export homework score to result
    public function export_homework_score(Request $request)
    {
        //return $request->all();
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;          //  get subschool name
        $subject_id = $request->input('homeworkData.subjectID'); //21;
        $sess_term_id = $request->input('studentData.sess_term'); //2;
        $user_id = $request->input('studentData.id');
        $student = $request->input('studentData.fullname');
        $category = $request->input('homeworkData.category');
        $score = $request->input('homeworkData.score');
        $entity = $request->input('homeworkData.entity');
        $type = $request->input('homeworkData.type');
        $ca_type = $request->caType;
        $subject_name = Subject::where('id', $subject_id)->first()->subject_name;
        $homework_cat = $category == 'exam' ? 'Exam' : 'C.A';
        $sessionterm = SessionTerm::where('id', $sess_term_id)->first();
        $session = Session::where('id', $sessionterm->session_id)->first()->sesname;
        $term = Term::where('id', $sessionterm->term_id)->first()->term_name;
        
        $course_reg_id = CourseRegistration::where(['subject_id'=>$subject_id, 'session_term_id' => $sess_term_id,
                                                    'user_id' => $user_id])->pluck('id')->first();

        if($category == 'exam'){
            $test_ca_column = Result::where(['user_id' => $user_id, 'course_reg_id' => $course_reg_id])->first();

            if($test_ca_column == null)
            {
                return response()->json(['data' => 'Upload or Export C.A score first before exporting Exam score!!'], 280);
            }
            
            else{
                $result = Result::firstOrNew([
                    'user_id' => $user_id,
                    'session_term_id' => $sess_term_id,
                    'course_reg_id' => $course_reg_id
                ]);
                $result->exam_score = $score;
                $result->save(); 
            }
        }

        if ($category ==  'ca'){
            $test_ca_column = Result::where(['user_id' => $user_id, 'course_reg_id' => $course_reg_id])->first();
            if($test_ca_column == null)
            {
                $ca_type[$type]['entities'][$entity]['score'] = $score; 
                $result = Result::firstOrNew([
                    'user_id' => $user_id,
                    'session_term_id' => $sess_term_id,
                    'course_reg_id' => $course_reg_id
                ]);
                $result->ca = json_encode($ca_type);
                $result->save(); 
            }else{
                $array = json_decode($test_ca_column->ca, true);
                $array[$type]['entities'][$entity]['score'] = $score; 

                $result = Result::firstOrNew([
                    'user_id' => $user_id,
                    'session_term_id' => $sess_term_id,
                    'course_reg_id' => $course_reg_id
                ]);
                $result->ca = json_encode($array);
                // dd($score);
                $result->save(); 
            }
        }

        activity()
                ->performedOn($result)
                ->withProperties([
                    'Student' => $student,
                    'homework' => $request->homeworkTitle,
                    'Subject' => $subject_name,
                    'Category' => $homework_cat,
                    'Score' => $score
                ])
                ->log('Exported homework Score to Result at ' . $subschoolname . ' for ' . $session . ' - ' . $term);

        return true;
    }
}
