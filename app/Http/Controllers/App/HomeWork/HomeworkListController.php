<?php

namespace App\Http\Controllers\App\HomeWork;

use Inertia\Inertia;
use App\Tenant\Staff;
use Illuminate\Http\Request;
use App\Tenant\Homework\Homework;
use Illuminate\Support\Facades\DB;
use App\Tenant\StudentRegistration;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cookie;

class HomeworkListController extends Controller
{
    //func to render Homework list page
    public function HomeworkListIndex()
    {
        return Inertia::render('App/HomeWork/HomeworkList/Index');
        
    }

    //func to get new Homework
    public function getNewHomeworks(Request $request)
    {
        $currentdate = date("Y/m/d");
        $id = auth()->user()->id;
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $student = StudentRegistration::where(['user_id'=> $id, 'session_term_id'=>$ses_term->id ])->first();
        $staff = Staff::where('user_id', $id)->first();
        $prospective = DB::table('adm_prospectives as ap')
                            ->where('ap.user_id', $id)
                            ->whereNotIn('ap.user_id', DB::table('student_registrations as sr')->where('sr.user_id', $id)
                            ->pluck('sr.user_id')->toArray())
                            ->first(); 

        $roles = DB::table('model_has_roles as mr')
                    ->where('mr.model_id', $id)
                    ->pluck('mr.role_id')
                    ->toArray();

        $myHomeworkes = [];
        if ($staff) {
            $Homework = Homework::join('users as u', 'u.id', '=', 'created_by')
                        ->select('homeworks.*', 'u.fname', 'u.lname', 'u.mname')
                        ->orderBy('updated_at','asc')
                        ->where(['applicable_to'=>'staff', 'status'=>'active', 'session_term_id'=>$request->input('filters.sessionTermID'),
                                 ['closing_date','>=', $currentdate]])
                        ->with('questions')
                        ->get();

            foreach ($Homework as $key => $value) {
                $status = false;
                $sd = $value->applicable_data;
                $s = json_decode($sd);

                foreach ($roles as $key => $val) {
                    if (in_array($val, $s->roles)) {
                        $status = true;
                    } 
                }
                if($status){
                    array_push($myHomeworkes, $value);
               }
            }
        }

        else if ($student) {
            
            $Homework = Homework::join('users as u', 'u.id', '=', 'created_by')
                        ->select('homeworks.*', 'u.fname', 'u.lname', 'u.mname')
                        ->orderBy('updated_at','asc')
                        ->where(['applicable_to'=>'returning', 'status'=>'active', 
                                'session_term_id'=>$request->input('filters.sessionTermID'), ['closing_date','>=', $currentdate]])
                        ->with('questions')
                        ->get();
            foreach ($Homework as $key => $value) {
                $sd = $value->applicable_data;
                $s = json_decode($sd);
                if (in_array($student->programme_id, $s->program) && in_array($student->class_description_id, $s->classDescID)) {
                    array_push($myHomeworkes, $value);
                }
            }
        } else if ($prospective) {
            $Homework = Homework::join('users as u', 'u.id', '=', 'created_by')
                        ->select('homeworks.*', 'u.fname', 'u.lname', 'u.mname')
                        ->orderBy('updated_at','asc')
                        ->where(['applicable_to'=>'prospective', 'status'=>'active',
                                'session_term_id'=>$request->input('filters.sessionTermID'),['closing_date','>=', $currentdate]])
                        ->with('questions')
                        ->get();
            foreach ($Homework as $key => $value) {
                $sd = $value->applicable_data;
                $s = json_decode($sd);
                    array_push($myHomeworkes, $value);
            }
        }
        
        return $myHomeworkes;
        
    }

    //func to get  Homework history
    public function getHomeworkHistory(Request $request)
    {
        $currentdate = date("Y/m/d");
        $id = auth()->user()->id;
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $student = StudentRegistration::where(['user_id'=> $id, 'session_term_id'=>$ses_term->id ])->first();
        $staff = Staff::where('user_id', $id)->first();
        $prospective = DB::table('adm_prospectives as ap')
                            ->where('ap.user_id', $id)
                            ->whereNotIn('ap.user_id', DB::table('student_registrations as sr')->where('sr.user_id', $id)
                            ->pluck('sr.user_id')->toArray())
                            ->first(); 

        $roles = DB::table('model_has_roles as mr')
                    ->where('mr.model_id', $id)
                    ->pluck('mr.role_id')
                    ->toArray();

        $myHomeworkes = [];
        if ($staff) {
            $Homework = Homework::join('users as u', 'u.id', '=', 'created_by')
                        ->select('homeworks.*', 'u.fname', 'u.lname', 'u.mname')
                        ->orderBy('updated_at','asc')
                        ->where(['applicable_to'=>'staff', 'status'=>'active', 'session_term_id'=>$request->input('filters.sessionTermID'),
                                 ['closing_date','<', $currentdate]])
                        ->with('questions')
                        ->get();

            foreach ($Homework as $key => $value) {
                $status = false;
                $sd = $value->applicable_data;
                $s = json_decode($sd);

                foreach ($roles as $key => $val) {
                    if (in_array($val, $s->roles)) {
                        $status = true;
                    } 
                }
                if($status){
                    array_push($myHomeworkes, $value);
               }
            }
        }

        else if ($student) {
            
            $Homework = Homework::join('users as u', 'u.id', '=', 'created_by')
                        ->select('homeworks.*', 'u.fname', 'u.lname', 'u.mname')
                        ->orderBy('updated_at','asc')
                        ->where(['applicable_to'=>'returning', 'status'=>'active', 
                                'session_term_id'=>$request->input('filters.sessionTermID'), ['closing_date','<', $currentdate]])
                        ->with('questions')
                        ->get();
            foreach ($Homework as $key => $value) {
                $sd = $value->applicable_data;
                $s = json_decode($sd);
                if (in_array($student->programme_id, $s->program) && in_array($student->class_description_id, $s->classDescID)) {
                    array_push($myHomeworkes, $value);
                }
            }
        } else if ($prospective) {
            $Homework = Homework::join('users as u', 'u.id', '=', 'created_by')
                        ->select('homeworks.*', 'u.fname', 'u.lname', 'u.mname')
                        ->orderBy('updated_at','asc')
                        ->where(['applicable_to'=>'prospective', 'status'=>'active',
                                'session_term_id'=>$request->input('filters.sessionTermID'),['closing_date','<', $currentdate]])
                        ->with('questions')
                        ->get();
            foreach ($Homework as $key => $value) {
                $sd = $value->applicable_data;
                $s = json_decode($sd);
                    array_push($myHomeworkes, $value);
            }
        }
        
        return $myHomeworkes;
        
    }
    
    //new homework notification
    public function getNewHomework(Request $request)
    {
        $currentdate = date("Y/m/d");
        $id = auth()->user()->id;
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        $student = StudentRegistration::where(['user_id'=> $id, 'session_term_id'=>$ses_term->id ])->first();
        $staff = Staff::where('user_id', $id)->first();
        $prospective = DB::table('adm_prospectives as ap')
                            ->where('ap.user_id', $id)
                            ->whereNotIn('ap.user_id', DB::table('student_registrations as sr')->where('sr.user_id', $id)
                            ->pluck('sr.user_id')->toArray())
                            ->first(); 

        $roles = DB::table('model_has_roles as mr')
                    ->where('mr.model_id', $id)
                    ->pluck('mr.role_id')
                    ->toArray();

        $myHomeworkes = [];
        if ($staff) {
            $Homework = Homework::join('users as u', 'u.id', '=', 'created_by')
                        ->select('homeworks.*', 'u.fname', 'u.lname', 'u.mname')
                        ->orderBy('updated_at','asc')
                        ->where(['applicable_to'=>'staff', 'status'=>'active',
                                 ['closing_date','>=', $currentdate]])
                        ->with('questions')
                        ->get();

            foreach ($Homework as $key => $value) {
                $status = false;
                $sd = $value->applicable_data;
                $s = json_decode($sd);

                foreach ($roles as $key => $val) {
                    if (in_array($val, $s->roles)) {
                        $status = true;
                    } 
                }
                if($status){
                    array_push($myHomeworkes, $value);
               }
            }
        }

        else if ($student) {
            
            $Homework = Homework::join('users as u', 'u.id', '=', 'created_by')
                        ->select('homeworks.*', 'u.fname', 'u.lname', 'u.mname')
                        ->orderBy('updated_at','asc')
                        ->where(['applicable_to'=>'returning', 'status'=>'active', ['closing_date','>=', $currentdate]])
                        ->with('questions')
                        ->get();
            foreach ($Homework as $key => $value) {
                $sd = $value->applicable_data;
                $s = json_decode($sd);
                if (in_array($student->programme_id, $s->program) && in_array($student->class_description_id, $s->classDescID)) {
                    array_push($myHomeworkes, $value);
                }
            }
        } else if ($prospective) {
            $Homework = Homework::join('users as u', 'u.id', '=', 'created_by')
                        ->select('homeworks.*', 'u.fname', 'u.lname', 'u.mname')
                        ->orderBy('updated_at','asc')
                        ->where(['applicable_to'=>'prospective', 'status'=>'active', ['closing_date','>=', $currentdate]])
                        ->with('questions')
                        ->get();
            foreach ($Homework as $key => $value) {
                $sd = $value->applicable_data;
                $s = json_decode($sd);
                    array_push($myHomeworkes, $value);
            }
        }
        return $myHomeworkes;
        
    }
}
