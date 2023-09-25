<?php

namespace App\Http\Controllers\App\HomeWork;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Tenant\Homework\Homework;
use App\Http\Controllers\Controller;
use App\Tenant\Homework\HomeworkAnswer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class AssessHomeworkController extends Controller
{
    /**
     * function to return assess homework page
     */
    public function assessHomeworkIndex($id)
    {
        $homework = Homework::where('id', $id)->first();

        $answers = DB::table('homework_answers as ha')
                        ->join('users as u', 'u.id', 'ha.user_id')
                        ->join('homework_questions as hq', 'hq.id', 'ha.homework_question_id')
                        ->join('homeworks as h', 'h.id',DB::raw($id))
                        ->leftJoin('student_registrations as sr', function ($join){
                            $join->on('sr.user_id', 'u.id');
                            $join->on('sr.session_term_id', 'h.session_term_id');
                        })
                        ->leftJoin('class_descriptions as cd', 'cd.id', 'sr.class_description_id')
                        ->leftJoin('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->leftJoin('classes as c', 'c.id', '=', 'pc.class_id')
                        ->select('u.*', 'c.class_name', 'cd.arm_name', 'h.applicable_to', 'h.id as h_id')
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
            return Inertia::render('App/HomeWork/Assess/Index', ['answers' => $answers]);
        } else {
            return Redirect::route('homework.admin.bank');
        }
        
    }

    //get single user page to assess
    public function assessHomework($user_id, $h_id)
    {
        $homework = DB::table('homeworks as h')
                        ->join('homework_questions as hq', 'hq.homework_id', 'h.id')
                        ->join('homework_answers as ha', 'ha.homework_question_id', 'hq.id')
                        ->where(['h.id'=>$h_id , 'ha.user_id'=>$user_id])
                        ->select('hq.*','ha.answer','ha.id as ha_id','ha.score')
                        ->get();
        
        return Inertia::render('App/HomeWork/Assess/AssessUser', ['homework' => $homework, 'h_id' => $h_id, 'user_id' => $user_id]);

    }

    //save score
    public function saveScore(Request $request)
    {
        // dd($request->all());
        $score= HomeworkAnswer::where('id', $request->input('id'))->first();

        $score->score = $request->input('score');
        $score->save();

        return true;
    }
    
    
    
    
    
    
    
    
    
    
    
    
}
