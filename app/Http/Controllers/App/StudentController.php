<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\PhysicalChallenge;
use App\Tenant\Bursary\BursaryPaymentCategory;
use App\Tenant\Curriculum;
use App\Tenant\Student;
use App\Tenant\StudentRegistration;
use App\Tenant\Studymode;
use App\Tenant\SubSchool;
use App\Tenant\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class StudentController extends Controller
{

    public function students(Request $request)
    {
        return Inertia::render('App/UsersManager/Student');
    }

    // function to get all students
    public function get_students(Request $request)
    {
        // get current sub-school Id
        $subschid = Cookie::get('current_sub_school');

        // get Active session-term
        $ses_term = getActiveTerm($subschid)->id;

        $students = Student::leftJoin('student_registrations as sr', 'sr.user_id', '=', 'students.user_id')
            ->join('users as u', 'students.user_id', '=', 'u.id')
            ->leftJoin('session_terms as st', 'st.id', '=', 'sr.session_term_id')
            ->leftJoin('state_lgas as sl', 'u.lga_id', '=', 'sl.id')
            ->leftJoin('state_lgas as birth_lg', 'students.lga_of_birth_id', '=', 'birth_lg.id')
            ->leftJoin('states as s', 'sl.state_id', '=', 's.id')
            ->leftJoin('guardian_wards as gw', 'students.user_id', '=', 'gw.ward_user_id')
            ->leftJoin('users as gu', 'gw.guardian_user_id', '=', 'gu.id')
            ->select(
                's.id as state_id',
                's.stname',
                'sl.id as lga_id',
                'sl.lganame',
                'u.id',
                'u.fname',
                'u.lname',
                'birth_lg.state_id as birth_state_id',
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
                'students.status',
                'gu.fname as parent_fname',
                'gu.lname as parent_lname',
                'gu.mname as parent_mname',
                'gu.image as parent_pic',
                'gu.phone as parent_phone',
                'gu.id as parent_id',
                'sr.study_mod_id as study_mode_id',
                'students.learner_id',
                'students.birth_cert_no',
                'students.lga_of_birth_id',
                'students.physically_challenged',
                'students.challenges_value'
            );
        //->where(['st.sub_school_id' => $subschid]);

        if ($request->has('filters')) {
            //todo: query for filters
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $students->where([['u.lname', 'like', "%{$searchData}%"], ['st.sub_school_id', $subschid]])
                    ->orWhere([['u.fname', 'like', "%{$searchData}%"], ['st.sub_school_id', $subschid]])
                    ->orWhere([['u.mname', 'like', "%{$searchData}%"], ['st.sub_school_id', $subschid]])
                    ->orWhere([['u.email', 'like', "%{$searchData}%"], ['st.sub_school_id', $subschid]])
                    ->orWhere([['u.phone', 'like', "%{$searchData}%"], ['st.sub_school_id', $subschid]])
                    ->orWhere([['u.user_id', 'like', "%{$searchData}%"], ['st.sub_school_id', $subschid]]);
            }
        }

        return $students->distinct()->orderBy('lname')->paginate(10);
    }


    // function to create new student record
    public function create_student(Request $request)
    {
        // get current sub-school Id
        $subschid = Cookie::get('current_sub_school');

        $ses_term = getActiveTerm($subschid);                                               //  get active session-term details
        $ses_term_id = $ses_term->id;                                                       //  get active session-term ID
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term 

        // get curriculum
        $active_curr = Curriculum::where(['status' => 'active', 'sub_school_id' => $subschid])->get();


        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;

        if ($request->input('lga_id') != '') {
            //$lga = StateLga::where('id', $request->input('lga_id'))->first()->lganame;    
            $lga = DB::table('state_lgas as sl')
                ->join('states as s', 'sl.state_id', '=', 's.id')
                ->select('s.stname', 'sl.lganame')
                ->where('sl.id', $request->input('lga_id'))->get();
        }

        // student creation form field validation
        $validatedData = $request->validate([
            'userId' => 'required|unique:users,user_id',
            'firstName' => 'required',
            'lastName' => 'required',
            $request->input('email') == '' ? '' : 'email' => 'unique:users|max:255',
            $request->input('phone') == '' ? '' : 'phone' => 'unique:users|max:255',
            'sex' => 'required',
            'studyMode' => 'required',
            'prog_id' => 'required',
            'classDesc' => 'required',
            'birthDate' => 'required'
        ]);

        $post_data = array(

            // 'user_id' => $request->input('userId'),
            'fname' => $request->input('firstName'),
            'lname' => $request->input('lastName'),
            'mname' => $request->input('middleName'),
            'sex' => $request->input('sex'),
            'dob' => $request->input('birthDate'),
            'image' => 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848',
            'address' => $request->input('address'),
            'lga_id' => ($request->input('lga_id')) ? $request->input('lga_id') : 565,
            'password' => bcrypt('12345'),
            'religion' => $request->input('religion')
        );

        if ($request->filled('userId')) {
            $post_data['user_id'] = $request->input('userId');
        }
        if ($request->filled('email')) {
            $post_data['email'] = $request->input('email');
        }

        if ($request->filled('phone')) {
            $post_data['phone'] = $request->input('phone');
        }

        DB::beginTransaction();
        // store newly created student record into database
        $created_user = User::create($post_data);

        if ($created_user) {
            if ($request->image) {
                $dir = 'user/' . 'logo/';

                ////////calling the upload image function
                $result = avatarUpload($request->image, $created_user, $dir);

                ////check if upload image was successful
                if ($result['status'] == true) {
                    ////update profile image
                    $created_user->update(['image' => tenant_asset($dir . $result['imgName'])]);
                }
            }

            Student::create([
                'user_id' => $created_user->id,
                'birth_cert_no' => $request->birth_cert_no,
                'physically_challenged' => $request->physically_challenged ? $request->physically_challenged : 'no',
                'challenges_value' => $request->challenge_values && count($request->challenge_values) > 0 ? json_encode($request->challenge_values) : NULL,
                'lga_of_birth_id' => $request->lga_of_birth_id,
                'learner_id' => $request->learnerId
            ]);
            //get pay category for returning students
            $paycategory = BursaryPaymentCategory::where('code', 'new')->first();

            // store created user additional details into student registration table
            StudentRegistration::create([
                'user_id' => $created_user->id,
                'study_mod_id' => $request->input('studyMode'),
                'session_term_id' => $ses_term_id,
                'curriculum_id' => $active_curr[0]->id,
                'programme_id' => $request->input('prog_id'),
                'class_description_id' => $request->input('classDesc'),
                'bursary_payment_category_id' => $paycategory->id,
            ]);

            DB::commit();
            
            activity()
                ->performedOn($created_user)
                ->withProperties([
                    'Student ID' => $request->input('userId'),
                    'firstname' => $request->input('firstName'),
                    'lastname' => $request->input('lastName'),
                    'middlename' => $request->input('middleName'),
                    'email' => $request->input('email'),
                    'phone' => $request->input('phone'),
                    'sex' => $request->input('sex'),
                    'D.O.B' => $request->input('birthDate'),
                    'address' => $request->input('address'),
                    'religion' => $request->input('religion'),
                    'lga' => $request->input('lga_id') == '' ? '' : $lga[0]->lganame,
                    'state' => $request->input('lga_id') == '' ? '' : $lga[0]->stname,
                    'Active curriculum' => $active_curr[0]->curname,
                    'Class' => $request->input('classDescName'),
                    'programme' => $request->input('progName'),
                    'studymode' => $request->input('stModeName'),
                    'session-term' => $ses_term_name
                ])
                ->log('Created a new Student at ' . $subschoolname . ' for ' . $ses_term_name);
        }
        return response()->json(['student' => $created_user]);
    }

    // function to update student details
    public function update_student(Request $request)
    {
        $user = User::where('id', $request->input('id'))->first();
        $student = Student::where('user_id', $request->input('id'))->first();
        $student_reg = StudentRegistration::where('user_id', $request->input('id'))->first();

        $users = User::where('id', $request->input('id'))->first();
        $students = Student::where('user_id', $request->input('id'))->first();
        $studymode_name = $student_reg ? Studymode::where('id', $student_reg->study_mod_id)->first()->studymode_name : '';


        // get current sub-school Id
        $subschid = Cookie::get('current_sub_school');
        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;
        $ses_term = getActiveTerm($subschid);                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term

        $old_lga = DB::table('state_lgas as sl')
            ->join('states as s', 'sl.state_id', '=', 's.id')
            ->select('s.stname', 'sl.lganame')
            ->where('sl.id', $users->lga_id)->get();

        if (intVal(count($old_lga)) == 0) {
            $old_lga = null;
        }

        // student record update form field validation
        $validatedData = $request->validate([
            'firstName' => 'required, fname',
            'lastName' => 'required, lname',
            $request->input('email') == '' ? '' : 'email' => 'max:255|unique:users,email,' . $request->input('id'),
            $request->input('phone') == '' ? '' : 'phone' => 'max:255|unique:users,phone,' . $request->input('id'),
            $request->input('user_id') == '' ? '' : 'user_id' => 'required|unique:users,user_id,' . $request->input('id')
        ]);

        if ($request->input('lga_id') != '') {
            //$lga = StateLga::where('id', $request->input('lga_id'))->first()->lganame;    

            $new_lga = DB::table('state_lgas as sl')
                ->join('states as s', 'sl.state_id', '=', 's.id')
                ->select('s.stname', 'sl.lganame')
                ->where('sl.id', $request->input('lga_id'))->get();
        } else {
            $new_lga = null;
        }

        // store updated student record into database

        if ($request->filled('user_id')) {
            $user->user_id = $request->input('user_id');
        }
        $user->fname = $request->input('fname');
        $user->lname = $request->input('lname');
        $user->mname = $request->input('mname');

        if ($request->filled('email')) {
            $user->email = $request->input('email');
        }

        if ($request->filled('phone')) {
            $user->phone = $request->input('phone');
        }

        $request->input('sex') == '' ? '' : $user->sex = $request->input('sex');
        $request->input('dob') == '' ? '' : $user->dob = $request->input('dob');
        $request->input('study_mode_id') == '' ? '' : $student_reg->study_mod_id = $request->input('study_mode_id');

        $user->address = $request->input('address');
        $user->lga_id = $request->input('lga_id');
        $request->input('religion') == '' ? '' : $user->religion = $request->input('religion');

        $request->input('status') == '' ? '' : $student->status = $request->input('status');


        $request->input('birth_cert_no') == '' ? '' : $student->birth_cert_no = $request->input('birth_cert_no');
        $student->lga_of_birth_id = $request->input('lga_of_birth_id');
        $request->input('physically_challenged') == '' ? '' : $student->physically_challenged = $request->input('physically_challenged');

        if ($request->physically_challenged == 'no') {
            $request->challenge_values = [];
        }

        $student->challenges_value = count($request->challenge_values) > 0 ? json_encode($request->challenge_values) : NULL;


        $user->save();
        $student->save();
        $student_reg->save();

        activity()
            ->performedOn($user)
            ->withProperties([
                'Previous Student ID' => $users->user_id, 'New Student ID' => $request->input('user_id'),
                'Previous firstname' => $users->fname, 'New firstname' => $request->input('fname'),
                'Previous lastname' => $users->lname, 'New lastname' => $request->input('lname'),
                'Previous middlename' => $users->mname, 'New middlename' => $request->input('mname'),
                'Previous email' => $users->email, 'New email' => $request->input('email'),
                'Previous phone' => $users->phone, 'New phone' => $request->input('phone'),
                'Previous sex' => $users->sex, 'New sex' => $request->input('sex'),
                'Previous D.O.B' => $users->dob, 'New D.O.B' => $request->input('dob'),
                'Previous address' => $users->address, 'New address' => $request->input('address'),
                'Previous State' => $old_lga == null ? '' : $old_lga[0]->stname, 'New State' => $new_lga == null ? '' : $new_lga[0]->stname,
                'Previous lga' => $old_lga == null ? '' : $old_lga[0]->lganame, 'New lga' => $new_lga == null ? '' : $new_lga[0]->lganame,
                'Previous religion' => $users->religion, 'New religion' => $request->input('religion'),
                'Previous status' => $students->status, 'New status' => $request->input('status'),
                'Previous Studymode' => $studymode_name, 'New Studymode' => $request->input('stModeName')
            ])
            ->log('Updated a Student\'s details at ' . $subschoolname . ' for ' . $ses_term_name . ' from ' . $users->fname . ' 
            ' . $users->mname . ' ' . $users->lname . ' to ' . $request->input('fname') . ' ' . $request->input('mname') . ' ' . $request->input('lname'));

        return true;
    }

    //  function to fetch physicall challenges data
    public function fetch_physical_challenge_data()
    {
        $challenges = PhysicalChallenge::all();

        return $challenges;
    }
}
