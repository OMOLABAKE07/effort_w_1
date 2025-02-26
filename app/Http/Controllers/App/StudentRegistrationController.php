<?php

namespace App\Http\Controllers\App;

use App\Events\CreateStudentRegistration;
use App\Events\ParentAnalyticsEvent;
use App\Events\StudentAnalyticsEvent;
use App\Events\StudentPayCategoryChanged;
use App\GuardianWard;
use App\Http\Controllers\Controller;
use App\Tenant\Attendance\Attendance;
use App\Tenant\Bursary\BursaryPaymentCategory;
use App\Tenant\Bursary\InvoiceMessaging;
use App\Tenant\ClassDescription;
use App\Tenant\Classes;
use App\Tenant\CourseRegistration;
use App\Tenant\Curriculum;
use App\Tenant\Division;
use App\Tenant\Guardian;
use App\Tenant\Result\Result;
use App\Tenant\Result\ResultMessaging;
use App\Tenant\Role;
use App\Tenant\Session;
use App\Tenant\SessionTerm;
use App\Tenant\Student;
use App\Tenant\StudentRegistration;
use App\Tenant\Studymode;
use App\Tenant\SubSchool;
use App\Tenant\Term;
use App\Tenant\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class StudentRegistrationController extends Controller
{
    // function to render the student registration view
    public function register_student()
    {
        $status = false;
        $activeSesTerm = getActiveTerm(Cookie::get('current_sub_school'));
        $prevSesTerm = getPreviousSessionTerm($activeSesTerm->id)->id;
        // Get 50% of student in previous term;
        $prevRegistrations = StudentRegistration::where([
            'session_term_id' => $prevSesTerm
        ])->count();

        // Get All records of student for current session term;
        $currentRegistration = StudentRegistration::where([
            'session_term_id' => $activeSesTerm->id
        ])->count();


        $fiftyPercentOfRecords = (int)round(($prevRegistrations / 100) * 50);


        if ($fiftyPercentOfRecords > $currentRegistration &&  $activeSesTerm->term_id != 1) {
            $status = true;
        }

        // event(new StudentAnalyticsEvent($activeSesTerm));
        // studentAnalyticsReport($activeSesTerm);

        return Inertia::render('App/StudentsRegistration/Index', [
            'migrate' => $status,
            'prev_ses_term' => $prevSesTerm
        ]);
    }

    public function migrate_students()
    {
        // dd(request()->all(), getActiveTerm(Cookie::get('current_sub_school'))->id);
        $active_term = getActiveTerm(Cookie::get('current_sub_school'));


        $requestInstance = new Request();
        $requestInstance["from"] = request()->prev_ses_term;
        $requestInstance["to"] = getActiveTerm(Cookie::get('current_sub_school'))->id;
        $migrate = $this->enrolStudentForActiveTerm($requestInstance);
        if ($migrate) {
            // event(new StudentAnalyticsEvent($active_term));
            studentAnalyticsReport($active_term);

            return response('Action Successful', 200);
        }
    }

    public function get_programme()
    {
        $subschid = Cookie::get('current_sub_school');
        $user = Auth::user();

        // if($user->can('setup.registration.student_registration.create')){
        // $user->hasRole('admin') || in_array($user->is_admin, ['1', '2']) || $user->hasRole('bursar')
        if ($user->hasPermissionTo('registration.view.admin.features')) {
            $programmes = DB::table('programmes as p')
                ->join('divisions as d', 'p.division_id', '=', 'd.id')
                ->select('p.*')
                ->where('d.sub_school_id', $subschid)->get();
            return $programmes;
        } else if (($user->is_admin == null) || $user->hasRole('classteacher')) {
            // }else if (($user->is_admin == null) && $user->can('setup.registration.student_registration.register_course')){
            $programmes = DB::table('class_teachers as ct')
                ->join('class_descriptions as cd', 'cd.id', 'ct.class_description_id')
                ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
                ->join('programmes as p', 'p.id', '=', 'pc.program_id')
                ->join('divisions as d', 'p.division_id', '=', 'd.id')
                ->select('p.*')
                ->where(['ct.user_id' => $user->id, 'd.sub_school_id' => $subschid])->distinct()->get();
            return $programmes;
        } else {
            $programmes = DB::table('programmes as p')
                ->join('divisions as d', 'p.division_id', '=', 'd.id')
                ->select('p.*')
                ->where('d.sub_school_id', $subschid)->get();
            return $programmes;
        }
    }

    // function to get classes assigned to the logged in teacher
    public function get_classes(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $user = Auth::user();
        $classes = [];
        if (!is_null($request->progId)) {
            // $user->hasRole('admin') || in_array($user->is_admin, ['1', '2']) || $user->hasRole('bursar')
            if ($user->hasPermissionTo('registration.view.admin.features')) {
                // if($user->can('core.setup') || $user->can('setup.registration.student_registration.delete') || in_array($user->is_admin, ['1', '2'])){
                $classes = DB::table('class_descriptions as cd')
                    ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                    ->join('classes as c', 'c.id', '=', 'pc.class_id')
                    ->join('divisions as d', 'c.division_id', '=', 'd.id')
                    ->select('cd.id as class_description_id', 'c.class_name', 'cd.arm_name')
                    ->where(['d.sub_school_id' => $subschid, 'pc.program_id' => $request->progId])->get();
                return $classes;
            } else if (($user->is_admin == null)  || $user->hasRole('classteacher')) {
                // }else if (($user->is_admin == null) && $user->can('setup.registration.student_registration.register_course')){
                $classes = DB::table('class_teachers')
                    ->join('class_descriptions as cd', 'cd.id', '=', 'class_teachers.class_description_id')
                    ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                    ->join('classes as c', 'c.id', '=', 'pc.class_id')
                    ->join('divisions', 'c.division_id', '=', 'divisions.id')
                    ->select('class_teachers.class_description_id', 'c.class_name', 'cd.arm_name')
                    ->where([
                        'class_teachers.user_id' => $user->id,
                        'divisions.sub_school_id' => $subschid,
                        'pc.program_id' => $request->progId,
                        'class_teachers.session_term_id' => $request->sessTermId
                    ])->distinct()->get();
                return $classes;
            } else {
                $classes = DB::table('class_descriptions as cd')
                    ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                    ->join('classes as c', 'c.id', '=', 'pc.class_id')
                    ->join('divisions as d', 'c.division_id', '=', 'd.id')
                    ->select('cd.id as class_description_id', 'c.class_name', 'cd.arm_name')
                    ->where(['d.sub_school_id' => $subschid, 'pc.program_id' => $request->progId])->get();
                return $classes;
            }
        }
    }

    // function to fetch registered students for a selected or set of selected class
    public function show_students(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid)->id;
        $user = Auth::user();
        //$class_distribution = [];
        //$user = User::where('id', Auth::user()->id)->get();
        // $user->hasRole('admin') || in_array($user->is_admin, ['1', '2']) || $user->hasRole('bursar')
        if ($user->hasPermissionTo('registration.view.admin.features')) {
            // if ($user->can('setup.registration.student_registration.delete') || in_array($user->is_admin, ['1', '2'])){
            $reg_students = StudentRegistration::with('subjects')
                // DB::table('student_registrations as sr')
                ->join('studymodes as sm', 'student_registrations.study_mod_id', '=', 'sm.id')
                ->join('programmes as p', 'student_registrations.programme_id', '=',  'p.id')
                ->join('class_descriptions as cd', 'cd.id', '=', 'student_registrations.class_description_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->join('bursary_payment_categories as bc', 'student_registrations.bursary_payment_category_id', '=', 'bc.id')
                ->join('users as u', 'student_registrations.user_id', '=', 'u.id')
                ->join('session_terms as st', 'st.id', '=', 'student_registrations.session_term_id')
                ->join('sessions as ss', 'ss.id', '=', 'st.session_id')
                ->join('terms as tm', 'tm.id', '=', 'st.term_id')
                ->leftJoin('guardian_wards as gw', 'student_registrations.user_id', '=', 'gw.ward_user_id')
                ->leftJoin('users as gu', 'gw.guardian_user_id', '=', 'gu.id')
                ->select(
                    'u.fname',
                    'u.lname',
                    'u.mname',
                    'u.email',
                    'u.phone',
                    'u.sex',
                    'u.dob',
                    'u.image',
                    'u.address',
                    'u.lga_id',
                    'u.religion',
                    'u.user_id',
                    'u.id as uuid',
                    'sm.studymode_name',
                    'p.prog_name',
                    'c.class_name',
                    'cd.arm_name',
                    'student_registrations.class_description_id',
                    'gu.fname as parent_fname',
                    'gu.lname as parent_lname',
                    'gu.mname as parent_mname',
                    'gu.image as parent_pic',
                    'gu.phone as parent_phone',
                    'gu.id as parent_id',
                    'bc.name as pay_category',
                    'bc.id as pay_cat_id',
                    'ss.sesname',
                    'tm.term_name',
                    'student_registrations.session_term_id as sess_term_id',
                    'student_registrations.programme_id',
                    'student_registrations.id as id'
                )
                ->where(['d.sub_school_id' => $subschid, 'student_registrations.session_term_id' => $request->input('filters.sessTermId')]);

            // }else if(($user->is_admin == null) && $user->can('setup.registration.student_registration.view')){
        } else if (($user->is_admin == null) || $user->hasRole('classteacher')) {
            $teacher_id = $user->id;
            $reg_students = StudentRegistration::with('subjects')
                ->join('class_teachers as ct', 'ct.class_description_id', 'student_registrations.class_description_id')
                ->join('class_descriptions as cd', 'cd.id', '=', 'student_registrations.class_description_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                // ->join('classes as c', 'c.id', '=', 'cd.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->join('bursary_payment_categories as bc', 'student_registrations.bursary_payment_category_id', '=', 'bc.id')
                ->join('studymodes as sm', 'student_registrations.study_mod_id', '=', 'sm.id')
                ->join('programmes as p', 'student_registrations.programme_id', '=',  'p.id')
                ->join('users as u', 'student_registrations.user_id', '=', 'u.id')
                ->join('session_terms as st', 'st.id', '=', 'student_registrations.session_term_id')
                ->join('sessions as ss', 'ss.id', '=', 'st.session_id')
                ->join('terms as tm', 'tm.id', '=', 'st.term_id')
                ->leftJoin('guardian_wards as gw', 'student_registrations.user_id', '=', 'gw.ward_user_id')
                ->leftJoin('users as gu', 'gw.guardian_user_id', '=', 'gu.id')
                ->select(
                    'u.fname',
                    'u.lname',
                    'u.mname',
                    'u.email',
                    'u.phone',
                    'u.sex',
                    'u.dob',
                    'u.image',
                    'u.address',
                    'u.lga_id',
                    'u.religion',
                    'u.user_id',
                    'u.id as uuid',
                    'sm.studymode_name',
                    'p.prog_name',
                    'c.class_name',
                    'cd.arm_name',
                    'ct.class_description_id',
                    'gu.fname as parent_fname',
                    'gu.lname as parent_lname',
                    'gu.mname as parent_mname',
                    'gu.image as parent_pic',
                    'gu.phone as parent_phone',
                    'gu.id as parent_id',
                    'bc.name as pay_category',
                    'bc.id as pay_cat_id',
                    'ss.sesname',
                    'tm.term_name',
                    'student_registrations.session_term_id as sess_term_id',
                    'student_registrations.programme_id',
                    'student_registrations.id as id'
                )
                ->where(['ct.user_id' => $teacher_id, 'd.sub_school_id' => $subschid, 'student_registrations.session_term_id' => $request->input('filters.sessTermId')])->distinct();
        }

        // check if filters are being selected
        if ($request->has('filters')) {
            // check if filter is by session term
            // if (!is_null($request->input('filters.sessTermId'))) {
            //     $reg_students->where(['sr.session_term_id' => $request->input('filters.sessTermId'), 'd.sub_school_id' => $subschid]);
            // }

            // check if filter is by Programme
            if (!is_null($request->input('filters.progId'))) {
                $reg_students->where(['student_registrations.programme_id' => $request->input('filters.progId'), 'd.sub_school_id' => $subschid]);
            }

            // check if filter is by class description
            if (!is_null($request->input('filters.classDescId'))) {
                $reg_students->where(['student_registrations.class_description_id' => $request->input('filters.classDescId'), 'd.sub_school_id' => $subschid]);
            }

            // check if filter is by text search field
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $reg_students->where([['u.lname', 'like', "%$searchData%"], ['d.sub_school_id', $subschid]])
                    ->orWhere([['u.fname', 'like', "%$searchData%"], ['d.sub_school_id', $subschid]])
                    ->orWhere([['u.mname', 'like', "%$searchData%"], ['d.sub_school_id', $subschid]])
                    ->orWhere([['u.user_id', 'like', "%$searchData%"], ['d.sub_school_id', $subschid]]);
            }
        }

        // return the result with no pagination
        if ($request->has('filters.noPagination') && $request->input('filters.noPagination') == true) {
            return $reg_students->orderBy('u.lname')->get();
        }
        // return the result with pagination
        else {
            return $reg_students->orderBy('u.lname')->paginate(10);
        }
    }

    // function to search students to be added to selected class.......Returns 5 students at a time
    public function search_student(Request $request)
    {
        $student = [];
        if (!is_null($request->input('filters'))) {
            $searchData = $request->input('filters');
            $student = Student::join('users', 'students.user_id', '=', 'users.id')
                ->where('users.lname', 'like', "%$searchData%")
                ->orWhere('users.fname', 'like', "%$searchData%")
                ->orWhere('users.mname', 'like', "%$searchData%")
                ->orWhere('users.user_id', 'like', "%$searchData%")
                ->limit(7)->get();
        }
        return $student;
    }

    // function to search student on enter key press to be added to selected class.......Returns a single student
    public function searched_student(Request $request)
    {
        $student = [];
        if (!is_null($request->input('filters'))) {
            $searchData = $request->input('filters');
            $student = Student::join('users', 'students.user_id', '=', 'users.id')
                ->where('users.lname', 'like', "%$searchData%")
                ->orWhere('users.fname', 'like', "%$searchData%")
                ->orWhere('users.mname', 'like', "%$searchData%")->limit(1)->get();
        }
        return $student;
    }

    // function to search parent to be added to selected student.......Returns 5 parents at a time
    public function search_parent(Request $request)
    {
        $parent = [];
        $subschid = Cookie::get('current_sub_school');
        if (!is_null($request->input('filters'))) {
            $searchData = $request->input('filters');
            //$role_id = Role::where(['name' => 'parent', 'sub_school_id' => $subschid])->first()->id;
            // $parent = DB::table('model_has_roles as mhr')
            //         ->join('users', 'mhr.model_id', '=', 'users.id')
            //         ->where([['mhr.role_id', $role_id], ['users.lname', 'like', "%$searchData%"]])
            //         ->orWhere([['mhr.role_id', $role_id], ['users.fname', 'like', "%$searchData%"]])
            //         ->orWhere([['mhr.role_id', $role_id], ['users.mname', 'like', "%$searchData%"]])->limit(10)->get();
            $parent = Guardian::join('users as u', 'guardians.user_id', '=', 'u.id')
                ->select('u.id', 'u.user_id', 'u.lname', 'u.fname', 'u.mname', 'u.phone')
                ->where('u.lname', 'like', "%{$searchData}%")
                ->orWhere('u.fname', 'like', "%{$searchData}%")
                ->orWhere('u.mname', 'like', "%{$searchData}%")
                ->orWhere('u.user_id', 'like', "%{$searchData}%")
                ->orWhere('u.phone', 'like', "%{$searchData}%")->limit(5)->get();
        }
        return $parent;
    }

    // function to search parent on enter key press to be added to selected student.......Returns a single parent
    public function searched_parent(Request $request)
    {
        $parent = [];
        $subschid = Cookie::get('current_sub_school');
        if (!is_null($request->input('filters'))) {
            $searchData = $request->input('filters');
            // $role_id = Role::where(['name' => 'parent', 'sub_school_id' => $subschid])->first()->id;
            // $parent = DB::table('model_has_roles as mhr')
            //         ->join('users', 'mhr.model_id', '=', 'users.id')
            //         ->where([['mhr.role_id', $role_id], ['users.lname', 'like', "%$searchData%"]])
            //         ->orWhere([['mhr.role_id', $role_id], ['users.fname', 'like', "%$searchData%"]])
            //         ->orWhere([['mhr.role_id', $role_id], ['users.mname', 'like', "%$searchData%"]])->limit(1)->get();
            $parent = Guardian::join('users as u', 'guardians.user_id', '=', 'u.id')
                ->select('u.id', 'u.user_id', 'u.lname', 'u.fname', 'u.mname', 'u.phone')
                ->where('u.lname', 'like', "%{$searchData}%")
                ->orWhere('u.fname', 'like', "%{$searchData}%")
                ->orWhere('u.mname', 'like', "%{$searchData}%")
                ->orWhere('u.user_id', 'like', "%{$searchData}%")
                ->orWhere('u.phone', 'like', "%{$searchData}%")->limit(1)->get();
        }
        return $parent;
    }

    //function to get study mode
    public function get_studymode()
    {
        $studyMode = Studymode::all();
        return $studyMode;
    }

    // function to get curriculum
    public function get_curriculum()
    {
        $curriculum = Curriculum::all();
        return $curriculum;
    }

    //  function to get programmes corresponding to selected class
    public function get_class_programs(Request $request)
    {
        $classId = $request->input('classId');
        $subsch = $request->input('subschId');

        $class_programs = DB::table('class_descriptions')
            ->join('program_class', 'class_descriptions.class_id', '=', 'program_class.class_id')
            ->join('programmes', 'program_class.program_id', '=', 'programmes.id')
            ->join('divisions', 'programmes.division_id', '=', 'divisions.id')
            ->select('programmes.id', 'programmes.prog_name')
            ->where(['class_descriptions.id' => $classId, 'divisions.sub_school_id' => $subsch])
            ->get();

        return $class_programs;
    }

    // function to save set of selected students in the registration table in DB
    public function save_class_students(Request $request)
    {
        $duplicate = [];
        $study_mode = $request->input('studyMode');
        $classDescId = $request->input('classId');
        $prog_id =  $request->input('progId');
        $sess_term = $request->input('sessTerm');
        $pay_category = $request->payCatId;
        $subschid = Cookie::get('current_sub_school');
        $curriculum = Curriculum::where(['sub_school_id' => $subschid, 'status' => 'active'])->first();

        // get current sub-school Id
        $subschid = Cookie::get('current_sub_school');

        $ses_term = getActiveTerm($subschid);                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term

        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;

        if (count($request->input('data')) > 0) {
            foreach ($request->input('data') as $key => $student) {
                // query to check if student has already been added to a class
                $dup_count = StudentRegistration::where([
                    'user_id' => $student['id'],
                    'session_term_id' => $ses_term->id,
                ])->count();

                // if true
                if ($dup_count > 0) {
                    array_push($duplicate, $student);
                }

                // if otherwise
                else {
                    // query to add student to the registration table in database
                    $reg = StudentRegistration::create([
                        'user_id' => $student['id'],
                        'study_mod_id' => $study_mode,
                        'session_term_id' => $ses_term->id,
                        'curriculum_id' => $curriculum->id,
                        'programme_id' => $prog_id,
                        'class_description_id' => $classDescId,
                        'bursary_payment_category_id' => $pay_category
                    ]);
                }
            }

            // event(new StudentAnalyticsEvent($ses_term));
            studentAnalyticsReport($ses_term);

            activity()

                ->log('Created a new Student at ' . $subschoolname . ' for ' . $ses_term_name);

            return $duplicate;
        };
    }

    // function to attach parent to selected student in DB
    public function save_parent(Request $request)
    {
        $active_term = getActiveTerm(Cookie::get('current_sub_school'));
        $duplicate = [];
        // get current sub-school Id
        $subschid = Cookie::get('current_sub_school');

        $ses_term = getActiveTerm($subschid);                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term

        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;

        if (count($request->input('data')) > 0) {
            foreach ($request->input('data') as $key => $parent) {
                $guardian =  Guardian::where('user_id', $parent['id'])->first();
                // query to check if student has already been added to a class
                $dup_count = DB::table('guardian_wards')->where([
                    'guardian_user_id' => $parent['id'],
                    'ward_user_id' => $request->input('studentId')
                ])->count();

                // if true
                if ($dup_count > 0) {
                    array_push($duplicate, $parent);
                }

                // if otherwise
                else {
                    // query to attach parent to student  in database
                    GuardianWard::create([
                        "guardian_user_id" => $parent['id'],
                        "ward_user_id" => $request->input('studentId')
                    ]);
                    // $guardian_ward = $guardian->myWards()->attach(['ward_user_id'=>$request->input('studentId')]);
                }
            }

            // event(new ParentAnalyticsEvent($active_term));
            parentAnalyticsreport($active_term);
            activity()
                ->withProperties([
                    'student' => $request->input('studentName'),
                    'Parent' =>  $request->input('data')[0]['fullname']
                ])
                ->log('Attached a Parent to a Student at ' . $subschoolname . ' for ' . $ses_term_name);

            //return $duplicate;
        };
    }

    // function to delete a student from the registration table in DB
    public function delete_student(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');

        $ses_term = getActiveTerm($subschid);
        $student = StudentRegistration::where(['user_id' => $request->get('id'), 'session_term_id' => $ses_term->id]);
        $student_reg = $student->first();
        // dd($student->first()->id);
        $course_reg = CourseRegistration::where(['user_id' => $request->get('id'), 'session_term_id' => $ses_term->id]);
        $attendance = Attendance::join('student_registrations as st', 'st.id', 'attendances.student_id')->where('st.user_id', $request->get('id'));
        $result = Result::where(['user_id' => $request->get('id'), 'session_term_id' => $ses_term->id])->delete();
        $invoice_messaging = InvoiceMessaging::where(['student_reg_id' => $student_reg->id, 'session_term_id' => $ses_term->id])->delete();
        $invoice_messaging = ResultMessaging::where(['student_reg_id' => $student_reg->id, 'session_term_id' => $ses_term->id])->delete();

        // $result->delete();
        $attendance->delete();
        $course_reg->delete();

        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term

        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;

        $pychomotor = DB::table('attendance_affective_psychomotor')
            ->where('student_id', $student->first()->id)->delete();

        $student->delete();

        // event(new StudentAnalyticsEvent($ses_term));
        studentAnalyticsReport($ses_term);

        activity()
            ->log('Deleted a new Student at ' . $subschoolname . ' for ' . $ses_term_name);
        return true;
    }
    // function to change class for a student from the registration table in DB
    public function change_class(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term
        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;

        $student = StudentRegistration::where(['user_id' => $request->id, 'session_term_id' => $request->sess_term_id])->first();
        $student->class_description_id = $request->class_description_id;
        $student->programme_id = $request->programme_id;

        $student->save();

        activity()

            ->log('Changed a Student Class at ' . $subschoolname . ' for ' . $ses_term_name);
        return true;
    }

    // function to delete a student from the registration table in DB
    public function registerAllCourse(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');

        $ses_term = getActiveTerm($subschid);                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term
        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;

        $student = StudentRegistration::where('session_term_id', $ses_term->id)->get();
        foreach ($student as $key => $value) {
            event(new CreateStudentRegistration($value));
        }
        // activity()
        //     ->log('Deleted a new Student at '. $subschoolname. ' for '. $ses_term_name );
        return true;
    }

    //  function to enroll all students for current active session term
    public function enrolStudentForActiveTerm(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');

        $active_sess_term = getActiveTerm($subschid);

        $ses_term = $request->to == null ? $active_sess_term->id : $request->to;                                                           //  get session term to be imported to
        $ses_term_details = SessionTerm::where(['id' => $ses_term, 'sub_school_id' => $subschid])->first();
        $session = Session::where('id', $ses_term_details->session_id)->first()->sesname;
        $term = Term::where('id', $ses_term_details->term_id)->first()->term_name;
        $ses_term_name = $session . ' - ' . $term;
        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;

        //get prev Ses_term
        $prev_ses_term = $request->from;
        if ($prev_ses_term != null) {
            StudentRegistration::join('students as std', 'std.user_id', 'student_registrations.user_id')
                ->where(['session_term_id' => $prev_ses_term, 'status' => 'student'])->orderBy('id')
                ->chunk(100, function ($students) use ($ses_term) {
                    foreach ($students as $value) {
                        $student = StudentRegistration::firstOrCreate(
                            [
                                'user_id' => $value->user_id,
                                'session_term_id' => $ses_term
                            ],
                            [
                                'study_mod_id' => $value->study_mod_id,
                                'curriculum_id' => $value->curriculum_id,
                                'programme_id' => $value->programme_id,
                                'class_description_id' => $value->class_description_id,
                                'bursary_payment_category_id' => $value->bursary_payment_category_id
                            ]
                        );
                    }
                });

            activity()
                ->log('Enrolled Students for ' . ' for ' . $ses_term_name . ' at ' . $subschoolname);
            return true;
        }
    }

    // function to delete a student from the registration table in DB
    public function registerSingleCourse(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');

        $ses_term = getActiveTerm($subschid);                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term
        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;

        $student = StudentRegistration::where('session_term_id', $ses_term->id)
            ->where('user_id', $request->user_id)
            ->first();
        event(new CreateStudentRegistration($student));

        // activity()
        //     ->log('Deleted a new Student at '. $subschoolname. ' for '. $ses_term_name );
        return true;
    }

    // function to delete a student from the registration table in DB
    public function viewregisteredCourses(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');

        $ses_term = $request->sess_term;                                               //  get active session-term details

        $student = CourseRegistration::join('session_terms as st', 'st.id', '=', 'course_registration.session_term_id')
            ->join('sessions as s', 's.id', '=', 'st.session_id')
            ->join('terms as t', 't.id', '=', 'st.term_id')
            ->join('subjects as sbj', 'sbj.id', '=', 'course_registration.subject_id')
            ->where('course_registration.session_term_id', $ses_term)
            ->where('course_registration.user_id', $request->user_id)
            ->select(
                'course_registration.subject_id as id',
                'term_name',
                'sesname',
                'subject_name',
                'course_registration.status',
                'course_registration.id as course_reg_id',
                'course_registration.session_term_id'
            )
            ->get();
        return $student;
    }

    //  function to update registered courses
    public function updateReisteredCourses(Request $request)
    {
        // get current sub-school Id
        $subschid = Cookie::get('current_sub_school');

        $ses_term = $request->sessTerm;                                               //  get active session-term details
        $session_term = SessionTerm::where('id', $ses_term)->first();
        $session_name = Session::where('id', $session_term->session_id)->first()->sesname;
        $term_name = Term::where('id', $session_term->term_id)->first()->term_name;

        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;

        $user = User::where('id', $request->user)->first();
        $fname = $user->fname;
        $lname = $user->lname;
        $mname = $user->mname == null ? '' : $user->mname;

        if ((count($request->input('data')) > 0) && (count($request->input('deletedRecord')) == 0)) {
            $studentRegId = StudentRegistration::where(['user_id' => $request->user, 'session_term_id' => $ses_term])->first()->id;

            foreach ($request->input('data') as $key => $subject) {

                $new_record = CourseRegistration::firstOrNew([
                    'user_id' => $request->user,
                    'subject_id' => $subject['id'],
                    'session_term_id' => $ses_term
                ]);
                $new_record->student_reg_id = $studentRegId;
                $new_record->save();
            }
            activity()
                ->log('Registered Courses for ' . $lname . ' ' . $fname . ' ' . $mname . ' at ' . $subschoolname . ' for ' . $session_name . ' - ' . $term_name);
        };

        if (count($request->input('deletedRecord')) > 0) {
            foreach ($request->input('deletedRecord') as $key => $deleted_record) {
                Result::where('course_reg_id', $deleted_record['course_reg_id'])->delete();
                CourseRegistration::where('id', $deleted_record['course_reg_id'])->delete();
            }
            activity()
                ->withProperties([
                    'subject' => $deleted_record['subject_name']
                ])
                ->log('Deleted Courses for ' . $lname . ' ' . $fname . ' ' . $mname . ' at ' . $subschoolname . ' for ' . $term_name);
        }
    }

    //  function to remove parent from student
    public function delete_parent(Request $request)
    {
        // get current sub-school Id
        $subschid = Cookie::get('current_sub_school');

        $ses_term = getActiveTerm($subschid);                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term

        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;
        // $guardian =  Guardian::where('user_id' , $request->parentId)->first();
        GuardianWard::where(['guardian_user_id' => $request->parentId, 'ward_user_id' => $request->input('studentId')])->delete();
        // $guardian_ward = $guardian->myWards()->detach(['ward_user_id'=>$request->input('studentId')]);
        // event(new ParentAnalyticsEvent($ses_term));
        parentAnalyticsreport($ses_term);
        activity()

            ->log('Deleted a new Student at ' . $subschoolname . ' for ' . $ses_term_name);
        return true;
    }


    /***************************************************************
     * function to get all classes
     */
    public function getAllClassTeacherClasses($id)
    {

        $subschid = Cookie::get('current_sub_school');

        $user = Auth::user();

        if (($user->is_admin == null) || $user->hasRole('classteacher')) {
            // if($user->can('setup.registration.student_registration.view')){
            $classes = ClassDescription::whereHas('classTeacher', function (Builder $query) use ($id) {
                $query->where('session_term_id', $id);
                $query->where('user_id', Auth::user()->id);
            })
                ->whereHas('myClass.division', function (Builder $query) use ($subschid) {
                    $query->where('sub_school_id', $subschid);
                })->with('myClass')->orderBy('class_id', 'asc')
                ->get();
        }
        // $user->hasRole('admin') || in_array($user->is_admin, ['1', '2']) || $user->hasRole('bursar')
        if ($user->hasPermissionTo('registration.view.admin.features')) {
            // if($user->can('setup.registration.student_registration.view') || in_array($user->is_admin, ['1', '2'])){
            $classes = ClassDescription::whereHas('myClass.division', function (Builder $query) use ($subschid) {
                $query->where('sub_school_id', $subschid);
            })->with('myClass')->orderBy('class_id', 'asc')->get();
        }

        return $classes;
    }

    /***************************************************************
     * function to get all class teacher classes
     */
    public function getAllClasses()
    {

        $subschid = Cookie::get('current_sub_school');

        // $classes = ClassDescription::whereHas('myClass.division', function (Builder $query) use ($subschid) {
        //     $query->where('sub_school_id', $subschid);
        // })->with('myClass')->orderBy('class_id', 'asc')->get();

        $classes = ClassDescription::whereHas('myClass.myProgramme.division', function (Builder $query) use ($subschid) {
            $query->where('sub_school_id', $subschid);
        })->with('myClass.myClass')->orderBy('program_class_id', 'asc')->get();

        return $classes;
    }

    //  function to update student payment category
    public function updatePaymentCategory(Request $request)
    {
        // get current sub-school Id
        $subschid = Cookie::get('current_sub_school');

        $ses_term = getActiveTerm($subschid);                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term

        $ses_term_id = $request->sessTermId;

        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;
        $student_reg = StudentRegistration::where(['user_id' => $request->input('student.uuid'), 'session_term_id' => $ses_term_id])->first();
        $student_reg->update([
            'bursary_payment_category_id' => $request->newCategoryId
        ]);

        event(new StudentPayCategoryChanged($student_reg));

        $student_fullname = $request->input('student.lname') . ' ' . $request->input('student.fname') . ' ' . $request->input('student.mname');
        $newCategory = BursaryPaymentCategory::where('id', $request->newCategoryId)->first()->name;
        activity()
            ->withProperties([
                'Student Name' => $student_fullname,
                'Previous Payment Category' => $request->input('student.pay_category'),
                'New Payment Category' => $newCategory
            ])
            ->log('Changed Student Payment Category at ' . $subschoolname . ' for ' . $ses_term_name);
        return true;
    }

    //  function to get registration statistics
    public function get_registered_students_stats(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid)->id;
        $user = Auth::user();
        $bursary_pay_category = BursaryPaymentCategory::select('*')->get();
        $data = [];
        // $user->hasRole('admin') || in_array($user->is_admin, ['1', '2']) || $user->hasRole('bursar')
        if ($user->hasPermissionTo('registration.view.admin.features')) {
            // if($user->can('setup.registration.student_registration.delete') || in_array($user->is_admin, ['1', '2'])){
            $total_reg_students = DB::table('student_registrations as sr')
                ->join('session_terms as st', 'st.id', 'sr.session_term_id')
                ->where(['st.sub_school_id' => $subschid, 'sr.session_term_id' => $request->input('filters.sessTermId')]);


            $bursary_pay_category_student = DB::table('student_registrations as sr')
                ->join('session_terms as st', 'st.id', 'sr.session_term_id')
                ->join('bursary_payment_categories as bpc', 'bpc.id', 'sr.bursary_payment_category_id')
                ->select('sr.user_id', 'bpc.*')
                ->where(['st.sub_school_id' => $subschid, 'sr.session_term_id' => $request->input('filters.sessTermId')]);


            $total_male_registered_students = DB::table('student_registrations as sr')
                ->join('session_terms as st', 'st.id', 'sr.session_term_id')
                ->join('users as u', 'sr.user_id', '=', 'u.id')
                ->where(['st.sub_school_id' => $subschid, 'sr.session_term_id' => $request->input('filters.sessTermId'), 'u.sex' => 'male']);

            $total_female_registered_students = DB::table('student_registrations as sr')
                ->join('session_terms as st', 'st.id', 'sr.session_term_id')
                ->join('users as u', 'sr.user_id', '=', 'u.id')
                ->where(['st.sub_school_id' => $subschid, 'sr.session_term_id' => $request->input('filters.sessTermId'), 'u.sex' => 'female']);
        } else if (($user->is_admin == null) || $user->hasRole('classteacher')) {
            // }else if (($user->is_admin == null) && $user->can('setup.registration.student_registration.register_course')){
            $total_reg_students = DB::table('class_teachers as ct')
                ->join('class_descriptions as cd', 'cd.id', '=', 'ct.class_description_id')
                ->join('student_registrations as sr', 'sr.class_description_id', '=', 'cd.id')
                ->join('session_terms as st', 'st.id', 'sr.session_term_id')
                ->where([
                    'ct.user_id' => $user->id,
                    'st.sub_school_id' => $subschid,
                    'ct.session_term_id' => $request->input('filters.sessTermId')
                ]);

            $bursary_pay_category_student = DB::table('class_teachers as ct')
                ->join('class_descriptions as cd', 'cd.id', '=', 'ct.class_description_id')
                ->join('student_registrations as sr', 'sr.class_description_id', '=', 'cd.id')
                ->join('session_terms as st', 'st.id', 'sr.session_term_id')
                ->join('bursary_payment_categories as bpc', 'bpc.id', 'sr.bursary_payment_category_id')
                ->select('sr.user_id', 'bpc.*')
                ->where(['ct.user_id' => $user->id, 'st.sub_school_id' => $subschid, 'ct.session_term_id' => $request->input('filters.sessTermId')]);

            $total_male_registered_students = DB::table('class_teachers as ct')
                ->join('class_descriptions as cd', 'cd.id', '=', 'ct.class_description_id')
                ->join('student_registrations as sr', 'sr.class_description_id', '=', 'cd.id')
                ->join('session_terms as st', 'st.id', 'sr.session_term_id')
                ->join('users as u', 'sr.user_id', '=', 'u.id')
                ->where(['ct.user_id' => $user->id, 'st.sub_school_id' => $subschid, 'ct.session_term_id' => $request->input('filters.sessTermId'), 'u.sex' => 'male']);

            $total_female_registered_students = DB::table('class_teachers as ct')
                ->join('class_descriptions as cd', 'cd.id', '=', 'ct.class_description_id')
                ->join('student_registrations as sr', 'sr.class_description_id', '=', 'cd.id')
                ->join('session_terms as st', 'st.id', 'sr.session_term_id')
                ->join('users as u', 'sr.user_id', '=', 'u.id')
                ->where(['ct.user_id' => $user->id, 'st.sub_school_id' => $subschid, 'ct.session_term_id' => $request->input('filters.sessTermId'), 'u.sex' => 'female']);
        }

        // check if filters are being selected
        if ($request->has('filters')) {
            // check if filter is by session term
            if (!is_null($request->input('filters.sessTermId'))) {
                $total_reg_students->where(['sr.session_term_id' => $request->input('filters.sessTermId'), 'st.sub_school_id' => $subschid]);
                $total_male_registered_students->where(['sr.session_term_id' => $request->input('filters.sessTermId'), 'st.sub_school_id' => $subschid]);
                $total_female_registered_students->where(['sr.session_term_id' => $request->input('filters.sessTermId'), 'st.sub_school_id' => $subschid]);
                $bursary_pay_category_student->where(['sr.session_term_id' => $request->input('filters.sessTermId'), 'st.sub_school_id' => $subschid]);
            }

            // check if filter is by Programme
            if (!is_null($request->input('filters.progId'))) {
                $total_reg_students->where(['sr.programme_id' => $request->input('filters.progId'), 'st.sub_school_id' => $subschid]);
                $total_male_registered_students->where(['sr.programme_id' => $request->input('filters.progId'), 'st.sub_school_id' => $subschid]);
                $total_female_registered_students->where(['sr.programme_id' => $request->input('filters.progId'), 'st.sub_school_id' => $subschid]);
                $bursary_pay_category_student->where(['sr.programme_id' => $request->input('filters.progId'), 'st.sub_school_id' => $subschid]);
            }

            // check if filter is by class description
            if (!is_null($request->input('filters.classDescId'))) {
                $total_reg_students->where(['sr.class_description_id' => $request->input('filters.classDescId'), 'st.sub_school_id' => $subschid]);
                $total_male_registered_students->where(['sr.class_description_id' => $request->input('filters.classDescId'), 'st.sub_school_id' => $subschid]);
                $total_female_registered_students->where(['sr.class_description_id' => $request->input('filters.classDescId'), 'st.sub_school_id' => $subschid]);
                $bursary_pay_category_student->where(['sr.class_description_id' => $request->input('filters.classDescId'), 'st.sub_school_id' => $subschid]);
            }
        }
        $data = [
            'all_registered' => $total_reg_students->count(),
            'male_registered' => $total_male_registered_students->count(),
            'female_registered' => $total_female_registered_students->count(),
            'bursary_pay' => $bursary_pay_category_student->get()
        ];

        return response()->json(['data' => $data], 200);
    }

    //  function to get class distribution
    public function get_class_distribution(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid)->id;
        $user = Auth::user();

        // $user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])
        if ($user->hasPermissionTo('registration.view.admin.features')) {
            // if ($user->can('setup.registration.student_registration.delete') || in_array($user->is_admin, ['1', '2'])){
            $division = Division::where('sub_school_id', $subschid)->get();

            foreach ($division as $key => $div) {
                $class_distribution[$div->div_name] = [];

                $classes = Classes::join('divisions as d', 'classes.division_id', 'd.id')
                    ->select('d.div_name', 'classes.class_name', 'classes.id')
                    ->where('classes.division_id', $div->id)->get();

                foreach ($classes as $key => $class) {
                    $class_distribution[$class->div_name][$class->class_name] = [];

                    $class_desc = ClassDescription::join('classes as c', 'c.id', 'class_descriptions.class_id')
                        ->select('c.class_name', 'class_descriptions.arm_name', 'class_descriptions.id')
                        ->where('class_descriptions.class_id', $class->id)->get();

                    foreach ($class_desc as $key => $desc) {
                        $class_distribution[$class->div_name][$class->class_name][$class->class_name . ' ' . ucfirst($desc->arm_name)] = [];
                        $selects = array(
                            "COUNT(sr.user_id) as reg_students",
                            "SUM(u.sex = 'male') as male_students ",
                            "SUM(u.sex = 'female') as female_students ",
                            'sr.class_description_id'
                        );
                        $reg = DB::table('student_registrations as sr')
                            ->join('users as u', 'sr.user_id', 'u.id')
                            ->selectRaw(implode(',', $selects))
                            ->groupByRaw('sr.class_description_id')
                            ->where(['sr.session_term_id' => $ses_term, 'sr.class_description_id' => $desc->id])
                            ->get();

                        foreach ($reg as $key => $value) {
                            array_push($class_distribution[$class->div_name][$class->class_name][$class->class_name . ' ' . ucfirst($desc->arm_name)], $value);
                        }
                    }
                }
            }
            return response()->json(['data' => $class_distribution], 200);
        }
    }

    //function to get payment category
    public function getCategory()
    {
        $getcategory = BursaryPaymentCategory::orderBy('updated_at', 'desc')->where('status', 'active')->get();
        return $getcategory;
    }

    public function fetchStudentsFromOgsera(Request $request)
    {
        if (Auth::user()->is_admin !== '1') {
            return response()->json(["message" => 'You do not have the permission to perform this operation'], 400);
        }

        $subschid = Cookie::get('current_sub_school');
        $bursary_pay_cat = BursaryPaymentCategory::where('code', 'new')->first();
        $sess_term = getActiveTerm($subschid);
        $curriculum =  Curriculum::where('curname', 'Curriculum 1')->first();

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
        ])
            ->post('https://ogsera.ogunstate.gov.ng/api/edutams/registration/fetch', [
                'schoolCode' => $request->schoolCode,
                'schoolUrl' => $request->schoolUrl
            ]);
        $api_response = $response->json();
        $importStudents = [];

        if ($api_response && $api_response['status'] === true) {
            try {
                foreach ($api_response['data'] as $key => $reg) {
                    $string = $reg['class_school']['class_description'][0]['class_programme'][0]['classess'][0]['name'];
                    $string = str_replace(' ', '', $string);
                    $string2 = $reg['class_school']['class_description'][0]['class_programme'][0]['programme'][0]['prog_code'];

                    if ($string2 == 'JS') {
                        $new_code = 'JSS';
                    } else if ($string2 == 'SS_SCIENCE') {
                        $new_code = 'SSS_SCIENCE';
                    } else if ($string2 == 'SS_HUMANITIES') {
                        $new_code = 'SSS_HUMANITIES';
                    } else if ($string2 == 'SS_BUSINESS') {
                        $new_code = 'SSS_BUSINESS';
                    } else if ($string2 == 'SS_TECHNOLOGY') {
                        $new_code = 'SSS_TECHNOLOGY';
                    } else if ($string2 == 'KG') {
                        $new_code = 'NUR';
                    } else if ($string2 == 'CRE') {
                        $new_code = 'KG';
                    } else {
                        $new_code = $string2;
                    }

                    $class_descriptions = ClassDescription::join('program_class as pc', 'pc.id', 'class_descriptions.program_class_id')
                        ->join('programmes as prog', 'prog.id', 'pc.program_id')
                        ->join('classes as cls', 'cls.id', 'pc.class_id')
                        ->select('class_descriptions.id', 'pc.program_id')
                        ->where(['prog.prog_code' => $new_code, 'cls.class_name' => $string])
                        ->first();
                    if ($class_descriptions) {
                        $post_data = array(
                            'image' => $reg['user']['image'],
                            'address' => $reg['user']['address'],
                            'lga_id' => $reg['user']['lga_id'],
                            'password' => bcrypt('12345')
                        );

                        $check_data = array(
                            'fname' => $reg['user']['fname'],
                            'mname' => $reg['user']['mname'],
                            'lname' => $reg['user']['lname'],
                            'sex' => $reg['user']['sex'],
                            'dob' => $reg['user']['dob']
                        );

                        DB::transaction(function () use ($check_data, $post_data, $reg, $sess_term, $class_descriptions, $bursary_pay_cat, $curriculum) {
                            $user = User::firstOrCreate($check_data, $post_data);

                            $student = Student::firstOrCreate(
                                [
                                    'user_id' => $user->id,
                                ],
                                ['learner_id' => $reg['user']['userid']]
                            );

                            StudentRegistration::firstOrCreate(
                                [
                                    'user_id' => $user->id,
                                    'session_term_id' => $sess_term->id,
                                    'programme_id' => $class_descriptions->program_id
                                ],
                                [
                                    'study_mod_id' => 1,
                                    'curriculum_id' => $curriculum->id,
                                    'bursary_payment_category_id' => $bursary_pay_cat->id,
                                    'class_description_id' => $class_descriptions->id,
                                    'sync_status' => 'yes'
                                ]
                            );
                        });
                    } else {
                        $importStudents[] = [
                            'fullname' => $reg['user']['lname'] . ' ' . $reg['user']['lname'] . ' ' . $reg['user']['mname'],
                            'class' => $string,
                            'programme' => $string2
                        ];
                    }
                }

                return $importStudents;
            } catch (\Throwable $th) {
                return response()->json(["message" => $th->getMessage()], 400);
            }
        } else {
            return response()->json(["message" => 'An error occured. Please, try again'], 400);
        }
    }

    public function show_students_all(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid)->id;
        $user = Auth::user();
        //$class_distribution = [];
        //$user = User::where('id', Auth::user()->id)->get();

        // $user->hasRole('admin') || in_array($user->is_admin, ['1', '2']) || $user->hasRole('bursar')
        if ($user->hasPermissionTo('registration.view.admin.features')) {
            // if ($user->can('setup.registration.student_registration.delete') || in_array($user->is_admin, ['1', '2'])){
            $reg_students = StudentRegistration::with('subjects')
                // DB::table('student_registrations as sr')
                ->join('studymodes as sm', 'student_registrations.study_mod_id', '=', 'sm.id')
                ->join('programmes as p', 'student_registrations.programme_id', '=',  'p.id')
                ->join('class_descriptions as cd', 'cd.id', '=', 'student_registrations.class_description_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->join('bursary_payment_categories as bc', 'student_registrations.bursary_payment_category_id', '=', 'bc.id')
                ->join('users as u', 'student_registrations.user_id', '=', 'u.id')
                ->join('session_terms as st', 'st.id', '=', 'student_registrations.session_term_id')
                ->join('sessions as ss', 'ss.id', '=', 'st.session_id')
                ->join('terms as tm', 'tm.id', '=', 'st.term_id')
                ->leftJoin('guardian_wards as gw', 'student_registrations.user_id', '=', 'gw.ward_user_id')
                ->leftJoin('users as gu', 'gw.guardian_user_id', '=', 'gu.id')
                ->select(
                    'u.fname',
                    'u.lname',
                    'u.mname',
                    'u.email',
                    'u.phone',
                    'u.sex',
                    'u.dob',
                    'u.image',
                    'u.address',
                    'u.lga_id',
                    'u.religion',
                    'u.user_id',
                    'u.id as uuid',
                    'sm.studymode_name',
                    'p.prog_name',
                    'c.class_name',
                    'cd.arm_name',
                    'student_registrations.class_description_id',
                    'gu.fname as parent_fname',
                    'gu.lname as parent_lname',
                    'gu.mname as parent_mname',
                    'gu.image as parent_pic',
                    'gu.phone as parent_phone',
                    'gu.id as parent_id',
                    'bc.name as pay_category',
                    'bc.id as pay_cat_id',
                    'ss.sesname',
                    'tm.term_name',
                    'student_registrations.session_term_id as sess_term_id',
                    'student_registrations.programme_id',
                    'student_registrations.id as id'
                )
                ->where(['d.sub_school_id' => $subschid, 'student_registrations.session_term_id' => $request->input('filters.sessTermId')]);

            // }else if(($user->is_admin == null) && $user->can('setup.registration.student_registration.view')){
        } else if (($user->is_admin == null) || $user->hasRole('classteacher')) {
            $teacher_id = $user->id;
            $reg_students = StudentRegistration::with('subjects')
                ->join('class_teachers as ct', 'ct.class_description_id', 'student_registrations.class_description_id')
                ->join('class_descriptions as cd', 'cd.id', '=', 'student_registrations.class_description_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                // ->join('classes as c', 'c.id', '=', 'cd.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->join('bursary_payment_categories as bc', 'student_registrations.bursary_payment_category_id', '=', 'bc.id')
                ->join('studymodes as sm', 'student_registrations.study_mod_id', '=', 'sm.id')
                ->join('programmes as p', 'student_registrations.programme_id', '=',  'p.id')
                ->join('users as u', 'student_registrations.user_id', '=', 'u.id')
                ->join('session_terms as st', 'st.id', '=', 'student_registrations.session_term_id')
                ->join('sessions as ss', 'ss.id', '=', 'st.session_id')
                ->join('terms as tm', 'tm.id', '=', 'st.term_id')
                ->leftJoin('guardian_wards as gw', 'student_registrations.user_id', '=', 'gw.ward_user_id')
                ->leftJoin('users as gu', 'gw.guardian_user_id', '=', 'gu.id')
                ->select(
                    'u.fname',
                    'u.lname',
                    'u.mname',
                    'u.email',
                    'u.phone',
                    'u.sex',
                    'u.dob',
                    'u.image',
                    'u.address',
                    'u.lga_id',
                    'u.religion',
                    'u.user_id',
                    'u.id as uuid',
                    'sm.studymode_name',
                    'p.prog_name',
                    'c.class_name',
                    'cd.arm_name',
                    'ct.class_description_id',
                    'gu.fname as parent_fname',
                    'gu.lname as parent_lname',
                    'gu.mname as parent_mname',
                    'gu.image as parent_pic',
                    'gu.phone as parent_phone',
                    'gu.id as parent_id',
                    'bc.name as pay_category',
                    'bc.id as pay_cat_id',
                    'ss.sesname',
                    'tm.term_name',
                    'student_registrations.session_term_id as sess_term_id',
                    'student_registrations.programme_id',
                    'student_registrations.id as id'
                )
                ->where(['ct.user_id' => $teacher_id, 'd.sub_school_id' => $subschid, 'student_registrations.session_term_id' => $request->input('filters.sessTermId')])->distinct();
        }

        // check if filters are being selected
        if ($request->has('filters')) {
            // check if filter is by session term
            // if (!is_null($request->input('filters.sessTermId'))) {
            //     $reg_students->where(['sr.session_term_id' => $request->input('filters.sessTermId'), 'd.sub_school_id' => $subschid]);
            // }

            // check if filter is by Programme
            if (!is_null($request->input('filters.progId'))) {
                $reg_students->where(['student_registrations.programme_id' => $request->input('filters.progId'), 'd.sub_school_id' => $subschid]);
            }

            // check if filter is by class description
            if (!is_null($request->input('filters.classDescId'))) {
                $reg_students->where(['student_registrations.class_description_id' => $request->input('filters.classDescId'), 'd.sub_school_id' => $subschid]);
            }

            // check if filter is by text search field
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $reg_students->where([['u.lname', 'like', "%$searchData%"], ['d.sub_school_id', $subschid]])
                    ->orWhere([['u.fname', 'like', "%$searchData%"], ['d.sub_school_id', $subschid]])
                    ->orWhere([['u.mname', 'like', "%$searchData%"], ['d.sub_school_id', $subschid]])
                    ->orWhere([['u.user_id', 'like', "%$searchData%"], ['d.sub_school_id', $subschid]]);
            }
        }

        // return the result with no pagination
        if ($request->has('filters.noPagination') && $request->input('filters.noPagination') == true) {
            return $reg_students->orderBy('u.lname')->get();
        }
        // return the result with pagination
        else {
            return $reg_students->orderBy('u.lname')->get();
        }
    }
}
