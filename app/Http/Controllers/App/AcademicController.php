<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Tenant;
use App\Tenant\ClassDescription;
use App\Tenant\ProgrammeClass;
use App\Tenant\StudentRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

// 

class AcademicController extends Controller
{

    public function school_subschool(Request $request)
    {
        return Inertia::render('App/Academic/School');
    }


    /**
     * 
     */
    public function division_programme(Request $request)
    {
        return Inertia::render('App/Academic/Division');
    }

    /**
     * 
     */
    public function class_arm(Request $request)
    {
        return Inertia::render('App/Academic/Class');
    }


    /**
     * 
     */
    public function session_term_week(Request $request)
    {
        return Inertia::render('App/Academic/Session');
    }

    

    /**
     * 
     */
    public function class_subject_manager(Request $request)
    {
        return Inertia::render('App/Academic/SubjectClassManager');
    }

     /**
     * 
     */
    public function scheme_of_work(Request $request)
    {
        return Inertia::render('App/Academic/CurriculumManager/SchemeOfWork');
    }

    public function fix_program_class()
    {
        // $tenant = Tenant::all(); //get all schools
        // foreach ($tenant as $key => $t) { ///loop through all the schoools 
        //     $tent = Tenant::find($t->id); // for each of the schoool create a new initialisation
        //     tenancy()->initialize($tent); //set the database configuration to the initialized schoool 
         
            // $subschid = Cookie::get('current_sub_school');
            // $sess_term = getActiveTerm($subschid)->id;

            $class_descriptions = ClassDescription::all();

            foreach ($class_descriptions as $key => $cd) {
                $registration = StudentRegistration::where(['class_description_id' => $cd->id, ['programme_id', '!=', null]])->first();
                if ($registration) {
                    $program_class = ProgrammeClass::where(['class_id' => $cd->class_id, 'program_id' => $registration->programme_id])->first();
            
                    if ($program_class) {
                        $class_desc = ClassDescription::where('id', $cd->id)->first();
                        $class_desc->program_class_id = $program_class->id;
                        $class_desc->save();
                    } 
                }   
            }
        //     tenancy()->end(); 
        // }   
        return 'Success!!!';
    }
}
