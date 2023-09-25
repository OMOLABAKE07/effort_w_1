<?php

namespace App\Http\Controllers\App;
use App\Http\Controllers\Controller;
use App\Tenant;
use App\Events\PositionAllocated;
use App\Tenant\Appointment;
use App\Tenant\Position;
use App\Tenant\SubSchool;
use App\Tenant\Staff;
use App\Tenant\User;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class PositionController extends Controller
{

    /**
     * route for position allocation.
     *
     * @return \Illuminate\Http\Response
     */
    public function PositionAllocation(Request $request)
    {
        return Inertia::render('App/Allocations/Position-Allocation/Index');
    }


    /**
     * function to get all appointments.
     *
     * @return \Illuminate\Http\Response
     */
    public function fetchAllPosition(Request $request, $id)
    {
        //to get sub school
        $subschid = Cookie::get('current_sub_school');
        //to get active session term
        // $values = getActiveTerm($subschid);
     
        $staff_positions = DB::table('positions')
                    ->leftJoin('appointments', function ($join) use ($id){
                        $join->on('positions.id', '=', 'appointments.position_id');
                        $join->on('appointments.session_term_id', DB::raw($id));
                    })
                    ->leftJoin('users', 'users.id', '=', 'appointments.user_id')
                    ->select('positions.*', 'appointments.user_id', 'users.fname', 'users.lname', 
                            'users.mname', 'users.email', 'users.phone')->where('positions.sub_school_id',$subschid)->get();
        
        return $staff_positions;
    }

    /**
     * function to create a new position.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $subSchoolId = Cookie::get('current_sub_school');
        
        $subschoolname = SubSchool::where('id', $subSchoolId)->first()->sub_sch_name;
        

        $validatedData = $request->validate([
            'position_name' => 'required',
            'abbreviation' => 'required',
            'status' => 'required'
        ]);

      
        $position = Position::create([
            'position_name' => $request->input('position_name'),
            'abbreviate' => $request->input('abbreviation'),
            'status' => $request->input('status'),
            'sub_school_id' => $subSchoolId,
        ]);
        activity()
            ->withProperties(['position name' => $request->input('position_name'), 'abbreviation' => $request->input('abbreviation'),'status' => $request->input('status'),])
            ->log('Added an administrative position at '. $subschoolname );

        return $position;

    }

    /**
     *  edit position details.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update_position(Request $request){

        $subSchoolId = Cookie::get('current_sub_school');
        $subschoolname = SubSchool::where('id', $subSchoolId)->first()->sub_sch_name;
        
        $position = Position::where('id', $request->input('id'));
        // get the old request and store it in a variable to use to log activity
        $positions = Position::where('id', $request->input('id'))->first();
        $posname = $positions->position_name;
        $posabrev = $positions->abbreviate;
        $posstat = $positions->status;
        //validate the request
        $validatedData = $request->validate([
            'position_name' => 'required',
            'abbreviate' => 'required',
            'status' => 'required'
        ]);
              
        $position->update([
            'position_name' => $request->input('position_name'),
            'abbreviate' => $request->input('abbreviate'),
            'status' => $request->input('status'),
            
        ]);
        activity()
            ->withProperties(['Previous position name' => $posname,'New position name' => $request->input('position_name'),
                'Previous abbreviation' => $posabrev,'New abbreviation' => $request->input('abbreviate'),
                'Previous status' => $posstat,'New status' => $request->input('status')])
            ->log('Updated an administrative position at '. $subschoolname );

        return ;
    }

    

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        $validatedData = $request->validate([
            'id' => 'required',
            'posname' => 'required',
            'abbreviation' => 'required',
            'status' => 'required'
        ]);
        $position = Position::where('id', $request->id);
      
        $position->update([
            'posname' => $request->input('posname'),
            'abbreviation' => $request->input('abbreviation'),
            'status' => $request->input('status')
        ]);

        return ;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $position = Position::where('id', $id);
        $position->delete();
        return ;
    }
/**
 * 
 * function to allocate positions to staff
 */
    public function updateStaffPosition(Request $request){

        $subSchoolId = Cookie::get('current_sub_school');
        $subschoolname = SubSchool::where('id', $subSchoolId)->first()->sub_sch_name;


        
        foreach ($request->input('data') as $key => $data) {
            // if ($data['user_id'] !== null){
                $appointment = Appointment::firstOrNew(array(
                    'position_id' => $data['id'],
                    'session_term_id' => $request->input('ses_term')
                ));
                $appointment->user_id = $data['user_id'];
                $appointment->save();
            // }
                $staffname = User::where('id',$appointment->user_id)->first();
                $posname = Position::where('id',$data['id'])->first();


                if($staffname){
                activity()
                    ->performedOn($appointment)
                    ->withProperties(['Position Name'=>$posname->position_name, 'Staff Name'=>$staffname->lname.' '.$staffname->fname  ])
                    ->log('Allocated a Staff to an administrative position at '. $subschoolname );
                }
        } 
        // event(new PositionAllocated($appointment)); 
    }
        
        /**
     * 
     * function to delete position
     */
    public function deletePosition(Request $request, $id){

        $subSchoolId = Cookie::get('current_sub_school');
        $subschoolname = SubSchool::where('id', $subSchoolId)->first()->sub_sch_name;
        $position = Position::where('id', $id)->first();
        $positionab = Position::where('id', $id)->first();
        $positionstat = Position::where('id', $id)->first();

        $deleteposition = Position::find($id);
        $deleteposition->delete();
            activity()
                ->withProperties(['position name' => $position->position_name, 'abbreviation' => $positionab->abbreviate,'status' => $positionstat->status])
                ->log('Deleted an administrative position at '. $subschoolname );
                
    }
}


