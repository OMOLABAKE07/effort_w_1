<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class LessonNoteController extends Controller
{
    //

    public function Index()
    {
        return Inertia::render('App/LessonNote/Index');
    }

    public function subjectAssessment()
    {
        // $user = Auth::user(); // Get the authenticated user

        return Inertia::render(
            'App/LessonNote/SubjectAssessment'
            // 'DigitalClass/StudentLessonNote/SubjectsAssessment', [
            //     'userName' => $user->lname,
            //     'subId' => $subId,
            // ]
        );
        // }
    }

    public function Lesson_note_content()
    {
        // $user = Auth::user(); // Get the authenticated user

        return Inertia::render(
            'App/LessonNote/LessonNoteContent'
            // 'DigitalClass/StudentLessonNote/SubjectsAssessment', [
            //     'userName' => $user->lname,
            //     'subId' => $subId,
            // ]
        );
        // }
    }

    public function student_assessment()
    {
        // $user = Auth::user(); // Get the authenticated user

        return Inertia::render(
            'App/LessonNote/StudentQuiz'
            // 'DigitalClass/StudentLessonNote/SubjectsAssessment', [
            //     'userName' => $user->lname,
            //     'subId' => $subId,
            // ]
        );
        // }
    }

    public function end_exam()
    {
        // $user = Auth::user(); // Get the authenticated user

        return Inertia::render(
            'App/LessonNote/CompletedExam'
            // 'DigitalClass/StudentLessonNote/SubjectsAssessment', [
            //     'userName' => $user->lname,
            //     'subId' => $subId,
            // ]
        );
        // }
    }
}
