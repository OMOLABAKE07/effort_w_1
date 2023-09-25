<?php

namespace App\Http\Controllers\App;

use App\Events\PasswordReset;
use App\Events\StaffCreated;
use App\Events\UserCreated;
use App\Http\Controllers\Controller;
use App\Tenant\Guardian;
use App\Tenant\Staff;
use App\Tenant\Student;
use App\Tenant\Subject;
use App\Tenant\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cookie;

class UserController extends Controller
{
    // function to get user statistics
    public function get_stat() {
        $subschid = Cookie::get('current_sub_school');

        // get Active session-term
        $ses_term = getActiveTerm($subschid)->id;

        $user = new User;
        $total_users = User::count();
        // $total_staffs = User::has('staff')->where('is_admin', '!=', 1)
        //                     ->orWhere('is_admin', '=', null)
        //                     ->count();
        $total_staffs = Staff::count();
        $total_parents = Guardian::count();
        $total_students = Student::join('student_registrations as sr', 'sr.user_id', '=', 'students.user_id')
                                ->join('session_terms as st', 'st.id', '=', 'sr.session_term_id')
                                ->where(['sr.session_term_id' => $ses_term ?? -1, 'st.sub_school_id' => $subschid ?? -1])
                                ->count();

        // $total_male_staffs = $user->join('staff', 'users.id', '=', 'staff.user_id')->where('users.sex', 'male')->count();
        $total_male_staffs = User::has('staff')->where('sex', '=', 'male')->count();
        $total_female_staffs = User::has('staff')->where('sex', '=', 'female')->count();

        $total_male_students = Student::join('student_registrations as sr', 'sr.user_id', '=', 'students.user_id')
                                        ->join('session_terms as st', 'st.id', '=', 'sr.session_term_id')
                                        ->join('users as u', 'u.id', '=', 'sr.user_id')
                                        ->where(['sr.session_term_id' => $ses_term ?? -1, 'st.sub_school_id' => $subschid ?? -1, 'u.sex' => 'male'])->count();

        $total_female_students = Student::join('student_registrations as sr', 'sr.user_id', '=', 'students.user_id')
                                        ->join('session_terms as st', 'st.id', '=', 'sr.session_term_id')
                                        ->join('users as u', 'u.id', '=', 'sr.user_id')
                                        ->where(['sr.session_term_id' => $ses_term ?? -1, 'st.sub_school_id' => $subschid ?? -1, 'u.sex' => 'female'])->count();

        $total_male_parents = User::has('guardian')->where('sex', '=', 'male')->count();
        $total_female_parents = User::has('guardian')->where('sex', '=', 'female')->count();

        $data = [
            'users' => $total_users,
            'staffs' => $total_staffs,
            'students' => $total_students,
            'parents' => $total_parents,
            'male_staffs' => $total_male_staffs,
            'female_staffs' => $total_female_staffs,
            'male_students' => $total_male_students,
            'female_students' => $total_female_students,
            'male_parents' => $total_male_parents,
            'female_parents' => $total_female_parents
        ];

        return response()->json(['data' => $data], 200);
    }

    public function reset_password(Request $request)
    {
        $user = User::where('id', $request->get('id'));
        $surname = strtolower($request->get('surname'));

        $user->update([
            'password' => bcrypt($surname)
        ]);

        $updated_user = $user->with('staff','guardian','student')->get();
        //event(new PasswordReset($updated_user));
    }

    //disable 2fa
    public function disable_2fa(Request $request)
    {
        $user = User::findOrFail($request->get('id'));
        $user->update([
            'google2fa_verified' => 'no',
            'google2fa_enable' => 'no',
            'google2fa_secret' => null,
        ]);

        activity()
                ->performedOn($user)
                ->log('disabled 2fa for '. $user->lname.' '. $user->fname );

        return true;
    }
}
