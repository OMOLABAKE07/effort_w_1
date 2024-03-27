<?php

namespace App\Http\Controllers\App\Result\Upload;

use App\Http\Controllers\App\Result\CaBreakdownController;
use App\Http\Controllers\App\Result\ReportSheet\ReportSheetController;
use App\Http\Controllers\Controller;
use App\ResultsPublish;
use App\Tenant\Classes;
use App\Tenant\CourseRegistration;
use App\Tenant\Programme;
use App\Tenant\Result\Result;
use App\Tenant\Result\ResultGrade;
use App\Tenant\Result\ResultMarksConfiguration;
use App\Tenant\Result\ResultPromotion;
use App\Tenant\Result\SubjectGroupResult;
use App\Tenant\SessionTerm;
use App\Tenant\StaffSubject;
use App\Tenant\StudentRegistration;
use App\Tenant\Subject;
use App\Tenant\SubSchool;
use App\Tenant\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ResultUploadController extends Controller
{
    private $subschid;

    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }
    //  function to render uploaded results page
    public function uploaded_result_view()
    {
        return Inertia::render('App/Result/Uploads/Index');
    }
    public function result_message_index()
    {
        return Inertia::render('App/Result/Uploads/ResultMessage/Index');
    }
    public function result_message()
    {
        return Inertia::render('App/Result/Uploads/ResultMessage/MailResult');
    }


    //  function to get programme
    public function get_programme_result_message()
    {
        $user = Auth::user();
        $sess_term = getActiveTerm($this->subschid);
        $active_session_term_id = $sess_term->id;

        if ($user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])) {
            $programme = Programme::join('divisions as d', 'programmes.division_id', '=', 'd.id')
                ->select('programmes.*')
                ->where('d.sub_school_id', $this->subschid)->get();
        } else if (($user->is_admin == null) && $user->hasRole('classteacher')) {
            $teacher_id = $user->id;
            $programme = DB::table('class_teachers as cls_teacher')
                ->join('class_descriptions as cd', 'cd.id', '=', 'cls_teacher.class_description_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('programmes as prog', 'prog.id', '=', 'pc.program_id')
                ->join('divisions as d', 'prog.division_id', '=', 'd.id')
                ->select('prog.*')
                ->where([
                    'cls_teacher.user_id' => $teacher_id,
                    'cls_teacher.session_term_id' => $active_session_term_id,
                    'd.sub_school_id' => $this->subschid
                ])->distinct()->get();
        }
        return $programme;
    }

    //  function to get classes
    public function get_all_classes_result_message(Request $request)
    {
        $user = Auth::user();
        $sess_term = getActiveTerm($this->subschid);
        $active_session_term_id = $sess_term->id;
        $prog_id = $request->progId;


        if ($user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])) {
            $classes = DB::table('program_class as pc')
                ->join('class_descriptions as cd', 'cd.program_class_id', '=', 'pc.id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select('cd.id as class_description_id', 'c.class_name', 'cd.arm_name', 'c.id as cID')
                ->where(['pc.program_id' => $prog_id, 'd.sub_school_id' => $this->subschid])->orderBy('c.class_name')->get();
        } else if (($user->is_admin == null) && $user->hasRole('classteacher')) {

            $teacher_id = $user->id;

            $classes = DB::table('class_teachers as ct')
                ->join('class_descriptions as cd', 'cd.id', '=', 'ct.class_description_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('programmes as prog', 'prog.id', '=', 'pc.program_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select('ct.class_description_id', 'c.class_name', 'cd.arm_name')
                ->where([
                    'ct.user_id' => $teacher_id,
                    'd.sub_school_id' => $this->subschid,
                    'ct.session_term_id' => $active_session_term_id,
                    'pc.program_id' => $prog_id
                ])->distinct()->orderBy('c.class_name')->get();
            // dd($classes);
        }
        return $classes;
    }

    public function my_page()
    {
        // return 444;
        return Inertia::render('App/Result/Uploads/ResultMessage/WhatsappMessage');
    }

    //  function to get details of allocation for a subject teacher
    public function get_subject_teacher_allocation(Request $request)
    {
        $user = Auth::user();
        $sess_term = getActiveTerm($this->subschid);
        $active_session_term_id = $sess_term->id;
        $final_allocation = [];

        // check if filters are being selected
        if ($request->has('filters')) {

            $allocation = DB::table('staff_subject as stf_subj')
                ->join('programmes as prog', 'prog.id', '=', 'stf_subj.programme_id')
                ->join('class_descriptions as cd', 'cd.id', '=', 'stf_subj.class_description_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->join('subjects as subj', 'subj.id', '=', 'stf_subj.subject_id')
                ->join('session_terms as st', 'st.id', '=', 'stf_subj.session_term_id')
                ->join('sessions as ss', 'ss.id', '=', 'st.session_id')
                ->join('terms as tm', 'tm.id', '=', 'st.term_id')
                ->leftJoin('results_publishes as rp', function ($ljoin) {
                    return $ljoin->on('rp.programme_class_id', 'pc.id')
                        ->on('rp.sub_school_id', 'st.sub_school_id')
                        ->on('rp.session_term_id', 'st.id');
                })
                ->select(
                    'stf_subj.id as id',
                    'stf_subj.class_description_id',
                    'c.class_name',
                    'c.id as class_id',
                    'cd.arm_name',
                    'stf_subj.teacher_submit',
                    'stf_subj.subject_id as subject_id',
                    'stf_subj.session_term_id',
                    'ss.sesname',
                    'tm.term_name',
                    'rp.id as result_publish_id',
                    'subj.subject_name',
                    'stf_subj.programme_id as prog_id',
                    'prog.prog_name',
                    'prog.prog_code',
                    'pc.id as class_prog_id'
                )
                ->where([
                    'd.sub_school_id' => $this->subschid, 'stf_subj.session_term_id' => $request->input('filters.sessTermId'),
                    'stf_subj.programme_id' => $request->input('filters.progId')
                ]);

            if ($user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])) {
            } else if (($user->is_admin == null) && $user->hasRole('subject_teacher')) {
                $allocation->where(['stf_subj.user_id' => $user->id]);
            }

            // check if filter is by session term
            // if (!is_null($request->input('filters.sessTermId'))) {
            //     $allocation->where(['stf_subj.session_term_id' => $request->input('filters.sessTermId'), 'd.sub_school_id' => $this->subschid]);
            // }

            // check if filter is by programme
            // if (!is_null($request->input('filters.progId'))) {
            //     $allocation->where(['stf_subj.programme_id' => $request->input('filters.progId'), 'd.sub_school_id' => $this->subschid]);
            // }

            // check if filter is by class description
            if (!is_null($request->input('filters.classDescId'))) {
                $allocation->where(['stf_subj.class_description_id' => $request->input('filters.classDescId'), 'd.sub_school_id' => $this->subschid]);
            }

            // check if filter is by subject
            if (!is_null($request->input('filters.subjectId'))) {
                $allocation->where(['stf_subj.subject_id' => $request->input('filters.subjectId'), 'd.sub_school_id' => $this->subschid]);
            }
        }

        $allocation = $allocation->get();

        foreach ($allocation as $key => $al) {
            $class_desc_id = $al->class_description_id;
            $registered_count = DB::table('course_registration as cr')
                ->join('student_registrations as sr', 'sr.id', '=', 'cr.student_reg_id')
                ->where(['cr.subject_id' => $al->subject_id, 'sr.class_description_id' => $class_desc_id, 'cr.session_term_id' => $request->input('filters.sessTermId')])->count();


            $registered_students = DB::table('course_registration as cr')
                ->join('student_registrations as sr', 'sr.id', '=', 'cr.student_reg_id')
                ->join('users as u', 'u.id', '=', 'cr.user_id')
                ->leftJoin('results as res', function ($q) use ($request) {
                    $q->on('res.course_reg_id', 'cr.id')
                        ->where('res.session_term_id', $request->input('filters.sessTermId'));
                })
                ->select(
                    'cr.id as course_reg_id',
                    'u.id',
                    'u.fname',
                    'u.lname',
                    'u.mname',
                    'u.user_id',
                    'u.sex',
                    DB::raw('JSON_UNQUOTE(res.ca) as ca_details'),
                    'res.exam_score as examScores'
                )
                ->where([
                    'cr.subject_id' => $al->subject_id, 'sr.class_description_id' => $class_desc_id,
                    'sr.session_term_id' => $request->input('filters.sessTermId')
                ])
                ->select(
                    'cr.id as course_reg_id',
                    'u.id',
                    'u.fname',
                    'u.lname',
                    'u.mname',
                    'u.user_id',
                    'u.sex',
                    DB::raw('JSON_UNQUOTE(res.ca) as ca_details'),
                    'res.exam_score as examScores'
                )
                ->where([
                    'cr.subject_id' => $al->subject_id, 'sr.class_description_id' => $class_desc_id,
                    'sr.session_term_id' => $request->input('filters.sessTermId')
                ])
                ->groupBy('cr.id')
                ->orderBy('u.lname')->get();

            $result = Result::join('course_registration as cr', 'results.course_reg_id', '=', 'cr.id')
                ->join('student_registrations as sr', 'sr.id', '=', 'cr.student_reg_id')
                ->select('results.*', 'sr.id as student_reg_id')
                ->where(['cr.subject_id' => $al->subject_id, 'sr.class_description_id' => $class_desc_id, 'results.session_term_id' => $request->input('filters.sessTermId')]);


            $exam_result = Result::join('course_registration as cr', 'results.course_reg_id', '=', 'cr.id')
                ->join('student_registrations as sr', 'sr.id', '=', 'cr.student_reg_id')
                ->where(['cr.subject_id' => $al->subject_id, 'sr.class_description_id' => $class_desc_id, 'sr.session_term_id' => $request->input('filters.sessTermId')]);

            $exam_upload_count = $exam_result->where('exam_score', '!=', null)->count();

            $spa_approval = ResultsPublish::where(['programme_class_id' => $al->class_prog_id, 'sub_school_id' => $this->subschid, 'session_term_id' => $request->input('filters.sessTermId')])->first();

            array_push(
                $final_allocation,
                [
                    'id' => $al->id, 'class_description_id' => $class_desc_id, 'class_name' => $al->class_name, 'class_id' => $al->class_id,
                    'arm_name' => $al->arm_name, 'subject_id' => $al->subject_id, 'session_term_id' => $al->session_term_id,
                    'sesname' => $al->sesname, 'term_name' => $al->term_name, 'subject_name' => $al->subject_name,
                    'prog_id' => $al->prog_id, 'prog_name' => $al->prog_name, 'prog_code' => $al->prog_code,
                    'total_reg' => $registered_count, 'teacher_submit' => $al->teacher_submit, 'result_publish_id' => $al->result_publish_id,
                    'students' => $registered_students,
                    'result' => json_decode($result->get()),
                    'exam_upload_count' => $exam_upload_count,
                    'spa_approval' => $spa_approval
                ]
            );
        }
        return $final_allocation;
    }

    //  function to get registered students
    public function get_registered_students(Request $request)
    {
        $class_desc_id = $request->classId;
        $type = $request->data;
        $prog_id = $request->progId;
        $subject_id = $request->subjectId;
        $sess_term = getActiveTerm($this->subschid);
        $active_session_term_id = $sess_term->id;

        $registered_students = DB::table('course_registration as cr')
            ->join('student_registrations as sr', 'sr.id', '=', 'cr.student_reg_id')
            ->join('session_terms as st', 'st.id', 'cr.session_term_id')
            ->join('users as u', 'u.id', '=', 'cr.user_id')
            ->select('cr.id as course_reg_id', 'u.id', 'u.fname', 'u.lname', 'u.mname', 'u.user_id', 'u.sex')
            ->where([
                'cr.subject_id' => $subject_id, 'sr.class_description_id' => $class_desc_id,
                'cr.session_term_id' => $active_session_term_id, 'st.sub_school_id' => $this->subschid
            ])
            ->orderBy('u.lname');

        if ($type == 'exam') {
            return $registered_students->whereNotIn('cr.id', DB::table('results as res')->where('res.session_term_id', $active_session_term_id)
                ->pluck('res.course_reg_id')->toArray())
                ->orWhereIn('cr.id', DB::table('results as res')
                    ->join('course_registration as cr', 'cr.id', 'res.course_reg_id')
                    ->join('student_registrations as sr', 'sr.id', '=', 'cr.student_reg_id')
                    ->where([
                        'res.session_term_id' => $active_session_term_id, 'exam_score' => null,
                        'cr.subject_id' => $subject_id, 'sr.class_description_id' => $class_desc_id
                    ])
                    ->pluck('res.course_reg_id')->toArray())
                ->get();
        } else {
            //$query = Result::whereJsonContains('ca->ca1->entities->entity1->score', 12)->get();DB::table('results as res')
            $query =    Result::join('course_registration as cr', 'cr.id', 'results.course_reg_id')
                ->join('student_registrations as sr', 'sr.id', '=', 'cr.student_reg_id')
                ->where([
                    'results.session_term_id' => $active_session_term_id, 'cr.subject_id' => $subject_id,
                    'sr.class_description_id' => $class_desc_id
                ])->get();

            $student_without_ca = [];
            foreach ($query as $key => $value) {
                $ca = Json_decode($value->ca, true);
                $status = [];
                foreach ($ca[$type]['entities'] as $key => $ent) {
                    if (isset($ent['score'])) {
                        array_push($status, true);
                    } else {
                        array_push($status, false);
                    }
                }
                if (in_array(false, $status)) {
                    array_push($student_without_ca, $value->course_reg_id);
                }
            }
            return $registered_students->whereNotIn('cr.id', DB::table('results as res')->where('res.session_term_id', $active_session_term_id)
                ->pluck('res.course_reg_id')->toArray())
                ->orWhereIn('cr.id', $student_without_ca)
                ->get();
        }
    }

    //  function to get programme
    public function get_programme()
    {
        $user = Auth::user();
        $sess_term = getActiveTerm($this->subschid);
        $active_session_term_id = $sess_term->id;

        if ($user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])) {
            $programme = Programme::join('divisions as d', 'programmes.division_id', '=', 'd.id')
                ->select('programmes.*')
                ->where('d.sub_school_id', $this->subschid)->get();
        } else if (($user->is_admin == null) && $user->hasRole('subject_teacher')) {
            $teacher_id = $user->id;
            $programme = DB::table('staff_subject as stf_subj')
                ->join('programmes as prog', 'prog.id', '=', 'stf_subj.programme_id')
                ->join('divisions as d', 'prog.division_id', '=', 'd.id')
                ->select('prog.*')
                ->where([
                    'stf_subj.user_id' => $teacher_id,
                    'stf_subj.session_term_id' => $active_session_term_id,
                    'd.sub_school_id' => $this->subschid
                ])->distinct()->get();
        }
        return $programme;
    }

    //  function to get programme by classteachers
    public function get_all_classes()
    {
        $user = Auth::user();
        $sess_term = getActiveTerm($this->subschid);
        $active_session_term_id = $sess_term->id;


        $programme = Programme::join('divisions as d', 'programmes.division_id', '=', 'd.id')
            ->select('programmes.*')
            ->where('d.sub_school_id', $this->subschid)->get();


        if ($user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])) {
            $classes = DB::table('class_descriptions as cd')
                // ->join('classes as c', 'c.id', '=', 'cd.class_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select('cd.id as class_description_id', 'c.class_name', 'cd.arm_name')
                ->where(['d.sub_school_id' => $this->subschid])->orderBy('c.class_name')->get();
        } else if (($user->is_admin == null) && $user->hasRole('subject_teacher')) {

            $teacher_id = $user->id;
            $classes = DB::table('class_teachers as ct')
                ->join('class_descriptions as cd', 'cd.id', '=', 'ct.class_description_id')
                // ->join('classes as c', 'c.id', '=', 'cd.class_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->where([
                    'ct.user_id' => $teacher_id,
                    'ct.session_term_id' => $active_session_term_id,
                    'd.sub_school_id' => $this->subschid
                ])->distinct()->get();
        }
        return $classes;
    }

    //  function to get subjects by classteachers
    public function all_subjects(Request $request)
    {
        // dd(234);
        $classes = DB::table('class_descriptions as cd')
            ->join('program_class as pcc', 'pcc.class_id', 'cd.class_id')
            ->join('programme_subject as ps', 'ps.programme_id', 'pcc.program_id')
            ->join('subjects as s', 's.id', '=', 'ps.subject_id')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            ->join('divisions as d', 'c.division_id', '=', 'd.id')
            ->select('s.id as subject_id', 's.subject_name', 's.subject_code')
            ->where(['d.sub_school_id' => $this->subschid, 'cd.id' => $request->id])
            ->groupBy(['s.id', 's.subject_name', 's.subject_code'])->get();
        return $classes;
    }

    //  function to get classes
    public function get_classes(Request $request)
    {
        $user = Auth::user();
        $sess_term = getActiveTerm($this->subschid);
        $active_session_term_id = $sess_term->id;
        $prog_id = $request->progId;


        if ($user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])) {
            $classes = DB::table('program_class as pc')
                ->join('class_descriptions as cd', 'cd.program_class_id', '=', 'pc.id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select('cd.id as class_description_id', 'c.class_name', 'cd.arm_name', 'c.id as cID')
                ->where(['pc.program_id' => $prog_id, 'd.sub_school_id' => $this->subschid])->orderBy('c.class_name')->get();
        } else if (($user->is_admin == null) && $user->hasRole('subject_teacher')) {

            $teacher_id = $user->id;

            $classes = DB::table('staff_subject as stf_subj')
                ->join('class_descriptions as cd', 'cd.id', '=', 'stf_subj.class_description_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions', 'c.division_id', '=', 'divisions.id')
                ->select('stf_subj.class_description_id', 'c.class_name', 'cd.arm_name')
                ->where([
                    'stf_subj.user_id' => $teacher_id,
                    'divisions.sub_school_id' => $this->subschid,
                    'stf_subj.session_term_id' => $active_session_term_id,
                    'stf_subj.programme_id' => $prog_id
                ])->distinct()->orderBy('c.class_name')->get();
            // dd($classes);
        }
        return $classes;
    }
    //  function to get classes
    public function get_classes_alone(Request $request)
    {
        $user = Auth::user();
        $sess_term = getActiveTerm($this->subschid);
        $active_session_term_id = $sess_term->id;
        $prog_id = $request->progId;


        if ($user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])) {
            $classes = DB::table('program_class as pc')
                // ->join('class_descriptions as cd', 'cd.class_id', '=', 'pc.class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select('c.*')
                ->where(['pc.program_id' => $prog_id, 'd.sub_school_id' => $this->subschid])->orderBy('c.class_name')->get();
        } else if (($user->is_admin == null) && $user->hasRole('subject_teacher')) {
            $teacher_id = $user->id;
            $classes = DB::table('staff_subject as stf_subj')
                ->join('class_descriptions', 'class_descriptions.id', '=', 'stf_subj.class_description_id')
                ->join('program_class as pc', 'pc.id', 'class_descriptions.program_class_id')
                ->join('classes', 'classes.id', '=', 'pc.class_id')
                ->join('divisions', 'classes.division_id', '=', 'divisions.id')
                ->select('classes.*')
                ->where([
                    'stf_subj.user_id' => $teacher_id,
                    'divisions.sub_school_id' => $this->subschid,
                    'stf_subj.session_term_id' => $active_session_term_id,
                    'stf_subj.programme_id' => $prog_id
                ])->distinct()->orderBy('classes.class_name')->get();
        } else if (($user->is_admin == null) && $user->hasRole('classteacher')) {
            $teacher_id = $user->id;
            $classes = DB::table('class_teachers as ct')
                ->join('class_descriptions', 'class_descriptions.id', '=', 'ct.class_description_id')
                ->join('program_class as pc', 'pc.id', 'class_descriptions.program_class_id')
                ->join('classes', 'classes.id', '=', 'pc.class_id')
                ->join('divisions', 'classes.division_id', '=', 'divisions.id')
                ->select('classes.*')
                ->where([
                    'ct.user_id' => $teacher_id,
                    'divisions.sub_school_id' => $this->subschid,
                    'ct.session_term_id' => $active_session_term_id,
                    'pc.program_id' => $prog_id
                ])->distinct()->orderBy('classes.class_name')->get();
        }
        // get  all student in the class
        // StudentRegistration::join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
        //                     ->where('cd.class_id', )
        return $classes;
    }

    //  function to get subjects pertaining to selected class
    public function get_class_subjects(Request $request)
    {
        $class_desc_id = $request->classDescId;
        $prog_id = $request->progId;
        $user = Auth::user();
        $sess_term = getActiveTerm($this->subschid);
        $active_session_term_id = $sess_term->id;


        if ($user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])) {
            $subjects = DB::table('class_descriptions as cd')
                // ->join('program_class as pc', 'pc.class_id', '=', 'cd.class_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('programme_subject as ps', 'ps.programme_id', '=', 'pc.program_id')
                ->join('subjects as subj', 'subj.id', '=', 'ps.subject_id')
                // ->join('classes as c', 'c.id', '=', 'cd.class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select(
                    'subj.id as subject_id',
                    'subj.subject_name',
                    'cd.id as class_description_id',
                    'c.class_name',
                    'cd.arm_name'
                )
                ->where([
                    'd.sub_school_id' => $this->subschid,
                    'cd.id' => $class_desc_id,
                    'ps.programme_id' => $prog_id
                ])->orderBy('subj.subject_name')->get();
        } else if (($user->is_admin == null) && $user->hasRole('subject_teacher')) {
            $teacher_id = $user->id;
            $subjects = DB::table('staff_subject as stf_subj')
                ->join('subjects as subj', 'subj.id', '=', 'stf_subj.subject_id')
                ->join('class_descriptions as cd', 'cd.id', '=', 'stf_subj.class_description_id')
                // ->join('classes as c', 'c.id', '=', 'cd.class_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select(
                    'subj.id as subject_id',
                    'subj.subject_name',
                    'cd.id as class_description_id',
                    'c.class_name',
                    'cd.arm_name'
                )
                ->where([
                    'stf_subj.user_id' => $teacher_id,
                    'd.sub_school_id' => $this->subschid,
                    'stf_subj.session_term_id' => $active_session_term_id,
                    'stf_subj.programme_id' => $prog_id,
                    'stf_subj.class_description_id' => $class_desc_id
                ])->get();
        }
        return $subjects;
    }

    //  function to get subjects pertaining to selected class (broadsheet)
    public function get_class_subjects_with_grade(Request $request)
    {

        $class_id = $request->classId;
        $prog_id = $request->progId;
        $inputsesterm = $request->sessTermId;
        $user = User::where('id', Auth::user()->id)->get();
        $sess_term = getActiveTerm($this->subschid);
        $active_session_term_id = $sess_term->id;
        $ca_breakdown = new CaBreakdownController();

        $marks = DB::table('result_marks_configurations as rm')
            ->join('divisions as d', 'rm.division_id', '=', 'd.id')
            ->join('programmes as prog', 'prog.division_id', '=', 'd.id')
            ->where(['rm.session_term_id' => $inputsesterm, 'prog.id' => $prog_id])->first();
        $marksConfig = ["C.A (" . $marks->ca_max_score . ")", "Exam (" . $marks->exam_max_score . ")", "Total (" . ($marks->exam_max_score + $marks->ca_max_score) . ")", "grade"];

        $obtainable_total = $marks->exam_max_score + $marks->ca_max_score;

        $subjects = Subject::whereHas('programmes.classes', function (Builder $query) use ($class_id) {
            $query->where('classes.id', $class_id);
        })->with(['subjectRegistrations' => function ($query) use ($inputsesterm) {
            $query->where('course_registration.session_term_id', $inputsesterm)->with('result');
        }], 'subjectRegistrations.user')->get()->toArray();

        foreach ($subjects as $key => $s) {
            $subjects[$key]['marksConfig'] = $marksConfig;
            $subjects[$key]['obtainableScore'] = $obtainable_total;

            foreach ($s['subject_registrations'] as $Subkey => $subjReg) {
                if ($subjReg['result'] != null) {

                    $subjects[$key]['subject_registrations'][$Subkey]['result']['ca_score'] = 0;
                    $ca = json_decode($subjReg['result']['ca'], true);
                    foreach ($ca as $val) {
                        $subjects[$key]['subject_registrations'][$Subkey]['result']['ca_score'] += $ca_breakdown->calculateAllCa($val);
                    }
                    $ca = $subjects[$key]['subject_registrations'][$Subkey]['result']['ca_score'];
                    $subjects[$key]['subject_registrations'][$Subkey]['result']['gradeRep'] = $this->getGrade(round($subjReg['result']['exam_score'] + $ca, 2));
                    $subjects[$key]['subject_registrations'][$Subkey]['result']['totalScore'] = round($subjReg['result']['exam_score'] + $ca, 2);
                }
            }
        }

        $registration = StudentRegistration::where('session_term_id', $inputsesterm)->whereHas('class_description.myClass.myClass', function (Builder $query) use ($class_id) {
            $query->where('id', $class_id);
        })->join('users as u', 'u.id', 'student_registrations.user_id')
            ->select('student_registrations.*', 'u.fname', 'u.lname', 'u.mname', 'u.sex')->orderBy('u.lname')->get();
        return response()->json(['subject' => $subjects, 'marks' => $marksConfig, 'registration' => $registration]);
    }

    public function download_broadsheet(Request $request)
    {
        // return $request->all();
        $class_id =  $request->classId;
        $subjects = $request->subject;
        $score = $request->marks;
        $registration = $request->registration;
        $subschid = Cookie::get('current_sub_school');                                      //  get current subschool Id
        $ses_term = getActiveTerm($subschid);
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term
        $ses_term_id = $ses_term->id;                                                       //  get session-term Id
        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;          //  get subschool name
        $subschoolTitle = SubSchool::where('id', $subschid)->first()->sub_sch_title;        //  get subschool title
        $class_name = Classes::where('id', $class_id)->first()->class_name;
        $subject_count = count($subjects);
        $no_of_count = ($subject_count * 4) - 1;
        $no_of_students =  count($registration);                          //  get the count/ number of applicants
        $row_number = ($no_of_students + 8) - 1;                       //  calculate the max row number for the selected class to be uploaded
        $cas = [];

        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        $alphabet = array(
            'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z',
            'AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN', 'AO', 'AP', 'AQ', 'AR', 'AS', 'AT', 'AU', 'AV', 'AW', 'AX', 'AY', 'AZ',
            'BA', 'BB', 'BC', 'BD', 'BE', 'BF', 'BG', 'BH', 'BI', 'BJ', 'BK', 'BL', 'BM', 'BN', 'BO', 'BP', 'BQ', 'BR', 'BS', 'BT', 'BU', 'BV', 'BW', 'BX', 'BY', 'BZ',
            'CA', 'CB', 'CC', 'CD', 'CE', 'CF', 'CG', 'CH', 'CI', 'CJ', 'CK', 'CL', 'CM', 'CN', 'CO', 'CP', 'CQ', 'CR', 'CS', 'CT', 'CU', 'CV', 'CW', 'CX', 'CY', 'CZ',
            'DA', 'DB', 'DC', 'DD', 'DE', 'DF', 'DG', 'DH', 'DI', 'DJ', 'DK', 'DL', 'DM', 'DN', 'DO', 'DP', 'DQ', 'DR', 'DS', 'DT', 'DU', 'DV', 'DW', 'DX', 'DY', 'DZ',
            'EA', 'EB', 'EC', 'ED', 'EE', 'EF', 'EG', 'EH', 'EI', 'EJ', 'EK', 'EL', 'EM', 'EN', 'EO', 'EP', 'EQ', 'ER', 'ES', 'ET', 'EU', 'EV', 'EW', 'EX', 'EY', 'EZ',
            'FA', 'FB', 'FC', 'FD', 'FE', 'FF', 'FG', 'FH', 'FI', 'FJ', 'FK', 'FL', 'FM', 'FN', 'FO', 'FP', 'FQ', 'FR', 'FS', 'FT', 'FU', 'FV', 'FW', 'FX', 'FY', 'FZ',
            'GA', 'GB', 'GC', 'GD', 'GE', 'GF', 'GG', 'GH', 'GI', 'GJ', 'GK', 'GL', 'GM', 'GN', 'GO', 'GP', 'GQ', 'GR', 'GS', 'GT', 'GU', 'GV', 'GW', 'GX', 'GY', 'GZ',
            'HA', 'HB', 'HC', 'HD', 'HE', 'HF', 'HG', 'HH', 'HI', 'HJ', 'HK', 'HL', 'HM', 'HN', 'HO', 'HP', 'HQ', 'HR', 'HS', 'HT', 'HU', 'HV', 'HW', 'HX', 'HY', 'HZ'
        );

        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!OgunMoest2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator($subschoolname . ' Broadsheet')
            ->setLastModifiedBy($subschoolname . " Admin")
            ->setTitle("Broadsheet for " . $ses_term_name)
            ->setSubject("broadsheet")
            ->setManager("8ukkjkii")
            ->setDescription("Generated Broadsheet for " . $subschoolname)
            ->setKeywords("office 2007 openxml '.$subschoolname. ' Result Broadsheet ")
            ->setCategory("Broadsheet format ");

        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->protectCells('A1:GZ150', 'crownbirth');     //  protect cell A1 to F7 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        // Array containing Bold fomatting for defined cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];
        //  Array containing border outline for defined cells
        $outlineArray = [
            'borders' => [
                'outline' => [
                    'borderStyle' => Border::BORDER_THIN,
                    //'color' => ['argb' => 'FFFF0000'],
                ],
            ],
        ];
        $sheet->getStyle('A1:' . $alphabet[$no_of_count] . '6')->applyFromArray($styleArray);
        $sheet->getStyle('A1:' . $alphabet[$no_of_count] . '6')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to F1

        $sheet->getRowDimension('1')->setRowHeight(30);            //  set row height for row
        $sheet->getRowDimension('4')->setRowHeight(40);            //  set row height for row
        $sheet->getRowDimension('5')->setRowHeight(40);            //  set row height for row
        $sheet->getRowDimension('6')->setRowHeight(40);            //  set row height for row
        $sheet->getRowDimension('7')->setRowHeight(90);            //  set row height for row

        for ($cell = 0; $cell <= ($no_of_students - 1); $cell++) {
            $sheet->getRowDimension($cell + 8)->setRowHeight(20);            //  set row height for row
        }

        $sheet->mergeCells('A1:' . $alphabet[$no_of_count] . '3');
        $sheet->setCellValue('A1', '');
        $sheet->setCellValue('A4', '');
        $sheet->mergeCells('B4:c4');
        $sheet->setCellValue('B4', 'NAME OF SCHOOL');
        $sheet->getStyle('B4:C4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->mergeCells('B5:C5');
        $sheet->getStyle('B5:C5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('B5', 'TERM');
        $sheet->mergeCells('D4:AP4');
        $sheet->getStyle('D4:AP4')->applyFromArray($styleArray);
        $sheet->getStyle('D4:AP4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('D4', strtoupper($subschoolname));
        $sheet->mergeCells('D5:N5');
        $sheet->getStyle('D5:N5')->applyFromArray($styleArray);
        $sheet->getStyle('D5:N5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('D5', $ses_term->term->term_name);
        $sheet->mergeCells('O5:R5');
        $sheet->getStyle('O5:R5')->applyFromArray($styleArray);
        $sheet->getStyle('O5:R5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('O5', 'SESSION');
        $sheet->mergeCells('S5:AP5');
        $sheet->getStyle('S5:AP5')->applyFromArray($styleArray);
        $sheet->getStyle('S5:AP5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('S5', $ses_term->session->sesname);
        $sheet->mergeCells('AQ5:AR5');
        $sheet->getStyle('A1:GZ150')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        // $sheet->getStyle('AQ5:AR5')->applyFromArray($styleArray);
        $sheet->getStyle('AQ5:AR5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('AQ5', 'CLASS');
        $sheet->mergeCells('AS5:AU5');
        $sheet->getStyle('AS5:AU5')->applyFromArray($styleArray);
        $sheet->getStyle('AS5:AU5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('AS5', $class_name);
        $sheet->mergeCells('A6:C6');
        $sheet->setCellValue('A6', '');
        $sheet->getStyle('A7:C7')->applyFromArray($styleArray);
        $sheet->getStyle('A7:C7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle('A7:C7')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('A7:C7')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to F1
        $sheet->getStyle('A7:C7')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to F1
        $sheet->getStyle('A7:C7')->getFill()->getStartColor()->setARGB('FF9152');       //  set red background color for cell A1 to F1
        $sheet->getStyle('A7')->applyFromArray($outlineArray);
        $sheet->getStyle('B7')->applyFromArray($outlineArray);
        $sheet->getStyle('C7')->applyFromArray($outlineArray);
        $sheet->setCellValue('A7', 'S/N');
        $sheet->setCellValue('B7', 'NAME OF STUDENTS');
        $sheet->setCellValue('C7', 'GENDER (M/F)');

        // $sheet->getStyle('A1:F1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to F1
        $sheet->getStyle('A6:' . $alphabet[$no_of_count] . '6')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to F1
        $sheet->getStyle('A6:' . $alphabet[$no_of_count] . '6')->getFill()->getStartColor()->setARGB('FFC003');       //  set red background color for cell A1 to F1

        //  fill subject names/codes to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            $sheet->mergeCells($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6');           //  merge cells that contains each subject name starting from D
            $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);  //  center align texts in cells containing each subject name starting from D                           //  merge cells in 3s to prefil subjects
            $sheet->setCellValue($alphabet[$cell_count] . '6', $subjects[$cell]['subject_name']);             //  Autofill subject names into appropriate columns starting from D
            $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->applyFromArray($outlineArray);                  //  apply outline from array to subject name cells from D
            $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + 3)] . '7')->applyFromArray($outlineArray);                  //  apply outline from array to CA cells from D
            // for ($i = 0; $i <= ($no_of_applicants - 1); $i++) {
            //     $sheet->getStyle($alphabet[$cell_count] . ($i + 7) . ':' . $alphabet[($cell_count + 2)] . ($i + 7))->applyFromArray($outlineArray);
            //     $sheet->getStyle($alphabet[$cell_count] . ($i + 7) . ':' . $alphabet[($cell_count + 2)] . ($i + 7))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            // }
            $cell_count += 4;
        }

        $sheet->mergeCells($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6');
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->applyFromArray($outlineArray);
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->applyFromArray($styleArray);
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getFill()->getStartColor()->setARGB('FFC003');

        $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + 3)] . '7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + 3)] . '7')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + 3)] . '7')->applyFromArray($outlineArray);
        $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + 3)] . '7')->applyFromArray($styleArray);

        for ($cell = $cell_count; $cell < ($cell_count + 4); $cell++) {
            $sheet->getStyle($alphabet[$cell] . '7')->getAlignment()->setTextRotation(90);
            $sheet->getColumnDimension($alphabet[$cell])->setWidth(8);
        }

        $sheet->setCellValue($alphabet[$cell_count] . '6', 'SUMMARY');
        $sheet->setCellValue($alphabet[$cell_count] . '7', 'CUMM. WEIGHTED
        AVERAGE');
        $sheet->setCellValue($alphabet[$cell_count + 1] . '7', 'POSITION');
        $sheet->setCellValue($alphabet[$cell_count + 2] . '7', 'NUMBER
        OF SUBJECT TAKEN');
        $sheet->setCellValue($alphabet[$cell_count + 3] . '7', 'REMARKS');

        // auto generate serial numbers and fill into column A, starting from cell A11
        $number = 0;
        for ($cell = 8; $cell <= $row_number; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }

        //   push marks config into array
        foreach ($subjects as $subj) {
            foreach ($score as $sc) {
                array_push($cas, $sc);
            }
        }

        $all_student_score = [];    // array to hold all student score
        //  push all scores into single array to get student position
        for ($cell = 0; $cell <= ($no_of_students - 1); $cell++) {
            $no_of_subject_taken = 0;
            $no_of_subject_taken_score = 0;
            $cell_count = 0;
            for ($cell2 = 0; $cell2 <= ($subject_count - 1); $cell2++) {
                foreach ($subjects[$cell2]['subject_registrations'] as $regs) {
                    if ($regs['user_id'] == $registration[$cell]['user_id'] && $regs['subject_id'] == $subjects[$cell2]['id'] && $regs['result'] != null) {
                        $no_of_subject_taken += 1;

                        $exam_score = $regs['result']['exam_score'] ?? 0;
                        $ca_score = $regs['result']['ca_score'] ?? 0;
                        $tot = intVal($ca_score + $exam_score);
                        $no_of_subject_taken_score += $tot;
                    }
                }
            }

            $all_student_score[$registration[$cell]['user_id']] = round($no_of_subject_taken_score, 2);
        }

        //  auto fill applicants Details to appropriate column
        for ($cell = 0; $cell <= ($no_of_students - 1); $cell++) {
            $sheet->getStyle('A' . ($cell + 8))->applyFromArray($outlineArray);
            $sheet->setCellValue('B' . ($cell + 8), $registration[$cell]['lname'] . " " . $registration[$cell]['fname'] . " " . $registration[$cell]['mname']);     //  auto fill student name starting from column B
            $sheet->getStyle('B' . ($cell + 8))->applyFromArray($outlineArray);
            $sheet->setCellValue('C' . ($cell + 8), $registration[$cell]['sex'] == 'female' ? 'F' : 'M');               //  auto fill applicant fullname starting from column C
            $sheet->getStyle('C' . ($cell + 8))->applyFromArray($outlineArray);

            $no_of_subject_taken = 0;
            $no_of_subject_taken_score = 0;
            $position = '';
            $cell_count = 0;
            for ($cell2 = 0; $cell2 <= ($subject_count - 1); $cell2++) {
                $temp_array = [];
                for ($i = $cell_count; $i < ($cell_count + 4); $i++) {
                    array_push($temp_array, $alphabet[$i]);
                }
                $sheet->getStyle($temp_array[0] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($temp_array[1] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($temp_array[2] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($temp_array[3] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                foreach ($subjects[$cell2]['subject_registrations'] as $regs) {
                    //dd($regs);
                    if ($regs['user_id'] == $registration[$cell]['user_id'] && $regs['subject_id'] == $subjects[$cell2]['id'] && $regs['result'] == null) {
                        //  $no_of_subject_taken += 1;
                        $sheet->setCellValue($temp_array[0] . ($cell + 8), '');
                        $sheet->setCellValue($temp_array[1] . ($cell + 8), '');
                        $sheet->setCellValue($temp_array[2] . ($cell + 8), '');
                        $sheet->setCellValue($temp_array[3] . ($cell + 8), '');
                    }
                    if ($regs['user_id'] == $registration[$cell]['user_id'] && $regs['subject_id'] == $subjects[$cell2]['id'] && $regs['result'] != null) {
                        $no_of_subject_taken += 1;

                        $exam_score = $regs['result']['exam_score'] ?? 0;
                        $ca_score = $regs['result']['ca_score'] ?? 0;
                        $tot = intVal($ca_score + $exam_score);
                        $no_of_subject_taken_score += $tot;

                        $sheet->setCellValue($temp_array[0] . ($cell + 8), $regs['result'] ? $regs['result']['ca_score'] : '');
                        $sheet->setCellValue($temp_array[1] . ($cell + 8), $regs['result'] ? round($regs['result']['exam_score'], 2) : '');
                        $sheet->setCellValue($temp_array[2] . ($cell + 8), round($tot, 2));
                        $sheet->setCellValue($temp_array[3] . ($cell + 8), $regs['result'] ? $regs['result']['gradeRep'] : '');
                    }
                }
                $cell_count += 4;
            }

            $no_of_subject_taken = $no_of_subject_taken == 0 ? 1 : $no_of_subject_taken;

            $average_score = round($no_of_subject_taken_score / $no_of_subject_taken, 2);
            $last_column = array_search($temp_array[3], $alphabet);
            $unused_column = array_slice($alphabet, $last_column + 1);

            arsort($all_student_score);

            $position = array_search($registration[$cell]['user_id'], array_keys($all_student_score)) + 1;

            $sheet->getStyle($unused_column[0] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($unused_column[1] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($unused_column[2] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sheet->setCellValue($unused_column[0] . ($cell + 8), $average_score);
            $sheet->setCellValue($unused_column[1] . ($cell + 8), $position);
            $sheet->setCellValue($unused_column[2] . ($cell + 8), $no_of_subject_taken);
        }

        //  fill CA anxd Exam to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            for ($i = $cell_count; $i < ($cell_count + 4); $i++) {
                $sheet->setCellValue($alphabet[$i] . '7', strtoupper($cas[$i]));
                $sheet->getStyle($alphabet[$i] . '7')->getAlignment()->setTextRotation(90);
                $sheet->getColumnDimension($alphabet[$i])->setWidth(5);
            }
            $cell_count += 4;
        }

        $sheet->getColumnDimension('A')->setWidth(7);
        $sheet->getStyle('A')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getColumnDimension('B')->setWidth(40);
        $sheet->getColumnDimension('C')->setWidth(8);
        $sheet->getStyle('C')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle('D7:' . $alphabet[$no_of_count] . '7')->applyFromArray($styleArray);
        $sheet->getStyle('D7:' . $alphabet[$no_of_count] . '7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }

    //  function to get result marks configuration
    public function get_result_marks_config(Request $request)
    {
        $ses_term_id = $request->sessTerm;

        if ($request->has('progId')) {
            $result_marks_config = DB::table('result_marks_configurations as rm')
                ->join('divisions as d', 'rm.division_id', '=', 'd.id')
                ->join('programmes as prog', 'prog.division_id', '=', 'd.id')
                ->where(['rm.session_term_id' => $ses_term_id, 'prog.id' => $request->progId])->get();
        }

        return $result_marks_config;
    }

    public function getGrade($score)
    {
        $round_score  = round($score, 2);
        $ses_term_id = getActiveTerm($this->subschid)->id;
        $resultGrade = ResultGrade::where('session_term_id', $ses_term_id)
            ->whereRaw("$round_score between min_score and max_score")->first();
        if (is_null($resultGrade)) {
            return '-';
        }
        return $resultGrade->grade;
    }

    //  function to download result sample in excel format
    public function download_result_sample(Request $request)
    {
        $ses_term = $ses_term = SessionTerm::with('session', 'term')->where('id', $request->sessTerm)->first();                                              //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;            //  get the session-term name from session and term
        $ses_term_id = $ses_term->id;                                                             //  get session-term Id
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;          //  get subschool name
        $subschoolTitle = SubSchool::where('id', $this->subschid)->first()->sub_sch_title;        //  get subschool title

        $prog_id = $request->progId;                        //  get program Id from input data sent from the Vue end and hold in variable
        $prog_name = $request->progName;                    //  get program name from input data sent from the Vue end and hold in variable
        $class_desc_id = $request->classId;                 //  get class description Id from input data sent from the Vue end and hold in variable
        $class_desc_name = $request->classname;             //  get class descritpion name from input data sent from the Vue end and hold in variable
        $subject_id = $request->subjectId;                  //  get subject Id from input data sent from the Vue end and hold in variable
        $subject_name = $request->subjectName;              //  get subject name from input data sent from the Vue end and hold in variable
        $student = $request->students;                      //  get students from input data sent from the Vue end and hold in variable
        $student_count = count($student);                   //  get the count/ number of students that registered for the subject and selected class
        $row_number = ($student_count + 11) - 1;            //  calculate the max row number for the selected class to be uploaded
        $ca_breakdown = $request->caBreakDown;              //  get CA/Exam breakdown from input data sent from the vue end and hold in variable
        $category = $request->displayName;                  //  get display name from input data sent from the vue end and hold in variable
        $cabreakdown_count = count($ca_breakdown);          //  get the total number of breakdowns available
        $no_of_count = $cabreakdown_count - 1;              //  subtract 1 from the number of break down to allow it start from 0

        //  array to convert each CA/Exam breakdown to appropriate excel header columns starting from G
        $alphabet = array(
            'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X ', 'Y', 'Z', 'AA', 'AB',
            'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL'
        );


        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!" . $subschoolname . "2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator($subschoolname . ' Result Upload')
            ->setLastModifiedBy($subschoolname . " Subject Teacher")
            ->setTitle($category . " result Upload for " . $subject_name . " - " . "$class_desc_name" . " - " . $ses_term_name)
            ->setSubject("result")
            ->setManager("8ukkjkii")
            ->setDescription("Generated" . $subject_name . " " . $category . " result for " . $class_desc_name)
            ->setKeywords("office 2007 openxml " . $class_desc_name . " " . $category . " Result ")
            ->setCategory("Uploadable Result format ");


        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:G10', 'James');     //  protect cell A1 to G10 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $sheet->getStyle('G11:' . $alphabet[$no_of_count] . $row_number)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);    //  make cell G11 to the max number of breakdown columns editable

        $sheet->getColumnDimension('M')->setVisible(false);    // Hide column M (this holds the values of preogramme id, class Id, subschool title, file type, session term Id, category, type, subject id and user Id)
        $sheet->getColumnDimension('N')->setVisible(false);    // Hide column N (this holds the values of Course registration id)


        // Array containing different fomatting for cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];
        $sheet->getStyle('A2:' . $alphabet[$no_of_count] . '10')->applyFromArray($styleArray);     // set cells A2 to G10 to be bold by picking formatting from the style array

        $sheet->mergeCells('A1:G1');

        $sheet->getStyle('A1:G1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to G1
        $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to G1
        $sheet->getStyle('A1:G1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to G1
        $sheet->getStyle('A1:G8')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to G8

        $sheet->getRowDimension('1')->setRowHeight(20);                                 //  set row height for row 1                                                //  merge cells A1 to F1
        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('A1', 'Kindly upload the same sample of the excel sheet you download for the same subject and class.');
        $sheet->mergeCells('A2:G2');                                                //  merge cells A2 to G2
        $sheet->setCellValue('A2', 'Result Upload for ' . $subschoolname);          //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:G3');                                                //  mege cells A3 to G3
        $sheet->setCellValue('A3', 'Session Term  :- ' . $ses_term_name);                     //  set non editable data to merged cells starting from cell A3
        $sheet->mergeCells('A4:G4');                                                //  merge cells A4 to G4
        $sheet->setCellValue('A4', 'Programme:- ' . $prog_name);                     //  set non editable data to merged cells starting from cell A4
        $sheet->mergeCells('A5:G5');                                                //  merge cells A5 to G5
        $sheet->setCellValue('A5', 'Class:- ' . $class_desc_name);                  //  set non editable data to merged cells starting from cell A5
        $sheet->mergeCells('A6:G6');                                                //  merge cells A6 to G6
        $sheet->setCellValue('A6', 'Subject:- ' . $subject_name);                   //  set non editable data to merged cells starting from cell A6
        $sheet->mergeCells('A7:G7');                                                //  merge cells A7 to G7
        $sheet->setCellValue('A7', 'Category:- ' . $category);                      //  set non editable data to merged cells starting from cell A7
        $sheet->mergeCells('A8:G8');                                                //  merge cells A8 to G8
        // $sheet->setCellValue('A8', 'Type:- ' . $type);                           //  set non editable data to merged cells starting from cell A8
        // $sheet->mergeCells('A9:G9');                                             //  merge cells A9 to G9
        $sheet->setCellValue('A9', '');                                             //  set cell to be empty as a space starting from A9
        $sheet->setCellValue('A10', '#');                                           //  set cell A10 to hold serial number header
        $sheet->getColumnDimension('A')->setWidth(4);                               //  set column width for column A

        // auto generate serial numbers and fill into column A, starting from cell A11
        $number = 0;
        for ($cell = 11; $cell <= $row_number; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }

        //  auto fill student Details to appropriate column
        for ($cell = 0; $cell <= ($student_count - 1); $cell++) {
            $sheet->setCellValue('B' . ($cell + 11), $student[$cell]['user_id']);     //  auto fill student ID starting from column B
            $sheet->setCellValue('C' . ($cell + 11), $student[$cell]['fname']);       //  auto fill student Firstname starting from column C
            $sheet->setCellValue('D' . ($cell + 11), $student[$cell]['lname']);       //  auto fill student lastname starting from column D
            $sheet->setCellValue('E' . ($cell + 11), $student[$cell]['mname']);       //  auto fill student middlename starting from column E
            $sheet->setCellValue('F' . ($cell + 11), $student[$cell]['sex']);         //  auto fill student sex starting from column F
            $sheet->setCellValue('M' . ($cell + 11), $student[$cell]['id']);          //  auto fill student uuid starting from column M
            $sheet->setCellValue('N' . ($cell + 11), $student[$cell]['course_reg_id']);          //  auto fill student uuid starting from column N
        }

        $sheet->setCellValue('B10', 'Student ID');           //  set cell B11 to non editable header (Student ID)
        $sheet->getColumnDimension('B')->setWidth(13);       //  set column width for column B
        $sheet->setCellValue('C10', 'First Name');           //  set cell C11 to non editable header (First Name)
        $sheet->getColumnDimension('C')->setWidth(20);       //  set column width for column C
        $sheet->setCellValue('D10', 'Last Name');            //  set cell D11 to non editable header (Last Name)
        $sheet->getColumnDimension('D')->setWidth(20);       //  set column width for column D
        $sheet->setCellValue('E10', 'Middle Name');          //  set cell E11 to non editable header (Middle Name)
        $sheet->getColumnDimension('E')->setWidth(20);       //  set column width for column E
        $sheet->setCellValue('F10', 'Sex');                  //  set cell F11 to non editable header (Sex)
        $sheet->getColumnDimension('F')->setWidth(8);        //  set column width for column F

        /*
            Loop through the CA/Exam breakdown and set the appropriate headers on the excel file.
            Also the number of excel column headers will be based on the number of breakdowns specified
        */
        foreach ($ca_breakdown as $key => $value) {
            $column = array_search($key, array_keys($ca_breakdown));             //  get the numeric index of each CA/Exam breakdown key
            $sheet->setCellValue($alphabet[$column] . '10', $value['display_name'] . ' Score');     //  set cell to non editable header starting from G (Score)
            $sheet->getColumnDimension($alphabet[$column])->setWidth(15);       //  set column width for column starting from G

            // loop to set validation on Score input starting from cell G to the last column based on the number of breakdowns specified and make sure it only contains number specifications
            for ($cell = 11; $cell <= $row_number; $cell++) {
                $validation = $sheet->getCell($alphabet[$column] . $cell)->getDataValidation();
                $validation->setType(DataValidation::TYPE_DECIMAL);
                $validation->setErrorStyle(DataValidation::STYLE_STOP);
                $validation->setAllowBlank(false);
                $validation->setShowInputMessage(true);
                $validation->setShowErrorMessage(true);
                $validation->setErrorTitle('Input error');
                $validation->setError('Number is not allowed!');
                $validation->setPromptTitle('Allowed input');
                $validation->setPrompt('Only numbers between 0 and ' . $value['max_score'] . ' are allowed.');
                $validation->setFormula1(0);
                $validation->setFormula2($value['max_score']);
            }
        }

        $sheet->setCellValue('M1', 'result');               //  set hidden cell M1 to non editable value (result)
        $sheet->setCellValue('M2', $subschoolTitle);        //  set hidden cell M2 to non editable value (Subschool ID)
        $sheet->setCellValue('M3', $ses_term_id);           //  set hidden cell M3 to non editable value (session term Id)
        $sheet->setCellValue('M4', $prog_id);               //  set hidden cell M4 to non editable value (Programme ID)
        $sheet->setCellValue('M5', $class_desc_id);         //  set hidden cell M5 to non editable value (Class Description ID)
        $sheet->setCellValue('M6', $subject_id);            //  set hidden cell M6 to non editable value (Subject ID)
        $sheet->setCellValue('M7', $category);              //  set hidden cell M7 to non editable value (Category)



        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }

    //  function to download result sample with combined subjects in excel format
    public function download_combined_subject_result_sample(Request $request)
    {
        // return $request->all();
        $ses_term = SessionTerm::with('session', 'term')->where('id', $request->sessTerm)->first();                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;            //  get the session-term name from session and term
        $ses_term_id = $ses_term->id;                                                             //  get session-term Id
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;          //  get subschool name
        $subschoolTitle = SubSchool::where('id', $this->subschid)->first()->sub_sch_title;        //  get subschool title

        $prog_id = $request->progId;                        //  get program Id from input data sent from the Vue end and hold in variable
        $prog_name = $request->progName;                    //  get program name from input data sent from the Vue end and hold in variable
        $class_desc_id = $request->classId;                 //  get class description Id from input data sent from the Vue end and hold in variable
        $class_desc_name = $request->classname;             //  get class descritpion name from input data sent from the Vue end and hold in variable
        $student = StudentRegistration::join('users as u', 'u.id', 'student_registrations.user_id')->select('u.*', 'student_registrations.user_id as uuid')
            ->where(['programme_id' => $prog_id, 'class_description_id' => $class_desc_id, 'session_term_id' => $ses_term_id]);;                      //  get students from input data sent from the Vue end and hold in variable
        $student_count = $student->count();                   //  get the count/ number of students that registered for the subject and selected class
        $row_number = ($student_count + 10) - 1;            //  calculate the max row number for the selected class to be uploaded
        $category = $request->category;                  //  get display name from input data sent from the vue end and hold in variable
        $original_subjects = $request->data;
        $ca_data = $request->caData;
        $ca_count = count($ca_data);
        $subjects = [];

        foreach ($original_subjects as $key => $subj) {
            if ($category == 'ca') {
                if (count($subj['result']) == 0) {
                    array_push($subjects, $subj);
                }
            }
            if ($category == 'exam') {
                if ($subj['exam_upload_count'] == 0) {
                    array_push($subjects, $subj);
                }
            }
        }

        $subject_count = count($subjects);
        $no_of_count = $subject_count > 0 ? ($subject_count * $ca_count) - 1 : 0;

        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        $alphabet = array(
            'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z',
            'AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN', 'AO', 'AP',
            'AQ', 'AR', 'AS', 'AT', 'AU', 'AV', 'AW', 'AX', 'AY', 'AZ', 'BA', 'BB', 'BC', 'BD', 'BE', 'BF', 'BG', 'BH',
            'BI', 'BJ', 'BK', 'BL', 'BM', 'BN', 'BO', 'BP', 'BQ', 'BR', 'BS', 'BT', 'BU', 'BV', 'BW', 'BX', 'BY', 'BZ',
            'CA', 'CB', 'CC', 'CD', 'CE', 'CF', 'CG', 'CH', 'CI', 'CJ', 'CK', 'CL', 'CM', 'CN', 'CO', 'CP', 'CQ', 'CR',
            'CS', 'CT', 'CU', 'CV', 'CW', 'CX', 'CY', 'CZ', 'DA', 'DB', 'DC', 'DD', 'DE', 'DF', 'DG'
        );

        $ca_array = array(
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
        );

        $a = array_filter($ca_array, function ($el) use ($ca_count) {
            if ($ca_count == 1) {
                return $el == 'ca1';
            } elseif ($ca_count == 2) {
                return $el == 'ca1' || $el == 'ca2';
            }
            return $el;
        });
        $CAs = array_values($a);

        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!" . $subschoolname . "2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator($subschoolname . ' Result Upload')
            ->setLastModifiedBy($subschoolname . " Subject Teacher")
            ->setTitle($category . " result Upload for " . "$class_desc_name" . " - " . $ses_term_name)
            ->setSubject("result")
            ->setManager("8ukkjkii")
            ->setDescription("Generated " . $category . " result for " . $class_desc_name)
            ->setKeywords("office 2007 openxml " . $class_desc_name . " " . $category . " Result ")
            ->setCategory("Uploadable Result format ");


        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:G10', 'James');     //  protect cell A1 to G10 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $sheet->getStyle('E10:' . $alphabet[$no_of_count] . $row_number)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);    //  make cell G11 to the max number of breakdown columns editable

        $sheet->getColumnDimension('XX')->setVisible(false);    // Hide column M (this holds the values of preogramme id, class Id, subschool title, file type, session term Id, category, type, subject id and user Id)

        $sheet->getColumnDimension('YY')->setVisible(false);    // Hide column YY (this holds the values of Student  UUID)

        // Array containing Bold fomatting for defined cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];

        //  Array containing border outline for defined cells
        $outlineArray = [
            'borders' => [
                'outline' => [
                    'borderStyle' => Border::BORDER_THICK,
                    //'color' => ['argb' => 'FFFF0000'],
                ],
            ],
        ];

        $sheet->getStyle('A2:' . $alphabet[$no_of_count] . '9')->applyFromArray($styleArray);     // set cells A2 to G10 to be bold by picking formatting from the style array

        $sheet->getStyle('A8:D8')->applyFromArray($outlineArray);
        $sheet->getStyle('A9')->applyFromArray($outlineArray);
        $sheet->getStyle('B9')->applyFromArray($outlineArray);
        $sheet->getStyle('C9')->applyFromArray($outlineArray);
        $sheet->getStyle('D9')->applyFromArray($outlineArray);

        $sheet->mergeCells('A1:Z1');

        $sheet->getStyle('A1:Z1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to G1
        $sheet->getStyle('A1:Z1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to G1
        $sheet->getStyle('A1:Z1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to G1
        $sheet->getStyle('A1:Z8')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to G8

        $sheet->getRowDimension('1')->setRowHeight(20);                                 //  set row height for row 1
        $sheet->getRowDimension('2')->setRowHeight(20);                                 //  set row height for row 2
        $sheet->getRowDimension('3')->setRowHeight(20);                                 //  set row height for row 3
        $sheet->getRowDimension('4')->setRowHeight(20);                                 //  set row height for row 4
        $sheet->getRowDimension('5')->setRowHeight(20);                                 //  set row height for row 5
        $sheet->getRowDimension('6')->setRowHeight(20);                                 //  set row height for row 6

        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('A1', 'Kindly upload the same sample of the excel sheet you download for the same class.');
        $sheet->mergeCells('A2:G2');                                                //  merge cells A2 to G2
        $sheet->setCellValue('A2', 'Result Upload for ' . $subschoolname);          //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:G3');                                                //  mege cells A3 to G3
        $sheet->mergeCells('A8:D8');
        $sheet->setCellValue('A3', 'Session Term  :- ' . $ses_term_name);                     //  set non editable data to merged cells starting from cell A3
        $sheet->mergeCells('A4:G4');                                                //  merge cells A4 to G4
        $sheet->setCellValue('A4', 'Programme:- ' . $prog_name);                     //  set non editable data to merged cells starting from cell A4
        $sheet->mergeCells('A5:G5');                                                //  merge cells A5 to G5
        $sheet->setCellValue('A5', 'Class:- ' . $class_desc_name);                  //  set non editable data to merged cells starting from cell A5
        $sheet->mergeCells('A6:G6');                                                //  merge cells A6 to G6
        $sheet->setCellValue('A6', 'Category:- ' . strtoupper($category));                      //  set non editable data to merged cells starting from cell A6
        $sheet->mergeCells('A7:G7');                                                //  merge cells A7 to G7
        $sheet->setCellValue('A7', '');
        //  set non editable data to  A10 to hold serial number header
        $sheet->getColumnDimension('A')->setWidth(4);                               //  set column width for column A

        //  fill subject names/codes to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            $sheet->mergeCells($alphabet[$cell_count] . '8:' . $alphabet[($cell_count + ($ca_count - 1))] . '8');           //  merge cells that contains each subject name starting from D
            $sheet->getStyle($alphabet[$cell_count] . '8:' . $alphabet[($cell_count + ($ca_count - 1))] . '8')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);  //  center align texts in cells containing each subject name starting from D                           //  merge cells in 3s to prefil subjects
            $sheet->setCellValue($alphabet[$cell_count] . '8', strtoupper($subjects[$cell]['subject_name']));             //  Autofill subject names into appropriate columns starting from D
            $sheet->getStyle($alphabet[$cell_count] . '8:' . $alphabet[($cell_count + ($ca_count - 1))] . '8')->applyFromArray($outlineArray);                  //  apply outline from array to subject name cells from D
            $sheet->getStyle($alphabet[$cell_count] . '9:' . $alphabet[($cell_count + ($ca_count - 1))] . '9')->applyFromArray($outlineArray);                  //  apply outline from array to CA cells from D
            for ($i = 0; $i <= ($student_count - 1); $i++) {
                $sheet->getStyle($alphabet[$cell_count] . ($i + 10) . ':' . $alphabet[($cell_count + ($ca_count - 1))] . ($i + 10))->applyFromArray($outlineArray);
                $sheet->getStyle($alphabet[$cell_count] . ($i + 10) . ':' . $alphabet[($cell_count + ($ca_count - 1))] . ($i + 10))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            }
            $cell_count += $ca_count;
        }

        $sheet->getStyle('A9:' . 'A' . $row_number)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);

        // auto generate serial numbers and fill into column A, starting from cell A11
        $number = 0;
        for ($cell = 10; $cell <= $row_number; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }

        $student = $student->get()->toArray();

        //  auto fill students Details to appropriate column
        for ($cell = 0; $cell <= ($student_count - 1); $cell++) {
            $sheet->getStyle('A' . ($cell + 10))->applyFromArray($outlineArray);
            $sheet->setCellValue('B' . ($cell + 10), $student[$cell]['user_id']);     //  auto fill applicant Form Number starting from column B
            $sheet->getStyle('B' . ($cell + 10))->applyFromArray($outlineArray);
            $sheet->setCellValue('C' . ($cell + 10), $student[$cell]['lname'] . " " . $student[$cell]['fname'] . " " . $student[$cell]['mname']);               //  auto fill applicant fullname starting from column C
            $sheet->getStyle('C' . ($cell + 10))->applyFromArray($outlineArray);
            $sheet->getStyle('D' . ($cell + 10))->applyFromArray($outlineArray);
            $sheet->setCellValue('D' . ($cell + 10), $student[$cell]['sex']);
            $sheet->setCellValue('YY' . ($cell + 10), $student[$cell]['uuid']);          //  auto fill student uuid starting from column M
        }

        //  fill CAs to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            for ($i = $cell_count; $i < ($cell_count + $ca_count); $i++) {
                $sheet->getColumnDimension($alphabet[$i])->setWidth(13);
                if ($category == 'ca') {
                    if ($ca_count > 1) {
                        if ($i < $ca_count) {
                            $sheet->setCellValue($alphabet[$i] . '9', $ca_data[$CAs[$i]]['display_name']);
                        } else {
                            $sheet->setCellValue($alphabet[$i] . '9', $ca_data[$CAs[($i - $ca_count)]]['display_name']);
                        }
                    } else {
                        $sheet->setCellValue($alphabet[$i] . '9', $ca_data[$CAs[0]]['display_name']);
                    }
                } else {
                    $sheet->setCellValue($alphabet[$i] . '9', $ca_data[$CAs[0]]['display_name']);
                }
            }
            $cell_count += $ca_count;
        }

        $sheet->setCellValue('A9', '#');                      //  set cell A9 to non editable header (Serial Number)
        $sheet->getColumnDimension('A')->setWidth(4);
        $sheet->setCellValue('B9', 'STUDENT ID');            //  set cell B9 to non editable header (Form Number)
        $sheet->getColumnDimension('B')->setWidth(20);       //  set column width for column B
        $sheet->setCellValue('C9', 'FULLNAME');              //  set cell C11 to non editable header (Fullname)
        $sheet->getColumnDimension('C')->setWidth(37);       //  set column width for column C
        $sheet->setCellValue('D9', 'SEX');              //  set cell C11 to non editable header (Fullname)
        $sheet->getColumnDimension('D')->setWidth(15);       //
        // $ca_data[$CAs[$i]]['display_name']

        $cell_count = 0;
        for ($cell = 0; $cell <= $no_of_count; $cell++) {
            for ($i = 0; $i <= ($student_count - 1); $i++) {
                $validation = $sheet->getCell($alphabet[($cell + $cell_count)] . ($i + 10))->getDataValidation();
                $validation->setType(DataValidation::TYPE_DECIMAL);
                $validation->setErrorStyle(DataValidation::STYLE_STOP);
                $validation->setAllowBlank(false);
                $validation->setShowInputMessage(true);
                $validation->setShowErrorMessage(true);
                $validation->setErrorTitle('Input error');
                $validation->setError('Number is not allowed!');
                $validation->setPromptTitle('Allowed input');
                $validation->setPrompt('Only numbers between 0 and ' . $category == 'ca' ? $ca_data[$CAs[($cell + $cell_count)]]['max_score'] : $ca_data[$CAs[0]]['max_score'] . ' are allowed.');
                $validation->setFormula1(0);
                $validation->setFormula2($category == 'ca' ? $ca_data[$CAs[($cell + $cell_count)]]['max_score'] : $ca_data[$CAs[0]]['max_score']);
            }
            //     if ($cell_count > 2){
            //         $cell_count = 0;
            //     }
            //     $cell_count ++;
        }

        $sheet->setCellValue('XX1', 'result');               //  set hidden cell M1 to non editable value (result)
        $sheet->setCellValue('XX2', $subschoolTitle);        //  set hidden cell M2 to non editable value (Subschool ID)
        $sheet->setCellValue('XX3', $ses_term_id);           //  set hidden cell M3 to non editable value (session term Id)
        $sheet->setCellValue('XX4', $prog_id);               //  set hidden cell M4 to non editable value (Programme ID)
        $sheet->setCellValue('XX5', $class_desc_id);         //  set hidden cell M5 to non editable value (Class Description ID)
        $sheet->setCellValue('XX7', $category);              //  set hidden cell M7 to non editable value (Category)

        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }

    public function download_combined_ca_and_exam_result_sample(Request $request)
    {
        $ses_term = SessionTerm::with('session', 'term')->where('id', $request->sessTerm)->first();                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;            //  get the session-term name from session and term
        $ses_term_id = $ses_term->id;                                                             //  get session-term Id
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;          //  get subschool name
        $subschoolTitle = SubSchool::where('id', $this->subschid)->first()->sub_sch_title;        //  get subschool title

        $prog_id = $request->progId;                        //  get program Id from input data sent from the Vue end and hold in variable
        $prog_name = $request->progName;                    //  get program name from input data sent from the Vue end and hold in variable
        $class_desc_id = $request->classId;                 //  get class description Id from input data sent from the Vue end and hold in variable
        $class_desc_name = $request->classname;             //  get class descritpion name from input data sent from the Vue end and hold in variable
        $student = StudentRegistration::join('users as u', 'u.id', 'student_registrations.user_id')->select('u.*', 'student_registrations.user_id as uuid')
            ->where(['programme_id' => $prog_id, 'class_description_id' => $class_desc_id, 'session_term_id' => $ses_term_id]);
        //  get students from input data sent from the Vue end and hold in variable

        $registered_students = DB::table('course_registration as cr')
            ->join('student_registrations as sr', 'sr.id', '=', 'cr.student_reg_id')
            ->join('session_terms as st', 'st.id', 'cr.session_term_id')
            ->join('users as u', 'u.id', '=', 'cr.user_id')
            ->select('cr.id as course_reg_id', 'u.id', 'u.fname', 'u.lname', 'u.mname', 'u.user_id', 'u.sex')
            ->where([
                'cr.subject_id' => $request->data['subject_id'], 'sr.class_description_id' => $class_desc_id,
                'cr.session_term_id' => $ses_term_id, 'st.sub_school_id' => $this->subschid,
                'sr.programme_id' => $prog_id
            ])
            ->orderBy('u.lname');

        $student = $registered_students->whereNotIn('cr.id', DB::table('results as res')->where('res.session_term_id', $ses_term_id)
            ->pluck('res.course_reg_id')->toArray())
            ->orWhereIn('cr.id', DB::table('results as res')
                ->join('course_registration as cr', 'cr.id', 'res.course_reg_id')
                ->join('student_registrations as sr', 'sr.id', '=', 'cr.student_reg_id')
                ->where([
                    'res.session_term_id' => $ses_term_id, 'exam_score' => null, 'ca' => null,
                    'cr.subject_id' => $request->data['subject_id'], 'sr.class_description_id' => $class_desc_id
                ])
                ->pluck('res.course_reg_id')->toArray());

        $student_count = $student->count();                   //  get the count/ number of students that registered for the subject and selected class
        $row_number = ($student_count + 10) - 1;            //  calculate the max row number for the selected class to be uploaded
        $category = $request->category;                  //  get display name from input data sent from the vue end and hold in variable
        $original_subjects = $request->data;
        $ca_data = $request->caData;
        $ca_count = count($ca_data);
        $subjects = Subject::without('programme_subject')->where('id', $request->data['subject_id'])->get()->toArray();

        $subject_count = count($subjects);
        $no_of_count = $subject_count > 0 ? ($subject_count * $ca_count)  : 0;

        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        $alphabet = array(
            'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z',
            'AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN', 'AO', 'AP',
            'AQ', 'AR', 'AS', 'AT', 'AU', 'AV', 'AW', 'AX', 'AY', 'AZ', 'BA', 'BB', 'BC', 'BD', 'BE', 'BF', 'BG', 'BH',
            'BI', 'BJ', 'BK', 'BL', 'BM', 'BN', 'BO', 'BP', 'BQ', 'BR', 'BS', 'BT', 'BU', 'BV', 'BW', 'BX', 'BY', 'BZ',
            'CA', 'CB', 'CC', 'CD', 'CE', 'CF', 'CG', 'CH', 'CI', 'CJ', 'CK', 'CL', 'CM', 'CN', 'CO', 'CP', 'CQ', 'CR',
            'CS', 'CT', 'CU', 'CV', 'CW', 'CX', 'CY', 'CZ', 'DA', 'DB', 'DC', 'DD', 'DE', 'DF', 'DG'
        );

        $ca_array = array(
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
        );

        $a = array_filter($ca_array, function ($el) use ($ca_count) {
            if ($ca_count == 1) {
                return $el == 'ca1';
            } elseif ($ca_count == 2) {
                return $el == 'ca1' || $el == 'ca2';
            }
            return $el;
        });
        $CAs = array_values($a);

        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!" . $subschoolname . "2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator($subschoolname . ' Result Upload')
            ->setLastModifiedBy($subschoolname . " Subject Teacher")
            ->setTitle($category . " result Upload for " . "$class_desc_name" . " - " . $ses_term_name)
            ->setSubject("result")
            ->setManager("8ukkjkii")
            ->setDescription("Generated " . $category . " result for " . $class_desc_name)
            ->setKeywords("office 2007 openxml " . $class_desc_name . " " . $category . " Result ")
            ->setCategory("Uploadable Result format ");


        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:G10', 'James');     //  protect cell A1 to G10 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $sheet->getStyle('E10:' . $alphabet[$no_of_count] . $row_number)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);    //  make cell G11 to the max number of breakdown columns editable

        $sheet->getColumnDimension('XX')->setVisible(false);    // Hide column M (this holds the values of preogramme id, class Id, subschool title, file type, session term Id, category, type, subject id and user Id)

        $sheet->getColumnDimension('YY')->setVisible(false);    // Hide column YY (this holds the values of Student  UUID)

        // Array containing Bold fomatting for defined cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];

        //  Array containing border outline for defined cells
        $outlineArray = [
            'borders' => [
                'outline' => [
                    'borderStyle' => Border::BORDER_THICK,
                    //'color' => ['argb' => 'FFFF0000'],
                ],
            ],
        ];

        $sheet->getStyle('A2:' . $alphabet[$no_of_count] . '9')->applyFromArray($styleArray);     // set cells A2 to G10 to be bold by picking formatting from the style array

        $sheet->getStyle('A8:D8')->applyFromArray($outlineArray);
        $sheet->getStyle('A9')->applyFromArray($outlineArray);
        $sheet->getStyle('B9')->applyFromArray($outlineArray);
        $sheet->getStyle('C9')->applyFromArray($outlineArray);
        $sheet->getStyle('D9')->applyFromArray($outlineArray);

        $sheet->mergeCells('A1:Z1');

        $sheet->getStyle('A1:Z1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to G1
        $sheet->getStyle('A1:Z1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to G1
        $sheet->getStyle('A1:Z1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to G1
        $sheet->getStyle('A1:Z8')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to G8

        $sheet->getRowDimension('1')->setRowHeight(20);                                 //  set row height for row 1
        $sheet->getRowDimension('2')->setRowHeight(20);                                 //  set row height for row 2
        $sheet->getRowDimension('3')->setRowHeight(20);                                 //  set row height for row 3
        $sheet->getRowDimension('4')->setRowHeight(20);                                 //  set row height for row 4
        $sheet->getRowDimension('5')->setRowHeight(20);                                 //  set row height for row 5
        $sheet->getRowDimension('6')->setRowHeight(20);                                 //  set row height for row 6

        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('A1', 'Kindly upload the same sample of the excel sheet you download for the same class.');
        $sheet->mergeCells('A2:G2');                                                //  merge cells A2 to G2
        $sheet->setCellValue('A2', 'Result Upload for ' . $subschoolname);          //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:G3');                                                //  mege cells A3 to G3
        $sheet->mergeCells('A8:D8');
        $sheet->setCellValue('A3', 'Session Term  :- ' . $ses_term_name);                     //  set non editable data to merged cells starting from cell A3
        $sheet->mergeCells('A4:G4');                                                //  merge cells A4 to G4
        $sheet->setCellValue('A4', 'Programme:- ' . $prog_name);                     //  set non editable data to merged cells starting from cell A4
        $sheet->mergeCells('A5:G5');                                                //  merge cells A5 to G5
        $sheet->setCellValue('A5', 'Class:- ' . $class_desc_name);                  //  set non editable data to merged cells starting from cell A5
        $sheet->mergeCells('A6:G6');                                                //  merge cells A6 to G6
        $sheet->setCellValue('A6', 'Category:- ' . strtoupper($category));                      //  set non editable data to merged cells starting from cell A6
        $sheet->mergeCells('A7:G7');                                                //  merge cells A7 to G7
        $sheet->setCellValue('A7', '');
        //  set non editable data to  A10 to hold serial number header
        $sheet->getColumnDimension('A')->setWidth(4);                               //  set column width for column A

        //  fill subject names/codes to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            $sheet->mergeCells($alphabet[$cell_count] . '8:' . $alphabet[($cell_count + ($ca_count))] . '8');           //  merge cells that contains each subject name starting from D
            $sheet->getStyle($alphabet[$cell_count] . '8:' . $alphabet[($cell_count + ($ca_count))] . '8')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);  //  center align texts in cells containing each subject name starting from D                           //  merge cells in 3s to prefil subjects
            $sheet->setCellValue($alphabet[$cell_count] . '8', strtoupper($subjects[$cell]['subject_name']));             //  Autofill subject names into appropriate columns starting from D
            $sheet->getStyle($alphabet[$cell_count] . '8:' . $alphabet[($cell_count + ($ca_count))] . '8')->applyFromArray($outlineArray);                  //  apply outline from array to subject name cells from D
            $sheet->getStyle($alphabet[$cell_count] . '9:' . $alphabet[($cell_count + ($ca_count))] . '9')->applyFromArray($outlineArray);                  //  apply outline from array to CA cells from D
            for ($i = 0; $i <= ($student_count - 1); $i++) {
                $sheet->getStyle($alphabet[$cell_count] . ($i + 10) . ':' . $alphabet[($cell_count + ($ca_count))] . ($i + 10))->applyFromArray($outlineArray);
                $sheet->getStyle($alphabet[$cell_count] . ($i + 10) . ':' . $alphabet[($cell_count + ($ca_count))] . ($i + 10))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            }
            $cell_count += $ca_count;
        }

        $sheet->getStyle('A9:' . 'A' . $row_number)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);

        // auto generate serial numbers and fill into column A, starting from cell A11
        $number = 0;
        for ($cell = 10; $cell <= $row_number; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }

        $student = $student->get()->toArray();

        //  auto fill students Details to appropriate column
        for ($cell = 0; $cell <= ($student_count - 1); $cell++) {
            $sheet->getStyle('A' . ($cell + 10))->applyFromArray($outlineArray);
            $sheet->setCellValue('B' . ($cell + 10), $student[$cell]->user_id);     //  auto fill applicant Form Number starting from column B
            $sheet->getStyle('B' . ($cell + 10))->applyFromArray($outlineArray);
            $sheet->setCellValue('C' . ($cell + 10), $student[$cell]->lname . " " . $student[$cell]->fname . " " . $student[$cell]->mname);               //  auto fill applicant fullname starting from column C
            $sheet->getStyle('C' . ($cell + 10))->applyFromArray($outlineArray);
            $sheet->getStyle('D' . ($cell + 10))->applyFromArray($outlineArray);
            $sheet->setCellValue('D' . ($cell + 10), $student[$cell]->sex);
            $sheet->setCellValue('YY' . ($cell + 10), $student[$cell]->id);          //  auto fill student uuid starting from column M
        }

        //  fill CAs to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            for ($i = $cell_count; $i < ($cell_count + $ca_count); $i++) {
                $sheet->getColumnDimension($alphabet[$i])->setWidth(13);
                // if($category == 'ca') {
                if ($ca_count > 1) {
                    if ($i < $ca_count) {
                        $sheet->setCellValue($alphabet[$i] . '9', $ca_data[$CAs[$i]]['display_name']);
                    } else {
                        $sheet->setCellValue($alphabet[$i] . '9', $ca_data[$CAs[($i - $ca_count)]]['display_name']);
                    }
                } else {
                    $sheet->setCellValue($alphabet[$i] . '9', $ca_data[$CAs[0]]['display_name']);
                }
                // } else {
                //     $sheet->setCellValue($alphabet[$i] . '9', $ca_data[$CAs[0]]['display_name']);
                // }

            }
            $cell_count += $ca_count;
            $sheet->setCellValue($alphabet[$ca_count] . '9', 'Exam');
        }

        $sheet->setCellValue('A9', '#');                      //  set cell A9 to non editable header (Serial Number)
        $sheet->getColumnDimension('A')->setWidth(4);
        $sheet->setCellValue('B9', 'STUDENT ID');            //  set cell B9 to non editable header (Form Number)
        $sheet->getColumnDimension('B')->setWidth(20);       //  set column width for column B
        $sheet->setCellValue('C9', 'FULLNAME');              //  set cell C11 to non editable header (Fullname)
        $sheet->getColumnDimension('C')->setWidth(37);       //  set column width for column C
        $sheet->setCellValue('D9', 'SEX');              //  set cell C11 to non editable header (Fullname)
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(15);

        $cell_count = 0;
        for ($cell = 0; $cell <= $no_of_count; $cell++) {
            if ($cell < $ca_count) {
                for ($i = 0; $i <= ($student_count - 1); $i++) {
                    $validation = $sheet->getCell($alphabet[($cell + $cell_count)] . ($i + 10))->getDataValidation();
                    $validation->setType(DataValidation::TYPE_DECIMAL);
                    $validation->setErrorStyle(DataValidation::STYLE_STOP);
                    $validation->setAllowBlank(false);
                    $validation->setShowInputMessage(true);
                    $validation->setShowErrorMessage(true);
                    $validation->setErrorTitle('Input error');
                    $validation->setError('Number is not allowed!');
                    $validation->setPromptTitle('Allowed input');
                    $validation->setPrompt('Only numbers between 0 and ' . $ca_data[$CAs[($cell + $cell_count)]]['max_score'] . ' are allowed.');
                    $validation->setFormula1(0);
                    $validation->setFormula2($ca_data[$CAs[($cell + $cell_count)]]['max_score']);
                }
            } else {
                for ($i = 0; $i <= ($student_count - 1); $i++) {
                    $validation = $sheet->getCell($alphabet[($cell + $cell_count)] . ($i + 9))->getDataValidation();
                    $validation->setType(DataValidation::TYPE_DECIMAL);
                    $validation->setErrorStyle(DataValidation::STYLE_STOP);
                    $validation->setAllowBlank(false);
                    $validation->setShowInputMessage(true);
                    $validation->setShowErrorMessage(true);
                    $validation->setErrorTitle('Input error');
                    $validation->setError('Number is not allowed!');
                    $validation->setPromptTitle('Allowed input');
                    $validation->setPrompt('Only numbers between 0 and ' . $request->exam_max . ' are allowed.');
                    $validation->setFormula1(0);
                    $validation->setFormula2($request->exam_max);
                }
            }
        }

        $sheet->setCellValue('XX1', 'result');               //  set hidden cell M1 to non editable value (result)
        $sheet->setCellValue('XX2', $subschoolTitle);        //  set hidden cell M2 to non editable value (Subschool ID)
        $sheet->setCellValue('XX3', $ses_term_id);           //  set hidden cell M3 to non editable value (session term Id)
        $sheet->setCellValue('XX4', $prog_id);               //  set hidden cell M4 to non editable value (Programme ID)
        $sheet->setCellValue('XX5', $class_desc_id);         //  set hidden cell M5 to non editable value (Class Description ID)
        $sheet->setCellValue('XX7', $category);              //  set hidden cell M7 to non editable value (Category)

        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }

    //  function to upload result file in excel format
    public function upload_result_file(Request $request)
    {
        $ses_term = $ses_term = SessionTerm::with('session', 'term')->where('id', $request->sessTerm)->first();                                               //  get active session-term details
        //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;            //  get the session-term name from session and term
        $ses_term_id = $ses_term->id;                                                             //  get session-term Id
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;          //  get subschool name
        $subschoolTitle = SubSchool::where('id', $this->subschid)->first()->sub_sch_title;        //  get subschool title

        $prog_id = $request->progId;                        //  get program Id from input data sent from the Vue end and hold in variable
        $prog_name = $request->progName;                    //  get program name from input data sent from the Vue end and hold in variable
        $class_desc_id = $request->classId;                 //  get class description Id from input data sent from the Vue end and hold in variable
        $class_desc_name = $request->classname;             //  get class descritpion name from input data sent from the Vue end and hold in variable
        $subject_id = $request->subjectId;                  //  get subject Id from input data sent from the Vue end and hold in variable
        $subject_name = $request->subjectName;              //  get subject name from input data sent from the Vue end and hold in variable
        $student = json_decode($request->students, true);                      //  get students from input data sent from the Vue end and hold in variable
        $student_count = count($student);                   //  get the count/ number of students that registered for the subject and selected class
        $row_number = ($student_count + 11) - 1;            //  calculate the max row number for the selected class to be uploaded
        $ca_breakdown = json_decode($request->caBreakDown, true);              //  get CA/Exam breakdown from input data sent from the vue end and hold in variable
        $category = $request->displayName;                  //  get display name from input data sent from the vue end and hold in variable
        $cabreakdown_count = count($ca_breakdown);          //  get the total number of breakdowns available
        $no_of_count = $cabreakdown_count - 1;              //  subtract 1 from the number of break down to allow it start from 0
        $ca_type = json_decode($request->caType, true);
        $ca_type_count = count($ca_type);
        $format = $request->type;
        $ca_break = new CaBreakdownController();
        $allocation = StaffSubject::where('id', $request->subject_teacher_id)->first();
        $res_pub = ResultsPublish::join('program_class as cp', 'cp.id', 'results_publishes.programme_class_id')
            ->join('class_descriptions as cd', 'cd.program_class_id', 'results_publishes.programme_class_id')
            ->where([
                'cd.id' => $request->class_description_id, 'results_publishes.sub_school_id' => $this->subschid,
                'results_publishes.session_term_id' => $request->sessTerm
            ])->first();

        //  array to convert each CA/Exam breakdown to appropriate excel header columns starting from 7
        $columnNumber = array(7, 8, 9, 10, 11, 12);

        $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
        $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
        $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting


        //  read and decode uploaded file
        $spreadsheet = IOFactory::load($request->file('file'));

        //  get active sheed from the uploaded and read spreadsheet
        $sheet = $spreadsheet->getActiveSheet();

        $highestRow = $sheet->getHighestRow();                       // get the highest row earlier defined during upload;

        $fileType = $sheet->getCell('M1')->getValue();               // read and get the hidden file type from the excel file (i.e result)
        $fileSubschoolTitle = $sheet->getCell('M2')->getValue();     // read and get the hidden subschool title from the excel file
        $fileSessTerm = $sheet->getCell('M3')->getValue();          // read and get the hidden session-term ID from the excel file
        $fileProgramme = $sheet->getCell('M4')->getValue();         // read and get the hidden programme ID from the excel file
        $fileClass = $sheet->getCell('M5')->getValue();             // read and get the hidden class description ID from the excel file
        $fileSubject = $sheet->getCell('M6')->getValue();           // read and get the hidden subject ID from the excel file
        $fileCategory = $sheet->getCell('M7')->getValue();          // read and get the hidden category from the excel file (i.e CA or Exam)

        if (
            $fileSubschoolTitle != '' && $fileSubschoolTitle == $subschoolTitle && $fileType == 'result' &&
            $fileSessTerm == $ses_term_id && $fileProgramme == $prog_id && $fileClass == $class_desc_id &&
            $fileSubject == $subject_id && $fileCategory == $category
        ) {
            $response = [];       //   Array to hold duplicate student name

            $count = 0;

            //$entity = [];

            foreach ($ca_breakdown as $key => $value) {
                //  dd($ca_type);
                $column = array_search($key, array_keys($ca_breakdown));             //  get the numeric index of each CA/Exam breakdown key

                for ($row = 11; $row <= $highestRow; $row++) {
                    $count++;
                    $id = (string)$sheet->getCellByColumnAndRow(13, $row)->getValue();
                    $course_reg_id = $sheet->getCellByColumnAndRow(14, $row)->getValue();
                    if ($count == 1) {
                        $name = $sheet->getCellByColumnAndRow($columnNumber[$column], ($row - 1))->getValue();
                        $display_name = explode(' ', $name)[0];
                    }

                    if ($display_name == 'Exam') {
                        $score = $sheet->getCellByColumnAndRow($columnNumber[$column], $row)->getValue();
                        $student_id = $sheet->getCellByColumnAndRow(2, $row)->getValue();
                        $student_fname = $sheet->getCellByColumnAndRow(3, $row)->getValue();
                        $student_lname = $sheet->getCellByColumnAndRow(4, $row)->getValue();
                        $student_mname = $sheet->getCellByColumnAndRow(5, $row)->getValue();
                        $full_details = $student_lname . ' ' . $student_fname . ' ' . $student_mname . ' (' . $student_id . ')';
                        $result = Result::where(['user_id' => $id, 'course_reg_id' => $course_reg_id])->first();
                        if ($result == null) {
                            array_push($response, ['duplicate' => $full_details]);
                        } else {
                            $result = Result::firstOrNew([
                                'user_id' => $id,
                                'session_term_id' => $ses_term_id,
                                'course_reg_id' => $course_reg_id
                            ]);
                            DB::transaction(function () use ($result, $score, $allocation, $res_pub) {
                                $result->exam_score = $score;
                                $result->save();

                                $allocation->teacher_submit = 'no';
                                $allocation->save();

                                if ($res_pub) {
                                    $res_pub->update([
                                        'spa_publish' => 'no',
                                        'head_of_school_publish' => 'no'
                                    ]);
                                }
                            });
                        }
                    } else {
                        $tt = 0;
                        $status = [];
                        foreach ($ca_breakdown as $ky => $val) {
                            $column = array_search($key, array_keys($ca_breakdown));
                            $score = $sheet->getCellByColumnAndRow($columnNumber[$tt], $row)->getValue();
                            if ($score === '') {
                                array_push($status, 'empty');
                            }
                            $ca_type[$format]['entities']["entity" . ($tt + 1)]['score'] = $score;
                            $tt++;
                        }
                        $result = Result::firstOrNew([
                            'user_id' => $id,
                            'session_term_id' => $ses_term_id,
                            'course_reg_id' => $course_reg_id
                        ]);

                        if ($result->ca == null) {
                            if (!in_array('empty', $status, true)) {
                                $allCa = 0;
                                foreach ($ca_type as $key => $val) {
                                    $allCa += $ca_break->calculateAllCa($val);
                                }
                                DB::transaction(function () use ($result, $ca_type, $allCa, $allocation, $res_pub) {
                                    $result->ca = json_encode($ca_type);
                                    $result->ca_total = $allCa;
                                    $result->save();

                                    $allocation->teacher_submit = 'no';
                                    $allocation->save();

                                    if ($res_pub) {
                                        $res_pub->update([
                                            'spa_publish' => 'no',
                                            'head_of_school_publish' => 'no'
                                        ]);
                                    }
                                });
                            }
                        } else {
                            $tt = 0;
                            $array = json_decode($result->ca, true);
                            $status = [];
                            foreach ($array[$format]['entities'] as $key => $val) {
                                $score = $sheet->getCellByColumnAndRow($columnNumber[$tt], $row)->getValue();
                                if ($score === '') {
                                    array_push($status, 'empty');
                                }
                                $array[$format]['entities']["entity" . ($tt + 1)]['score'] = $score;
                                $tt++;
                            }
                            if (!in_array('empty', $status, true)) {
                                $allCa = 0;
                                foreach ($array as $key => $val) {
                                    $allCa += $ca_break->calculateAllCa($val);
                                }
                                $result = Result::firstOrNew([
                                    'user_id' => $id,
                                    'session_term_id' => $ses_term_id,
                                    'course_reg_id' => $course_reg_id
                                ]);
                                DB::transaction(function () use ($result, $array, $allCa, $allocation, $res_pub) {
                                    $result->ca = json_encode($array);
                                    $result->ca_total = $allCa;
                                    $result->save();

                                    $allocation->teacher_submit = 'no';
                                    $allocation->save();

                                    if ($res_pub) {
                                        $res_pub->update([
                                            'spa_publish' => 'no',
                                            'head_of_school_publish' => 'no'
                                        ]);
                                    }
                                });
                            }
                        }
                    }
                }
            }
            activity()
                ->withProperties([
                    'Subject' => $subject_name,
                    'Class' => $class_desc_name,
                    'Type' => $category,
                    'Programme' => $prog_name
                ])
                ->log('Uploaded ' . $category . ' Scores for ' . $class_desc_name . ' at ' . $subschoolname . ' for ' . $ses_term_name);
            return response()->json($response, 280);
        } else {
            $file_error = [];
            if ($fileSubschoolTitle != $subschoolTitle) {
                array_push($file_error, ['error' => 'This file does not belong to ' . $subschoolname . '. Try downloading the correct file for this school']);
            }
            if ($fileType != 'result') {
                array_push($file_error, ['error' => 'The file you are trying to upload is not a Scores file. Download the appropriate file to upload Scores']);
            }
            if ($fileSessTerm != $ses_term_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $ses_term_name . '. Try uploading the correct file']);
            }
            if ($fileProgramme != $prog_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $prog_name . '. Try downloading the appropriate file for ' . $prog_name . ' or upload the correct file']);
            }
            if ($fileClass != $class_desc_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $class_desc_name . '. Try downloading the appropriate file for ' . $class_desc_name . ' or upload the correct file']);
            }
            if ($fileSubject != $subject_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $subject_name . '. Try downloading the appropriate file for ' . $subject_name . ' or upload the correct file']);
            }
            if ($fileCategory != $category) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $category . '. Try downloading the appropriate file for ' . $category . ' or upload the correct file']);
            }
            return response()->json($file_error, 250);
        }
    }

    //  function to upload combined subject excel score sheet
    public function upload_combined_subject_file(Request $request)
    {
        // return $request->all();
        $ses_term = SessionTerm::with('session', 'term')->where('id', $request->sessTerm)->first();                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;            //  get the session-term name from session and term
        $ses_term_id = $ses_term->id;                                                             //  get session-term Id
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;          //  get subschool name
        $subschoolTitle = SubSchool::where('id', $this->subschid)->first()->sub_sch_title;        //  get subschool title

        $prog_id = $request->progId;                        //  get program Id from input data sent from the Vue end and hold in variable
        $prog_name = $request->progName;                    //  get program name from input data sent from the Vue end and hold in variable
        $class_desc_id = $request->classId;                 //  get class description Id from input data sent from the Vue end and hold in variable
        $class_desc_name = $request->classname;             //  get class descritpion name from input data sent from the Vue end and hold in variable
        $student = StudentRegistration::join('users as u', 'u.id', 'student_registrations.user_id')->select('u.*')
            ->where(['programme_id' => $prog_id, 'class_description_id' => $class_desc_id, 'session_term_id' => $ses_term_id]);;                      //  get students from input data sent from the Vue end and hold in variable
        $student_count = $student->count();                   //  get the count/ number of students that registered for the subject and selected class
        $row_number = ($student_count + 10) - 1;            //  calculate the max row number for the selected class to be uploaded
        $category = $request->category;                  //  get display name from input data sent from the vue end and hold in variable
        $original_subjects = json_decode($request->data, true);
        $ca_data = json_decode($request->caData, true);
        $ca_count = count($ca_data);
        $subjects = [];

        foreach ($original_subjects as $key => $subj) {
            if ($category == 'ca') {
                if (count($subj['result']) == 0) {
                    array_push($subjects, $subj);
                }
            }
            if ($category == 'exam') {
                if ($subj['exam_upload_count'] == 0) {
                    array_push($subjects, $subj);
                }
            }
        }

        $subject_count = count($subjects);
        $no_of_count = $subject_count > 0 ? ($subject_count * $ca_count) - 1 : 0;
        $ca_break = new CaBreakdownController();


        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        $columnNumber = array(
            5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34,
            35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, 64, 65, 66, 67
        );

        $ca_array = array(
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
        );

        $a = array_filter($ca_array, function ($el) use ($ca_count) {
            if ($ca_count == 1) {
                return $el == 'ca1';
            } elseif ($ca_count == 2) {
                return $el == 'ca1' || $el == 'ca2';
            }
            return $el;
        });
        $CAs = array_values($a);

        $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
        $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
        $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting


        //  read and decode uploaded file
        $spreadsheet = IOFactory::load($request->file('file'));

        //  get active sheed from the uploaded and read spreadsheet
        $sheet = $spreadsheet->getActiveSheet();

        $highestRow = $sheet->getHighestRow();                       // get the highest row earlier defined during upload;

        $fileType = $sheet->getCell('XX1')->getValue();               // read and get the hidden file type from the excel file (i.e result)
        $fileSubschoolTitle = $sheet->getCell('XX2')->getValue();     // read and get the hidden subschool title from the excel file
        $fileSessTerm = $sheet->getCell('XX3')->getValue();          // read and get the hidden session-term ID from the excel file
        $fileProgramme = $sheet->getCell('XX4')->getValue();         // read and get the hidden programme ID from the excel file
        $fileClass = $sheet->getCell('XX5')->getValue();             // read and get the hidden class description ID from the excel file
        $fileCategory = $sheet->getCell('XX7')->getValue();          // read and get the hidden category from the excel file (i.e CA or Exam)

        if (
            $fileSubschoolTitle != '' && $fileSubschoolTitle == $subschoolTitle && $fileType == 'result' &&
            $fileSessTerm == $ses_term_id && $fileProgramme == $prog_id && $fileClass == $class_desc_id && $fileCategory == $category
        ) {
            $response = [];       //   Array to hold duplicate student name

            $count = 0;

            if ($category == 'exam') {
                for ($row = 10; $row <= $highestRow; $row++) {
                    $user_id = $sheet->getCellByColumnAndRow(675, $row)->getValue();   //  get applicant is from hidden column YY;
                    $student_name = $sheet->getCellByColumnAndRow(3, $row)->getValue();
                    $cell_count = 0;
                    $status = [];
                    for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
                        $course_reg = CourseRegistration::where(['user_id' => $user_id, 'subject_id' => $subjects[$cell]['subject_id'], 'session_term_id' => $ses_term_id])->first();

                        if ($course_reg) {
                            $result = Result::where(['user_id' => $user_id, 'course_reg_id' => $course_reg->id])->first();

                            if ($result == null) {
                                array_push($response, ['duplicate' => $student_name]);
                            } else {
                                // for ($i = $cell_count; $i < ($cell_count + $ca_count); $i++) {
                                $score = $sheet->getCellByColumnAndRow($columnNumber[$cell], $row)->getValue();

                                $result->exam_score = $score;
                                $result->save();
                                // }
                                // $cell_count += $ca_count;
                            }
                        }
                    }
                }
            } else {
                for ($row = 10; $row <= $highestRow; $row++) {
                    $user_id = $sheet->getCellByColumnAndRow(675, $row)->getValue();   //  get applicant is from hidden column YY;
                    $cell_count = 0;
                    for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
                        $course_reg = CourseRegistration::where(['user_id' => $user_id, 'subject_id' => $subjects[$cell]['subject_id'], 'session_term_id' => $ses_term_id])->first();

                        if ($course_reg) {
                            $result = Result::where(['user_id' => $user_id, 'course_reg_id' => $course_reg->id])->first();

                            if (!$result) {
                                $status = [];
                                for ($i = $cell_count; $i < ($cell_count + $ca_count); $i++) {
                                    $score = $sheet->getCellByColumnAndRow($columnNumber[$i], $row)->getValue();
                                    if ($score === null) {
                                        $status[] = 'empty';
                                    } else {
                                        $status[] = 'filled';
                                    }

                                    if ($score) {
                                        if ($ca_count > 1) {
                                            if ($i < $ca_count) {
                                                $ca_data[$CAs[$i]]['entities']["entity1"]['score'] = $score;
                                            } else {
                                                $ca_data[$CAs[($i - $ca_count)]]['entities']["entity1"]['score'] = $score;
                                            }
                                        } else {
                                            $ca_data[$CAs[0]]['entities']["entity1"]['score'] = $score;
                                        }
                                    }
                                }
                                $uploaded = Result::firstOrNew([
                                    'user_id' => $user_id,
                                    'session_term_id' => $ses_term_id,
                                    'course_reg_id' => $course_reg->id
                                ]);
                                if (in_array('filled', $status, true)) {
                                    $allCa = 0;
                                    foreach ($ca_data as $key => $val) {
                                        $allCa += $ca_break->calculateAllCa($val);
                                    }
                                    $uploaded->ca = json_encode($ca_data);
                                    $uploaded->ca_total = $allCa;
                                    $uploaded->save();
                                }
                            } else {
                                $array = json_decode($result->ca, true);
                                $status = [];

                                for ($i = $cell_count; $i < ($cell_count + $ca_count); $i++) {
                                    $score = $sheet->getCellByColumnAndRow($columnNumber[$i], $row)->getValue();
                                    if ($score === null) {
                                        array_push($status, 'empty');
                                    } else {
                                        array_push($status, 'filled');
                                    }

                                    if ($score) {
                                        if ($ca_count > 1) {
                                            if ($i < $ca_count) {
                                                $ca_data[$CAs[$i]]['entities']["entity1"]['score'] = $score;
                                            } else {
                                                $ca_data[$CAs[($i - $ca_count)]]['entities']["entity1"]['score'] = $score;
                                            }
                                        } else {
                                            $ca_data[$CAs[0]]['entities']["entity1"]['score'] = $score;
                                        }
                                    }
                                }
                                if (in_array('filled', $status, true)) {
                                    $allCa = 0;
                                    foreach ($array as $key => $val) {
                                        $allCa += $ca_break->calculateAllCa($val);
                                    }
                                    $result->ca = json_encode($array);
                                    $result->ca_total = $allCa;
                                    $result->save();
                                }
                            }
                        }
                        $cell_count += $ca_count;
                    }
                }
            }

            activity()
                ->withProperties([
                    'Class' => $class_desc_name,
                    'Type' => $category,
                    'Programme' => $prog_name
                ])
                ->log('Uploaded Combined Subjects ' . $category . ' Scores for ' . $class_desc_name . ' at ' . $subschoolname . ' for ' . $ses_term_name);
            return response()->json($response, 280);
        } else {
            $file_error = [];
            if ($fileSubschoolTitle != $subschoolTitle) {
                array_push($file_error, ['error' => 'This file does not belong to ' . $subschoolname . '. Try downloading the correct file for this school']);
            }
            if ($fileType != 'result') {
                array_push($file_error, ['error' => 'The file you are trying to upload is not a Scores file. Download the appropriate file to upload Scores']);
            }
            if ($fileSessTerm != $ses_term_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $ses_term_name . '. Try uploading the correct file']);
            }
            if ($fileProgramme != $prog_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $prog_name . '. Try downloading the appropriate file for ' . $prog_name . ' or upload the correct file']);
            }
            if ($fileClass != $class_desc_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $class_desc_name . '. Try downloading the appropriate file for ' . $class_desc_name . ' or upload the correct file']);
            }
            if ($fileCategory != $category) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $category . '. Try downloading the appropriate file for ' . $category . ' or upload the correct file']);
            }
            return response()->json($file_error, 250);
        }
    }

    public function upload_ca_and_exam_file(Request $request)
    {
        $ses_term = SessionTerm::with('session', 'term')->where('id', $request->sessTerm)->first();                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;            //  get the session-term name from session and term
        $ses_term_id = $ses_term->id;                                                             //  get session-term Id
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;          //  get subschool name
        $subschoolTitle = SubSchool::where('id', $this->subschid)->first()->sub_sch_title;        //  get subschool title

        $prog_id = $request->progId;                        //  get program Id from input data sent from the Vue end and hold in variable
        $prog_name = $request->progName;                    //  get program name from input data sent from the Vue end and hold in variable
        $class_desc_id = $request->classId;                 //  get class description Id from input data sent from the Vue end and hold in variable
        $class_desc_name = $request->classname;             //  get class descritpion name from input data sent from the Vue end and hold in variable
        // $student = StudentRegistration::join('users as u', 'u.id', 'student_registrations.user_id')->select('u.*')
        // ->where(['programme_id' => $prog_id, 'class_description_id' => $class_desc_id, 'session_term_id' => $ses_term_id]);;                      //  get students from input data sent from the Vue end and hold in variable
        // $student_count = $student->count();                   //  get the count/ number of students that registered for the subject and selected class
        // $row_number = ($student_count + 10) - 1;            //  calculate the max row number for the selected class to be uploaded
        $category = $request->category;                  //  get display name from input data sent from the vue end and hold in variable
        $original_subjects = json_decode($request->data, true);
        $ca_data = json_decode($request->caData, true);
        $ca_count = count($ca_data);
        $subjects = Subject::without('programme_subject')->where('id', $original_subjects['subject_id'])->get()->toArray();

        $subject_count = count($subjects);
        // $no_of_count = $subject_count > 0 ? ($subject_count * $ca_count) - 1 : 0;
        $ca_break = new CaBreakdownController();


        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        $columnNumber = array(
            5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34,
            35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, 64, 65, 66, 67
        );

        $ca_array = array(
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
            'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3', 'ca1', 'ca2', 'ca3',
        );

        $a = array_filter($ca_array, function ($el) use ($ca_count) {
            if ($ca_count == 1) {
                return $el == 'ca1';
            } elseif ($ca_count == 2) {
                return $el == 'ca1' || $el == 'ca2';
            }
            return $el;
        });
        $CAs = array_values($a);

        $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
        $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
        $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting


        //  read and decode uploaded file
        $spreadsheet = IOFactory::load($request->file('file'));

        //  get active sheed from the uploaded and read spreadsheet
        $sheet = $spreadsheet->getActiveSheet();

        $highestRow = $sheet->getHighestRow();                       // get the highest row earlier defined during upload;

        $fileType = $sheet->getCell('XX1')->getValue();               // read and get the hidden file type from the excel file (i.e result)
        $fileSubschoolTitle = $sheet->getCell('XX2')->getValue();     // read and get the hidden subschool title from the excel file
        $fileSessTerm = $sheet->getCell('XX3')->getValue();          // read and get the hidden session-term ID from the excel file
        $fileProgramme = $sheet->getCell('XX4')->getValue();         // read and get the hidden programme ID from the excel file
        $fileClass = $sheet->getCell('XX5')->getValue();             // read and get the hidden class description ID from the excel file
        $fileCategory = $sheet->getCell('XX7')->getValue();          // read and get the hidden category from the excel file (i.e CA or Exam)

        if (
            $fileSubschoolTitle != '' && $fileSubschoolTitle == $subschoolTitle && $fileType == 'result' &&
            $fileSessTerm == $ses_term_id && $fileProgramme == $prog_id && $fileClass == $class_desc_id && $fileCategory == $category
        ) {
            $response = [];       //   Array to hold duplicate student name

            for ($row = 10; $row <= $highestRow; $row++) {
                $user_id = $sheet->getCellByColumnAndRow(675, $row)->getValue(); //  get applicant ID from hidden column YY;
                $cell_count = 0;
                for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
                    $course_reg = CourseRegistration::where(['user_id' => $user_id, 'subject_id' => $subjects[$cell]['id'], 'session_term_id' => $ses_term_id])->first();
                    if ($course_reg) {
                        $result = Result::where(['user_id' => $user_id, 'course_reg_id' => $course_reg->id])->first();
                        if (!$result) {
                            $status = [];
                            for ($i = $cell_count; $i < ($cell_count + $ca_count); $i++) {
                                $score = $sheet->getCellByColumnAndRow($columnNumber[$i], $row)->getValue();
                                if ($score === null) {
                                    $status[] = 'empty';
                                } else {
                                    $status[] = 'filled';
                                }

                                if ($score) {
                                    if ($ca_count > 1) {
                                        if ($i < $ca_count) {
                                            $ca_data[$CAs[$i]]['entities']["entity1"]['score'] = $score;
                                        } else {
                                            $ca_data[$CAs[($i - $ca_count)]]['entities']["entity1"]['score'] = $score;
                                        }
                                    } else {
                                        $ca_data[$CAs[0]]['entities']["entity1"]['score'] = $score;
                                    }
                                }
                            }
                            $exam_score = $sheet->getCellByColumnAndRow($columnNumber[$ca_count], $row)->getValue();
                            $uploaded = Result::firstOrNew([
                                'user_id' => $user_id,
                                'session_term_id' => $ses_term_id,
                                'course_reg_id' => $course_reg->id
                            ]);
                            if (in_array('filled', $status, true)) {
                                $allCa = 0;
                                foreach ($ca_data as $key => $val) {
                                    $allCa += $ca_break->calculateAllCa($val);
                                }
                                $uploaded->ca = json_encode($ca_data);
                                $uploaded->exam_score = $exam_score;
                                $uploaded->ca_total = $allCa;
                                $uploaded->save();
                            }
                        } else {
                            $array = json_decode($result->ca, true);
                            $status = [];

                            for ($i = $cell_count; $i < ($cell_count + $ca_count); $i++) {
                                $score = $sheet->getCellByColumnAndRow($columnNumber[$i], $row)->getValue();
                                if ($score === null) {
                                    array_push($status, 'empty');
                                } else {
                                    array_push($status, 'filled');
                                }

                                if ($score) {
                                    if ($ca_count > 1) {
                                        if ($i < $ca_count) {
                                            $ca_data[$CAs[$i]]['entities']["entity1"]['score'] = $score;
                                        } else {
                                            $ca_data[$CAs[($i - $ca_count)]]['entities']["entity1"]['score'] = $score;
                                        }
                                    } else {
                                        $ca_data[$CAs[0]]['entities']["entity1"]['score'] = $score;
                                    }
                                }
                            }
                            $exam_score = $sheet->getCellByColumnAndRow($columnNumber[$ca_count], $row)->getValue();
                            if (in_array('filled', $status, true)) {
                                $allCa = 0;
                                foreach ($array as $key => $val) {
                                    $allCa += $ca_break->calculateAllCa($val);
                                }
                                $result->ca = json_encode($array);
                                $result->ca_total = $allCa;
                                $result->exam_score = $exam_score;
                                $result->save();
                            }
                        }
                    }
                    $cell_count += $ca_count;
                }
            }

            activity()
                ->withProperties([
                    'Class' => $class_desc_name,
                    'Type' => "CA and Exam",
                    'Programme' => $prog_name
                ])
                ->log('Uploaded CA and Exam scores for ' . $class_desc_name . ' at ' . $subschoolname . ' for ' . $ses_term_name);
            return response()->json($response, 280);
        } else {
            $file_error = [];
            if ($fileSubschoolTitle != $subschoolTitle) {
                array_push($file_error, ['error' => 'This file does not belong to ' . $subschoolname . '. Try downloading the correct file for this school']);
            }
            if ($fileType != 'result') {
                array_push($file_error, ['error' => 'The file you are trying to upload is not a Scores file. Download the appropriate file to upload Scores']);
            }
            if ($fileSessTerm != $ses_term_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $ses_term_name . '. Try uploading the correct file']);
            }
            if ($fileProgramme != $prog_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $prog_name . '. Try downloading the appropriate file for ' . $prog_name . ' or upload the correct file']);
            }
            if ($fileClass != $class_desc_id) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $class_desc_name . '. Try downloading the appropriate file for ' . $class_desc_name . ' or upload the correct file']);
            }
            if ($fileCategory != $category) {
                array_push($file_error, ['error' => 'The Scores you are trying to upload is not for ' . $category . '. Try downloading the appropriate file for ' . $category . ' or upload the correct file']);
            }
            return response()->json($file_error, 250);
        }
    }

    //  function to clear uploaded scores
    public function clear_uploaded_scores(Request $request)
    {
        $ses_term_name = $request->sessName . ' - ' . $request->term_name;            //  get the session-term name from session and term
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;          //  get subschool name
        $class_desc_name = $request->input('class');
        $subject_name = $request->input('subject');
        $prog_name = $request->input('progName');
        $allocation_id = $request->input('id');

        DB::transaction(function () use ($request, $allocation_id) {
            if (count($request->input('result')) > 0) {
                foreach ($request->input('result') as $key => $value) {
                    Result::where(['course_reg_id' => $value['course_reg_id'], 'session_term_id' => $value['session_term_id']])->delete();
                }
                StaffSubject::where('id', $allocation_id)->update([
                    'teacher_submit' => 'no'
                ]);
                $res_pub = ResultsPublish::join('program_class as pc', 'pc.id', 'results_publishes.programme_class_id')
                    ->join('class_descriptions as cd', 'cd.program_class_id', 'results_publishes.programme_class_id')
                    ->where([
                        'cd.id' => $request->class_description_id, 'results_publishes.sub_school_id' => $this->subschid,
                        'results_publishes.session_term_id' => $request->session_term_id
                    ])->first();
                if ($res_pub) {
                    $res_pub->update([
                        'spa_publish' => 'no',
                        'head_of_school_publish' => 'no'
                    ]);
                }
            }
        });
        activity()
            ->withProperties([
                'Subject' => $subject_name,
                'Class' => $class_desc_name,
                'Programme' => $prog_name
            ])
            ->log('Cleared uploaded Scores for ' . $class_desc_name . ' at ' . $subschoolname . ' for ' . $ses_term_name);
    }

    //  subject teacher submit scores
    public function subject_teacher_submit_scores(Request $request)
    {
        $allocation_id = $request->allocationId;
        $allocation_details = $request->subject_teacher_details;
        $filled = [];
        $check_term = SessionTerm::where(['id' => $request->subject_teacher_details['ses_term_id']])->first();
        $class = Classes::where('id', $request->subject_teacher_details['class_id'])->first();
        //get the value of the current marks configuration
        $marks = ResultMarksConfiguration::where(['division_id' => $class->division_id, 'session_term_id' => $request->subject_teacher_details['ses_term_id']])->first();

        foreach ($request->results as $key => $value) {
            $score = Result::where('id', $value['id'])->first();
            if ($value['exam_score'] != NULL) {
                $filled[] = 'filled';
            } else {
                $filled[] = 'empty';
            }
        }
        if (!in_array('filled', $filled)) {
            return response()->json(['message' => 'Scores cannot be submitted. Exam score not uploaded yet'], 400);
        } else {
            $data = $this->fetch_students_by_arm_and_class($request->subject_teacher_details['ses_term_id'], $request);

            $class_desc_registered = $data['class_desc_reg'];
            $class_registered = $data['class_reg'];

            $class_desc_array = [];
            $class_desc_third_array = [];
            $class_array = [];
            $class_third_array = [];
            $all_term_score_array = [];
            $third_class_desc_pos = null;
            $third_class_pos = null;

            foreach ($class_desc_registered as $key => $value) {
                $class_desc_total = $value->ca_total + $value->exam_score;
                $class_desc_array[$value->user_id] = $class_desc_total;
                if ($check_term->term_id == 3) {
                    $third_term_average = $this->fetch_third_term_total($value->user_id, $request->subject_teacher_details['subject_id'], $check_term, $marks);
                    $class_desc_third_array[$value->user_id] = $third_term_average['all_term_average'];
                    $all_term_score_array[$value->user_id] = $third_term_average;
                }
            }


            foreach ($class_registered as $key => $value) {
                $class_total = $value->ca_total + $value->exam_score;
                $class_array[$value->user_id] =  $class_total;
                if ($check_term->term_id == 3) {
                    $third_term_average = $this->fetch_third_term_total($value->user_id, $request->subject_teacher_details['subject_id'], $check_term, $marks);
                    $class_third_array[$value->user_id] = $third_term_average['all_term_average'];
                }
            }

            //  position in arm for all students
            $class_desc_pos = position_calculator($class_desc_array);

            //  position in class for all students
            $class_pos = position_calculator($class_array);

            if ($check_term->term_id == 3) {
                //  position in arm for all students in third term
                $third_class_desc_pos = position_calculator($class_desc_third_array);
                //  position in class for all students in third term
                $third_class_pos = position_calculator($class_third_array);
            }


            DB::transaction(function () use (
                $allocation_id,
                $request,
                $class_desc_registered,
                $class_registered,
                $check_term,
                $class_desc_pos,
                $class_pos,
                $third_class_desc_pos,
                $third_class_pos,
                $all_term_score_array,
                $marks
            ) {
                $allocations = StaffSubject::join('programmes as prog', 'prog.id', 'staff_subject.programme_id')
                    ->where('staff_subject.id', $allocation_id)->first();

                $allocation = StaffSubject::where('id', $allocation_id)->first();
                $allocation->teacher_submit = 'yes';
                $allocation->save();

                ResultsPublish::where('id', $request->subject_teacher_details['result_publish_id'])->update([
                    'spa_publish' => 'no',
                    'head_of_school_publish' => 'no'
                ]);

                foreach ($request->results as $key => $value) {
                    $score = Result::where('id', $value['id'])->first();
                    $total = $score->ca_total + $score->exam_score;
                    $ca_breakdown_total = getNumberOfCa($score->ca, $request->subject_teacher_details['ses_term_id'], $allocations->division_id);
                    $score->update([
                        'overall_total' => $total,
                        'arm_pos' => $class_desc_pos[$value['u_id']],
                        'class_pos' => $class_pos[$value['u_id']],
                        'ca_breakdown_total' => json_encode($ca_breakdown_total)
                    ]);
                    if ($check_term->term_id == 3) {
                        $score->update([
                            'first_term_score' => $all_term_score_array[$value['u_id']]['first_term'],
                            'second_term_score' => $all_term_score_array[$value['u_id']]['second_term'],
                            'third_term_score' => $all_term_score_array[$value['u_id']]['third_term'],
                            'overall_third_term_total' => $all_term_score_array[$value['u_id']]['all_term_average'],
                            'third_term_arm_pos' => $third_class_desc_pos[$value['u_id']],
                            'third_term_class_pos' => $third_class_pos[$value['u_id']]
                        ]);
                    }
                }

                //  check if allocation subject belongs to a subject group
                $subject_group = DB::table('subject_groups')->select('*')->where('programme_id', $request->subject_teacher_details['programme_id'])->get();
                if (count($subject_group) > 0) {
                    foreach ($subject_group as $sub) {
                        $subject_ids = json_decode($sub->subject_id, true);
                        $n = count($subject_ids);
                        if (in_array($request->subject_teacher_details['subject_id'], $subject_ids)) {
                            $group_subj_class_desc_array = [];
                            $group_subj_class_array = [];
                            $group_ca = [];
                            $group_exam = [];
                            $class_desc_third_group_array = [];
                            $class_third_group_array = [];
                            $all_term_group_score_array = [];
                            $third_class_desc_group_pos = null;
                            $third_class_group_pos = null;

                            foreach ($class_desc_registered as $key => $value) {
                                $result = CourseRegistration::leftjoin('results as r', function ($join) {
                                    $join->on('r.course_reg_id', '=', 'course_registration.id');
                                })
                                    ->join('student_registrations as sr', 'sr.id', 'course_registration.student_reg_id')
                                    ->join('programme_subject as ps', function ($join) {
                                        $join->on('ps.programme_id', 'sr.programme_id');
                                        $join->on('ps.subject_id', 'course_registration.subject_id');
                                    })
                                    ->join('subjects as s', 's.id', 'ps.subject_id')
                                    ->select('r.*', 's.subject_name', 's.id as subject_id', 'sr.programme_id', 'ps.unit', 'ps.pass_mark')
                                    ->where(['course_registration.user_id' => $value->user_id, 'course_registration.session_term_id' => $request->subject_teacher_details['ses_term_id']])
                                    ->whereIn('course_registration.subject_id', $subject_ids)
                                    ->get();
                                if (count($result) > 0) {
                                    $allCa = 0;
                                    $allExam = 0;
                                    $allTotal = 0;
                                    foreach ($result as $repz) {
                                        // $allCa += round($repz->ca_total);
                                        $allExam += $repz->exam_score;
                                        // $allTotal += round($repz->ca_total) + round($repz->exam_score);
                                    }
                                    $ca_breakdown_total = getGroupNumberOfCa($result, $request->subject_teacher_details['ses_term_id'], $n, $allocations->division_id, 'breakdown');
                                    $ca_tot = getGroupNumberOfCa($result,  $request->subject_teacher_details['ses_term_id'], $n, $allocations->division_id, 'ca_total');
                                    $group_ca[$value->user_id] = $ca_tot;
                                    $group_exam[$value->user_id] = round($allExam / $n);
                                    $group_ca_brk_total[$value->user_id] = $ca_breakdown_total;
                                    $group_class_desc_total = $ca_tot + (round($allExam / $n));
                                    $group_subj_class_desc_array[$value->user_id] = $group_class_desc_total;

                                    if ($check_term->term_id == 3) {
                                        $third_term_group_average = $this->fetch_third_term_group_total($value->user_id, $check_term, $sub->id, $marks);
                                        $class_desc_third_group_array[$value->user_id] = $third_term_group_average['all_term_average'];
                                        $all_term_group_score_array[$value->user_id] = $third_term_group_average;
                                    }
                                }
                            }

                            foreach ($class_registered as $key => $value) {
                                $result = CourseRegistration::leftjoin('results as r', function ($join) {
                                    $join->on('r.course_reg_id', '=', 'course_registration.id');
                                })
                                    ->join('student_registrations as sr', 'sr.id', 'course_registration.student_reg_id')
                                    ->join('programme_subject as ps', function ($join) {
                                        $join->on('ps.programme_id', 'sr.programme_id');
                                        $join->on('ps.subject_id', 'course_registration.subject_id');
                                    })
                                    ->join('subjects as s', 's.id', 'ps.subject_id')
                                    ->select('r.*', 's.subject_name', 's.id as subject_id', 'sr.programme_id', 'ps.unit', 'ps.pass_mark')
                                    ->where(['course_registration.user_id' => $value->user_id, 'course_registration.session_term_id' => $request->subject_teacher_details['ses_term_id']])
                                    ->whereIn('course_registration.subject_id', $subject_ids)
                                    ->get();
                                if (count($result) > 0) {
                                    $allCa = 0;
                                    $allExam = 0;
                                    $allTotal = 0;
                                    foreach ($result as $repz) {
                                        $allCa += $repz->ca_total;
                                        $allExam += $repz->exam_score;
                                        $allTotal += round($repz->ca_total) + round($repz->exam_score);
                                    }
                                    $group_class_total = round($allTotal / $n);
                                    $group_subj_class_array[$value->user_id] =  $group_class_total;

                                    if ($check_term->term_id == 3) {
                                        $third_term_group_average = $this->fetch_third_term_group_total($value->user_id, $check_term, $sub->id, $marks);
                                        $class_third_group_array[$value->user_id] = $third_term_group_average['all_term_average'];
                                    }
                                }
                            }

                            //  position in arm for all students for group subjects
                            $group_class_desc_pos = position_calculator($group_subj_class_desc_array);
                            //  position in class for all students for group subjects
                            $group_class_pos = position_calculator($group_subj_class_array);

                            //  position in arm for all students for group subjects for all term
                            $third_class_desc_group_pos = position_calculator($class_desc_third_group_array);
                            //  position in class for all students for group subjects for all term
                            $third_class_group_pos = position_calculator($class_third_group_array);

                            foreach ($request->results as $key => $value) {
                                $group_result = SubjectGroupResult::firstOrNew([
                                    'subject_group_id' => $sub->id,
                                    'student_reg_id' => $value['student_reg_id']
                                ]);
                                $group_result->ca_total    = $group_ca[$value['u_id']];
                                $group_result->exam_score  = $group_exam[$value['u_id']];
                                $group_result->overall_total = $group_subj_class_desc_array[$value['u_id']];
                                $group_result->arm_pos = $group_class_desc_pos[$value['u_id']];
                                $group_result->class_pos = $group_class_pos[$value['u_id']];
                                $group_result->ca_breakdown_total = json_encode($group_ca_brk_total[$value['u_id']]);
                                if ($check_term->term_id == 3) {
                                    $group_result->first_term_score = $all_term_group_score_array[$value['u_id']]['first_term'];
                                    $group_result->second_term_score = $all_term_group_score_array[$value['u_id']]['second_term'];
                                    $group_result->third_term_score = $all_term_group_score_array[$value['u_id']]['third_term'];
                                    $group_result->overall_third_term_total = $all_term_group_score_array[$value['u_id']]['all_term_average'];
                                    $group_result->third_term_arm_pos = $third_class_desc_group_pos[$value['u_id']];
                                    $group_result->third_term_class_pos = $third_class_group_pos[$value['u_id']];
                                }
                                $group_result->save();
                            }
                        }
                    }
                }
            });

            activity()
                ->withProperties([
                    'Subject' => $request->subject_teacher_details['subject_name'],
                    'Class' => $request->subject_teacher_details['class_name'] . ' ' . $request->subject_teacher_details['arm_name'],
                ])
                ->log('Submitted ' . $request->subject_teacher_details['subject_name'] . ' scores for ' . $request->subject_teacher_details['class_name'] . ' ' . $request->subject_teacher_details['arm_name'] .
                    ' for ' . $request->subject_teacher_details['sesname'] . ' ' . $request->subject_teacher_details['term_name']);
        }
    }

    public function fetch_students_by_arm_and_class($session_term_id, $request)
    {
        //  get result of students that registered for subject in a class arm for subject positioning
        $class_desc_registered =  StudentRegistration::join('course_registration as cr', 'cr.student_reg_id', '=', 'student_registrations.id')
            ->join('class_descriptions as cd', 'student_registrations.class_description_id', 'cd.id')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            ->join('divisions as div', 'div.id', 'c.division_id')
            ->join('results as res', 'res.course_reg_id', '=', 'cr.id')
            ->select('res.user_id', 'res.ca_total', 'res.exam_score', 'cr.id as id')
            ->where([
                'student_registrations.session_term_id' => $session_term_id,
                'cr.subject_id' => $request->subject_teacher_details['subject_id'],
                'cd.id' => $request->subject_teacher_details['class_desc_id'],
                'div.sub_school_id' => $this->subschid
            ])->get();

        //  get result of students that registered for subject in a class for subject positioning
        $class_registered =  StudentRegistration::join('course_registration as cr', 'cr.student_reg_id', '=', 'student_registrations.id')
            ->join('class_descriptions as cd', 'student_registrations.class_description_id', 'cd.id')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            ->join('divisions as div', 'div.id', 'c.division_id')
            ->join('results as res', 'res.course_reg_id', '=', 'cr.id')
            ->select('res.user_id', 'res.ca_total', 'res.exam_score', 'cr.id as id')
            ->where([
                'student_registrations.session_term_id' => $session_term_id,
                'cr.subject_id' => $request->subject_teacher_details['subject_id'],
                'c.id' => $request->subject_teacher_details['class_id'],
                'div.sub_school_id' => $this->subschid
            ])->get();

        $data = ['class_desc_reg' => $class_desc_registered, 'class_reg' => $class_registered];
        return $data;
    }

    public function fetch_third_term_total($user_id, $subject_id, $check_term, $marks)
    {
        $data = [];
        $session_id = $check_term->session_id;
        $first_term_sess_id = SessionTerm::where(['session_id' => $session_id, 'term_id' => 1, 'sub_school_id' => $this->subschid])->first()->id;
        $second_term_sess_id = SessionTerm::where(['session_id' => $session_id, 'term_id' => 2, 'sub_school_id' => $this->subschid])->first()->id;
        $third_term_sess_id = $check_term->id;

        $first_term_result = $this->fetch_student_score_per_term($user_id, $subject_id, $first_term_sess_id);
        $second_term_result = $this->fetch_student_score_per_term($user_id, $subject_id, $second_term_sess_id);
        $third_term_result = $this->fetch_student_score_per_term($user_id, $subject_id, $third_term_sess_id);

        if (($marks->term_percentage) == null) {
            $totalTermsRegisteredFor = CourseRegistration::join('session_terms as st', 'course_registration.session_term_id', 'st.id')
                ->where(['subject_id' => $subject_id, 'user_id' => $user_id, 'st.session_id' => $session_id])->count();
            $totalTermsRegisteredFor = $totalTermsRegisteredFor ?  $totalTermsRegisteredFor : 1;
            $total_score = ($first_term_result ? round($first_term_result->overall_total) : 0) +
                ($second_term_result ? round($second_term_result->overall_total) : 0) +
                (round($third_term_result->ca_total) + round($third_term_result->exam_score));
            $allterm_average = round(($total_score / $totalTermsRegisteredFor), 2);
            $data['first_term'] = $first_term_result ? $first_term_result->overall_total : 0;
            $data['second_term'] = $second_term_result ? $second_term_result->overall_total : 0;
            $data['third_term'] = round($third_term_result->ca_total) + round($third_term_result->exam_score);
            $data['all_term_average'] = $allterm_average;
        } else {
            $config = json_decode($marks->term_percentage, true);    // convert term percentage object to array

            $first_term_percentage = $first_term_result ? (round($config['first_term'] / 100 * $first_term_result->overall_total)) : 0;
            $second_term_percentage = $second_term_result ? (round($config['second_term'] / 100 * $second_term_result->overall_total)) : 0;
            $third_term_percentage = 0;
            if (!$first_term_result && $second_term_result) {
                $third_term_percentage = (($config['first_term'] + $config['third_term']) / 100) * (round($third_term_result->ca_total) + round($third_term_result->exam_score));
            } else if ($first_term_result && !$second_term_result) {
                $third_term_percentage = (($config['second_term'] + $config['third_term']) / 100) * (round($third_term_result->ca_total) + $third_term_result->exam_score);
            } else if (!$first_term_result && !$second_term_result) {
                $third_term_percentage = (($config['first_term'] + $config['second_term'] + $config['third_term']) / 100) * (round($third_term_result->ca_total) + $third_term_result->exam_score);
            } else if ($first_term_result && $second_term_result) {
                $third_term_percentage = ($config['third_term'] / 100) * (round($third_term_result->ca_total) + $third_term_result->exam_score);
            }

            $data['first_term'] = round($first_term_percentage, 2);
            $data['second_term'] = round($second_term_percentage, 2);
            $data['third_term'] = round($third_term_percentage, 2);
            $data['all_term_average'] = round((round($first_term_percentage) + round($second_term_percentage) + round($third_term_percentage)), 2);
        }

        return $data;
    }

    public function fetch_student_score_per_term($user_id, $subject_id, $sess_term_id)
    {
        $result = Result::join('course_registration as cr', 'cr.id', 'results.course_reg_id')
            ->where([
                'cr.subject_id' => $subject_id, 'results.user_id' => $user_id,
                'results.session_term_id' => $sess_term_id
            ])->first();
        return $result;
    }

    public function fetch_third_term_group_total($user_id, $check_term, $group_id, $marks)
    {
        $data = [];
        $session_id = $check_term->session_id;
        $first_term_reg_id = StudentRegistration::join('session_terms as st', 'st.id', 'student_registrations.session_term_id')
            ->select('student_registrations.*')
            ->where([
                'st.session_id' => $session_id, 'st.term_id' => 1, 'student_registrations.user_id' => $user_id,
                'st.sub_school_id' => $this->subschid
            ])->first();
        $first_term_reg_id = $first_term_reg_id ? $first_term_reg_id->id : NULL;

        $second_term_reg_id = StudentRegistration::join('session_terms as st', 'st.id', 'student_registrations.session_term_id')
            ->select('student_registrations.*')
            ->where([
                'st.session_id' => $session_id, 'st.term_id' => 2, 'student_registrations.user_id' => $user_id,
                'st.sub_school_id' => $this->subschid
            ])->first();
        $second_term_reg_id = $second_term_reg_id ? $second_term_reg_id->id : NULL;

        $third_term_reg_id = StudentRegistration::join('session_terms as st', 'st.id', 'student_registrations.session_term_id')
            ->select('student_registrations.*')
            ->where([
                'st.id' => $check_term->id, 'student_registrations.user_id' => $user_id,
                'st.sub_school_id' => $this->subschid
            ])->first();
        $third_term_reg_id = $third_term_reg_id ? $third_term_reg_id->id : NULL;

        $first_term_result = $first_term_reg_id ? $this->fetch_student_grouped_score_per_term($first_term_reg_id, $group_id) : NULL;
        $second_term_result = $second_term_reg_id ? $this->fetch_student_grouped_score_per_term($second_term_reg_id, $group_id) : NULL;
        $third_term_result = $third_term_reg_id ? $this->fetch_student_grouped_score_per_term($third_term_reg_id, $group_id) : NULL;

        if (($marks->term_percentage) == null) {
            $totalTermsRegisteredFor = 0;
            if ($first_term_result) {
                $totalTermsRegisteredFor += 1;
            }
            if ($second_term_result) {
                $totalTermsRegisteredFor += 1;
            }
            if ($third_term_result) {
                $totalTermsRegisteredFor += 1;
            }

            $totalTermsRegisteredFor = $totalTermsRegisteredFor > 0 ?  $totalTermsRegisteredFor : 1;
            $total_score = ($first_term_result ? $first_term_result->overall_total : 0) +
                ($second_term_result ? $second_term_result->overall_total : 0) +
                ($third_term_result ? $third_term_result->ca_total + $third_term_result->exam_score : 0);
            $allterm_average = round(($total_score / $totalTermsRegisteredFor), 2);
            $data['first_term'] = $first_term_result ? $first_term_result->overall_total : 0;
            $data['second_term'] = $second_term_result ? $second_term_result->overall_total : 0;
            $data['third_term'] = $third_term_result ? $third_term_result->ca_total + $third_term_result->exam_score : 0;
            $data['all_term_average'] = $allterm_average;
        } else {
            $config = json_decode($marks->term_percentage, true);    // convert term percentage object to array

            $first_term_percentage = $first_term_result ? ($config['first_term'] / 100 * $first_term_result->overall_total) : 0;
            $second_term_percentage = $second_term_result ? ($config['second_term'] / 100 * $second_term_result->overall_total) : 0;
            $third_term_percentage = 0;
            if (!$first_term_result && $second_term_result) {
                $third_term_percentage = (($config['first_term'] + $config['third_term']) / 100) * ($third_term_result ? $third_term_result->ca_total + $third_term_result->exam_score : 0);
            } else if ($first_term_result && !$second_term_result) {
                $third_term_percentage = (($config['second_term'] + $config['third_term']) / 100) * ($third_term_result ? $third_term_result->ca_total + $third_term_result->exam_score : 0);
            } else if (!$first_term_result && !$second_term_result) {
                $third_term_percentage = (($config['first_term'] + $config['second_term'] + $config['third_term']) / 100) * ($third_term_result ? $third_term_result->ca_total + $third_term_result->exam_score : 0);
            } else if ($first_term_result && $second_term_result) {
                $third_term_percentage = ($config['third_term'] / 100) * ($third_term_result ? $third_term_result->ca_total + $third_term_result->exam_score : 0);
            }

            $data['first_term'] = round($first_term_percentage, 2);
            $data['second_term'] = round($second_term_percentage, 2);
            $data['third_term'] = round($third_term_percentage, 2);
            $data['all_term_average'] = round((round($first_term_percentage) + round($second_term_percentage) + round($third_term_percentage)), 2);
        }

        return $data;
    }

    public function fetch_student_grouped_score_per_term($student_reg_id, $subject_group_id)
    {
        $subject_group_result = SubjectGroupResult::where([
            'subject_group_id' => $subject_group_id,
            'student_reg_id' => $student_reg_id
        ])->first();
        return $subject_group_result;
    }

    //  subject teacher reverse submitted scores
    public function subject_teacher_reverse_submitted_scores(Request $request)
    {
        $allocation_id = $request->allocationId;

        DB::transaction(function () use ($allocation_id, $request) {
            $allocation = StaffSubject::where('id', $allocation_id)->first();
            $allocation->teacher_submit = 'no';
            $allocation->save();

            ResultsPublish::where('id', $request->subject_teacher_details['result_publish_id'])->update([
                'spa_publish' => 'no',
                'head_of_school_publish' => 'no'
            ]);
        });

        return true;
    }

    //  subject teacher submit scores
    public function subject_teacher_submit_all_scores(Request $request)
    {
        foreach ($request->all() as $allocation) {
            if ($allocation['total_reg'] > 0 && count($allocation['result']) > 0) {
                $allocation_id = $allocation['id'];
                $filled = [];
                $check_term = SessionTerm::where(['id' => $allocation['session_term_id']])->first();
                $class = Classes::where('id', $allocation['class_id'])->first();
                //get the value of the current marks configuration
                $marks = ResultMarksConfiguration::where(['division_id' => $class->division_id, 'session_term_id' => $allocation['session_term_id']])->first();

                foreach ($allocation['result'] as $key => $value) {
                    $score = Result::where('id', $value['id'])->first();
                    if ($value['exam_score'] != NULL) {
                        $filled[] = 'filled';
                    } else {
                        $filled[] = 'empty';
                    }
                }
                if (!in_array('filled', $filled)) {
                    // return response()->json(['message' => 'Scores cannot be submitted. Exam score not uploaded yet'], 400);
                } else {
                    //  get result of students that registered for subject in a class arm for subject positioning
                    $class_desc_registered =  StudentRegistration::join('course_registration as cr', 'cr.student_reg_id', '=', 'student_registrations.id')
                        ->join('class_descriptions as cd', 'student_registrations.class_description_id', 'cd.id')
                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                        ->join('divisions as div', 'div.id', 'c.division_id')
                        ->join('results as res', 'res.course_reg_id', '=', 'cr.id')
                        ->select('res.*', 'cr.id as id')
                        ->where([
                            'student_registrations.session_term_id' => $allocation['session_term_id'],
                            'cr.subject_id' => $allocation['subject_id'],
                            'cd.id' => $allocation['class_description_id'],
                            'div.sub_school_id' => $this->subschid
                        ])->get();

                    //  get result of students that registered for subject in a class for subject positioning
                    $class_registered =  StudentRegistration::join('course_registration as cr', 'cr.student_reg_id', '=', 'student_registrations.id')
                        ->join('class_descriptions as cd', 'student_registrations.class_description_id', 'cd.id')
                        ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                        ->join('classes as c', 'c.id', '=', 'pc.class_id')
                        ->join('divisions as div', 'div.id', 'c.division_id')
                        ->join('results as res', 'res.course_reg_id', '=', 'cr.id')
                        ->select('res.*', 'cr.id as id')
                        ->where([
                            'student_registrations.session_term_id' => $allocation['session_term_id'],
                            'cr.subject_id' => $allocation['subject_id'],
                            'c.id' => $allocation['class_id'],
                            'div.sub_school_id' => $this->subschid
                        ])->get();

                    $class_desc_array = [];
                    $class_array = [];
                    $class_desc_third_array = [];
                    $class_third_array = [];
                    $all_term_score_array = [];
                    $third_class_desc_pos = null;
                    $third_class_pos = null;

                    foreach ($class_desc_registered as $key => $value) {
                        $class_desc_total = $value->ca_total + $value->exam_score;
                        $class_desc_array[$value->user_id] = $class_desc_total;
                        if ($check_term->term_id == 3) {
                            $third_term_average = $this->fetch_third_term_total($value->user_id, $allocation['subject_id'], $check_term, $marks);
                            $class_desc_third_array[$value->user_id] = $third_term_average['all_term_average'];
                            $all_term_score_array[$value->user_id] = $third_term_average;
                        }
                    }
                    //  position in arm for all students
                    $class_desc_pos = position_calculator($class_desc_array);

                    foreach ($class_registered as $key => $value) {
                        $class_total = $value->ca_total + $value->exam_score;
                        $class_array[$value->user_id] =  $class_total;
                        if ($check_term->term_id == 3) {
                            $third_term_average = $this->fetch_third_term_total($value->user_id, $allocation['subject_id'], $check_term, $marks);
                            $class_third_array[$value->user_id] = $third_term_average['all_term_average'];
                        }
                    }

                    //  position in arm for all students
                    $class_desc_pos = position_calculator($class_desc_array);
                    //  position in class for all students
                    $class_pos = position_calculator($class_array);
                    if ($check_term->term_id == 3) {
                        //  position in arm for all students in third term
                        $third_class_desc_pos = position_calculator($class_desc_third_array);
                        //  position in class for all students in third term
                        $third_class_pos = position_calculator($class_third_array);
                    }

                    $single_allocation = $allocation;
                    DB::transaction(function () use (
                        $allocation_id,
                        $single_allocation,
                        $class_desc_registered,
                        $class_registered,
                        $check_term,
                        $class_desc_pos,
                        $class_pos,
                        $third_class_desc_pos,
                        $third_class_pos,
                        $all_term_score_array,
                        $marks
                    ) {
                        $allocations = StaffSubject::join('programmes as prog', 'prog.id', 'staff_subject.programme_id')
                            ->where('staff_subject.id', $allocation_id)->first();

                        $allocation = StaffSubject::where('id', $allocation_id)->first();
                        $allocation->teacher_submit = 'yes';
                        $allocation->save();

                        ResultsPublish::where('id', $allocation['result_publish_id'])->update([
                            'spa_publish' => 'no',
                            'head_of_school_publish' => 'no'
                        ]);
                        foreach ($single_allocation['result'] as $key => $value) {
                            $score = Result::where('id', $value['id'])->first();
                            $total = $score->ca_total + $score->exam_score;
                            $ca_breakdown_total = getNumberOfCa($score->ca, $single_allocation['session_term_id'], $allocations->division_id);
                            $score->update([
                                'overall_total' => $total,
                                'arm_pos' => $class_desc_pos[$value['user_id']],
                                'class_pos' => $class_pos[$value['user_id']],
                                'ca_breakdown_total' => json_encode($ca_breakdown_total)
                            ]);
                            if ($check_term->term_id == 3) {
                                $score->update([
                                    'first_term_score' => $all_term_score_array[$value['user_id']]['first_term'],
                                    'second_term_score' => $all_term_score_array[$value['user_id']]['second_term'],
                                    'third_term_score' => $all_term_score_array[$value['user_id']]['third_term'],
                                    'overall_third_term_total' => $all_term_score_array[$value['user_id']]['all_term_average'],
                                    'third_term_arm_pos' => $third_class_desc_pos[$value['user_id']],
                                    'third_term_class_pos' => $third_class_pos[$value['user_id']]
                                ]);
                            }
                        }

                        //  check if allocation subject belongs to a subject group
                        $subject_group = DB::table('subject_groups')->select('*')->where('programme_id', $single_allocation['prog_id'])->get();
                        if (count($subject_group) > 0) {
                            foreach ($subject_group as $sub) {
                                $subject_ids = json_decode($sub->subject_id, true);
                                $n = count($subject_ids);
                                if (in_array($single_allocation['subject_id'], $subject_ids)) {
                                    $group_subj_class_desc_array = [];
                                    $group_subj_class_array = [];
                                    $group_ca = [];
                                    $group_exam = [];
                                    $class_desc_third_group_array = [];
                                    $class_third_group_array = [];
                                    $all_term_group_score_array = [];
                                    $third_class_desc_group_pos = null;
                                    $third_class_group_pos = null;

                                    foreach ($class_desc_registered as $key => $value) {
                                        $result = CourseRegistration::leftjoin('results as r', function ($join) {
                                            $join->on('r.course_reg_id', '=', 'course_registration.id');
                                        })
                                            ->join('student_registrations as sr', 'sr.id', 'course_registration.student_reg_id')
                                            ->join('programme_subject as ps', function ($join) {
                                                $join->on('ps.programme_id', 'sr.programme_id');
                                                $join->on('ps.subject_id', 'course_registration.subject_id');
                                            })
                                            ->join('subjects as s', 's.id', 'ps.subject_id')
                                            ->select('r.*', 's.subject_name', 's.id as subject_id', 'sr.programme_id', 'ps.unit', 'ps.pass_mark')
                                            ->where(['course_registration.user_id' => $value->user_id, 'course_registration.session_term_id' => $single_allocation['session_term_id']])
                                            ->whereIn('course_registration.subject_id', $subject_ids)
                                            ->get();
                                        if (count($result) > 0) {
                                            $allCa = 0;
                                            $allExam = 0;
                                            $allTotal = 0;
                                            foreach ($result as $repz) {
                                                // $allCa += round($repz->ca_total);
                                                $allExam += $repz->exam_score;
                                                // $allTotal += round($repz->ca_total) + round($repz->exam_score);
                                            }
                                            $ca_breakdown_total = getGroupNumberOfCa($result,  $single_allocation['session_term_id'], $n, $allocations->division_id, 'breakdown');
                                            $ca_tot = getGroupNumberOfCa($result,  $single_allocation['session_term_id'], $n, $allocations->division_id, 'ca_total');
                                            $group_ca[$value->user_id] = $ca_tot;
                                            $group_exam[$value->user_id] = round($allExam / $n);
                                            $group_ca_brk_total[$value->user_id] = $ca_breakdown_total;
                                            $group_class_desc_total = $ca_tot + (round($allExam / $n));
                                            $group_subj_class_desc_array[$value->user_id] = $group_class_desc_total;

                                            if ($check_term->term_id == 3) {
                                                $third_term_group_average = $this->fetch_third_term_group_total($value->user_id, $check_term, $sub->id, $marks);
                                                $class_desc_third_group_array[$value->user_id] = $third_term_group_average['all_term_average'];
                                                $all_term_group_score_array[$value->user_id] = $third_term_group_average;
                                            }
                                        }
                                    }

                                    foreach ($class_registered as $key => $value) {
                                        $result = CourseRegistration::leftjoin('results as r', function ($join) {
                                            $join->on('r.course_reg_id', '=', 'course_registration.id');
                                        })
                                            ->join('student_registrations as sr', 'sr.id', 'course_registration.student_reg_id')
                                            ->join('programme_subject as ps', function ($join) {
                                                $join->on('ps.programme_id', 'sr.programme_id');
                                                $join->on('ps.subject_id', 'course_registration.subject_id');
                                            })
                                            ->join('subjects as s', 's.id', 'ps.subject_id')
                                            ->select('r.*', 's.subject_name', 's.id as subject_id', 'sr.programme_id', 'ps.unit', 'ps.pass_mark')
                                            ->where(['course_registration.user_id' => $value->user_id, 'course_registration.session_term_id' => $single_allocation['session_term_id']])
                                            ->whereIn('course_registration.subject_id', $subject_ids)
                                            ->get();
                                        if (count($result) > 0) {
                                            $allCa = 0;
                                            $allExam = 0;
                                            $allTotal = 0;
                                            foreach ($result as $repz) {
                                                $allCa += $repz->ca_total;
                                                $allExam += $repz->exam_score;
                                                $allTotal += round($repz->ca_total) + round($repz->exam_score);
                                            }
                                            $group_class_total = round($allTotal / $n);
                                            $group_subj_class_array[$value->user_id] =  $group_class_total;

                                            if ($check_term->term_id == 3) {
                                                $third_term_group_average = $this->fetch_third_term_group_total($value->user_id, $check_term, $sub->id, $marks);
                                                $class_third_group_array[$value->user_id] = $third_term_group_average['all_term_average'];
                                            }
                                        }
                                    }

                                    //  position in arm for all students for group subjects
                                    $group_class_desc_pos = position_calculator($group_subj_class_desc_array);
                                    //  position in class for all students for group subjects
                                    $group_class_pos = position_calculator($group_subj_class_array);
                                    //  position in arm for all students for group subjects for all term
                                    $third_class_desc_group_pos = position_calculator($class_desc_third_group_array);
                                    //  position in class for all students for group subjects for all term
                                    $third_class_group_pos = position_calculator($class_third_group_array);

                                    foreach ($single_allocation['result'] as $key => $value) {
                                        $group_result = SubjectGroupResult::firstOrNew([
                                            'subject_group_id' => $sub->id,
                                            'student_reg_id' => $value['student_reg_id']
                                        ]);
                                        $group_result->ca_total    = $group_ca[$value['user_id']];
                                        $group_result->exam_score  = $group_exam[$value['user_id']];
                                        $group_result->overall_total = $group_subj_class_desc_array[$value['user_id']];
                                        $group_result->arm_pos = $group_class_desc_pos[$value['user_id']];
                                        $group_result->class_pos = $group_class_pos[$value['user_id']];
                                        $group_result->ca_breakdown_total = json_encode($group_ca_brk_total[$value['user_id']]);
                                        if ($check_term->term_id == 3) {
                                            $group_result->first_term_score = $all_term_group_score_array[$value['user_id']]['first_term'];
                                            $group_result->second_term_score = $all_term_group_score_array[$value['user_id']]['second_term'];
                                            $group_result->third_term_score = $all_term_group_score_array[$value['user_id']]['third_term'];
                                            $group_result->overall_third_term_total = $all_term_group_score_array[$value['user_id']]['all_term_average'];
                                            $group_result->third_term_arm_pos = $third_class_desc_group_pos[$value['user_id']];
                                            $group_result->third_term_class_pos = $third_class_group_pos[$value['user_id']];
                                        }
                                        $group_result->save();
                                    }
                                }
                            }
                        }
                    });

                    activity()
                        ->withProperties([
                            'Subject' =>  $single_allocation['subject_name'],
                            'Class' =>  $single_allocation['class_name'] . ' ' .  $single_allocation['arm_name'],
                        ])
                        ->log('Submitted ' .  $single_allocation['subject_name'] . ' scores for ' .  $single_allocation['class_name'] . ' ' .  $single_allocation['arm_name'] .
                            ' for ' .  $single_allocation['sesname'] . ' ' .  $single_allocation['term_name']);
                }
            }
        }
    }

    // public function result_manual_uploads(Request $request)
    // {
    //     $requestData = $request->all();
    //     $studentData = $request->input('student');

    //     $ca_break = new CaBreakdownController();
    //     $result = Result::firstOrNew([
    //         'user_id' => $studentData['id'],
    //         'session_term_id' => $requestData['sessTerm'],
    //         'course_reg_id' => $studentData['course_reg_id'],
    //     ]);
    //     // dd($result);

    //     if (isset($studentData['examScores'])) {
    //         $result->exam_score = $studentData['examScores'];
    //     }

    //     $allCa = 0;
    //     foreach ($studentData['ca_details'] as $key => $val) {
    //         $allCa += $ca_break->calculateAllCa($val);
    //     }

    //     $result->ca = json_encode($studentData['ca_details']);
    //     $result->ca_total = $allCa;

    //     // dd($result);
    //     $result->save();
    //     return response()->json(['message' => 'Results saved successfully', 'data' => $result]);
    // }

    public function result_manual_uploads(Request $request)
    {
        $requestData = $request->all();
        $studentData = $request->input('student');

        $examScoresFilled = !empty($studentData['examScores']);
        $caScoresEmpty = true;

        foreach ($studentData['ca_details'] as $caType) {
            foreach ($caType['entities'] as $entity) {
                if (!empty($entity['score'])) {
                    $caScoresEmpty = false;
                    break;
                }
            }
            if (!$caScoresEmpty) {
                break;
            }
        }

        if ($examScoresFilled && $caScoresEmpty) {
            return response()->json(['message' => 'You can only save the Exam score if at least one of the CA scores is filled.'], 400);
        }

        $ca_break = new CaBreakdownController();
        $result = Result::firstOrNew([
            'user_id' => $studentData['id'],
            'session_term_id' => $requestData['sessTerm'],
            'course_reg_id' => $studentData['course_reg_id'],
        ]);

        if ($examScoresFilled) {
            $result->exam_score = $studentData['examScores'];
        }

        $allCa = 0;
        foreach ($studentData['ca_details'] as $key => $val) {
            $allCa += $ca_break->calculateAllCa($val);
        }

        $result->ca = json_encode($studentData['ca_details']);
        $result->ca_total = $allCa;

        $result->save();


        return response()->json(['message' => 'Results saved successfully', 'data' => $result]);
    }


    // public function getStudentScores(Request $request)
    // {
    //     // dd($request->all());
    //     $studentId = $request->input('student_id');
    //     $resultId = $request->input('course_reg_id');
    //     $sessionTermId = $request->input('sessTermId');

    //     $result = Result::where('user_id', $studentId)
    //                     ->where('session_term_id', $sessionTermId)
    //                     ->where('course_reg_id', $resultId)
    //                     ->first();

    //     if (!$result) {
    //         return response()->json(['message' => 'No results found for the student'], 404);
    //     }

    //     $result->ca_details = json_decode($result->ca);

    //     return response()->json(['message' => 'Student scores retrieved successfully', 'data' => $result]);
    // }




    // public function class_average_arm_calc(Request $request){

    //     $allocation_id = $request->allocationId;
    //     $allocation_details = $request->subject_teacher_details;
    //     $filled = [];
    //     $check_term = SessionTerm::where(['id' => $request->subject_teacher_details['ses_term_id']])->first();
    //     $subject_id = $request->subject_teacher_details['subject_id'];
    //     $class_desc_id= $request->subject_teacher_details['class_description_id'];
    //     $programme_id = $request->subject_teacher_details['programme_id'];

    //     $class_average_arm_calc = StudentRegistration::join('course_registration as cr', 'cr.student_reg_id', '=', 'student_registrations.id')
    //                             ->join('results as r','r.course_reg_id','=','cr.id')
    //                             ->select('r.overall_total')
    //                             ->where(['student_registrations.session_term_id'=>$check_term,
    //                                     'cr.subject_id'=>$subject_id, 'student_registrations.class_description_id' => $class_desc_id,
    //                                     'student_registrations.programme_id' =>  $programme_id->programme_id])
    //                             ->get();

    //         foreach ($class_average_arm_calc as $class_average_calc) {
    //             $arm_average_calc->average_scores = Result::where(['student_registrations.session_term_id'=>$check_term,
    //                         'cr.subject_id'=>$subject_id, 'student_registrations.class_description_id' => $class_desc_id,
    //                         'student_registrations.programme_id' =>  $programme_id->programme_id])
    //                         ->select(DB::raw("SUM(overall_total) as overal_total, COUNT(sr.id) as total"))->first();;
    //         }
    // }
}
