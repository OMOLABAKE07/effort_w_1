<?php

namespace App\Http\Controllers;

use App\Jobs\SubSchoolSetToLive;
use App\Subscription;
use App\Tenant;
use App\Tenant\Curriculum;
use App\Tenant\Guardian;
use App\Tenant\Programme;
use App\Tenant\School;
use App\Tenant\Staff;
use App\Tenant\Stage;
use App\Tenant\Student;
use App\Tenant\Subject;
use App\Tenant\SubSchool;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class previewSetupController extends Controller
{

        public function __construct()
        {
            $id = Cookie::get('school_title');
            $tenant = Tenant::find($id);
            tenancy()->initialize($tenant);
        }
        
        /////get one subschool
        public function getSubSchoolBk(Request $request)
        {
            $id = Cookie::get('current_sub_school');
            $subschool = SubSchool::with(['school', 'lgas'])->where('id', $id)->first();
    
            return $subschool;
        } 

        public function getInstitution()
        {
            $schtitle =  Cookie::get('school_title');
            return School::where('sch_title', $schtitle)->with(['lgas', 'subSchools'])->first();
        }

        public function activeST(){

            $subschid = Cookie::get('current_sub_school');
            $ses_term = getActiveTerm($subschid);
    
            if(!empty($ses_term)){
                return response()->json(['data' => $ses_term, 'session' => $ses_term->session->sesname, 'term' => $ses_term->term->term_name]);   
            }        
            
        }

        public function getUserStat(){
            $total_staffs = Staff::all()->count();
            $total_parents = Guardian::all()->count();
            $total_students = Student::all()->count();
    
            return response()->json(['staff' => $total_staffs , 'parent' => $total_parents, 'students' => $total_students], 200);
        }

            /////function to get curriculum stat
        public function getCurriculumStat()
        {
            $subschid = Cookie::get('current_sub_school');

            $curriculum = Curriculum::where('sub_school_id', $subschid)->count();
            $subject = Subject::whereHas('curriculum', function (Builder $query) use ($subschid) {
                $query->where('sub_school_id', $subschid);
            })->count();

            return response()->json(['curriculum' => $curriculum , 'subject' => $subject], 200);
            
        }

        public function get_active_subscription()
        {
            $subschid = Cookie::get('current_sub_school');
            $ses_term = getActiveTerm($subschid);
            $active_subscription = Subscription::where(['session_id' => $ses_term->session->id,'term_id' => $ses_term->term->id ,'status' => 'active'])
                                        ->with(['plans', 'sessions', 'terms'])
                                        ->first();
            return $active_subscription;
        }

        public function userAlot(){
            $subschid = Cookie::get('current_sub_school');     
     
            $position = DB::table('positions')
                        ->leftJoin('appointments', function ($join){
                            $join->on('positions.id', '=', 'appointments.position_id');
                        })
                        ->leftJoin('users', 'users.id', '=', 'appointments.user_id')
                        ->select('positions.*', 'appointments.user_id', 'users.fname', 'users.lname', 
                                'users.mname', 'users.email', 'users.phone')->where('positions.sub_school_id',$subschid)->count();

            $subj_tch = DB::table('programme_subject')
                            ->join('subjects', function($join){
                                $join->on('programme_subject.subject_id', '=', 'subjects.id');
                            })
                            ->join('curriculums', function($join) use ($subschid){
                                $join->on('curriculums.id', '=', 'subjects.curriculum_id');
                                $join->on('curriculums.sub_school_id', DB::raw($subschid));
                            })
                            ->leftJoin('staff_subject', function($join){
                                $join->on('programme_subject.subject_id', '=', 'staff_subject.subject_id');
                            })
                            ->select('programme_subject.subject_id', 'subjects.subject_name', 'subjects.subject_code', 'staff_subject.user_id',
                                    'staff_subject.class_description_id', 'staff_subject.session_term_id')
                            ->count();

            $class_teachers = Programme::join('divisions', function($join) use ($subschid){
                                $join->on('programmes.division_id', '=', 'divisions.id');
                                $join->on('divisions.sub_school_id', '=', DB::raw($subschid));
                            })
                            ->join('classes', 'programmes.division_id', '=', 'classes.division_id')
                            ->join('program_class as pc', 'pc.class_id', '=', 'classes.id')
                // ->join('classes as c', 'c.id', '=', 'pc.class_id')
                            ->join('class_descriptions', 'class_descriptions.program_class_id', '=', 'pc.id')
                            ->leftJoin('class_teachers', 'class_teachers.class_description_id', '=', 'class_descriptions.id')
                            ->select('class_descriptions.id','class_name', 'arm_name', 'prog_name','class_teachers.user_id' )
                            ->count();
        
            return response()->json(['position' => $position, 'subject_teacher' => $subj_tch, 'class_teachers' => $class_teachers], 200);
        }

        /**
         * 
         * set school to live
         */
        public function goLive(Request $request){

            // $id = Cookie::get('school_title');
            // $tenant = Tenant::find($id);
            // tenancy()->initialize($tenant);
            $subschid = Cookie::get('current_sub_school');   

            Stage::where('sub_school_id', $request->input('id'))->update([
                'status' => 'live'
            ]);

            $subschool = SubSchool::where('id', $subschid)->first();
            $tenant = tenant();

            dispatch(new SubSchoolSetToLive($subschool, $tenant)); 

            return true;

        }

        /**
         * 
         * school setup stage
         */
        public function getStage(){
            
            $subschid = Cookie::get('current_sub_school');

            $stages = Stage::where('sub_school_id', $subschid)->first();
            return $stages;

        }
    
}
