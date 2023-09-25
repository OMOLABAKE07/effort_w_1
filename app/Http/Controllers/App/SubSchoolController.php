<?php

namespace App\Http\Controllers\App;

use App\Events\RoleCreated;
use App\Events\SubSchoolDeleted;
use App\Http\Controllers\Controller;
use App\Subscription;
use App\Tenant\ClassDescription;
use App\Tenant\School;
use App\Tenant\Stage;
use App\Tenant\SubSchool;
use App\Tenant\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session as FacadesSession;

class SubSchoolController extends Controller
{
    ///////get paginated subschool
    public function getSubSchools(Request $request)
    {
        $subschools = SubSchool::with(['school', 'lgas']);

        if ($request->has('filters')) {
            //todo: query for filters
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $subschools->where('sub_sch_name', 'like', "%{$searchData}%");
            }
        }
        return $subschools->paginate(10);
    }

    /////////get all subschool without pagination
    public function getAllSubSchools()
    {
        return SubSchool::with(['school', 'lgas'])->get();
    }

    /////get first pending subschool
    public function getSetupSubSchool()
    {
        return SubSchool::with(['school', 'lgas'])->first();
    }

    /////get one subschool
    public function getSubSchool(Request $request, $id)
    {
        $subschool = SubSchool::with(['school', 'lgas'])->where('id', $id)->first();

        return $subschool;
    }

    /////get one subschool by id
    public function getSubSchoolbyId()
    {

        $subschid = Cookie::get('current_sub_school');
        $subschool = SubSchool::with(['school', 'lgas'])->where('id', $subschid)->first();

        return $subschool;
    }

    public function activeST()
    {

        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);

        if (!empty($ses_term)) {
            return response()->json(['data' => $ses_term, 'session' => $ses_term->session->sesname, 'term' => $ses_term->term->term_name]);
        }
    }



    /**
     * Create Subb School
     */
    public function create(Request $request)
    {

        /////perform validation first
        $validatedData = $request->validate([
            'name' => 'required',
            'acronym' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'schooltype' => 'required',
            'address' => 'required',
            'state' => 'required',
            'lga' => 'required',
        ]);

        ////////create subSchol
        $subschool = SubSchool::create([
            'sub_sch_name' => $request->input('name'),
            'sub_sch_title' => $request->input('acronym'),
            'sub_sch_email' => $request->input('email'),
            'sub_sch_type' => $request->input('schooltype'),
            'sub_sch_phone' => $request->input('phone'),
            'sub_sch_address' => $request->input('address'),
            'lga_id' => $request->input('lga'),
            'image' => School::first()->image,
            'school_id' => School::first()->id,
        ]);

        /*this will emit an event after the subschool is being created and this will be done in the subschool Model;
        Once it observes that a school is created, it emits an event
        */
        Cookie::queue(Cookie::make('current_sub_school', $subschool->id, '360000', null, null, false, false));
        session(['current_sub_school' => $subschool->id]);
        return true;
    }


    /**
     * create subschool during setup
     */
    public function setupCreate(Request $request)
    {

        // /////perform validation first
        if (count($request->all()) < 1) {
            return response()->json(['status' => 'false', 'error' => 'Select school'], 422);
        } else {
            foreach ($request->all() as $key => $data) {
                ////////create subSchol
                $subschool = SubSchool::create([
                    'sub_sch_type' => $data == 'Secondary' ? 2 : 1,
                    'image' => School::first()->image,
                    'school_id' => School::first()->id,
                ]);

                /*this will emit an event after the subschool is being created and this will be done in the subschool Model;
                        Once it observes that a school is created, it emits an event
                        */


                // here i want to emit an event to create roles in the application to manage user
                event(new RoleCreated($subschool));
                return true;
            }
        }
    }


    /**
     * Manage subscholl status
     */
    public function manage_status(Request $request)
    {
        return $this->switch_module_status($request->get('id'), $request->get('status'));
    }


    /**
     *
     */
    private function switch_module_status($id, $status)
    {
        return SubSchool::where('id', $id)
            ->update([
                'status' => $status
            ]);
    }

    ////////////Update subsch deatila
    public function update(Request $request)
    {

        // dd($request->all());
        /////perform validation first
        $validatedData = $request->validate([
            'sub_sch_name' => 'required ',
            'sub_sch_title' => 'required',
            'sub_sch_email' => 'required',
            'sub_sch_phone' => 'required',
            'sub_sch_address' => 'required',
            'lga_id' => 'required',
        ]);

        ////////update subSchol
        SubSchool::where('id', $request->input('id'))->update([
            'sub_sch_name' => $request->input('sub_sch_name'),
            'sub_sch_title' => $request->input('sub_sch_title'),
            'sub_sch_email' => $request->input('sub_sch_email'),
            'sub_sch_phone' => $request->input('sub_sch_phone'),
            'sub_sch_address' => $request->input('sub_sch_address'),
            'lga_id' => $request->input('lga_id'),
        ]);

        activity()
            ->withProperties(['School name' => $request->input('sub_sch_name'),
                'Acronymn' => $request->input('sub_sch_title'),
                'phone' => $request->input('sub_sch_phone'),
                'Incoporated' => $request->input('incorp_at'),
                'Address' => $request->input('sch_address'),
                'country' => $request->input('country'),
                'School type' => $request->input('sch_type'),])
            ->log('Updated Sub School Details' ); 

        return true;
        
    }


    /////////delete subschool
    public function delete($id)
    {

        // this is to check if class_description is assigned to the subschool
        $check = ClassDescription::whereHas('myClass.division', function (Builder $query) use ($id) {
            $query->where('sub_school_id', $id);
        })->get()->count();

        if ($check > 0) {
            return response()->json(['status' => 'false', 'error' => 'This school has been assigned to a class, or student please ensure you delete all classes and students'], 422);
        }
        $subschool = SubSchool::find($id);

        //////emit an event that will delete all data assiocaited to the subschool only if data has not been assigned to subschool
        /////if error occur please return it (the error would be displayed in front end)
        event(new SubSchoolDeleted($subschool));
    }

    /**
     *
     */
    public function change_image(Request $request)
    {
        ///find school
        $subschool = SubSchool::where('id', $request->input('id'))->first();
        $dir = 'sub-school/' . 'logo/';

        ////////calling the upload image function
        $result = avatarUpload($request->img, $subschool, $dir);

        ////check if upload image was successful
        if ($result['status'] == true) {
            ////update profile image
            $subschool->update(['image' => tenant_asset($dir . $result['imgName'])]);
            return true;
        }
    }



    /**
     * get All my current Subschool
     */
    public function mySubschool(Request $request)
    {
        $subschool = [];

        //Check if Auth user has staff,
        //student or guardian record
        $auth_user = User::withCount(['staff', 'student', 'guardian'])->where('id', Auth::user()->id)->first();

        //dd($auth_user);
        if (in_array($auth_user->is_admin, [1, 2])) {
            $subschool = DB::select("SELECT * from sub_schools");
        } else {
            // if ($auth_user->guardian_count > 0) {
            //     //this is for parent
            // }

            // if ($auth_user->student_count > 0) {
            //     //dd("this is me 2");
            //     $subschool = DB::select("SELECT sub_schools.* FROM sub_schools WHERE id IN
            //     (
            //         SELECT cur.sub_school_id
            //         FROM student_registrations sr
            //         JOIN curriculums cur ON sr.curriculum_id = cur.id
            //         WHERE sr.user_id = ?
            //     )", [$auth_user->id]);
            // }

            // if ($auth_user->staff_count > 0) {

            //     $subschool = DB::select("SELECT sub_schools.* from sub_schools where id IN (

            //                                     SELECT st.sub_school_id
            //                                     FROM staff_subject ss
            //                                     JOIN session_terms st ON st.id = ss.session_term_id
            //                                     WHERE ss.user_id = ?

            //                                 UNION
            //                                 (
            //                                     SELECT st2.sub_school_id
            //                                     FROM class_teachers ct
            //                                     JOIN session_terms st2 ON st2.id = ct.session_term_id
            //                                     WHERE ct.user_id = ?
            //                                 )
            //                             ) AND status = 'active' ", [$auth_user->id, $auth_user->id]);


            //     //is a Not teaching staff
            //     if (count($subschool) < 1) {
            //         $subschool = DB::select("SELECT * from sub_schools WHERE id IN (SELECT r.sub_school_id FROM model_has_roles mhr JOIN roles r ON mhr.role_id = r.id WHERE mhr.model_id = ? )", [$auth_user->id]);
            //     }
            // }
            // else {
            //     $subschool = DB::select("SELECT * from sub_schools");
            // }
            $subschool = DB::select("SELECT * from sub_schools WHERE id IN (SELECT r.sub_school_id FROM model_has_roles mhr JOIN roles r ON mhr.role_id = r.id WHERE mhr.model_id = ? )", [$auth_user->id]);
        }
        //dd($subschool);
        return $subschool;
    }


    /**
     *
     * function to set subschid to cokies
     */
    public function SetSubschool(Request $request)
    {

        $subschid = $request->input('subschid');
        Cookie::queue(Cookie::make('current_sub_school', $subschid, '360000', null, null, false, false));
        session(['current_sub_school' => $subschid]);

        return Redirect::back();
    }

    public function return_school_back_to_live()
    {
        $subschid = Cookie::get('current_sub_school');
        $sess_term = getActiveTerm($subschid);
        $school = School::first();

        $stage = Stage::where('sub_school_id', $subschid)->first();
        if($stage->status != 'live') {
            $check_subscription = Subscription::where(['tenant_id' => $school->sch_title, 'sub_school_id' => $subschid, 'session_id' => $sess_term->session->id,
                                    'term_id' => $sess_term->term->id])->first();

            if($check_subscription && $check_subscription->status == 'active') {
                $stage->status = 'live';
                $stage->save();
                return 'done';
            }
        }
        return 'no-action';
    }
}
