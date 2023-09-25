<?php

namespace App\Http\Controllers\App\Quiz;

use App\Http\Controllers\Controller;
use App\Tenant\Quiz\Quiz;
use App\Tenant\Staff;
use App\Tenant\StudentRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class QuizListController extends Controller
{
    //func to render quiz list page
    public function QuizListIndex()
    {
        return Inertia::render('App/Quiz/QuizList/Index');
        
    }

    //func to get new quiz
    public function getNewQuiz(Request $request)
    {
        // dd($request->all());
        $id =auth()->user()->id;
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $student = StudentRegistration::where(['user_id'=> $id, 'session_term_id'=>$ses_term->id ])->first();
        $staff = Staff::where('user_id', $id)->first();
        $prospective = DB::table('adm_prospectives as ap')
                            ->where('ap.user_id', $id)
                            ->whereNotIn('ap.user_id', DB::table('student_registrations as sr')->where('sr.user_id', $id)
                            ->pluck('sr.user_id')->toArray())
                            ->first(); 

        $roles = DB::table('model_has_roles as mr')
                    ->where('mr.model_id', $id)
                    ->pluck('mr.role_id')
                    ->toArray();

        $myQuizes = [];
        if ($staff) {
            $quiz = Quiz::join('users as u', 'u.id', '=', 'created_by')
                        ->select('quizzes.*', 'u.fname', 'u.lname', 'u.mname')
                        ->orderBy('updated_at','asc')
                        ->where(['applicable_to'=>'staff', 'status'=>'active'])
                        ->whereNotIn('quizzes.id', DB::table('quiz_durations as qd')->leftjoin('quizzes',function ($join) {
                            $join->on('qd.quiz_id','=','quizzes.id');
                        })
                        ->where(['qd.user_id'=> $id])
                        ->pluck('qd.quiz_id')
                        ->toArray())
                        ->get();

            foreach ($quiz as $key => $value) {
                $status = false;
                $sd = $value->applicable_data;
                $s = json_decode($sd);

                foreach ($roles as $key => $val) {
                    if (in_array($val, $s->roles)) {
                        $status = true;
                    } 
                }
                if($status){
                    array_push($myQuizes, $value);
               }
            }
        }

        else if ($student) {
            
            $quiz = Quiz::join('users as u', 'u.id', '=', 'created_by')
                        ->select('quizzes.*', 'u.fname', 'u.lname', 'u.mname')
                        ->orderBy('updated_at','asc')
                        ->where(['applicable_to'=>'returning', 'status'=>'active'])
                        ->whereNotIn('quizzes.id', DB::table('quiz_durations as qd')->leftjoin('quizzes',function ($join) {
                            $join->on('qd.quiz_id','=','quizzes.id');
                        })
                        ->where(['qd.user_id'=> $id])
                        ->pluck('qd.quiz_id')
                        ->toArray())
                        ->get();
            foreach ($quiz as $key => $value) {
                $sd = $value->applicable_data;
                $s = json_decode($sd);
                if (in_array($student->programme_id, $s->program) && in_array($student->class_description_id, $s->classDescID)) {
                    array_push($myQuizes, $value);
                }
            }
        } else if ($prospective) {
            $quiz = Quiz::join('users as u', 'u.id', '=', 'created_by')
                        ->select('quizzes.*', 'u.fname', 'u.lname', 'u.mname')
                        ->orderBy('updated_at','asc')
                        ->where(['applicable_to'=>'prospective', 'status'=>'active'])
                        ->whereNotIn('quizzes.id', DB::table('quiz_durations as qd')->leftjoin('quizzes',function ($join) {
                            $join->on('qd.quiz_id','=','quizzes.id');
                        })
                        ->where(['qd.user_id'=> $id])
                        ->pluck('qd.quiz_id')
                        ->toArray())
                        ->get();
            foreach ($quiz as $key => $value) {
                $sd = $value->applicable_data;
                $s = json_decode($sd);
                    array_push($myQuizes, $value);
            }
        }
        
        return $myQuizes;
        
    }

    //func to get new quiz
    public function getNewQuizzes(Request $request)
    {
        // dd($request->all());
        $id =auth()->user()->id;
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $student = StudentRegistration::where(['user_id'=> $id, 'session_term_id'=>$ses_term->id ])->first();
        $staff = Staff::where('user_id', $id)->first();
        $prospective = DB::table('adm_prospectives as ap')
                            ->where('ap.user_id', $id)
                            ->whereNotIn('ap.user_id', DB::table('student_registrations as sr')->where('sr.user_id', $id)
                            ->pluck('sr.user_id')->toArray())
                            ->first(); 

        $roles = DB::table('model_has_roles as mr')
                    ->where('mr.model_id', $id)
                    ->pluck('mr.role_id')
                    ->toArray();

        $myQuizes = [];
        if ($staff) {
            $quiz = Quiz::join('users as u', 'u.id', '=', 'created_by')
                        ->select('quizzes.*', 'u.fname', 'u.lname', 'u.mname')
                        ->orderBy('updated_at','asc')
                        ->where(['applicable_to'=>'staff', 'status'=>'active', 'session_term_id'=>$request->input('filters.sessionTermID')])
                        ->whereNotIn('quizzes.id', DB::table('quiz_durations as qd')->leftjoin('quizzes',function ($join) {
                            $join->on('qd.quiz_id','=','quizzes.id');
                        })
                        ->where(['qd.user_id'=> $id])
                        ->pluck('qd.quiz_id')
                        ->toArray())
                        ->get();

            foreach ($quiz as $key => $value) {
                $status = false;
                $sd = $value->applicable_data;
                $s = json_decode($sd);

                foreach ($roles as $key => $val) {
                    if (in_array($val, $s->roles)) {
                        $status = true;
                    } 
                }
                if($status){
                    array_push($myQuizes, $value);
               }
            }
        }

        else if ($student) {
            
            $quiz = Quiz::join('users as u', 'u.id', '=', 'created_by')
                        ->select('quizzes.*', 'u.fname', 'u.lname', 'u.mname')
                        ->orderBy('updated_at','asc')
                        ->where(['applicable_to'=>'returning', 'status'=>'active', 'session_term_id'=>$request->input('filters.sessionTermID')])
                        ->whereNotIn('quizzes.id', DB::table('quiz_durations as qd')->leftjoin('quizzes',function ($join) {
                            $join->on('qd.quiz_id','=','quizzes.id');
                        })
                        ->where(['qd.user_id'=> $id])
                        ->pluck('qd.quiz_id')
                        ->toArray())
                        ->get();
            foreach ($quiz as $key => $value) {
                $sd = $value->applicable_data;
                $s = json_decode($sd);
                // dd($s);
                if (in_array($student->programme_id, $s->program) && in_array($student->class_description_id, $s->classDescID)) {
                    array_push($myQuizes, $value);
                }
            }
        } else if ($prospective) {
            $quiz = Quiz::join('users as u', 'u.id', '=', 'created_by')
                        ->select('quizzes.*', 'u.fname', 'u.lname', 'u.mname')
                        ->orderBy('updated_at','asc')
                        ->where(['applicable_to'=>'prospective', 'status'=>'active', 'session_term_id'=>$request->input('filters.sessionTermID')])
                        ->whereNotIn('quizzes.id', DB::table('quiz_durations as qd')->leftjoin('quizzes',function ($join) {
                            $join->on('qd.quiz_id','=','quizzes.id');
                        })
                        ->where(['qd.user_id'=> $id])
                        ->pluck('qd.quiz_id')
                        ->toArray())
                        ->get();
            foreach ($quiz as $key => $value) {
                $sd = $value->applicable_data;
                $s = json_decode($sd);
                    array_push($myQuizes, $value);
            }
        }
        
        return $myQuizes;
        
    }

    //func to get quiz History
    public function getQuizHistory(Request $request)
    {
        $id =auth()->user()->id;
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        
        $student = StudentRegistration::where(['user_id'=> $id, 'session_term_id'=>$ses_term->id ])->first();
        $staff = Staff::where('user_id', $id)->first();
        $prospective = DB::table('adm_prospectives as ap')
                            ->where('ap.user_id', $id)->first();
        
        $myQuizes = [];
        if ($staff) {
            $quiz = Quiz::join('users as u', 'u.id', '=', 'created_by')
                        ->select('quizzes.*', 'u.fname', 'u.lname', 'u.mname')
                        ->orderBy('updated_at','asc')
                        ->where(['applicable_to'=>'staff', 'status'=>'active', 'session_term_id'=>$request->input('filters.sessionTermID')])
                        ->whereIn('quizzes.id', DB::table('quiz_durations as qd')->leftjoin('quizzes',function ($join) {
                            $join->on('qd.quiz_id','=','quizzes.id');
                        })
                        ->where(['qd.user_id'=> $id])
                        ->pluck('qd.quiz_id')
                        ->toArray())
                        ->get();
            foreach ($quiz as $key => $value) {
                $sd = $value->applicable_data;
                $s = json_decode($sd);
                    array_push($myQuizes, $value);
            }
        }

        else if ($student) {
            $quiz = Quiz::join('users as u', 'u.id', '=', 'created_by')
                        ->select('quizzes.*', 'u.fname', 'u.lname', 'u.mname')
                        ->orderBy('updated_at','asc')
                        ->where(['applicable_to'=>'returning', 'status'=>'active', 'session_term_id'=>$request->input('filters.sessionTermID')])
                        ->whereIn('quizzes.id', DB::table('quiz_durations as qd')->leftjoin('quizzes',function ($join) {
                            $join->on('qd.quiz_id','=','quizzes.id');
                        })
                        ->where(['qd.user_id'=> $id])
                        ->pluck('qd.quiz_id')
                        ->toArray())
                        ->get();
            foreach ($quiz as $key => $value) {
                $sd = $value->applicable_data;
                $s = json_decode($sd);
                if (in_array($student->programme_id, $s->program) && in_array($student->class_description_id, $s->classDescID)) {
                    array_push($myQuizes, $value);
                }
            }
        } else if ($prospective){
            $quiz = Quiz::join('users as u', 'u.id', '=', 'created_by')
                        ->select('quizzes.*', 'u.fname', 'u.lname', 'u.mname')
                        ->orderBy('updated_at','asc')
                        ->where(['applicable_to'=>'prospective', 'status'=>'active', 'session_term_id'=>$request->input('filters.sessionTermID')])
                        ->whereIn('quizzes.id', DB::table('quiz_durations as qd')->leftjoin('quizzes',function ($join) {
                            $join->on('qd.quiz_id','=','quizzes.id');
                        })
                        ->where(['qd.user_id'=> $id])
                        ->pluck('qd.quiz_id')
                        ->toArray())
                        ->get();
            foreach ($quiz as $key => $value) {
                $sd = $value->applicable_data;
                $s = json_decode($sd);
                    array_push($myQuizes, $value);
            }
        }
        
        return $myQuizes;
        
    }

}