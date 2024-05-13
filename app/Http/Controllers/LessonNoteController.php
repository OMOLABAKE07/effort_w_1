<?php

namespace App\Http\Controllers;

use App\Tenant\StudentRegistration;
use App\Tenant\Week;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;

class LessonNoteController extends Controller
{
    private $subschid;

    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }

    public function Index()
    {
        $user_id = Auth::user()->id;
        $active_session_term = getActiveTerm($this->subschid);
        $active_session_term_id = $active_session_term->id;
        $term_id = $active_session_term->term->id;

        $registrations = DB::table('student_registrations as stg')
            ->join('class_descriptions as cd', 'cd.id', 'stg.class_description_id')
            ->join('program_class as pcl', 'pcl.id', 'cd.program_class_id')
            ->join('programmes as prog', 'prog.id', 'pcl.program_id')
            ->join('classes as cl', 'cl.id', 'pcl.class_id')
            ->where(['stg.user_id' => $user_id, 'stg.session_term_id' => $active_session_term_id])
            ->first();


        return Inertia::render(
            'App/StudentLessonNote/Index',
            [
                'termId' => $term_id,
                'userId' => $user_id,
                'progCode' => $registrations->prog_code,
                'className' => $registrations->class_name,
            ]
        );
    }

    public function teacher_index()
    {
        return Inertia::render('App/LessonNote/Teacher/Index');
    }

    public function subjectAssessment($subject_id, $class_prog_id)
    {
        $user_id = Auth::user()->id;
        $active_session_term = getActiveTerm($this->subschid);
        $active_session_term_id = $active_session_term->id;
        $term_id = $active_session_term->term->id;


        return Inertia::render(
            'App/StudentLessonNote/SubjectAssessment',
            [
                'userName' => Auth::user()->lname,
                'termId' => $term_id,
                'userId' => $user_id,
                'subId' => $subject_id,
                'classProgId' => $class_prog_id
            ]
        );
        // }
    }

    public function Lesson_note_content($scheme_of_work_id)
    {

        $user_id = Auth::user()->id;
        // dd($scheme_of_work_id);


        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])

            ->post('https://ogsera.ogunstate.gov.ng/api/lms/lesson_note/lesson_content/' . $scheme_of_work_id . "/" . $user_id);

        $api_response = $response->json();

        // dd($api_response['lessonNote']);
        // return $api_response;


        return Inertia::render(
            'App/StudentLessonNote/LessonNoteContent',
            [
                "content" => $api_response['content'],
                "lessonNote" => $api_response['lessonNote'],
                "user_id" => $api_response['user_id'],
                "lesson" => $api_response['lesson'],
                "scheme_of_work_id" => $api_response['schemeOfWorkId'],
            ]
        );
    }

    public function student_assessment()
    {
        // $user = Auth::user(); // Get the authenticated user

        return Inertia::render(
            'App/StudentLessonNote/StudentQuiz'
            // 'DigitalClass/StudentLessonNote/SubjectsAssessment', [
            //     'userName' => $user->lname,
            //     'subId' => $subId,
            // ]
        );
        // }
    }
    // public function student_assessment($scheme_of_work_id)
    // {
    //     // dd($subject_id,$scheme_of_work_id);
    //     $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
    //         ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
    //         ->select('quizzes.*', 'ln.id as lesson_id')
    //         ->where('sw.id', $scheme_of_work_id)
    //         ->with(['questions.style', 'questions.answer' => function ($query) {
    //             $query->where('user_id', Auth::user()->id);
    //         }])->first();
    //     $sub_id = DB::table('scheme_of_works')
    //         ->where('id', $scheme_of_work_id)
    //         ->first();


    //     return Inertia::render('DigitalClass/StudentLessonNote/StudentsQuiz', [
    //         'scheme_of_work_id' => $scheme_of_work_id,
    //         'quizProp' => $quiz,
    //         'sub_id' => $sub_id->subject_id
    //     ]);
    // }

    // public function end_exam()
    // {
    //     // $user = Auth::user(); // Get the authenticated user

    //     return Inertia::render(
    //         'App/StudentLessonNote/CompletedExam'
    //         // 'DigitalClass/StudentLessonNote/SubjectsAssessment', [
    //         //     'userName' => $user->lname,
    //         //     'subId' => $subId,
    //         // ]
    //     );
    //     // }
    // }



    // public function random_assessment($week_id)
    // {
    //     $user = Auth::user();

    //     $user_id = Auth::user()->id;
    //     $active_session_term = getActiveSessionTerm();
    //     $term_id = $active_session_term->term_id;

    //     $registrations = DB::table('registrations')
    //         ->where(['user_id' => $user_id, 'session_term_id' => $active_session_term->id])
    //         ->first();

    //     if ($registrations) {
    //         $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
    //             ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
    //             ->join('subjects as su', 'sw.subject_id', '=', 'su.id')
    //             ->join('class_programmes as cp', 'sw.class_programme_id', '=', 'cp.id')
    //             ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
    //             ->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
    //             // ->leftJoin('quiz_questions as qq', 'qq.quiz_id', '=', 'quizzes.id')
    //             // ->leftJoin('quiz_styles as qs', 'qs.id', '=', 'qq.quiz_style_id')
    //             // ->rightJoin('quiz_answers as qa', 'qa.quiz_question_id', '=', 'qq.id')
    //             ->select('quizzes.*', 'su.subject_name', 'sw.id as scheme_of_work_id', 'ln.id as lesson_id', 'sw.week_id')
    //             ->where('sw.week_id', $week_id)
    //             ->where('cs.id', $registrations->class_school_id)
    //             ->where('sw.term_id', $term_id)
    //             ->groupBY('su.id', 'sw.id')
    //             ->get();
    //         // $schemeOfWorkIds = $quiz->pluck('scheme_of_work_id')->toArray();

    //         $data = [];
    //         foreach ($quiz as $quizes) {
    //             $subjectData = [
    //                 'subject_name' => $quizes->subject_name,
    //                 'scheme_of_work_id' => $quizes->scheme_of_work_id,
    //                 'quizzes' => Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
    //                     ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
    //                     ->where('quizzes.status', 'active')
    //                     ->select('quizzes.*', 'ln.id as lesson_id', 'sw.week_id as week_id')
    //                     ->with(['questions.style', 'questions.answer' => function ($query) use ($user_id) {
    //                         $query->where('user_id', $user_id);
    //                     }])
    //                     ->where('sw.id', $quizes->scheme_of_work_id)
    //                     ->get(),
    //             ];

    //             $data[] = $subjectData;
    //         }
    //         $data2 = [];
    //         foreach ($data as $quizData) {
    //             foreach ($quizData['quizzes'] as $quiz) {
    //                 // foreach ($quiz as $quizes) {
    //                 //     $data2[] = $quizes;
    //                 // }
    //                 $data2[] = $quiz;
    //             }
    //         }

    //         // dd($data2);

    //         // dd($data2);

    //         $data3 = [];
    //         foreach ($data2 as $quizData2) {
    //             foreach ($quizData2['questions'] as $quizes) {
    //                 $data3[] = $quizes;
    //             }
    //             // $data3[] = $quizData2['questions'];
    //         }

    //         // dd($data3);



    //         return Inertia::render('DigitalClass/StudentLessonNote/RandomAssessment', [
    //             'userName' => $user->lname,
    //             'quizProp' => $data2,
    //             'quizQuestion' => $data3,
    //             'week_id' => $week_id,
    //         ]);
    //     }
    // }

    // public function attemptQuiz($week_id)
    // {

    //     // $attempted = QuizQuestion::where(['quiz_id' => $id])->first();
    //     // if ($attempted) {
    //     //     return Inertia::render('Quiz/Attempt/Index');
    //     // } else {
    //     $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')->where('sw.week_id', $week_id)
    //         ->select('sw.week_id as week_id')
    //         ->first();
    //     if ($quiz) {
    //         return Inertia::render('DigitalClass/StudentLessonNote/Attempt', [
    //             'week_id' => $quiz->week_id
    //         ]);
    //     } else {
    //     }
    //     // }

    // }

    // public function lessonContent(Request $request, $scheme_of_work_id)
    // {
    //     // $active_session_term = getActiveSessionTerm();

    //     $user = Auth::user();
    //     $user_id = $user->id;

    //     $lesson_note = DB::table('lesson_notes as ln')
    //         ->join('scheme_of_works as sw', 'ln.scheme_of_work_id', '=', 'sw.id')
    //         ->leftJoin('quizzes as qz', 'qz.scheme_of_work_id', '=', 'sw.id')

    //         ->select(
    //             'sw.topic',
    //             'sw.subtopic',
    //             'sw.subject_id',
    //             'sw.week_id',
    //             'qz.scheme_of_work_id as qz_scheme_id',
    //             'ln.*',
    //         )
    //         ->where('ln.scheme_of_work_id', $scheme_of_work_id)
    //         ->get();

    //     // return $lesson_note;

    //     // Decode the content JSON and access the URLs
    //     $content = json_decode($lesson_note[0]->content);
    //     if (is_object($content) && property_exists($content, 'word')) {
    //         $wordContent = $content->word;
    //     } else {
    //         // Use a default value if 'word' property is not present
    //         $wordContent = $content;
    //     }

    //     // Query to get lesson_not Id for Chat Forum
    //     $scheme_of_work = DB::table('scheme_of_works as schm')
    //         ->join('lesson_notes as ln', 'ln.scheme_of_work_id', '=', 'schm.id')
    //         ->where('ln.scheme_of_work_id', $scheme_of_work_id)
    //         ->select('ln.*', 'schm.*', 'ln.id as lesson_id')
    //         ->first();


    //     return Inertia::render('DigitalClass/StudentLessonNote/LessonNote', [
    //         'schemeOfWorkId' => $scheme_of_work_id,
    //         'lessonNote' => $lesson_note,
    //         'content' => $wordContent,
    //         'user_id' => $user_id,
    //         'lesson' => $scheme_of_work,
    //         'userName' => $user->lname,
    //         // 'analytics' => $lesson_analytics
    //     ]);
    // }

    // public function lessonAnalytic(Request $request)
    // {

    //     return Inertia::render('DigitalClass/StudentLessonNote/Analytics');
    // }

    // public function fetchAnalytic(Request $request)
    // {
    //     // return $request->all();
    //     $scheme_of_work_id = $request->input('scheme_id');
    //     $user = Auth::user();
    //     $user_id = $user->id;
    //     $active_session_term = getActiveSessionTerm();
    //     $term_id = $active_session_term->term_id;

    //     $current_scheme = SchemeOfWork::where('id', $scheme_of_work_id)->first();

    //     $registrations = DB::table('registrations')
    //         ->where(['user_id' => $user_id, 'session_term_id' => $active_session_term->id])
    //         ->first();

    //     if ($registrations) {
    //         $lesson_analytics = DB::table('scheme_of_works as schm')
    //             ->leftJoin('lesson_notes as ln', 'ln.scheme_of_work_id', 'schm.id')
    //             ->join('class_programmes as cp', 'cp.id', 'schm.class_programme_id')
    //             ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
    //             ->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
    //             ->leftJoin('reading_lesson_note_modes as rn', function ($q) use ($user_id) {
    //                 $q->on('rn.scheme_of_work_id', 'schm.id')
    //                     ->where('rn.user_id', $user_id);
    //             })
    //             ->select(
    //                 'schm.week_id',
    //                 DB::raw('count(rn.scheme_of_work_id) as note_read_count'),
    //                 DB::raw('count(CASE WHEN ln.content IS NOT NULL THEN 1 END) as content_count'),
    //             )
    //             ->where([
    //                 'schm.week_id' => $current_scheme->week_id,
    //                 'cs.id' => $registrations->class_school_id,
    //                 'schm.term_id' => $current_scheme->term_id,
    //                 'schm.subject_id' => $current_scheme->subject_id
    //             ])
    //             ->get();

    //         // dd($lesson_analytics);
    //         return $lesson_analytics;
    //     }
    // }

    // public function recordVisit(Request $request)
    // {
    //     $user_id = $request->input('user_id');
    //     $lesson_note_id = $request->input('lesson_note_id');
    //     $scheme_of_work_id = $request->input('scheme_of_work_id');
    //     // dd($lesson_note_id);

    //     $visitRecord = LessonNoteVisit::firstOrNew([
    //         'user_id' => $user_id,
    //         'scheme_of_work_id' => $scheme_of_work_id,
    //         'lesson_note_id' => $lesson_note_id,
    //     ]);

    //     // Increment the visit count
    //     $visitRecord->count++;

    //     // dd($visitRecord);
    //     $visitRecord->save();

    //     return response()->json(['message' => 'Visit recorded successfully']);
    // }


    // public function quizForQuizStarted($scheme_of_work_id)
    // {
    //     // dd($scheme_of_work_id);
    //     $quiz = Quiz::where('scheme_of_work_id', $scheme_of_work_id)->with(['questions.style', 'questions.answer' => function ($query) {
    //         $query->where('user_id', Auth::user()->id);
    //     }])->first();
    //     // dd($quiz);

    //     return $quiz;
    // }

    // public function quizForQuizRandom($week_id)
    // {
    //     $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
    //         ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
    //         ->select('quizzes.*', 'ln.id as lesson_id')
    //         ->where('sw.week_id', $week_id)
    //         ->with(['questions.style', 'questions.answer' => function ($query) {
    //             $query->where('user_id', Auth::user()->id);
    //         }])->first();

    //     $sub_id = DB::table('weeks')
    //         ->where('id', $week_id)
    //         ->first();


    //     return $quiz;
    // }

    // public function completedRandom(Request $request, $user_id)
    // {
    //     $quizIds = $request->input('quizIds');
    //     $quizIdsArray = explode(',', $quizIds);
    //     // dd($quizIdsArray);

    //     // dd($quizIdsArray);
    //     // Rest of your method...

    //     $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
    //         ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
    //         ->whereIn('quizzes.id', $quizIdsArray)
    //         ->get();
    //     // dd($quiz);


    //     // $examined = QuizTotalScore::join('users as u', 'u.id', 'quiz_total_scores.user_id')
    //     //     ->select(
    //     //         'quiz_total_scores.quiz_id',
    //     //         'quiz_total_scores.week_id',
    //     //         'u.lname',
    //     //         'u.fname',
    //     //         'u.mname',
    //     //         'u.image',
    //     //         'u.userid',
    //     //         'quiz_total_scores.user_id as examinee_id',
    //     //         'quiz_total_scores.score',
    //     //         'quiz_total_scores.total_correct_answer',
    //     //     )
    //     //     ->whereIn('quiz_total_scores.quiz_id', $quizIdsArray)
    //     //     ->where('quiz_total_scores.user_id', $user_id)
    //     //     ->where('quiz_total_scores.week_id', '!=', null)
    //     //     ->get();

    //     //     $examined = $examined[count($examined) - 1];
    //     //     // $examined = $examined->last();
    //     //     dd($examined);

    //     $examinedData = [];

    //     foreach ($quizIdsArray as $quizId) {
    //         $lastExamined = QuizTotalScore::join('users as u', 'u.id', 'quiz_total_scores.user_id')
    //             ->select(
    //                 'quiz_total_scores.quiz_id',
    //                 'quiz_total_scores.week_id',
    //                 'u.lname',
    //                 'u.fname',
    //                 'u.mname',
    //                 'u.image',
    //                 'u.userid',
    //                 'quiz_total_scores.user_id as examinee_id',
    //                 'quiz_total_scores.score',
    //                 'quiz_total_scores.total_correct_answer',
    //             )
    //             ->where('quiz_total_scores.quiz_id', $quizId)
    //             ->where('quiz_total_scores.user_id', $user_id)
    //             ->where('quiz_total_scores.week_id', '!=', null)
    //             ->latest('quiz_total_scores.created_at')
    //             ->first();

    //         if ($lastExamined) {
    //             $examinedData[] = $lastExamined;
    //         }
    //     }
    //     // dd($examinedData);

    //     $totalCorrectAnswerSum = array_sum(array_column($examinedData, 'total_correct_answer'));

    //     // dd($totalCorrectAnswerSum);
    //     // dd($examinedData);

    //     $question_count = QuizQuestion::whereIn('quiz_id', $quizIdsArray)->count();

    //     $total_mark = QuizQuestion::whereIn('quiz_id', $quizIdsArray)->sum('mark');
    //     // dd($total_mark);

    //     return Inertia::render('DigitalClass/StudentLessonNote/RandomCompleted', ['quizData' => $quiz, 'totalCorrectAnswerSum' => $totalCorrectAnswerSum, 'examinedData' => $examinedData, 'questionCount' => $question_count, 'totalMark' => round($total_mark)]);
    // }


    // public function completed($quiz_id, $user_id)
    // {
    //     $quiz = Quiz::join('scheme_of_works as sw', 'quizzes.scheme_of_work_id', '=', 'sw.id')
    //         ->join('lesson_notes as ln', 'ln.scheme_of_work_id', 'sw.id')
    //         ->where('quizzes.id', $quiz_id)->first();
    //     // dd($quiz);
    //     $examined = QuizTotalScore::join('users as u', 'u.id', 'quiz_total_scores.user_id')
    //         ->select(
    //             'quiz_total_scores.quiz_id',
    //             'quiz_total_scores.week_id',
    //             'u.lname',
    //             'u.fname',
    //             'u.mname',
    //             'u.image',
    //             'u.userid',
    //             'quiz_total_scores.user_id as examinee_id',
    //             'quiz_total_scores.score',
    //             'quiz_total_scores.total_correct_answer',

    //         )
    //         ->where([
    //             'quiz_total_scores.quiz_id' => $quiz_id,
    //             'quiz_total_scores.user_id' => $user_id,
    //             'quiz_total_scores.week_id' => null,
    //         ])
    //         ->get(); //->last();
    //     $examined = $examined[count($examined) - 1];

    //     $question_count = QuizQuestion::where('quiz_id', $quiz_id)->count();
    //     $total_mark = QuizQuestion::where('quiz_id', $quiz_id)->sum('mark');

    //     return Inertia::render('DigitalClass/StudentLessonNote/Completed', ['quizData' => $quiz, 'examinedData' => $examined, 'questionCount' => $question_count, 'totalMark' => round($total_mark)]);
    // }


    // public function endExam(Request $request)
    // {

    //     DB::transaction(function () use ($request) {
    //         $quizId = $request->input('id');
    //         $userId = Auth::user()->id;
    //         // Fetch the user's latest quiz attempt
    //         $latestAttempt = QuizTotalScore::where('user_id', $userId)
    //             ->where('quiz_id', $quizId)
    //             ->orderBy('created_at', 'desc')
    //             ->first();

    //         $quizAnswers = QuizAnswer::where('user_id', $userId)
    //             ->whereHas('quizQuestion', function (Builder $query) use ($quizId) {
    //                 $query->where('quiz_id', $quizId);
    //             })
    //             ->get();

    //         $sum = 0;
    //         $totalCorrectAnswer = 0;

    //         foreach ($quizAnswers as $key => $a) {
    //             if ($a->chosen_opton == $a->correct_opton) {
    //                 $mark = QuizQuestion::where('id', $a->quiz_question_id)->value('mark');
    //                 $sum += $this->castToNumber($mark);
    //                 $totalCorrectAnswer += 1;
    //             }
    //         }
    //         // dd($totalCorrectAnswer);

    //         // Create a new QuizTotalScore record for each attempt
    //         $quiz = new QuizTotalScore([
    //             'user_id' => $userId,
    //             'quiz_id' => $quizId,
    //             'total_correct_answer' => $totalCorrectAnswer,
    //             'score' => $sum,
    //             // 'week_id' => $week_id,
    //         ]);

    //         $quiz->save();

    //         $quizDetails = Quiz::where('id', $request->input('id'))->first();
    //     });
    // }

    // public function endExamRandom(Request $request)
    // {
    //     DB::transaction(function () use ($request) {
    //         $quizIds = $request->input('quiz_ids');
    //         $week_id = $request->input('week_id');
    //         // dd($week_id);
    //         $userId = Auth::user()->id;

    //         foreach ($quizIds as $quizId) {
    //             // Fetch the user's latest quiz attempt
    //             $latestAttempt = QuizTotalScore::where('user_id', $userId)
    //                 ->where('quiz_id', $quizId)
    //                 ->orderBy('created_at', 'desc')
    //                 ->first();

    //             $quizAnswers = QuizAnswer::where('user_id', $userId)
    //                 ->whereHas('quizQuestion', function (Builder $query) use ($quizId) {
    //                     $query->where('quiz_id', $quizId)->where('quiz_answers.week_id',  '!=', null);
    //                 })
    //                 ->get();

    //             $sum = 0;
    //             $totalCorrectAnswer = 0;

    //             foreach ($quizAnswers as $key => $a) {
    //                 if ($a->chosen_opton == $a->correct_opton) {
    //                     $mark = QuizQuestion::where('id', $a->quiz_question_id)->value('mark');
    //                     $sum += $this->castToNumber($mark);
    //                     $totalCorrectAnswer += 1;
    //                 }
    //             }
    //             // dd($totalCorrectAnswer);

    //             // Create a new QuizTotalScore record for each attempt
    //             $quiz = new QuizTotalScore([
    //                 'user_id' => $userId,
    //                 'quiz_id' => $quizId,
    //                 'week_id' => $week_id,
    //                 'total_correct_answer' => $totalCorrectAnswer,
    //                 'score' => $sum,
    //             ]);

    //             $quiz->save();
    //         }
    //         // Fetch quiz details if needed
    //         $quizDetails = Quiz::where('id', $quizId)->first();
    //     });
    // }

    // function castToNumber($genericStringNumber)
    // {
    //     return $genericStringNumber + 0;
    // }


    // public function saveAnswer(Request $request)
    // {
    //     $week_id = $request->input('week_id');
    //     $options = json_decode($request->input('question.options'), true);

    //     $ans = '';
    //     $chosen_opt = '';

    //     foreach ($options as $key => $op) {
    //         if ($op['status'] == true) {
    //             $ans = $key;
    //         }
    //         if ($op['text'] == $request->text) {
    //             $chosen_opt = $key;
    //         }
    //     }

    //     $answer = QuizAnswer::where('quiz_question_id', $request->input('question.id'))
    //         ->where('user_id', Auth::user()->id)
    //         ->firstOrNew();

    //     $answer->quiz_question_id = $request->input('question.id');
    //     $answer->user_id = Auth::user()->id;
    //     $answer->chosen_opton = $chosen_opt;
    //     $answer->correct_opton = $ans;
    //     $answer->week_id = $week_id;

    //     $answer->save();
    // }


    // public function getSubjectLesson($sub_id)
    // {
    //     // dd($sub_id);
    //     $user = Auth::user(); // Get the authenticated user
    //     $user_id = $user->id;
    //     $active_session_term = getActiveSessionTerm();
    //     $term_id = $active_session_term->term_id;
    //     $registrations = DB::table('registrations')
    //         ->where(['user_id' => $user_id, 'session_term_id' => $active_session_term->id])
    //         ->first();
    //     if ($registrations) {
    //         $lessons = DB::table('weeks as wk')
    //             ->leftJoin('scheme_of_works as sc', 'sc.week_id', '=', 'wk.id')
    //             ->leftJoin('lesson_notes as ln', 'ln.scheme_of_work_id', 'sc.id')
    //             ->leftJoin('quizzes as qz', 'qz.scheme_of_work_id', '=', 'sc.id')
    //             ->join('subjects as su', 'sc.subject_id', '=', 'su.id')
    //             ->join('class_programmes as cp', 'sc.class_programme_id', '=', 'cp.id')
    //             ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
    //             ->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
    //             ->select(
    //                 'wk.week_name',
    //                 'sc.topic',
    //                 'sc.subtopic',
    //                 'sc.learning_objective',
    //                 'su.subject_name',
    //                 'sc.id as scheme_of_work_id',
    //                 'ln.id as lesson_id',
    //                 'qz.scheme_of_work_id as qz_scheme_of_work_id'

    //             )
    //             ->where('sc.subject_id', $sub_id)
    //             ->where('cs.id', $registrations->class_school_id)
    //             ->where('sc.term_id', $term_id)
    //             ->orderBy('sc.week_id', 'asc')
    //             ->get();

    //         return response()->json($lessons);
    //     }
    // }

    // public function LessonNote(Request $request)
    // {
    //     // $weekId = $request->input('weekId');
    //     // dd($weekId);
    //     try {


    //         $user_id = Auth::user()->id;
    //         $sess_term = getActiveTerm($this->subschid);
    //         $active_session_term = $sess_term->id;
    //         // dd($active_session_term);
    //         // $active_session_term = getActiveSessionTerm();
    //         $term_id = $active_session_term;

    //         $registrations = DB::table('student_registrations')
    //             ->where(['user_id' => $user_id, 'session_term_id' => $active_session_term])
    //             ->first();

    //         if ($registrations) {
    //             $scheme_of_work = DB::table('scheme_of_works as schm')
    //                 ->leftJoin('lesson_notess as ln', 'ln.scheme_of_work_id', 'schm.id')
    //                 ->join('class_programmes as cp', 'cp.id', 'schm.class_programme_id')
    //                 ->join('class_descriptions as cd', 'cp.id', 'cd.class_programme_id')
    //                 ->join('class_schools as cs', 'cs.class_description_id', 'cd.id')
    //                 ->leftJoin('reading_lesson_note_modes as rn', function ($q) use ($user_id) {
    //                     $q->on('rn.scheme_of_work_id', 'schm.id')
    //                         ->where('rn.user_id', $user_id);
    //                 })
    //                 ->leftJoin('quizzes as qz', function ($q) use ($user_id) {
    //                     $q->on('qz.scheme_of_work_id', 'schm.id')
    //                         ->join('quiz_total_scores as qt', 'qt.quiz_id', 'qz.id')
    //                         ->where('qt.user_id', $user_id)
    //                         ->where('qz.status', 'active');
    //                 })
    //                 ->leftJoin('quizzes as qzs', function ($q) {
    //                     $q->on('qzs.scheme_of_work_id', 'schm.id')
    //                         ->where('qzs.status', 'active');
    //                 })
    //                 ->leftJoin('subjects as subj', 'subj.id', 'schm.subject_id')
    //                 ->select(
    //                     'schm.topic',
    //                     'schm.subtopic',
    //                     'schm.id as scheme_of_work_id',
    //                     'subj.subject_name',
    //                     'subj.id',
    //                     'ln.content',
    //                     DB::raw('count(rn.scheme_of_work_id) as note_read_count'),
    //                     DB::raw('count(DISTINCT schm.topic_reference_id) as total_topics'),
    //                     DB::raw('count(schm.subtopic) as total_subtopic'),
    //                     DB::raw('count(DISTINCT qzs.id) as total_assessment'),
    //                     DB::raw('count(DISTINCT qz.id) as taken_assessment'),
    //                     DB::raw('count(DISTINCT CASE WHEN ln.content IS NOT NULL THEN ln.id ELSE NULL END) as content_count'),
    //                     // DB::raw('count(CASE WHEN ln.content IS NOT NULL THEN 1 END) as content_count'),
    //                 )
    //                 ->where([
    //                     // 'schm.week_id' => $week_id,
    //                     'cs.id' => $registrations->class_school_id,
    //                     'schm.term_id' => $term_id
    //                 ])
    //                 ->groupBy('subj.id')
    //                 ->orderByRaw('ISNULL(ln.content), subj.subject_name ASC')
    //                 ->get();

    //             // dd($scheme_of_work);
    //             return $scheme_of_work;
    //         }
    //     } catch (\Exception $e) {
    //         return $e->getMessage();
    //     }
    // }

    // public function fetchWeek()
    // {
    //     // dd(123);
    //     $data = Week::all();
    //     // dd($weeks);
    //     return $data;
    // }


    // public function saveReadingMode(Request $request)
    // {
    //     $user_id = $request->input('user_id');
    //     $lesson_note_id = $request->input('lesson_note_id');
    //     $scheme_of_work_id = $request->input('scheme_of_work_id');

    //     // Save the reading mode to the database
    //     $readingMode = ReadingLessonNoteMode::where([
    //         'user_id' => $user_id,
    //         'scheme_of_work_id' => $scheme_of_work_id,
    //         'lesson_note_id' => $lesson_note_id,
    //     ])->first();
    //     if (is_null($readingMode)) {
    //         $request->validate([
    //             'readingMode' => 'required|in:Yes,No',
    //         ]);
    //         $saved =  ReadingLessonNoteMode::create([
    //             'user_id' => $user_id,
    //             'scheme_of_work_id' => $scheme_of_work_id,
    //             'lesson_note_id' => $lesson_note_id,
    //             'reading_mode' => $request->input('readingMode'),

    //         ]);
    //         return response()->json(['status' => true, 'message' => 'Reading mode saved successfully'], 200);
    //     } else {
    //         return response()->json(['status' => false], 500);
    //     }
    // }


    // public function saveRating(Request $request)
    // {

    //     // Get the user ID from the authenticated user
    //     $user = Auth::user();
    //     $user_id = Auth::user()->id;
    //     // Check if the user_type_id is 4
    //     if ($user->user_type_id !== 4) {
    //         return response()->json(['message' => 'You do not have permission to save the rating.'], 403);
    //     }


    //     // Save the rating to the database
    //     LessonNoteRating::updateOrCreate(
    //         [
    //             'user_id' => $user_id,
    //             'scheme_of_work_id' => $request->input('scheme_of_work_id'),
    //             'lesson_note_id' => $request->input('lesson_note_Id'),
    //         ],
    //         ['rating_value' => $request->input('rating_value')]
    //     );

    //     return response()->json(['message' => 'Rating saved successfully']);
    // }

    // public function getRating(Request $request)
    // {
    //     // Get the user ID from the authenticated user
    //     $user_id = Auth::user()->id;

    //     // Get the rating from the database
    //     $rating = LessonNoteRating::where('user_id', $user_id)
    //         ->where('scheme_of_work_id', $request->input('scheme_of_work_id'))
    //         ->where('lesson_note_id', $request->input('lesson_note_Id'))
    //         ->first();

    //     return response()->json(['rating' => $rating]);
    // }

    // public function getIntereaction(Request $request)
    // {
    //     // dd($request->input('lesson_note_Id'));
    //     // Get the user ID from the authenticated user
    //     $user_id = Auth::user()->id;

    //     // Get the rating from the database
    //     $classInteractionCount = ForumChat::where('sender_id', $user_id)
    //         ->where('chatable_id', $request->input('lesson_note_Id'))
    //         ->select('message')
    //         ->count();
    //     // dd($classInteraction);
    //     return response()->json(['classInteractionCount' => $classInteractionCount]);
    // }
}
