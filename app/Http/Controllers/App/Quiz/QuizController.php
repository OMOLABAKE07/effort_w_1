<?php

namespace App\Http\Controllers\App\Quiz;

use App\Events\QuizNotificationEvent;
use App\Http\Controllers\Controller;
use App\Tenant\Bursary\BursarySettings;
use App\Tenant\CourseRegistration;
use App\Tenant\Programme;
use App\Tenant\ProgrammeSubject;
use App\Tenant\Quiz\Quiz;
use App\Tenant\Quiz\QuizAnswer;
use App\Tenant\Quiz\QuizCategory;
use App\Tenant\Quiz\QuizDuration;
use App\Tenant\Quiz\QuizQuestion;
use App\Tenant\Quiz\QuizTimeSpent;
use App\Tenant\Result\Result;
use App\Tenant\Session;
use App\Tenant\SessionTerm;
use App\Tenant\StudentRegistration;
use App\Tenant\Subject;
use App\Tenant\SubSchool;
use App\Tenant\Term;
use App\Tenant\User;
use App\Tenant\UserRating;
use Carbon\Carbon;
use Hamcrest\Core\IsNot;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Cell\DataValidator;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class QuizController extends Controller
{
    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }

    //func to render quiz tiles
    public function quiz()
    {
        return Inertia::render('App/Quiz/Index');
    }
    /**
     * function to return quiz library page
     */
    public function library()
    {
        return Inertia::render('App/Quiz/Library/Index');
    }

    /**
     * function to return manage quiz page
     */
    public function manageQuiz($id)
    {
        $quiz = Quiz::where('id', $id)->first();

        if ($quiz) {
            return Inertia::render('App/Quiz/Create/ManageQuiz', ['id' => $id]);
        } else {
            return Redirect::route('quiz.admin.library');
        }
    }


    /**
     * function to return attempt quiz page
     */
    public function attempt($id)
    {
        $attempted = QuizDuration::where(['quiz_id' => $id, 'user_id' => Auth::user()->id])->first();
        if ($attempted) {
            return Inertia::render('App/Quiz/QuizList/Index');
        } else {
            $quiz = Quiz::where('id', $id)->first();
            if ($quiz) {
                return Inertia::render('App/Quiz/Attempt/Index', ['quiz' => $quiz]);
            } else {
            }
        }
    }

    public function print_breakdown(Request $request)
    {
        return Inertia::render('App/Quiz/Report/BreakDownPrint', [
            'currentexamined' => $request->currentexamined,
            'questioncount' => $request->questioncount,
            'totalMark' => $request->totalMark,
            'breakDown' => $request->breakDown,
            'correctAnswer' => $request->correctAnswer,
            'wrongAnswer' => $request->wrongAnswer
        ]);
    }

    /**
     * function to return started quiz page
     */
    public function started($id)
    {
        $user_id = Auth::user()->id;
        $quiz = Quiz::where('id', $id)->with(['questions.style', 'questions.answer' => function ($query) {
            $query->where('user_id', Auth::user()->id);
        }])
            ->with(['quizTimeSpent' => function ($query) {
                $query->where('user_id', Auth::user()->id);
            }])
            ->first();
        $quiz_answer_check = QuizDuration::where([
            ['user_id', '=', Auth::user()->id],
            ['quiz_id', '=', $id],
        ])->first();

        if ($quiz && !$quiz_answer_check) {
            return Inertia::render('App/Quiz/Attempt/Started', ['quizProp' => $quiz]);
        } else {
            return redirect()->to(url('/quiz/client/show-report/' . $quiz->id . '/' . $user_id));
        }
    }

    /**
     * function to return quiz report page for admin
     */
    public function report($id, $sess_term)
    {
        $quiz = Quiz::where('id', $id)->first();

        if ($quiz->applicable_to == 'returning') {
            $prog_id = json_decode($quiz->applicable_data, true)['program'];
            $div_id = Programme::where('id', $prog_id[0])->first()->division_id;
        } else {
            $prog_id = [null];
            $div_id = null;
        }

        $examined = QuizDuration::join('users as u', 'u.id', 'quiz_durations.user_id')
            ->leftjoin('quiz_time_spents as qd', 'qd.user_id', 'quiz_durations.user_id')
            ->leftjoin('quizzes as q', 'q.id', 'quiz_durations.quiz_id')
            ->select(
                'quiz_durations.quiz_id',
                'u.lname',
                'u.fname',
                'u.mname',
                'u.image',
                'q.session_term_id as sess_term',
                'u.user_id',
                'quiz_durations.user_id as examinee_id',
                'qd.minutes',
                'qd.seconds',
                'quiz_durations.time_started',
                'quiz_durations.score',
                'quiz_durations.time_ended'
            )
            ->groupBy('u.user_id')
            ->where(['quiz_durations.quiz_id' => $id, 'q.session_term_id' => $sess_term])->get();

        $question_count = QuizQuestion::where('quiz_id', $id)->count();
        $total_mark = QuizQuestion::where('quiz_id', $id)->sum('mark');
        return Inertia::render('App/Quiz/Report/Index', [
            'quizData' => $quiz,
            'examinedData' => $examined,
            'progId' => $prog_id,
            'questionCount' => $question_count,
            'divId' => $div_id,
            'totalMark' => round($total_mark)
        ]);
    }


    public function exportReport()
    {
        $quiz = Quiz::where('id', request()->quiz["id"])->first();
        // return($quiz);
        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!quiz2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator('QUiz Upload')
            ->setLastModifiedBy("Admin")
            ->setTitle("List of quiz report for")
            ->setSubject("quiz")
            ->setManager("8ukkjkii")
            ->setDescription("Generated Quiz School name")
            ->setKeywords("office 2007 openxml")
            ->setCategory("Downloaded Quiz format ");


        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:D7', 'James');     //  protect cell A1 to F7 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $sheet->getStyle('B8:D107')->getProtection()->setLocked(Protection::PROTECTION_PROTECTED);    //  make cell B8 to F107 (100) editable


        // Array containing different fomatting for cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];
        $sheet->getStyle('A2:D6')->applyFromArray($styleArray);     // set cells A2 to F7 to be bold by picking formatting from the style array


        $sheet->getStyle('A1:D1')->getFont();  //  set white font color for cell A1 to D1
        $sheet->getStyle('A1:D1')->getFill();           //  set solid background style for cell A1 to D1
        $sheet->getStyle('A1:D1')->getFill();       //  set red background color for cell A1 to F1
        $sheet->getStyle('A1:D4')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to F1

        $sheet->getRowDimension('1')->setRowHeight(30);            //  set row height for row 1                                                //  merge cells A1 to F1
        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('A1', 'Quiz Name' . $quiz->title);
        $sheet->mergeCells('A1:D1');                                                //  merge cells A2 to D2
        $sheet->mergeCells('A2:D2');                                                //  merge cells A2 to D2
        $sheet->mergeCells('A3:D3');                                                //  mege cells A3 to F3
        $sheet->setCellValue('A2', 'Applicable to:' . $quiz->applicable_to);                     //  set non editable data to merged cells starting from cell A3
        $sheet->mergeCells('A4:D4');                                                //  merge cells A4 to F4
        $sheet->setCellValue('A3', 'Session Term  :- ');           //  set non editable data to merged cells starting from cell A4
        //   $sheet->setCellValue('A3', 'Session Term  :- ' . $quiz->quiz_ses_term->session->sesname . ' ' . $quiz->quiz_ses_term->term->term_name);           //  set non editable data to merged cells starting from cell A4
        //   $sheet->setCellValue('A4', 'Quiz Categroy:- ' . $quiz->quiz_category->name);                  //  set non editable data to merged cells starting from cell A5
        $sheet->setCellValue('A4', 'Quiz Categroy:- ');                  //  set non editable data to merged cells starting from cell A5
        $sheet->setCellValue('A5', '');                                             //  set cell to be empty as a space starting from A6
        $sheet->setCellValue('A6', '#');                                            //  set cell A7 to hold serial number header
        $sheet->getColumnDimension('A')->setWidth(4);                               //  set column width for column A

        // auto generate serial numbers and fill into column A, starting from cell A8
        $number = 0;
        $allQuiz = request()->data;
        for ($cell = 0; $cell < count($allQuiz); $cell++) {
            $sheet->setCellValue('A' . ($cell + 7), $number += 1);
            $sheet->setCellValue('B' . ($cell + 7), $allQuiz[$cell]["userId"]);
            $sheet->setCellValue('C' . ($cell + 7), $allQuiz[$cell]["fullName"]);
            $sheet->setCellValue('D' . ($cell + 7), $allQuiz[$cell]["score"]);
        }


        $sheet->setCellValue('B6', 'Student ID');           //  set cell B7 to non editable header (Student ID)
        $sheet->getColumnDimension('B')->setWidth(17);      //  set column width for column B
        $sheet->setCellValue('C6', 'Full Name');           //  set cell C7 to non editable header (First Name)
        $sheet->getColumnDimension('C')->setWidth(40);      //  set column width for column C
        $sheet->setCellValue('D6', 'Score');            //  set cell D7 to non editable header (Last Name)
        $sheet->getColumnDimension('D')->setWidth(20);      //  set column width for column D

        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }

    /**
     * function to return quiz report page for who took quiz
     */
    public function show_report($quiz_id, $user_id)
    {
        $quiz = Quiz::where('id', $quiz_id)->first();

        $examined = QuizDuration::join('users as u', 'u.id', 'quiz_durations.user_id')
            ->leftjoin('quiz_time_spents as qd', 'qd.user_id', 'quiz_durations.user_id')
            ->select(
                'quiz_durations.quiz_id',
                'u.lname',
                'u.fname',
                'u.mname',
                'u.image',
                'u.user_id',
                'quiz_durations.user_id as examinee_id',
                'qd.minutes',
                'qd.seconds',
                'quiz_durations.time_started',
                'quiz_durations.score',
                'quiz_durations.time_ended'
            )
            ->where(['quiz_durations.quiz_id' => $quiz_id, 'quiz_durations.user_id' => $user_id, 'qd.quiz_id' => $quiz_id])->get();

        $question_count = QuizQuestion::where('quiz_id', $quiz_id)->count();
        $total_mark = QuizQuestion::where('quiz_id', $quiz_id)->sum('mark');

        return Inertia::render('App/Quiz/Attempt/ReportIndex', ['quizData' => $quiz, 'examinedData' => $examined, 'questionCount' => $question_count, 'totalMark' => round($total_mark)]);
    }

    /**
     * function to get all quiz
     */
    public function allQuiz(Request $request)
    {
        $user = Auth::user();
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $quizzes = Quiz::with(['questions', 'category', 'quizDuration'])->where('session_term_id', $request->input('filters.stid'));
        if ($user->hasRole('classteacher') || $user->hasRole('subject_teacher')) {
            $quizzes->where('created_by', $user->id);
        }
        if ($request->input('filters.cid') != '') {
            $quizzes->where('quiz_category_id', $request->input('filters.cid'));
        }

        if ($request->input('filters.search') != '') {
            $searchData = $request->input('filters.search');
            $quizzes->where('title', 'like', "%{$searchData}%");
        }

        $quizzes = $quizzes->paginate(10);

        $sum = 0;
        $totalParticipated = 0;
        foreach ($quizzes->items() as $key => $q) {
            $q->user = User::where('id', $q->created_by)->first();

            $avgRating = UserRating::where([['ratingable_id', $q->id], ['ratingable_type', 'App\Tenant\Quiz\Quiz']])->avg('score');
            if ($avgRating == null) {
                $q->avgRating = 0;
            } else {
                $q->avgRating = $avgRating;
                $sum += 1;
            }

            /////get toatal number of user supposed to take quiz
            if ($q->applicable_to == 'staff') {
                $staff = DB::table('users as u')
                    ->join('model_has_roles as mr', 'mr.model_id', '=', 'u.id')
                    ->select('u.*')
                    ->whereIn('mr.role_id', json_decode($q->applicable_data, true)['roles'])
                    ->count();
                $q->students = $staff;
            }
            if ($q->applicable_to == 'returning') {

                $student = StudentRegistration::where(['session_term_id' => $ses_term->id])
                    ->whereIn('class_description_id', json_decode($q->applicable_data, true)['classDescID'])
                    ->whereIn('programme_id', json_decode($q->applicable_data, true)['program'])
                    ->count();
                $q->students = $student;
            }
            if ($q->applicable_to == 'prospective') {
                $prospective = DB::table('adm_prospectives as ap')
                    ->whereIn('admission_batch_id', [json_decode($q->applicable_data, true)['applicationBatchID']])
                    ->count();
                $q->students = $prospective;
            }
        }

        foreach ($quizzes->items() as $key => $q) {
            $q->totalRating = $sum;
            $q->totalParticipated = $totalParticipated;
        }

        return $quizzes;
    }

    /**
     * function to get single quiz
     */
    public function getQuiz($id)
    {
        $quiz = Quiz::with(['user', 'questions', 'category', 'quizDuration'])->where('id', $id)->first();
        return $quiz;
    }

    public function submit_faulty_quiz_scores(Request $request)
    {
        DB::transaction(function () use ($request) {
            $quizzes = Quiz::where('session_term_id', $request->stid)->get();
            foreach ($quizzes as $key => $q) {
                $quizId = $q->id;
                /////get toatal number of user supposed to take quiz
                if ($q->applicable_to == 'staff') {
                    $staff = DB::table('users as u')
                        ->join('model_has_roles as mr', 'mr.model_id', '=', 'u.id')
                        ->join('staff as stf', 'u.id', 'stf.user_id')
                        ->select('u.*')
                        ->whereIn('mr.role_id', json_decode($q->applicable_data, true)['roles'])
                        ->get();
                    $students = $staff;
                }
                if ($q->applicable_to == 'returning') {

                    $student = StudentRegistration::where(['session_term_id' => $request->stid])
                        ->whereIn('class_description_id', json_decode($q->applicable_data, true)['classDescID'])
                        ->whereIn('programme_id', json_decode($q->applicable_data, true)['program'])
                        ->get();
                    $students = $student;
                }
                if ($q->applicable_to == 'prospective') {
                    $prospective = DB::table('adm_prospectives as ap')
                        ->whereIn('admission_batch_id', [json_decode($q->applicable_data, true)['applicationBatchID']])
                        ->get();
                    $students = $prospective;
                }
                foreach ($students as $key => $student) {
                    # code...
                    $quizAnswers = QuizAnswer::where('user_id', $student->user_id)->whereHas('quizQuestion', function (Builder $query) use ($quizId) {
                        $query->where('quiz_id', $quizId);
                    })->get();

                    $sum = 0;
                    foreach ($quizAnswers as $key => $a) {
                        if ($a->chosen_opton == $a->correct_opton) {
                            $mark = QuizQuestion::where('id', $a->quiz_question_id)->first();
                            $mark = (int)$mark->mark;
                            $sum += $mark;
                        }
                    }
                    $quiz = QuizDuration::firstOrNew([
                        'user_id' =>  $student->user_id,
                        'quiz_id' => $quizId
                    ]);
                    $quiz->time_started =  Carbon::now();
                    $quiz->time_ended =  Carbon::now();
                    $quiz->score =  $sum;
                    $quiz->save();
                }
            }
            $quizDetails = Quiz::where('id', $quizId)->first();

            activity()
                ->withProperties($quizDetails)
                ->log('Quiz completed');
        });
        return true;
    }


    /**
     * Get quiz question
     */
    public function getQuestions($id)
    {
        $questions = QuizQuestion::with(['quiz', 'style',])->where('quiz_id', $id)->get();
        return $questions;
    }

    /**
     * Function to delete question
     */
    public function deleteQuestion(Request $request)
    {

        $question = QuizQuestion::where('id', $request->get('id'))->delete();

        activity()
            ->withProperties($question)
            ->log('Deleted quiz question');
    }

    // public function deleteUncheckedQuestion(Request $request)
    // {
    //     foreach ($request->d as $key => $value) {
    //         if (is_array($value)) {
    //             foreach ($value as $key => $d) {
    //                 $question = QuizQuestion::where(['quiz_id' => $request->quiz_id, 'id' => $d["id"]])->delete();
    //             }
    //         }
    //     }
    //     if (empty($request->d)) {
    //         $question = QuizQuestion::where('quiz_id', $request->quiz_id)->delete();
    //     }

    //     $question = QuizQuestion::where('id', $request->get('id'))->delete();

    //     activity()
    //         ->withProperties($question)
    //         ->log('Deleted quiz question');
    // }

    //func manage quiz Status
    public function manage_status(Request $request)
    {
        $status = Quiz::where('id', $request->input('id'))->first();

        $status->update([
            'status' => $request->input('status')
        ]);

        broadcast(new QuizNotificationEvent($status));

        activity()
            ->log('Set quiz to ' . $request->input('status'));

        return true;
    }

    /**
     * funtion to save answer
     */
    public function saveAnswer(Request $request)
    {
        $options = json_decode($request->input('question.options'), true);
        $ans = '';
        $chosen_opt = '';

        foreach ($options as $key => $op) {
            if ($op['status'] == true) {
                $ans = $key;
            }
            if ($op['text'] == $request->text) {
                $chosen_opt = $key;
            }
        }
        $answer = QuizAnswer::where('quiz_question_id', $request->input('question.id'))->where('user_id', Auth::user()->id)->first();
        if ($answer) {
            $answer->quiz_question_id =  $request->input('question.id');
            $answer->user_id =  Auth::user()->id;
            $answer->chosen_opton =  $chosen_opt;
            $answer->correct_opton =  $ans;
            $answer->save();
        } else {
            $answer = new QuizAnswer;
            $answer->quiz_question_id =  $request->input('question.id');
            $answer->user_id =  Auth::user()->id;
            $answer->chosen_opton =  $chosen_opt;
            $answer->correct_opton =  $ans;
            $answer->save();
        }
    }

    /**
     * funtion to save time
     */
    public function saveTIme(Request $request)
    {
        $time = QuizTimeSpent::where('quiz_id', $request->input('id'))->where('user_id', Auth::user()->id)->first();
        $diffTime = Carbon::now()->diffInSeconds($request->input('start'));
        if ($time) {
            $time->quiz_id =  $request->input('id');
            $time->user_id =  Auth::user()->id;
            $time->minutes =  $time->minutes + gmdate('i', $diffTime);
            $time->seconds =  $time->seconds + gmdate('s', $diffTime);
            $time->save();
        } else {
            $time = new QuizTimeSpent;
            $time->quiz_id =  $request->input('id');
            $time->user_id =  Auth::user()->id;
            $time->minutes =  gmdate('i', $diffTime);
            $time->seconds =  gmdate('s', $diffTime);
            $time->save();
        }

        return [
            'seconds' => gmdate('s', $diffTime),
            'minutes' => gmdate('i', $diffTime),
        ];
    }

    /**
     * funtion to end exam
     */
    public function endExam(Request $request)
    {
        DB::transaction(function () use ($request) {
            $quizId = $request->input('id');
            $quizAnswers = QuizAnswer::where('user_id', Auth::user()->id)->whereHas('quizQuestion', function (Builder $query) use ($quizId) {
                $query->where('quiz_id', $quizId);
            })->get();

            $sum = 0;
            foreach ($quizAnswers as $key => $a) {
                if ($a->chosen_opton == $a->correct_opton) {
                    $mark = QuizQuestion::where('id', $a->quiz_question_id)->first();
                    $mark = $mark->mark;
                    $sum += $this->castToNumber($mark);
                }
            }

            $quiz = QuizDuration::firstOrNew([
                'user_id' =>  Auth::user()->id,
                'quiz_id' => $quizId
            ]);
            $quiz->time_started =  Carbon::parse($request->input('start'));
            $quiz->time_ended =  Carbon::parse($request->input('end'));
            $quiz->score =  $sum;
            $quiz->save();

            $quizDetails = Quiz::where('id', $request->input('id'))->first();

            activity()
                ->withProperties($quizDetails)
                ->log('Quiz completed');
        });
    }

    /**
     * get quiz for the quiz started page
     */
    public function quizForQuizStarted($id)
    {
        $quiz = Quiz::where('id', $id)->with(['questions.style', 'questions.answer' => function ($query) {
            $query->where('user_id', Auth::user()->id);
        }])
            ->with(['quizTimeSpent' => function ($query) {
                $query->where('user_id', Auth::user()->id);
            }])
            ->first();
        return $quiz;
    }

    /**
     * get quiz for the quiz score breakdown
     */
    public function score_breakdown($quiz, $id)
    {
        $breakdown = QuizAnswer::join('quiz_questions as qq', 'quiz_answers.quiz_question_id', 'qq.id')
            ->where(['qq.quiz_id' => $quiz, 'quiz_answers.user_id' => $id])->get();
        return $breakdown;
    }

    /**
     * CLEAR QUIZ SCORE FOR SINGLE STUDENT
     */
    public function clear_student_quiz_score(Request $request)
    {
        // dd($request->all());
        QuizTimeSpent::where(['quiz_id' => $request->quizId, 'user_id' => $request->userId])->delete();
        QuizDuration::where(['quiz_id' => $request->quizId, 'user_id' => $request->userId])->delete();

        $questions = QuizQuestion::where('quiz_id', $request->quizId)->get();
        foreach ($questions as $key => $q) {
            QuizAnswer::where(['quiz_question_id' => $q->id, 'user_id' => $request->userId])->delete();
        }

        return true;
    }

    public function clear_all_quiz_score(Request $request)
    {
        // dd($request->all());
        QuizTimeSpent::where('quiz_id', $request->quizId)->delete();
        QuizDuration::where('quiz_id', $request->quizId)->delete();

        $questions = QuizQuestion::where('quiz_id', $request->quizId)->get();
        foreach ($questions as $key => $q) {
            QuizAnswer::where(['quiz_question_id' => $q->id])->delete();
        }

        return true;
    }

    //func to get total average rating for quiz
    public function Stats(Request $request)
    {
        $user = Auth::user();
        $subschid = Cookie::get('current_sub_school');

        $quizzes = Quiz::with(['user', 'questions', 'category', 'quizDuration'])->where('session_term_id', $request->input('filters.stid'));
        if ($user->hasRole('classteacher') || $user->hasRole('subject_teacher')) {
            $quizzes->where('created_by', $user->id);
        }
        if ($request->input('filters.cid') != '') {
            $quizzes->where('quiz_category_id', $request->input('filters.cid'));
        }

        if ($request->input('filters.search') != '') {
            $searchData = $request->input('filters.search');
            $quizzes->where('title', 'like', "%{$searchData}%");
        }

        $quizzes = $quizzes->pluck('id')->toArray();

        $averageRate = UserRating::whereIn('ratingable_id', $quizzes)
            ->where('ratingable_type', 'App\Tenant\Quiz\Quiz')->avg('score');

        //get average participation
        $participation = QuizDuration::whereIn('quiz_id', $quizzes)->count();
        $totquiz = count($quizzes);
        if ($totquiz == 0) {
            $averageParticipation = $participation / 1;
        } else {
            $averageParticipation = $participation / $totquiz;
        }

        $quizCat = QuizCategory::where('sub_school_id', $subschid)->count();
        if ($quizCat == 0) {
            $quizCat = $totquiz / 1;
        } else {
            $quizCat = $totquiz / $quizCat;
        }

        return response()->json(['averageParticipation' => $averageParticipation, 'averageRate' => $averageRate, 'quizCat' => $quizCat]);
    }

    //  function to fetch subjects for score export
    public function fetch_subjects(Request $request)
    {
        $subjects = ProgrammeSubject::join('subjects as sbj', 'sbj.id', 'programme_subject.subject_id')
            ->select('programme_subject.*', 'sbj.subject_name')
            ->where('programme_subject.programme_id', $request->progId)
            ->get();

        return $subjects;
    }

    //  function to export quiz score to result
    public function export_quiz_score(Request $request)
    {
        //return $request->all();
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;          //  get subschool name
        $subject_id = $request->input('quizData.subjectID'); //21;
        $sess_term_id = $request->input('studentData.sess_term'); //2;
        $user_id = $request->input('studentData.examinee_id');
        $student = $request->input('studentData.fullname');
        $category = $request->input('quizData.category');
        $score = $request->input('quizData.score');
        $entity = $request->input('quizData.entity');
        $type = $request->input('quizData.type');
        $ca_type = $request->caType;
        $subject_name = Subject::where('id', $subject_id)->first()->subject_name;
        $quiz_cat = $category == 'exam' ? 'Exam' : 'C.A';
        $sessionterm = SessionTerm::where('id', $sess_term_id)->first();
        $session = Session::where('id', $sessionterm->session_id)->first()->sesname;
        $term = Term::where('id', $sessionterm->term_id)->first()->term_name;

        $course_reg_id = CourseRegistration::where([
            'subject_id' => $subject_id,
            'session_term_id' => $sess_term_id,
            'user_id' => $user_id
        ])->pluck('id')->first();

        if ($category == 'exam') {
            $test_ca_column = Result::where(['user_id' => $user_id, 'course_reg_id' => $course_reg_id])->first();

            if ($test_ca_column == null) {
                return response()->json(['data' => 'Upload or Export C.A score first before exporting Exam score!!'], 280);
            } else {
                $result = Result::firstOrNew([
                    'user_id' => $user_id,
                    'session_term_id' => $sess_term_id,
                    'course_reg_id' => $course_reg_id
                ]);
                $result->exam_score = $score;
                $result->save();
            }
        }

        if ($category ==  'ca') {
            $test_ca_column = Result::where(['user_id' => $user_id, 'course_reg_id' => $course_reg_id])->first();
            if ($test_ca_column == null) {
                $ca_type[$type]['entities'][$entity]['score'] = $score;
                $result = Result::firstOrNew([
                    'user_id' => $user_id,
                    'session_term_id' => $sess_term_id,
                    'course_reg_id' => $course_reg_id
                ]);
                $result->ca = json_encode($ca_type);
                $result->save();
            } else {
                $array = json_decode($test_ca_column->ca, true);
                $array[$type]['entities'][$entity]['score'] = $score;

                $result = Result::firstOrNew([
                    'user_id' => $user_id,
                    'session_term_id' => $sess_term_id,
                    'course_reg_id' => $course_reg_id
                ]);
                $result->ca = json_encode($array);
                $result->save();
            }
        }

        activity()
            ->performedOn($result)
            ->withProperties([
                'Student' => $student,
                'Quiz' => $request->quizTitle,
                'Subject' => $subject_name,
                'Category' => $quiz_cat,
                'Score' => $score
            ])
            ->log('Exported Quiz Score to Result at ' . $subschoolname . ' for ' . $session . ' - ' . $term);

        return true;
    }
    public function check_expired_quiz_date()
    {
        $quiz = Quiz::where('status', 'active')
            ->where('closing_date', '<', Carbon::now())
            ->update([
                'status' => 'inactive'
            ]);

        $duplicate_bursary_setup = BursarySettings::selectRaw('name, COUNT(id) as dup')
            ->where('sub_school_id', $this->subschid)
            ->groupBy(['name'])
            ->get();

        foreach ($duplicate_bursary_setup as $key => $value) {
            if ($value->dup > 1) {
                BursarySettings::where('name', $value->name)->first()->delete();
            }
        }

        return true;
    }

    function castToNumber($genericStringNumber)
    {
        return $genericStringNumber + 0;
    }
}
