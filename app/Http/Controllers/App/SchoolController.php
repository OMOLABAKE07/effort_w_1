<?php

namespace App\Http\Controllers\App;

use App\Events\RoleCreated;
use App\Events\SubSchoolDeleted;
use App\Http\Controllers\Controller;
use App\Package;
use App\Tenant;
use App\Tenant\School;
use App\Tenant\SubSchool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class SchoolController extends Controller
{
    /**
     * 
     */
    public function getInstitution()
    {
        $schtitle =  tenant('id');
        return School::where('sch_title', $schtitle)->with(['lgas', 'subSchools'])->first(); 
    }

    /**
     * 
     */
    public function update(Request $request)
    {
        $institution = School::where('id', $request->input('id'));
        $validated = $request->validate([
            'sch_name' => 'required',
            'sch_title' => 'required',
            'sch_phone' => 'required',
            'sch_address' => 'required',
            'incorp_at' => 'required',
            'country' => 'required',
            'lga_id' => 'required',
            'sch_type' => 'required',
        ]);

        $institution->update([
            'sch_name' => $request->input('sch_name'),
            // 'sch_title' => $request->input('sch_title'), 
            'sch_phone' => $request->input('sch_phone'),
            'incorp_at' => $request->input('incorp_at'),
            'sch_address' => $request->input('sch_address'),
            'country' => $request->input('country'),
            'lga_id' => $request->input('lga_id'),
            'sch_type' => $request->input('sch_type'),
        ]);  
        activity()
            ->withProperties(['School name' => $request->input('sch_name'),
                'Acronymn' => $request->input('sch_title'),
                'phone' => $request->input('sch_phone'),
                'Incoporated' => $request->input('incorp_at'),
                'Address' => $request->input('sch_address'),
                'country' => $request->input('country'),
                'School type' => $request->input('sch_type'),])
            ->log('Updated School Details' );      

        return true;
    }


    ///////Function to update school licence type at setup
    public function updateSchoolLicense(Request $request){
        
                $validated = $request->validate([
                    'school_licence' => 'required',                
                ]);

                $subschool = SubSchool::first();

                if(!empty($subschool)){
                    //////emit an event that will delete all data assiocaited to the subschool 
                    //// only if data has not been assigned to subschool
                    event(new SubSchoolDeleted($subschool));
                }

                $subschool = SubSchool::create([
                    'sub_sch_type' => $request->input('school_licence'),
                    'image' => School::first()->image,
                    'school_id' => School::first()->id,
                ]);

                Cookie::queue(Cookie::make('current_sub_school', $subschool->id, '360000', null, null, false, false));                

                /*this will emit an event after the subschool is being created and this will be done in the subschool Model;
                Once it observes that a school is created, it emits an event
                */


                // here i want to emit an event to create roles in the application to manage user
                // event(new RoleCreated($subschool));

                return true;

    }


    /**
     *
     */
    public function change_image(Request $request)
    {
    
        ///find school        
        $school = School::where('id', $request->input('id'))->first();
        $dir = 'school/'.'logo/';

        ////////calling the upload image function
        $result = avatarUpload($request->img, $school, $dir);

        ////check if upload image was successful
        if ($result['status'] == true) {
            ////update profile image
            $school->update(['image' => tenant_asset($dir.$result['imgName'])]);
            activity()
            ->withProperties(['Logo' => tenant_asset($result['imgName'])])
            ->log('Updated their school logo' );
            return true;
        }

    }


    /**
     * 
     */
    public function updateColorScheme(Request $request, $id)
    {

        $color = array("headcolor" => $request->input('headcolor'), "sidecolor" => $request->input('sidecolor'), "bodycolor" => $request->input('bodycolor'));

        return Tenant::where('id', $request->input('id'))
            ->update([
                'color' => json_encode($color)
            ]);
    }


    /**********************
     * list of client modules
     */
    public function clientModules(){
         /////get plaID with active subscription 
         $sub_school_id = Cookie::get('current_sub_school');
         $subscription = getActiveSubscription($sub_school_id);
 
        $planID = $subscription->plan_id;

        $packages = Package::whereHas('modules', function ($query) use ($planID){

            $query->whereHas('plans', function ($query) use ($planID) {
                $query->where('plan_id', $planID);
            });

        })->select('id', 'pac_name', 'pac_code')->get();

        return $packages;

    }
}
