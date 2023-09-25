<?php

namespace App\Listeners;

use App\Tenant\StudentRegistration;
use App\Tenant\User;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class ProcessAuthUserListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    public function handle($event)
    {
        if (Auth::user() != null) {
            
            $user = User::where('id', Auth::user()->id)->first();
            $user->is_logged_in = Carbon::now();
            $user->save();
            
            $auth_user = User::withCount(['staff', 'student', 'guardian'])->where('id', Auth::user()->id)->first();

            if (in_array($auth_user->is_admin, [1, 2])) {
                $subschool = DB::select("SELECT * FROM sub_schools ");
            } else {
                $subschool = DB::select("SELECT sub_schools.* FROM sub_schools WHERE id IN 
                                    (
                                        SELECT r.sub_school_id 
                                        FROM roles r
                                        JOIN model_has_roles mhr ON mhr.role_id = r.id
                                        WHERE mhr.model_id = ? GROUP BY r.sub_school_id
                                    )", [$auth_user->id]);
            }

            if (count($subschool) > 0) {
                Cookie::queue(Cookie::forget('current_sub_school'));
                Cookie::queue(Cookie::make('current_sub_school', $subschool[0]->id, '360000', null, null, false, false));
            }
        }
    }

    // /**
    //  * Handle the event.
    //  *
    //  * @param  object  $event
    //  * @return void
    //  */
    // public function handle($event)
    // {
    //     $subschool = [];

    //     //Check if Auth user has staff, 
    //     //student or guardian record
    //     if (Auth::user() != null) {

    //         $auth_user = User::withCount(['staff', 'student', 'guardian'])->where('id', Auth::user()->id)->first();

    //         if ($auth_user->is_admin == 1 || $auth_user->is_admin == 2) {
    //             $subschool = DB::select("SELECT * from sub_schools");
    //         } else {
    //             if ($auth_user->guardian_count > 0) {
    //             }

    //             if ($auth_user->student_count > 0) {
    //                 //dd("this is me 2");
    //                 $subschool = DB::select("SELECT sub_schools.* FROM sub_schools WHERE id IN 
    //                 (
    //                     SELECT cur.sub_school_id 
    //                     FROM student_registrations sr
    //                     JOIN curriculums cur ON sr.curriculum_id = cur.id
    //                     WHERE sr.user_id = ?
    //                 )", [$auth_user->id]);
    //             }

    //             if ($auth_user->staff_count > 0) {

    //                 $subschool = DB::select("SELECT sub_schools.* from sub_schools where id IN (

    //                                                 SELECT st.sub_school_id 
    //                                                 FROM staff_subject ss 
    //                                                 JOIN session_terms st ON st.id = ss.session_term_id 
    //                                                 WHERE ss.user_id = ? 

    //                                             UNION 
    //                                             (
    //                                                 SELECT st2.sub_school_id 
    //                                                 FROM class_teachers ct
    //                                                 JOIN session_terms st2 ON st2.id = ct.session_term_id 
    //                                                 WHERE ct.user_id = ? 
    //                                             )
    //                                         ) AND status = 'active' ", [$auth_user->id, $auth_user->id]);

    //                 //is a Not teaching staff                       
    //                 if (count($subschool) < 1) {
    //                     $subschool = DB::select("SELECT * from sub_schools");
    //                 }
    //             } else {
    //                 $subschool = DB::select("SELECT * from sub_schools");
    //             }
    //         }
    //         if (count($subschool) > 0) {
    //             Cookie::queue(Cookie::make('current_sub_school', $subschool[0]->id, '360000', null, null, false, false));
    //         }
    //     }
    // }
}
