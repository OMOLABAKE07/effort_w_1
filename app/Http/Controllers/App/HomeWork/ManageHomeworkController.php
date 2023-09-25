<?php

namespace App\Http\Controllers\App\HomeWork;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Tenant\Homework\Homework;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Redirect;
use App\Events\HomeworkNotificationEvent;
use App\Tenant\Homework\HomeworkQuestion;

class ManageHomeworkController extends Controller
{
    /**
     * function to return manage homework page
     */
    public function manageHomework($id)
    {
        $homework = Homework::where('id', $id)->first();

        if ($homework) {
            return Inertia::render('App/HomeWork/Create/ManageHomework', ['id' => $id]);
        } else {
            return Redirect::route('homework.admin.bank');
        }
    }

    /**
     * function to get single homework
     */
    public function getHomework($id)
    {
        $homework = Homework::with(['user', 'category', 'questions.answer'])->where('id', $id)->first();
        return $homework;
    }

    /**
     * Get homework question
     */
    public function getQuestions($id)
    {
        $questions = HomeworkQuestion::with(['homework'])->where('homework_id', $id)->get();
        return $questions;
    }

    //func manage homework Status
    public function manage_status(Request $request)
    {
        $status = Homework::where('id', $request->input('id'))->first();

        $status->update([
            'status' => $request->input('status')
        ]);

        // if ($request->input('status') == 'active') {
        broadcast(new HomeworkNotificationEvent($status));
        // }

        activity()
            ->log('Set homework to ' . $request->input('status'));

        return true;
    }

    /**
     * function to create homework question
     */
    public function createHomeworkQuestion(Request $request)
    {

        $subschid = Cookie::get('current_sub_school');

        $request->validate([
            'question' => 'required',
            'homework' => 'required',
            'mark' => 'required',
        ]);

        $homeworkQuestion = HomeworkQuestion::create([
            'homework_id' => $request->input('homework'),
            'question' => $request->input('question'),
            'mark' => $request->input('mark'),
        ]);

        activity()
            ->withProperties($homeworkQuestion)
            ->log('Created a new homework question');

        return true;
    }

    /**
     * function to update homework question
     */
    public function updateHomeworkQuestion(Request $request)
    {

        $subschid = Cookie::get('current_sub_school');

        $request->validate([
            'question' => 'required',
            'homework' => 'required',
            'id' => 'required',
            'mark' => 'required',
        ]);

        $question = HomeworkQuestion::where('id', $request->input('id'))->first();

        $question->question = $request->input('question');
        $question->mark = $request->input('mark');

        activity()
            ->withProperties(['old' => $question->getOriginal(), 'new' => $question])
            ->log('Updated a homework question');

        $question->save();
    }

    /**
     * Function to delete question
     */
    public function deleteQuestion(Request $request)
    {
        $question = HomeworkQuestion::where('id', $request->get('id'))->delete();

        activity()
            ->withProperties($question)
            ->log('Deleted homework question');
    }
}
