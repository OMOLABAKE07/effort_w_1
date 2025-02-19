<?php

namespace App\Http\Controllers\App\Quiz;

use App\Tenant\Role;
use Inertia\Inertia;
use App\Tenant\Classes;
use App\Tenant\Quiz\Quiz;
use App\Tenant\ClassTeacher;
use App\Tenant\StaffSubject;
use Illuminate\Http\Request;
use App\Tenant\ProgrammeClass;
use App\Tenant\Quiz\QuizCategory;
use App\Tenant\Quiz\QuizQuestion;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Redirect;

class CreateQuizController extends Controller
{
    //func to return create quiz page
    public function QuizIndex()
    {
        return Inertia::render('App/Quiz/Create/CreateQuiz');
    }

    /***************************************************************
     * function to get all classes
     */
    public function getAllClassTeacherClasses()
    {

        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $user = Auth::user();
        $classDescIDs = [];

        if ($user->hasRole('classteacher')) {
            $IDs = ClassTeacher::where('user_id', $user->id)->where('session_term_id', $ses_term->id)->select('class_description_id')->get()->toArray();
            foreach ($IDs as $key => $cdid) {
                array_push($classDescIDs, $cdid['class_description_id']);
            }
        }

        if ($user->hasRole('subject_teacher')) {
            $IDs = StaffSubject::where('user_id', $user->id)->where('session_term_id', $ses_term->id)->select('class_description_id')->get()->toArray();
            foreach ($IDs as $key => $cdid) {
                array_push($classDescIDs, $cdid['class_description_id']);
            }
        }

        $classDescIDs = array_unique($classDescIDs);

        if ($user->hasRole('classteacher') || $user->hasRole('subject_teacher')) {
            $classes = Classes::whereHas('programClass.myClassDescription.classTeacher', function (Builder $query) use ($ses_term) {
                $query->where('session_term_id', $ses_term->id);
                $query->where('user_id', Auth::user()->id);
            })
                ->orWhereHas('programClass.myClassDescription.staffSubjects', function (Builder $query) use ($ses_term) {
                    $query->where('session_term_id', $ses_term->id);
                    $query->where('user_id', Auth::user()->id);
                })
                ->whereHas('division', function (Builder $query) use ($subschid) {
                    $query->where('sub_school_id', $subschid);
                })
                ->whereHas('programClassNew.myClassDescription', function (Builder $query) use ($classDescIDs) {
                    $query->whereIn('id', $classDescIDs);
                })
                ->with(['programClassNew.myClassDescription.myClass.myProgramme' => function ($query) use ($classDescIDs) {
                    // })->with(['programClass.myClassDescription' => function ($query) use ($classDescIDs){
                    // $query->whereIn('class_description_id', $classDescIDs);
                }])->orderBy('id', 'asc')
                ->get();
        }

        // $user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])
        if ($user->hasPermissionTo('quiz.view.admin.features')) {
            $classes = Classes::whereHas('division', function (Builder $query) use ($subschid) {
                $query->where('sub_school_id', $subschid);
            })->with('programClassNew.myClassDescription.myClass.myProgramme')->orderBy('id', 'asc')->get();

            return $classes;
        }


        return $classes;
    }

    /**
     * function to get all admission
     */
    public function getAllAdmissions()
    {
        //  get admissions and store in variable
        $subschid = Cookie::get('current_sub_school');

        $all_admissions = DB::table('adm_admissions as adm')
            ->join('programmes as p', 'p.id', '=', 'adm.programme_id')
            ->join('sessions as s', 's.id', '=', 'adm.session_id')
            ->select('s.id as session_id', 'p.id as prog_id', 's.sesname', 'p.prog_name', 'adm.status', 'adm.id')
            ->where('adm.sub_school_id', $subschid);

        // $ses_term = getActiveTerm($subschid);
        // $all_admissions->where('session_id', $ses_term->session->id);

        return $all_admissions->orderBy('s.sesname')->get();
    }

    /**
     * function to get roles
     */
    public function getRoles()
    {

        $subschool_id = Cookie::get('current_sub_school');
        $roles = Role::where('sub_school_id', $subschool_id)->whereNotIn('name', ['student', 'parent', 'user', 'prospective'])->get();

        return $roles;
    }

    /**
     * Function to fetch all categories
     */
    public function getAllCategories()
    {
        $subschid = Cookie::get('current_sub_school');
        $categories = QuizCategory::where('sub_school_id', $subschid)->get();

        return $categories;
    }

    /**
     * function to create quiz
     */
    public function createQuiz(Request $request)
    {

        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);

        $request->validate([
            'applicable_to' => 'required',
            'application_data' => 'required',
            'category' => 'required',
            'closing_date' => 'required',
            'duration' => 'required',
            'title' => 'required',
            'enable_random' => 'required',
        ]);

        $quiz = Quiz::create([
            'title' => $request->input('title'),
            'quiz_category_id' => $request->input('category'),
            'duration' => $request->input('duration'),
            'session_term_id' => $ses_term->id,
            'created_by' => Auth::user()->id,
            'closing_date' => $request->input('closing_date'),
            'applicable_to' => $request->input('applicable_to'),
            'applicable_data' => json_encode($request->input('application_data')),
            'view_report' => $request->input('view_report'),
            'enable_random' => $request->input('enable_random'),
        ]);

        activity()
            ->withProperties($quiz)
            ->log('Created a New Quiz');
    }

    /**
     * function to update quiz
     */
    public function updateQuiz(Request $request)
    {

        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);

        $request->validate([
            'applicable_to' => 'required',
            'application_data' => 'required',
            'category' => 'required',
            'closing_date' => 'required',
            'duration' => 'required',
            'title' => 'required',
            'id' => 'required',
            'enable_random' => 'required',
        ]);

        $quiz = Quiz::where('id', $request->input('id'))->first();
        $quiz->title = $request->input('title');
        $quiz->quiz_category_id = $request->input('category');
        $quiz->duration = $request->input('duration');
        $quiz->closing_date = $request->input('closing_date');
        $quiz->applicable_to = $request->input('applicable_to');
        $quiz->applicable_data = json_encode($request->input('application_data'));
        $quiz->view_report = $request->input('view_report');
        $quiz->enable_random = $request->input('enable_random');

        activity()
            ->withProperties(['old' => $quiz->getOriginal(), 'new' => $quiz])
            ->log('Updated a quiz');

        $quiz->save();
    }

    /**
     * function to create quiz question
     */
    public function createQuizQuestion(Request $request)
    {

        $subschid = Cookie::get('current_sub_school');

        $request->validate([
            'question' => 'required',
            'options' => 'required',
            'quiz_style' => 'required',
            'quiz' => 'required',
            'mark' => 'required',
        ]);

        $quizQuestion = QuizQuestion::create([
            'quiz_id' => $request->input('quiz'),
            'quiz_style_id' => $request->input('quiz_style'),
            'question' => $request->input('question'),
            'mark' => $request->input('mark'),
            'options' => json_encode($request->input('options')),
        ]);

        activity()
            ->withProperties($quizQuestion)
            ->log('Created a new quiz question');
    }

    public function importQuizQuestion(Request $request)
    {
        // dd($request->id);

        $subschid = Cookie::get('current_sub_school');

        $question = QuizQuestion::where('quiz_id', $request->id)->delete();
        foreach ($request->all() as $key => $value) {
            // dd($value);
            if (is_array($value)) {
                foreach ($value as $key => $d) {
                    // dd(3);
                    $quizQuestion = QuizQuestion::firstOrCreate([
                        'quiz_id' => $request->id,
                        'quiz_style_id' => $d["quiz_style_id"],
                        'question' => $d["question"],
                        'mark' => $d["mark"],
                        'options' => $d["options"],
                    ]);
                    // dd($quizQuestion);
                    activity()
                        ->withProperties($quizQuestion)
                        ->log('Created a new quiz question');
                }
            }
        }
    }

    /**
     * function to update quiz question
     */
    public function updateQuizQuestion(Request $request)
    {

        $subschid = Cookie::get('current_sub_school');

        $request->validate([
            'question' => 'required',
            'options' => 'required',
            'quiz_style' => 'required',
            'quiz' => 'required',
            'id' => 'required',
            'mark' => 'required',
        ]);

        $question = QuizQuestion::where('id', $request->input('id'))->first();

        $question->quiz_style_id = $request->input('quiz_style');
        $question->question = $request->input('question');
        $question->mark = $request->input('mark');
        $question->options = json_encode($request->input('options'));

        activity()
            ->withProperties(['old' => $question->getOriginal(), 'new' => $question])
            ->log('Updated a quiz question');

        $question->save();
    }

    public function importQuiz(Request $request)
    {

        $quiz = Quiz::with(['user', 'questions', 'category', 'quizDuration'])
            ->where(['quiz_category_id' => $request->quiz_id, 'applicable_to' => $request->appl_to])->first();

        return $quiz;
    }


    public function getQuestions(Request $request)
    {
        // dd($request->all());
        $questions = QuizQuestion::with('style')
            ->select('quiz_questions.*')
            ->join('quizzes', 'quiz_questions.quiz_id', '=', 'quizzes.id')
            ->where(['quizzes.quiz_category_id' => $request->quiz_cat_id, 'quizzes.applicable_to' => $request->appl_to])
            ->where('quiz_questions.quiz_id', '!=', $request->quiz_id)
            ->groupBy('quiz_questions.question')
            ->with(['quiz', 'style'])
            ->get();


        return $questions;
    }

    public function getAllQuestions(Request $request)
    {
        $questions = QuizQuestion::with('style')
            ->select('quiz_questions.*')
            ->join('quizzes', 'quiz_questions.quiz_id', '=', 'quizzes.id')
            ->where('quiz_questions.quiz_id', '!=', $request->quiz_id)
            ->groupBy('quiz_questions.question')
            ->with(['quiz', 'style'])
            ->get();

        return $questions;
    }

    public function getImportedQuestions(Request $request)
    {

        // dd($request->all());
        $questions = QuizQuestion::with('style')
            ->select('quiz_questions.*')
            ->join('quizzes', 'quiz_questions.quiz_id', '=', 'quizzes.id')
            ->where(['quizzes.quiz_category_id' => $request->quiz_cat_id, 'quizzes.applicable_to' => $request->appl_to, 'quiz_questions.quiz_id' => $request->quiz_id])
            ->with(['quiz', 'style'])
            ->get();

        // dd($questions);

        return $questions;
    }
}
