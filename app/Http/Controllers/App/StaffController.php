<?php

namespace App\Http\Controllers\App;

use App\EmploymentStatus;
use App\Events\TeacherAnalyticsEvent;
use App\Http\Controllers\Controller;
use App\Qualification;
use App\TeacherGrade;
use App\TeacherSpecialization;
use App\Tenant\Guardian;
use App\Tenant\Role;
use App\Tenant\School;
use App\Tenant\Staff;
use App\Tenant\StateLga;
use App\Tenant\Subject;
use App\Tenant\SubSchool;
use App\Tenant\TeacherQualification;
use App\Tenant\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class StaffController extends Controller
{

    public function Staff(Request $request)
    {
        return Inertia::render('App/UsersManager/Staff');
    }

    // funtion to add/create a new staff
    public function create_staff(Request $request)
    {
        // dd($request->all());
        // staff creation form field validation
        $validatedData = $request->validate([
            'userId' => 'required',
            'firstName' => 'required',
            // 'lastName' => 'required',
            $request->input('email') == '' ? '' : 'email' => 'unique:users|max:255',
            'phone' => 'required|unique:users|max:255',
            'userId' => 'required|unique:users,user_id',
            'sex' => 'required',
            // $request->input('guarantorPhone') == '' ? '' : 'guarantorPhone' => 'max:255|unique:staff,guarantor_phone',
            // $request->input('nxtPhone') == '' ? '' : 'nxtPhone' => 'max:255|unique:staff,nxt_kin_phone'
        ]);

        $subSchoolId = Cookie::get('current_sub_school');
        $activeSesTerm = getActiveTerm(Cookie::get('current_sub_school'));

        $subschoolname = SubSchool::where('id', $subSchoolId)->first()->sub_sch_name;
        if ($request->input('lga_id') != '') {
            //$lga = StateLga::where('id', $request->input('lga_id'))->first()->lganame;    
            $lga = DB::table('state_lgas as sl')
                ->join('states as s', 'sl.state_id', '=', 's.id')
                ->select('s.stname', 'sl.lganame')
                ->where('sl.id', $request->input('lga_id'))->get();
        }

        $school = School::select('*')->get();

        $school_name = $school[0]->sch_name;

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
            'religion' => $request->input('religion'),
            'staff_type' => $request->input('staff_type')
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
        if ($request->filled('type_id')) {
            $post_data['type_id'] = $request->input('type_id');
        }
        // insert newly created staff record into database
        // dd($request->all());

        $created_user = User::create($post_data);

        if ($created_user) {
            $created_staff = Staff::create([
                'user_id' => $created_user->id,
                'emp_date' => $request->input('empDate'),
                'confirm_date' => $request->input('confDate'),
                'guarantor_name' => $request->input('guarantorName'),
                'guarantor_phone' => $request->input('guarantorPhone'),
                'guarantor_address' => $request->input('guarantorAddress'),
                'nxt_kin_name' => $request->input('nxtName'),
                'nxt_kin_phone' => $request->input('nxtPhone'),
                'nxt_kin_address' => $request->input('nxtAddress'),
                'nxt_kin_relationship' => $request->input('nxtRel'),
                'staff_type' => $request->input('staff_type'),
                'type_id' => $request->input('type_id'),
                'date_of_first_appointment' => $request->input('date_of_first_appointment'),
                'employment_status_id' => $request->input('employment_status_id'),
                'specialization_id' => $request->input('specialization_id'),
                'grade_id' => $request->input('grade_id'),
                'date_posted_to_school' => $request->input('date_posted_to_school'),
                'major_subject_id' => $request->input('major_subject_id'),
                'minor_subject_id' => $request->input('minor_subject_id'),
            ]);


            $last_entry_id = $created_staff['user_id'];


            TeacherQualification::where('user_id', $last_entry_id)->delete();
            $qualifications = json_decode($request->qualifications);
            foreach ($qualifications as $qualification) {
                TeacherQualification::create([
                    'user_id' => $last_entry_id,
                    'qualification_id' => $qualification->qualification,
                    'year' => $qualification->qualification_date,
                    'is_highest' => $qualification->is_highest ? 'yes' : 'no'
                ]);
            }

            activity()
                ->performedOn($created_user)
                ->withProperties([
                    'Staff ID' => $request->input('userId'),
                    'firstname' => $request->input('firstName'),
                    'lastname' => $request->input('lastName'),
                    'middlename' => $request->input('middleName'),
                    'email' => $request->input('email'),
                    'phone' => $request->input('phone'),
                    'sex' => $request->input('sex'),
                    'dob' => $request->input('birthDate'),
                    'address' => $request->input('address'),
                    'lga' => $request->input('lga_id') == '' ? '' : $lga[0]->lganame,
                    'state' => $request->input('lga_id') == '' ? '' : $lga[0]->stname,
                    'religion' => $request->input('religion'),
                    'employment date' => $request->input('empDate'),
                    'confirmation date' => $request->input('confDate'),
                    'guarantor name' => $request->input('guarantorName'),
                    'guarantor phone' => $request->input('guarantorPhone'),
                    'guarantor address' => $request->input('guarantorAddress'),
                    'next of kin ame' => $request->input('nxtName'),
                    'next kin phone' => $request->input('nxtPhone'),
                    'next kin address' => $request->input('nxtAddress'),
                    'next of kin relationship' => $request->input('nxtRel'),
                    'staff_type' => $request->input('staff_type'),
                    'type_id' => $request->input('type_id')
                ])
                ->log('Created a new Staff at ' . $school_name);
        }

        // event(new TeacherAnalyticsEvent($activeSesTerm));
        teacherAnalyticsReport($activeSesTerm);
        return response()->json(['staffs' => $created_staff]);
    }

    // function to get all staffs to be presented at the frontend
    public function get_staffs(Request $request)
    {
        $staffs = User::where('is_admin', '!=', 1)->has('staff')->with('lgas', 'staff');
        $staffs = Staff::with(['teachersQualification'])
            ->join('users as u', 'u.id', '=', 'staff.user_id')
            ->leftJoin('state_lgas as sl', 'u.lga_id', '=', 'sl.id')
            ->leftJoin('states as s', 'sl.state_id', '=', 's.id')
            ->leftJoin('guardians as g', 'g.user_id', 'staff.user_id')
            ->select(
                's.id as state_id',
                's.stname',
                'sl.id as lga_id',
                'sl.lganame',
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
                'u.id',
                'u.google2fa_enable',
                'u.google2fa_verified',
                'u.google2fa_secret',
                'staff.emp_date',
                'staff.confirm_date',
                'staff.guarantor_name',
                'staff.guarantor_address',
                'staff.guarantor_phone',
                'staff.nxt_kin_name',
                'staff.nxt_kin_phone',
                'staff.nxt_kin_address',
                'staff.nxt_kin_relationship',
                'staff.staff_type',
                'staff.staff_status',
                'g.user_id as parent_id',
                'staff.date_of_first_appointment',
                'staff.employment_status_id',
                'staff.specialization_id',
                'staff.grade_id',
                'staff.major_subject_id',
                'staff.minor_subject_id',
                'staff.date_posted_to_school',
            )
            ->where('is_admin', '!=', 1)
            ->orWhere('is_admin', '=', null);

        if ($request->has('filters')) {
            //todo: query for filters
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $staffs->where('u.lname', 'like', "%{$searchData}%")
                    ->orWhere('u.fname', 'like', "%{$searchData}%")
                    ->orWhere('u.mname', 'like', "%{$searchData}%")
                    ->orWhere('u.phone', 'like', "%{$searchData}%")
                    ->orWhere('u.email', 'like', "%{$searchData}%")
                    ->orWhere('u.user_id', 'like', "%{$searchData}%");
            }
        }

        return $staffs->orderBy('lname')->paginate(10);
    }
    // public function get_staffs_print(Request $request)
    // {
    //     $staffs = User::where('is_admin', '!=', 1)->has('staff')->with('lgas', 'staff');
    //     $staffs = Staff::with(['teachersQualification'])
    //         ->join('users as u', 'u.id', '=', 'staff.user_id')
    //         ->leftJoin('state_lgas as sl', 'u.lga_id', '=', 'sl.id')
    //         ->leftJoin('states as s', 'sl.state_id', '=', 's.id')
    //         ->leftJoin('guardians as g', 'g.user_id', 'staff.user_id')
    //         ->select(
    //             's.id as state_id',
    //             's.stname',
    //             'sl.id as lga_id',
    //             'sl.lganame',
    //             'u.fname',
    //             'u.lname',
    //             'u.mname',
    //             'u.email',
    //             'u.phone',
    //             'u.sex',
    //             'u.dob',
    //             'u.image',
    //             'u.address',
    //             'u.lga_id',
    //             'u.religion',
    //             'u.user_id',
    //             'u.id',
    //             'u.google2fa_enable',
    //             'u.google2fa_verified',
    //             'u.google2fa_secret',
    //             'staff.emp_date',
    //             'staff.confirm_date',
    //             'staff.guarantor_name',
    //             'staff.guarantor_address',
    //             'staff.guarantor_phone',
    //             'staff.nxt_kin_name',
    //             'staff.nxt_kin_phone',
    //             'staff.nxt_kin_address',
    //             'staff.nxt_kin_relationship',
    //             'staff.staff_type',
    //             'staff.staff_status',
    //             'g.user_id as parent_id',
    //             'staff.date_of_first_appointment',
    //             'staff.employment_status_id',
    //             'staff.specialization_id',
    //             'staff.grade_id',
    //             'staff.major_subject_id',
    //             'staff.minor_subject_id',
    //             'staff.date_posted_to_school',
    //         )
    //         ->where('is_admin', '!=', 1)
    //         ->orWhere('is_admin', '=', null);

    //     // if ($request->has('filters')) {
    //     //     //todo: query for filters
    //     //     if (!is_null($request->input('filters.search'))) {
    //     //         $searchData = $request->input('filters.search');
    //     //         $staffs->where('u.lname', 'like', "%{$searchData}%")
    //     //             ->orWhere('u.fname', 'like', "%{$searchData}%")
    //     //             ->orWhere('u.mname', 'like', "%{$searchData}%")
    //     //             ->orWhere('u.phone', 'like', "%{$searchData}%")
    //     //             ->orWhere('u.email', 'like', "%{$searchData}%")
    //     //             ->orWhere('u.user_id', 'like', "%{$searchData}%");
    //     //     }
    //     // }

    //     return $staffs->get();
    // }

    public function get_all_staff(Request $request)
    {
        // $staffs = User::where('is_admin', '=', null)
        //                 ->has('staff')->with('staff')->get();
        $subSchoolId = Cookie::get('current_sub_school');

        $staffs = DB::table('staff as s')
            ->join('users as u', 's.user_id', '=', 'u.id')
            ->join('model_has_roles as mhr', 's.user_id', '=', 'mhr.model_id')
            ->join('roles as r', 'mhr.role_id', '=', 'r.id')
            ->select('u.id', 'u.lname', 'u.mname', 'u.fname', 'u.user_id')
            ->where(['r.name' => 'staff', 'r.sub_school_id' => $subSchoolId])->get();


        if ($request->has('filters')) {
            //todo: query for filters
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $staffs->where('lname', 'like', "%{$searchData}%")
                    ->orWhere('fname', 'like', "%{$searchData}%")
                    ->orWhere('mname', 'like', "%{$searchData}%");
            }
        }

        return $staffs;
    }

    // function to update staff details
    public function update_staff(Request $request)
    {
        // dd($request->all());
        $activeSesTerm = getActiveTerm(Cookie::get('current_sub_school'));
        $user = User::where('id', $request->input('id'))->first();
        $staff = Staff::where('user_id', $request->input('id'))->first();

        $users = User::where('id', $request->input('id'))->first();
        $staffs = Staff::where('user_id', $request->input('id'))->first();

        $old_lga = DB::table('state_lgas as sl')
            ->join('states as s', 'sl.state_id', '=', 's.id')
            ->select('s.stname', 'sl.lganame')
            ->where('sl.id', $users->lga_id)->get();

        if (intVal(count($old_lga)) == 0) {
            $old_lga = null;
        }
        // staff record update form field validation
        $validatedData = $request->validate([
            'firstName' => 'required,fname',
            'lastName' => 'required,lname',
            $request->input('email') == '' ? '' : 'email' => 'max:255|unique:users,email,' . $request->input('id'),
            'phone' => 'max:255|required | unique:users,phone,' . $request->input('id'),
            'user_id' => 'required|unique:users,user_id,' . $request->input('id'),
            $request->input('guarantor_phone') == '' ? '' : 'guarantor_phone' => 'max:255|unique:staff,guarantor_phone,' . $request->input('id') . ',user_id',
            $request->input('nxt_kin_phone') == '' ? '' : 'nxt_kin_phone' => 'max:255|unique:staff,nxt_kin_phone,' . $request->input('id') . ',user_id',
        ]);

        $subSchoolId = Cookie::get('current_sub_school');

        if ($request->input('lga_id') != '') {
            //$lga = StateLga::where('id', $request->input('lga_id'))->first()->lganame;    

            $new_lga = DB::table('state_lgas as sl')
                ->join('states as s', 'sl.state_id', '=', 's.id')
                ->select('s.stname', 'sl.lganame')
                ->where('sl.id', $request->input('lga_id'))->get();
        } else {
            $new_lga = null;
        }

        $school = School::select('*')->get();

        $school_name = $school[0]->sch_name;

        // save updated record into the database


        $user->user_id = $request->input('user_id');
        $user->fname = $request->input('fname');
        $user->lname = $request->input('lname');
        $user->mname = $request->input('mname');
        if ($request->filled('email')) {
            $user->email = $request->input('email');
        }
        $user->phone = $request->input('phone');
        $user->sex = $request->input('sex');
        $request->input('dob') == '' ? '' : $user->dob = $request->input('dob');
        $user->address = $request->input('address');
        $user->lga_id = $request->input('lga_id');
        $request->input('religion') == '' ? '' : $user->religion = $request->input('religion');

        $request->input('emp_date') == '' ? '' : $staff->emp_date = $request->input('emp_date');
        $request->input('confirm_date') == '' ? '' : $staff->confirm_date = $request->input('confirm_date');
        $staff->guarantor_name = $request->input('guarantor_name');
        $staff->guarantor_address = $request->input('guarantor_address');
        $staff->guarantor_phone = $request->input('guarantor_phone');
        $staff->nxt_kin_name = $request->input('nxt_kin_name');
        $staff->nxt_kin_phone = $request->input('nxt_kin_phone');
        $staff->nxt_kin_address = $request->input('nxt_kin_address');
        $staff->nxt_kin_relationship = $request->input('nxt_kin_relationship');
        $staff->staff_type = $request->input('staff_type');
        $staff->date_of_first_appointment = $request->input('date_of_first_appointment');
        $staff->employment_status_id = $request->input('employment_status_id');
        $staff->grade_id = $request->input('grade_id');
        $staff->date_posted_to_school = $request->input('date_posted_to_school');
        $staff->specialization_id = $request->input('specialization_id');
        $staff->major_subject_id = $request->input('major_subject_id');
        $staff->minor_subject_id = $request->input('minor_subject_id');
        $staff->staff_status = $request->input('staff_status');


        $user->save();
        $staff->save();

        $staff_id = $staff->user_id;
        TeacherQualification::where('user_id', $staff_id)->delete();
        $qualifications = json_decode($request->qualifications);
        foreach ($qualifications as $qualification) {
            TeacherQualification::create([
                'user_id' => $staff_id,
                'qualification_id' => $qualification->qualification,
                'year' => $qualification->qualification_date,
                'is_highest' => $qualification->is_highest ? 'yes' : 'no'
            ]);
        }

        activity()
            ->performedOn($user)
            ->withProperties([
                'Previous Staff ID' => $users->user_id,
                'New Staff ID' => $request->input('user_id'),
                'Previous firstname' => $users->fname,
                'New firstname' => $request->input('fname'),
                'Previous lastname' => $users->lname,
                'New lastname' => $request->input('lname'),
                'Previous middlename' => $users->mname,
                'New middlename' => $request->input('mname'),
                'Previous email' => $users->email,
                'New email' => $request->input('email'),
                'Previous phone' => $users->phone,
                'New phone' => $request->input('phone'),
                'Previous sex' => $users->sex,
                'New sex' => $request->input('sex'),
                'Previous D.O.B' => $users->dob,
                'New D.O.B' => $request->input('dob'),
                'Previous address' => $users->address,
                'New address' => $request->input('address'),
                'Previous State' => $old_lga == null ? '' : $old_lga[0]->stname,
                'New State' => $new_lga == null ? '' : $new_lga[0]->stname,
                'Previous lga' => $old_lga == null ? '' : $old_lga[0]->lganame,
                'New lga' => $new_lga == null ? '' : $new_lga[0]->lganame,
                'Previous religion' => $users->religion,
                'New religion' => $request->input('religion'),
                'Previous employment date' => $staffs->emp_date,
                'New employment date' => $request->input('emp_date'),
                'Previous Staff Type' => $staffs->staff_type,
                'New Staff Type' => $request->input('staff_type'),
                'Previous confirmation date' => $staffs->confirm_date,
                'New confirmation date' => $request->input('confirm_date'),
                'Previous guarantor name' => $staffs->guarantor_name,
                'New guarantor name' => $request->input('guarantor_name'),
                'Previous guarantor address' => $staffs->guarantor_address,
                'New guarantor address' => $request->input('guarantor_address'),
                'Previous guarantor phone' => $staffs->guarantor_phone,
                'New guarantor phone' => $request->input('guarantor_phone'),
                'Previous next of kin' => $staffs->nxt_kin_name,
                'New next of kin' => $request->input('nxt_kin_name'),
                'Previous next of kin phone' => $staffs->nxt_kin_phone,
                'New next of kin phone' => $request->input('nxt_kin_phone'),
                'Previous next of kin address' => $staffs->nxt_kin_address,
                'New next of kin address' => $request->input('nxt_kin_address'),
                'Previous next of kin relationship' => $staffs->nxt_kin_relationship,
                'New next of kin relationship' => $request->input('nxt_kin_relationship'),
                'Previous Staff status' => $staffs->staff_status,
                'New Staff status' => $request->input('staff_status')

            ])
            ->log('Updated a Staff details at ' . $school_name);

        // event(new TeacherAnalyticsEvent($activeSesTerm));
        teacherAnalyticsReport($activeSesTerm);

        return true;
    }

    //  function to make a staff a parent
    public function make_staff_parent(Request $request)
    {
        $school = School::select('*')->get();

        $school_name = $school[0]->sch_name;

        $staff_parent = Guardian::create([
            'user_id' => $request->id
        ]);

        activity()
            ->withProperties([
                'Staff' => $request->fullname,
                'Staff Id' => $request->user_id
            ])
            ->performedOn($staff_parent)
            ->log('Made a Staff a Parent at ' . $school_name);


        return true;
    }

    //  function to remove as staff a parent
    public function remove_staff_as_parent(Request $request)
    {
        $activeSesTerm = getActiveTerm(Cookie::get('current_sub_school'));
        $school = School::select('*')->get();

        $school_name = $school[0]->sch_name;

        $role = Role::where('name', 'parent')->first();

        $staff_role = DB::table('model_has_roles')
            ->where(['model_id' => $request->id, 'role_id' => $role->id])->delete();

        Guardian::where('user_id', $request->id)->delete();
        $user = User::where('id', $request->id)->first();

        activity()
            ->performedOn($user)
            ->withProperties([
                'Staff' => $request->fullname,
                'Staff Id' => $request->user_id
            ])
            ->log('Removed a Staff as Parent at ' . $school_name);

        // event(new TeacherAnalyticsEvent($activeSesTerm));
        teacherAnalyticsReport($activeSesTerm);

        return true;
    }

    public function employement()
    {
        $employement_status = EmploymentStatus::all();
        return $employement_status;
    }

    public function teachers_grades()
    {
        $teachers_grades = TeacherGrade::all();
        return $teachers_grades;
    }

    public function specializations()
    {

        $employement_status = TeacherSpecialization::all();
        return $employement_status;
    }

    public function qualification()
    {
        $teachers_qualifications = Qualification::all();
        return $teachers_qualifications;
    }

    public function teachers_subjects()
    {
        $teachers_subjects = Subject::all();
        return $teachers_subjects;
    }
}

// 5f60898f903c1