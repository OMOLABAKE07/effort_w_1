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
use App\Tenant\Quiz\QuizStyle;
use App\Tenant\SubSchool;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Protection;

class CreateQuizController extends Controller
{
    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }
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

    public function getSubject(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        // dd($ses_term);

        // $categories_id = $request->categories_id;
        $user = Auth::user();
        // $subschid = Cookie::get('current_sub_school');


        if ($user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])) {

            $allSubjects = DB::table('programme_subject as prog_subj')
                ->join('subjects as subj', 'subj.id', 'prog_subj.subject_id')
                ->groupBy('prog_subj.subject_id')
                ->select(
                    'prog_subj.*',
                    'subj.subject_name as subject_name',
                    'subj.id as subject_id'
                )
                // ->distinct()
                ->orderBy('subj.subject_name')
                ->get();
        } else if (($user->is_admin == null) && $user->hasRole('subject_teacher')) {
            $teacher_id = $user->id;
            $allSubjects = DB::table('programme_subject as prog_subj')
                ->join('subjects as subj', 'subj.id', 'prog_subj.subject_id')
                ->join('staff_subject as stf_subj', 'stf_subj.subject_id', 'subj.id')
                ->where('stf_subj.user_id', $teacher_id)
                ->where('stf_subj.session_term_id', $ses_term->id)
                ->groupBy('prog_subj.subject_id')
                ->select(
                    'prog_subj.*',
                    'subj.subject_name as subject_name',
                    'subj.id as subject_id'
                )
                ->distinct()
                ->orderBy('subj.subject_name')
                ->get();
        }

        return $allSubjects;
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
        // $questions = QuizQuestion::with('style')
        //     ->select('quiz_questions.*')
        //     ->join('quizzes', 'quiz_questions.quiz_id', '=', 'quizzes.id')
        //     ->where(['quizzes.quiz_category_id' => $request->quiz_cat_id, 'quizzes.applicable_to' => $request->appl_to])
        //     ->where('quiz_questions.quiz_id', '!=', $request->quiz_id)
        //     ->groupBy('quiz_questions.question')
        //     ->with(['quiz', 'style'])
        //     ->get();


        // return $questions;


        $allQuestionsQuery = QuizQuestion::join('quizzes', 'quiz_questions.quiz_id', '=', 'quizzes.id')
            // ->where('quiz_questions.quiz_id', '!=', $request->quiz_id)
            ->groupBy('quiz_questions.question')
            ->with(['quiz', 'style']);
        if ($request->has('subject_id') && $request->subject_id != '') {
            $allQuestionsQuery->where('quiz_questions.subject_id', $request->subject_id);
        }

        $questions = $allQuestionsQuery->get();

        // Return the results as JSON
        return response()->json($questions);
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


    public function downloadQuizQuestionsInExcelFormat(Request $request)
    {
        $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
            'quiz_style_id' => 'required|exists:quiz_styles,id,sub_school_id,' . $this->subschid . ',status,active',
            'session_term_id' => 'nullable|exists:session_terms,id',
            'category_id' => 'nullable|exists:quiz_categories,id',
            'subject_id' => 'nullable|exists:subjects,id',
            'sub_school_id' => 'required|exists:sub_schools,id',
        ]);

        $quiz = Quiz::findOrFail($request->quiz_id);
        $style = QuizStyle::where('id', $request->quiz_style_id)
            ->where('sub_school_id', $this->subschid)
            ->where('status', 'active')
            ->firstOrFail();

        $subschool = SubSchool::findOrFail($this->subschid);
        $ses_term = getActiveTerm($this->subschid);
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;

        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();
        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!" . $subschool->sub_sch_name . "2#");

        $spreadsheet->getProperties()
            ->setCreator($subschool->sub_sch_name . ' Quiz Upload')
            ->setLastModifiedBy($subschool->sub_sch_name . " Admin")
            ->setTitle("Quiz Questions for " . $ses_term_name)
            ->setSubject("quiz questions")
            ->setDescription("Generated Quiz Questions for " . $subschool->sub_sch_name)
            ->setKeywords("office 2007 openxml " . $subschool->sub_sch_name . " Quiz Questions")
            ->setCategory("Uploadable Quiz Question format");

        $sheet = $spreadsheet->getActiveSheet();
        $isMultipleChoice = in_array(strtolower($style->name), ['multiple choice (tiles)', 'multiple choice (list)', 'multiple choice (shapes)']);
        $headerRowCount = 6;
        $maxRows = 106;

        // Lock headers, unlock data rows
        $sheet->protectCells($isMultipleChoice ? 'A1:H6' : 'A1:F6', 'James');
        $sheet->getProtection()->setSheet(true);
        $sheet->getStyle($isMultipleChoice ? 'A7:H' . $maxRows : 'A7:F' . $maxRows)
            ->getProtection()
            ->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);

        // Hide meta columns
        $sheet->getColumnDimension('J')->setVisible(false);
        $sheet->getColumnDimension('K')->setVisible(false);

        // Column Headers
        $sheet->setCellValue('A7', 'S/N');
        $sheet->getColumnDimension('A')->setWidth(4);
        $sheet->setCellValue('B7', 'Question Texts');
        $sheet->getColumnDimension('B')->setWidth(30);

        if ($isMultipleChoice) {
            $sheet->setCellValue('C7', 'Option A');
            $sheet->getColumnDimension('C')->setWidth(20);
            $sheet->setCellValue('D7', 'Option B');
            $sheet->getColumnDimension('D')->setWidth(20);
            $sheet->setCellValue('E7', 'Option C');
            $sheet->getColumnDimension('E')->setWidth(20);
            $sheet->setCellValue('F7', 'Option D');
            $sheet->getColumnDimension('F')->setWidth(20);
            $sheet->setCellValue('G7', 'Correct Answer');
            $sheet->getColumnDimension('G')->setWidth(15);
            $sheet->setCellValue('H7', 'Obtainable Mark');
            $sheet->getColumnDimension('H')->setWidth(18);

            $sheet->getStyle('A7:H7')->applyFromArray(['font' => ['bold' => true]]);
        } else {
            $sheet->setCellValue('C7', 'Option 1');
            $sheet->getColumnDimension('C')->setWidth(15);
            $sheet->setCellValue('D7', 'Option 2');
            $sheet->getColumnDimension('D')->setWidth(15);
            $sheet->setCellValue('E7', 'Correct Answer');
            $sheet->getColumnDimension('E')->setWidth(15);
            $sheet->setCellValue('F7', 'Obtainable Mark');
            $sheet->getColumnDimension('F')->setWidth(18);

            $sheet->getStyle('A7:F7')->applyFromArray(['font' => ['bold' => true]]);
        }

        // Auto-fill S/N
        for ($row = 8; $row <= $maxRows; $row++) {
            $sheet->setCellValue('A' . $row, $row - 7);
        }

        // Data Validation for Correct Answer
        $correctCol = $isMultipleChoice ? 'G' : 'E';
        $correctValues = $isMultipleChoice ? '"A,B,C,D"' : '"TRUE,FALSE"';

        for ($row = 8; $row <= $maxRows; $row++) {
            $validation = $sheet->getCell($correctCol . $row)->getDataValidation();
            $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
            $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
            $validation->setAllowBlank(false);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setErrorTitle('Correct Answer Error');
            $validation->setError('Value is not in the list.');
            $validation->setPromptTitle('Pick from list');
            $validation->setPrompt('Please pick a value from the drop-down list.');
            $validation->setFormula1($correctValues);
        }

        // Header Info Rows (A1 to A6)
        $sheet->mergeCells('A1:' . ($isMultipleChoice ? 'H1' : 'F1'));
        $sheet->setCellValue('A1', 'This excel sheet can only accommodate 100 questions at a time. Download another worksheet to add more questions');
        $sheet->getStyle('A1')->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_WHITE);
        $sheet->getStyle('A1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('A1')->getFill()->getStartColor()->setARGB('FF0000');
        $sheet->getRowDimension('1')->setRowHeight(30);

        $sheet->mergeCells('A2:' . ($isMultipleChoice ? 'H2' : 'F2'));
        $sheet->setCellValue('A2', 'Quiz Questions for ' . $ses_term_name);
        $sheet->mergeCells('A3:' . ($isMultipleChoice ? 'H3' : 'F3'));
        $sheet->setCellValue('A3', 'Quiz: ' . $quiz->title);
        $sheet->mergeCells('A4:' . ($isMultipleChoice ? 'H4' : 'F4'));
        $sheet->setCellValue('A4', 'Session Term: ' . $ses_term_name);
        $sheet->mergeCells('A5:' . ($isMultipleChoice ? 'H5' : 'F5'));
        $sheet->setCellValue('A5', 'Quiz Style: ' . $style->name);
        $sheet->mergeCells('A6:' . ($isMultipleChoice ? 'H6' : 'F6'));
        $sheet->setCellValue('A6', '');

        $sheet->getStyle($isMultipleChoice ? 'A2:H5' : 'A2:F5')->applyFromArray([
            'font' => ['bold' => true]
        ]);

        // Hidden metadata
        $sheet->setCellValue('H1', $quiz->id);
        $sheet->setCellValue('H2', $style->id);
        $sheet->setCellValue('J1', $subschool->sub_sch_title);
        $sheet->setCellValue('J2', 'quiz');
        $sheet->setCellValue('K3', $quiz->id);
        $sheet->setCellValue('K4', $ses_term->id);
        $sheet->setCellValue('K5', $style->id);

        // Export as .xls
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xls($spreadsheet);
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . str_replace(' ', '-', strtolower($style->name)) . '.xls"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }


    public function uploadQuizQuestionsInExcelFormat(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $subschool = SubSchool::where('id', $subschid)->first();
        $subschoolTitle = $subschool ? $subschool->sub_sch_title : null;

        $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
            'quiz_style_id' => [
                'required',
                Rule::exists('quiz_styles', 'id')
                    ->where('sub_school_id', $request->sub_school_id)
                    ->where('status', 'active'),
            ],
            'session_term_id' => 'nullable|exists:session_terms,id',
            'category_id' => 'nullable|exists:quiz_categories,id',
            'subject_id' => 'nullable|exists:subjects,id',
            'sub_school_id' => 'required|exists:sub_schools,id',
            'file' => 'required|file',
        ]);

        try {
            $file = $request->file('file');

            // Try loading as Xlsx, fallback to Xls
            try {
                $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx');
                $reader->setReadDataOnly(true);
                $spreadsheet = $reader->load($file->getPathname());
            } catch (\Exception $e) {
                $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xls');
                $reader->setReadDataOnly(true);
                $spreadsheet = $reader->load($file->getPathname());
            }

            $sheet = $spreadsheet->getActiveSheet();
            $highestRow = $sheet->getHighestRow();

            $fileSubschoolTitle = $sheet->getCell('J1')->getValue();
            if ($fileSubschoolTitle && $fileSubschoolTitle !== $subschoolTitle) {
                return response()->json([
                    'error' => 'This file does not belong to ' . ($subschool->sub_sch_name ?? 'this school') . '. Try downloading the correct file.'
                ], 400);
            }

            $fileQuizStyleId = $sheet->getCell('H2')->getValue();
            if ($fileQuizStyleId != $request->quiz_style_id) {
                return response()->json(['message' => 'Uploaded file quiz style does not match the selected quiz style.'], 400);
            }

            $quizStyle = QuizStyle::find($request->quiz_style_id);
            $isMultipleChoice = in_array(strtolower($quizStyle->name), ['multiple choice (tiles)', 'multiple choice (list)', 'multiple choice (shapes)']);

            $questionsCreated = 0;
            for ($row = 8; $row <= $highestRow; $row++) {
                $questionText = trim($sheet->getCell('B' . $row)->getValue());
                if (empty($questionText)) {
                    continue; // Skip rows with no question text
                }

                $options = [];
                if ($isMultipleChoice) {
                    $optionA = trim($sheet->getCell('C' . $row)->getValue()) ?: null;
                    $optionB = trim($sheet->getCell('D' . $row)->getValue()) ?: null;
                    $optionC = trim($sheet->getCell('E' . $row)->getValue()) ?: null;
                    $optionD = trim($sheet->getCell('F' . $row)->getValue()) ?: null;
                    $correctAnswer = strtoupper(trim((string) $sheet->getCell('G' . $row)->getValue()));
                    $mark = trim($sheet->getCell('H' . $row)->getValue()) ?: 1;

                    $options = [
                        ['status' => $correctAnswer === 'A', 'text' => $optionA],
                        ['status' => $correctAnswer === 'B', 'text' => $optionB],
                        ['status' => $correctAnswer === 'C', 'text' => $optionC],
                        ['status' => $correctAnswer === 'D', 'text' => $optionD],
                    ];
                } else {
                    $rawAnswer = trim((string) $sheet->getCell('E' . $row)->getValue());
                    $mark = trim($sheet->getCell('F' . $row)->getValue()) ?: 1;

                    // Normalize and map correct answer, default to FALSE if invalid
                    $correctAnswer = strtoupper(trim($rawAnswer));
                    if ($correctAnswer === '1' || $correctAnswer === 'TRUE') {
                        $correctAnswer = 'TRUE';
                    } elseif ($correctAnswer === '0' || $correctAnswer === 'FALSE' || empty($rawAnswer)) {
                        $correctAnswer = 'FALSE';
                    } else {
                        dd("Skipping row $row: Invalid raw answer '$rawAnswer' normalized to '$correctAnswer'");
                        continue;
                    }

                    // Set options to match existing format
                    $options = [
                        ['status' => $correctAnswer === 'TRUE', 'text' => 'TRUE'],
                        ['status' => $correctAnswer === 'FALSE', 'text' => 'FALSE'],
                    ];
                    // Reverse only if correct answer is FALSE
                    if ($correctAnswer === 'FALSE') {
                        $options = array_reverse($options);
                    }
                }

                // Filter out null text values
                $options = array_filter($options, function ($option) {
                    return !is_null($option['text']) && $option['text'] !== '';
                });

                // Validate correct answer exists (accept any true status index)
                $statusArray = array_column($options, 'status');
                $correctIndex = array_search(true, $statusArray);
                if ($correctIndex === false && !empty($statusArray)) {
                    dd("Skipping row $row: No valid correct answer found, Options=" . json_encode($options), 'Status Array: ' . json_encode($statusArray));
                    continue; // Skip only if no true status exists
                }

                QuizQuestion::create([
                    'quiz_id' => $request->quiz_id,
                    'quiz_style_id' => $request->quiz_style_id,
                    'question' => '<p>' . $questionText . '</p>',
                    'options' => json_encode(array_values($options)),
                    'mark' => $mark,
                    'subject_id' => $request->sub_school_id, // Assuming sub_school_id is intended
                ]);

                $questionsCreated++;
            }

            return response()->json([
                'message' => "$questionsCreated question(s) uploaded successfully. " . ($highestRow - 8 - $questionsCreated) . " row(s) skipped due to incomplete data."
            ], 200);
        } catch (\Exception $e) {
            Log::error('PhpSpreadsheet error: ' . $e->getMessage());
            return response()->json(['message' => 'Invalid or corrupted Excel file: ' . $e->getMessage()], 400);
        }
    }
}
