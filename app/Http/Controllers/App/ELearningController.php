<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Mail\SubjectTeacher;
use App\Tenant\ClassDescription;
use App\Tenant\CourseRegistration;
use App\Tenant\LessonNote;
use App\Tenant\LessonNoteSetup;
use App\Tenant\Programme;
use App\Tenant\Rating;
use App\Tenant\SchemeofWork;
use App\Tenant\SessionTerm;
use App\Tenant\StaffSubject;
use App\Tenant\Subject;
use App\Tenant\User;
use App\Tenant\UserMonitor;
use App\Tenant\UserRating;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;

class ELearningController extends Controller
{
    private $subschid;

    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }
    public function index()
    {
        return Inertia::render('App/E-Learning/Index');
    }

    public function classroom(Request $request)
    {
        $st = $request->get('st');
        $sow = $request->get('sow');
        $subschool_id = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschool_id);
        $term_id = $ses_term->term_id;
        // dd(3);
        // $term_id = SessionTerm::where('id', $request->get('stid'))->first()->term_id;

        $lesson = LessonNote::where([['staff_subject_id', $st], ['scheme_of_work_id', $sow]])
            ->with(['staffSubject.user', 'staffSubject.schemeOfWork' =>
            function ($query) use ($request, $subschool_id, $term_id) {
                $query->where([
                    ['subject_id', $request->get('sid')],
                    ['sub_school_id', $subschool_id],
                    ['classes_id', $request->get('cid')],
                    ['term_id', $term_id],
                    ['id', $request->get('sow')]
                ])
                    ->with('subject')->first();
            }])->first();
        return Inertia::render('App/E-Learning/Classroom/Index', ['lesson' => $lesson]);
    }

    public function viewContent(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $term_id = $ses_term->term_id;
        // dd($ses_term);
        $st = $request->get('st');
        $sow = $request->get('sow');
        $subschool_id = Cookie::get('current_sub_school');
        // $term_id = SessionTerm::where('id', $request->get('stid'))->first()->term_id;

        $lesson = LessonNote::where([['staff_subject_id', $st], ['scheme_of_work_id', $sow]])
            ->with(['staffSubject.user', 'staffSubject.schemeOfWork' => function ($query) use ($request, $subschool_id, $term_id) {
                $query->where([
                    ['subject_id', $request->get('sid')],
                    ['sub_school_id', $subschool_id],
                    ['classes_id', $request->get('cid')],
                    ['term_id', $term_id],
                    ['id', $request->get('sow')]
                ])->with('subject')->first();
            }])->first();
        return Inertia::render('App/E-Learning/Classroom/view', ['lesson' => $lesson]);
    }

    /*****************
     * Function to get all subject in a class
     */
    public function allSubject(Request $request)
    {
        // dd($request->all());
        $user = Auth::user();
        $classId = explode(", ", $request->input('selectedClass'))[0];
        $classDescId = explode(", ", $request->input('selectedClass'))[1];
        $stid = $request->input('selectedSesTerm');

        if ($user->can('elearning.settings')) {
            $subjects = Subject::whereHas('programmes.classes', function (Builder $query) use ($classId) {
                $query->where('classes.id', $classId);
            })
                ->get();

            return $subjects;
        }

        if ($user->can('elearning.manage.content')) {
            $subjects = Subject::whereHas('programmes.classes', function (Builder $query) use ($classId) {
                $query->where('classes.id', $classId);
            })->whereHas('staffSubjects', function (Builder $query) use ($user, $stid) { ////////////////this where has condition is for those with subject teacher role.
                $query->where([['user_id', $user->id], ['session_term_id', $stid]]);  /////////////
            }) //////
                ->get();  //////////

            return $subjects;
        }

        if ($user->can('elearning.rate')) {
            $subjects = Subject::whereHas('programmes.classes', function (Builder $query) use ($classId) {
                $query->where('classes.id', $classId);
            })->whereHas('subjectRegistrations', function (Builder $query) use ($user, $stid) { ////////////////this where has condition is for student.
                $query->where([['user_id', $user->id], ['session_term_id', $stid]]);  /////////////
            })
                ->get();

            return $subjects;
        }
    }


    /***************************************
     * FUnction to get all lesson note
     */
    public function lessonNotes(Request $request)
    {
        // dd($request->input('selectedClass'));

        $user = Auth::user();
        $classId = DB::table('class_descriptions as cd')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            ->where('cd.id', $request->input('selectedClass'))
            ->select('c.id as class_id')
            ->first();

        // dd($classId);

        $classId = $classId->class_id;
        $classDescId = $request->input('selectedClass');
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $term_id = $ses_term->term_id;
        $session_id =  $ses_term->session_id;
        $prev_sess_id =  $session_id - 1;
        $subject_id = $request->input('selectedSubject');
        $existing_lesson_note = [];

        $prev_sess_term = SessionTerm::where(['session_id' => $prev_sess_id, 'term_id' => $term_id])->first();
        if ($prev_sess_term) {
            $prev_subject_teacher_id = StaffSubject::where([
                'class_description_id' => $classDescId,
                'subject_id' => $subject_id,
                'session_term_id' => $prev_sess_term->id
            ])->first();

            if ($prev_subject_teacher_id) $existing_lesson_note = LessonNote::where('staff_subject_id', $prev_subject_teacher_id->id)->get();
        }

        $prog_id = DB::table('program_class')->where('class_id', $classId)->first()->program_id;



        ///declearation of empty array for stat
        $joined = [];
        $rated = [];

        $subschool_id = Cookie::get('current_sub_school');
        $lessons = DB::table('scheme_of_works')
            ->join('staff_subject', 'staff_subject.subject_id', '=', 'scheme_of_works.subject_id')
            ->join('users', 'users.id', '=', 'staff_subject.user_id')
            ->leftJoin('lesson_notes', function ($join) {
                $join->on('lesson_notes.staff_subject_id', '=', 'staff_subject.id');
                $join->on('lesson_notes.scheme_of_work_id', '=', 'scheme_of_works.id');
            })
            ->where([['scheme_of_works.subject_id', $request->input('selectedSubject')], ['scheme_of_works.sub_school_id', $subschool_id], ['scheme_of_works.classes_id', $classId], ['scheme_of_works.term_id', $term_id]])
            ->where([
                ['staff_subject.session_term_id', $ses_term->id],
                ['staff_subject.class_description_id', $request->input('selectedClass')],
                ['staff_subject.subject_id', $request->input('selectedSubject')],
                // ['staff_subject.programme_id', $prog_id ]
            ])
            ->select('scheme_of_works.*', 'scheme_of_works.id as sowid', 'staff_subject.*', 'staff_subject.id as ssid', 'users.fname', 'users.lname', 'users.mname', 'lesson_notes.*', 'lesson_notes.id as lsid', 'lesson_notes.status as lsstatus', 'staff_subject.user_id as tid')
            ->orderBy('scheme_of_works.week_id', 'asc')
            ->distinct()
            ->get()
            // ->groupBy('scheme_of_works.*');
            ->toArray();
        $lessons = $this->my_array_unique($lessons);

        foreach ($lessons as $key => $l) {

            // $lesson = LessonNote::find($l->lsid);
            $avgRating = UserRating::where([['ratingable_id', $l->lsid], ['ratingable_type', 'App\Tenant\LessonNote']])->avg('score');
            $studentJoined = UserMonitor::where([['monitorable_id', $l->lsid], ['monitorable_type', 'App\Tenant\LessonNote']])->whereJsonContains('parameters->joined', true)->count();
            $l->avgRating = $avgRating;
            $l->studentJoined = $studentJoined;

            if ($avgRating != null || $avgRating != 0) {
                array_push($rated, $avgRating);
            }
            if ($studentJoined != null || $studentJoined != 0) {
                array_push($joined, $studentJoined);
            }
        }

        $totalStudent = DB::table('course_registration')->where([['course_registration.subject_id', $request->input('selectedSubject')], ['course_registration.session_term_id', $request->input('selectedSesTerm')]])
            ->join('staff_subject', function ($join) use ($classDescId) {
                $join->on('staff_subject.subject_id', '=', 'course_registration.subject_id');
                $join->where('staff_subject.class_description_id', $classDescId);
            })
            ->join('student_registrations', function ($join) use ($classDescId) {
                $join->on('student_registrations.user_id', '=', 'course_registration.user_id');
                $join->where('student_registrations.class_description_id', $classDescId);
            })
            ->count();

        $stat = [
            'totalStudents' => $totalStudent,
            'avgJoined' => count($joined) == 0 ? 0 : array_sum($joined) / count($joined),
            'totalRate' => count($rated),
            'avgRating' => count($rated) == 0 ? 0 : array_sum($rated) / count($rated)
        ];

        return response()->json(['lessons' => $lessons, 'stat' => $stat, 'existing_lesson_notes' => $existing_lesson_note]);
    }

    /***************************************************************
     * function to get all classes
     */
    public function getAllClasses($id)
    {

        $subschid = Cookie::get('current_sub_school');

        $user = Auth::user();
        $userStaff = User::where('id', $user->id)->has('staff')->first();

        /********************
         * For admin
         */
        if ($user->can('elearning.settings')) {
            $classes = ClassDescription::whereHas('myClass.myProgramme.division', function (Builder $query) use ($subschid) {
                $query->where('sub_school_id', $subschid);
            })->with(['myClass.myClass' => function ($query) {
                $query->orderBy('order', 'asc');
            }])->orderBy('created_at', 'asc')->get();

            return $classes;
        }

        /********************
         * For staff
         */
        if ($user->can('elearning.manage.content')) {
            $classes = ClassDescription::whereHas('myClass.myProgramme.division', function (Builder $query) use ($subschid) {
                $query->where('sub_school_id', $subschid);
            })->whereHas('staffSubjects', function (Builder $query) use ($id, $user) {
                $query->where([['user_id', $user->id], ['session_term_id', $id]]);
            })->with(['myClass.myClass' => function ($query) {
                $query->orderBy('order', 'asc');
            }])->orderBy('created_at', 'asc')->get();

            return $classes;
        }

        /********************
         * For student
         */
        if ($user->can('elearning.rate')) {
            $classes = ClassDescription::whereHas('myClass.myProgramme.division', function (Builder $query) use ($subschid) {
                $query->where('sub_school_id', $subschid);
            })->whereHas('studentRegistrations', function (Builder $query) use ($id, $user) {
                $query->where([['user_id', $user->id], ['session_term_id', $id]]);
            })->with(['myClass.myClass' => function ($query) {
                $query->orderBy('order', 'asc');
            }])->orderBy('created_at', 'asc')->get();

            return $classes;
        }
    }

    /*************************
     * Function to add content
     */
    public function addContent(Request $request)
    {

        $contArr = [];

        $request->validate([
            'ssi' => 'required ',
            'sowi' => 'required',
            'textData' => 'required ',
        ]);

        $lesson = LessonNote::firstOrNew(['staff_subject_id' => $request->input('ssi'), 'scheme_of_work_id' => $request->input('sowi')]);
        $lesson->staff_subject_id = $request->input('ssi');
        $lesson->scheme_of_work_id = $request->input('sowi');

        if ($request->input('textData') != "") {
            $request->validate([
                'textData' => 'required ',
            ]);

            $textFile = $this->uploadContent($request->input('textData'));
            $contArr = ['word' => [$textFile]];
        }


        // if($request->input('videoData') != ""){
        //     $request->validate([
        //         'videoData' => 'required ',
        //     ]);

        //     $videoFile = $this->uploadContent($request->input('videoData'));

        //     $contArr = ['word' => [$textFile], 'video' => [$videoFile]];
        // }

        if ($lesson->content == null) {
            $lesson->content = json_encode($contArr);
        } else {
            $contentData = json_decode($lesson->content, true);

            array_push($contentData['word'], $contArr['word'][0]);
            // $request->input('videoData') != "" ? array_push($contentData['video'], $contArr['video'][0]) : '';

            $lesson->content = json_encode($contentData);
        }

        $lesson->save();

        activity()
            ->withProperties([
                'Content' => $lesson->content,
            ])
            ->log('Added new lesson note content.');
    }

    private function uploadContent($fileData)
    {
        $pos  = strpos($fileData, ';');
        $type = explode(':', substr($fileData, 0, $pos))[1];
        $name = time();
        $typeExt = explode('/', $type)[1];
        $ext = '';
        $filename = '';

        if (strpos($fileData, ',') != false) {
            $data = explode(',', $fileData)[1];
        }

        $data = base64_decode($data);
        $path = storage_path('app/public/lessons/');
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0777, true, true);
        }

        if ($typeExt == 'mp4' || $typeExt == 'mpeg' || $typeExt == 'avi') {
            $ext = 'mp4';
            $filename  = $name . '.' . $ext;
        } else {
            $ext = 'docx';
            $filename  = $name . '.' . $ext;
        }

        file_put_contents($path . $filename, $data);

        return tenant_asset('lessons/' . $filename);
    }

    /***************
     * Delete Content
     */
    public function deleteContent(Request $request)
    {

        $lesson = LessonNote::where('id', $request->input('lsid'))->first();
        $contentData = json_decode($lesson->content, true);

        if ($request->input('type') == 'word') {
            $url = $contentData['word'][$request->input('index')];
        } else {
            $url = $contentData['video'][$request->input('index')];
        }

        $name = substr($url, strrpos($url, '/') + 1);

        ///////get the file dir of tenant previous image
        $file = str_replace(url('/tenancy/assets/'), "", $url);

        ////if condition to check if image exist and if it exist it should delete it
        if (file_exists(storage_path('app/public' . $file))) {
            unlink(storage_path('app/public' . $file));
        }

        $request->input('type') == 'word' ? array_splice($contentData['word'], $request->input('index'), 1) : array_splice($contentData['video'], $request->input('index'), 1);

        $content = ['word' => $contentData['word']];
        $lesson->content = json_encode($content);
        $lesson->save();

        activity()
            ->withProperties([])
            ->log('Deleted lesson note content.');
    }

    /***********
     * Function to get elearning rating
     */
    public function GetRatingCat()
    {
        $ratingCat = Rating::where('package_code', 'elearning')->get();

        return $ratingCat;
    }


    /***************
     * function to save student rating
     */
    public function saveRating(Request $request)
    {

        $lesson = LessonNote::find($request->input('lsid'));

        foreach ($request->input('rateCat') as $data) {
            $ratings = $lesson->UserRatings()
                ->firstOrNew([
                    'user_id' => Auth::user()->id,
                    'rating_id' => $data['id'],
                ]);
            $ratings->score = $data['rate'];
            $ratings->save();
        }
    }

    /*************
     * FUnction to activate lesson note
     */
    public function activate(Request $request)
    {

        LessonNote::where('id', $request->get('id'))
            ->update([
                'status' => $request->get('status')
            ]);


        activity()
            ->withProperties([])
            ->log('Activated a lesson');

        return true;
    }

    /*********************
     *
     * function to store studentjoined class
     */
    public function studentJoined(Request $request)
    {
        $lesson = LessonNote::find($request->input('lsid'));

        $monitor =  $lesson->UserMonitor()
            ->firstOrNew([
                'user_id' => Auth::user()->id,
            ]);

        if ($monitor->parameters == null) {
            $monitor->parameters = json_encode(['joined' => true, 'engagement' => 0]);
        } else {
            $parameters = json_decode($monitor->parameters, true);
            $parameters['joined'] = true;
            $monitor->parameters = json_encode($parameters);
        }
        $monitor->save();
    }


    /**************
     * function to get settings
     */
    public function getSettings()
    {
        $subschool_id = Cookie::get('current_sub_school');
        $settings = LessonNoteSetup::where('sub_school_id', $subschool_id)->first();

        if ($settings == null) {
            return 0;
        } else {
            return $settings;
        }
    }

    /****************
     * Update rating settings
     */
    public function updateSettings(Request $request)
    {
        $subschool_id = Cookie::get('current_sub_school');
        $settings = LessonNoteSetup::where('sub_school_id', $subschool_id)->first();

        if ($settings == null) {
            LessonNoteSetup::create([
                'sub_school_id' => $subschool_id,
                'settings' => json_encode(['rating' => $request->input('value')])
            ]);
        } else {
            $set = json_decode($settings->settings, true);
            $set['rating'] = $request->input('value');
            $settings->settings = json_encode($set);
            $settings->save();
        }

        activity()
            ->withProperties([])
            ->log('Updated the lesson note rating settings to ' . $request->input('value'));
    }

    //  function to get programme
    public function get_programme()
    {
        $user = User::where('id', Auth::user()->id)->get();
        $sess_term = getActiveTerm($this->subschid);
        $active_session_term_id = $sess_term->id;

        // if ($user[0]->is_admin == 1 || $user[0]->is_admin == 2){
        $programme = Programme::join('divisions as d', 'programmes.division_id', '=', 'd.id')
            ->select('programmes.*')
            ->where('d.sub_school_id', $this->subschid)->get();
        // }else if ($user[0]->is_admin == null){
        //     $teacher_id = Auth::user()->id;
        //     $programme = DB::table('staff_subject as stf_subj')
        //             ->join('programmes as prog', 'prog.id', '=', 'stf_subj.programme_id')
        //             ->join('divisions as d', 'prog.division_id', '=', 'd.id')
        //             ->select('prog.*')
        //             ->where(['stf_subj.user_id' => $teacher_id,
        //                     'stf_subj.session_term_id' => $active_session_term_id,
        //                     'd.sub_school_id' => $this->subschid])->distinct()->get();
        // }
        return $programme;
    }

    //  function to get classes
    public function get_classes(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);

        $user = Auth::user();
        // $user->hasRole('admin') || $user->is_admin == 1 || $user->is_admin == 2
        if ($user->hasPermissionTo('elearning.view.admin.features')) {
            $classes = DB::table('class_descriptions as cd')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select('cd.id as class_description_id', 'c.class_name', 'cd.arm_name', 'c.id as cID')
                ->where('d.sub_school_id', $subschid)
                ->groupBy('cd.id', 'c.class_name', 'cd.arm_name', 'c.id')->get();
        } else if ($user->hasRole('subject_teacher')) {
            $classes = DB::table('staff_subject as ss')
                ->join('class_descriptions as cd', 'cd.id', '=', 'ss.class_description_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select('cd.id as class_description_id', 'c.class_name', 'cd.arm_name', 'c.id as cID')
                ->where(['ss.user_id' => $user->id, 'd.sub_school_id' => $subschid, 'ss.session_term_id' => $ses_term->id])
                ->groupBy('cd.id', 'c.class_name', 'cd.arm_name', 'c.id')->get();
        } else {
            $classes = DB::table('student_registrations as ss')
                ->join('class_descriptions as cd', 'cd.id', '=', 'ss.class_description_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select('cd.id as class_description_id', 'c.class_name', 'cd.arm_name', 'c.id as cID')
                ->where(['ss.user_id' => $user->id, 'd.sub_school_id' => $subschid, 'ss.session_term_id' => $ses_term->id])
                ->groupBy('cd.id', 'c.class_name', 'cd.arm_name', 'c.id')->get();
        }
        return $classes;
    }

    // function to get subject based on the class selected
    public function GetSubjects($id)
    {
        $subschid = Cookie::get('current_sub_school');
        $user = Auth::user();
        $ses_id = getActiveTerm($subschid)->id;
        $subjects = [];
        // $user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])
        if ($user->hasPermissionTo('elearning.view.admin.features')) {
            $subjects = DB::table('staff_subject as ss')
                ->join('class_descriptions as cd', 'cd.id', '=', 'ss.class_description_id')
                ->join('subjects as s', 's.id', '=', 'ss.subject_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select('s.id as subject_id', 's.subject_name', 's.subject_code')
                ->where(['d.sub_school_id' => $subschid, 'ss.class_description_id' => $id, 'ss.session_term_id' => $ses_id])->distinct()->get();
        } else if ($user->hasRole('subject_teacher')) {
            $subjects = DB::table('staff_subject as ss')
                ->join('class_descriptions as cd', 'cd.id', '=', 'ss.class_description_id')
                ->join('subjects as s', 's.id', '=', 'ss.subject_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select('s.id as subject_id', 's.subject_name', 's.subject_code')
                ->where([
                    'ss.user_id' => $user->id,
                    'd.sub_school_id' => $subschid,
                    'ss.session_term_id' => $ses_id,
                    'ss.class_description_id' => $id
                ])->distinct()->get();
        } else {
            $subjects = DB::table('programme_subject as ps')
                ->join('student_registrations as sr', 'sr.programme_id', '=', 'ps.programme_id')
                ->join('class_descriptions as cd', 'cd.id', '=', 'sr.class_description_id')
                ->join('subjects as s', 's.id', '=', 'ps.subject_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select('s.id as subject_id', 's.subject_name', 's.subject_code')
                ->where([
                    'sr.user_id' => $user->id,
                    'd.sub_school_id' => $subschid,
                    'sr.session_term_id' => $ses_id,
                    'cd.id' => $id
                ])->distinct()->get();
        }

        return $subjects;
    }

    //unique array
    function my_array_unique($array, $keep_key_assoc = false)
    {
        $duplicate_keys = array();
        $tmp = array();

        foreach ($array as $key => $val) {
            // convert objects to arrays, in_array() does not support objects
            if (is_object($val))
                $id = (string)$val->week_id;

            if (!in_array($id, $tmp)) {

                $tmp[] = $val->week_id;
            } else {

                $duplicate_keys[] = $key;
            }
        }

        foreach ($duplicate_keys as $key)
            unset($array[$key]);

        return $keep_key_assoc ? $array : array_values($array);
    }

    public function importLessonNotes(Request $request)
    {
        $import_data = $request->importData;
        $teacher_id = $request->teacher_id;

        try {
            foreach ($import_data as $key => $data) {
                // $content = json_decode($data['content']);
                $lesson = LessonNote::firstOrNew([
                    'scheme_of_work_id' => $data['scheme_of_work_id'],
                    'staff_subject_id' => $teacher_id
                ]);
                $lesson->content = $data['content'];
                $lesson->status = 'inactive';

                $lesson->save();
            }
            return true;
        } catch (\Throwable $th) {
            return response()->json([$th->getMessage()], 400);
        }
    }
}
