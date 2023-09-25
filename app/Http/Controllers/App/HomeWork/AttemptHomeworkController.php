<?php

namespace App\Http\Controllers\App\HomeWork;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Tenant\Homework\Homework;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Tenant\Homework\HomeworkAnswer;

class AttemptHomeworkController extends Controller
{
    /**
     * function to return Homework instruction page
     */
    public function attempt($id)
    {
        $currentdate = date("Y/m/d");
        $attempted = Homework::where(['id'=> $id, ['closing_date','<', $currentdate]])->first();

        if ($attempted) {
            return Inertia::render('App/HomeWork/HomeworkList/Index');
        } else{
            $Homework = Homework::where('id', $id)->first();
            if ($Homework) {
                return Inertia::render('App/HomeWork/Attempt/Index', ['homework' => $Homework]);
            } 
        }
        
    }

    /**
     * function to return started Homework page
     */
    public function started($id)
    {
        $Homework = Homework::where('id', $id)->with(['questions.answer' => function ($query){
            $query->where('user_id', Auth::user()->id);
        }])
        ->first();

        if ($Homework) {
        return Inertia::render('App/HomeWork/Attempt/Started', ['homeworkProp' => $Homework]);
        } 
    }

    /**
     * funtion to save answer
     */
    public function saveAnswer(Request $request){
        
        $answer = HomeworkAnswer::where('homework_question_id', $request->input('question.id'))->where('user_id', Auth::user()->id)->first();
        if($answer){
            $answer->homework_question_id =  $request->input('question.id');
            $answer->user_id =  Auth::user()->id;
            $answer->answer =  $request->input('chosen');
            $answer->save();
        } else {
            $answer = new HomeworkAnswer;
            $answer->homework_question_id =  $request->input('question.id');
            $answer->user_id =  Auth::user()->id;
            $answer->answer =  $request->input('chosen');
            $answer->save();
        }
    }

    /**
     * get homework for the Homework started page
     */
    public function HomeworkForHomeworkStarted($id){
        $homework = Homework::where('id', $id)->with(['questions.answer' => function ($query){
            $query->where('user_id', Auth::user()->id);
        }])
        ->first();
        return $homework;
    }

    //get student answer
    public function getAnswer(Request $request, $id)
    {
        $user_id = Auth::user()->id;
        $answer = HomeworkAnswer::where(['homework_question_id'=> $id, 'user_id' => $user_id])->first();
        
        return $answer;
    }


}
