<?php

namespace App\Http\Controllers\App;

use App\Events\ParentAnalyticsEvent;
use App\Http\Controllers\Controller;
use App\Tenant\Guardian;
use App\Tenant\School;
use App\Tenant\User;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class GuardianController extends Controller
{

    public function parents(Request $request)
    {
        return Inertia::render('App/UsersManager/Parent');
    }


    // function to create parent
    public function create_parent(Request $request)
    {
        $active_term = getActiveTerm(Cookie::get('current_sub_school'));

        $school = School::select('*')->get();

        $school_name = $school[0]->sch_name;

        if ($request->input('lga_id') != '') {
            //$lga = StateLga::where('id', $request->input('lga_id'))->first()->lganame;    
            $lga = DB::table('state_lgas as sl')
                ->join('states as s', 'sl.state_id', '=', 's.id')
                ->select('s.stname', 'sl.lganame')
                ->where('sl.id', $request->input('lga_id'))->get();
        }

        // parent creation form field validation
        $validatedData = $request->validate([
            'firstName' => 'required',
            // 'lastName' => 'required',
            $request->input('email') == '' ? '' : 'email' => 'unique:users|max:255',
            'phone' => 'required|unique:users|max:255',
            'sex' => 'required'
        ]);

        //// ### other table fields to be created

        // $request->input('maritalStatus');
        // $request->input('physicalDisability');       

        // save new parent record into the database
        $post_data = array(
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

        if ($request->filled('email')) {
            $post_data['email'] = $request->input('email');
        }

        if ($request->filled('phone')) {
            $post_data['phone'] = $request->input('phone');
        }

        $created_user = User::create($post_data);

        if ($created_user) {
            $created_parent = Guardian::create([
                'user_id' => $created_user->id,
                'occupation' => $request->input('occupation'),
            ]);

            activity()
                ->performedOn($created_user)
                ->withProperties([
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
                    'occupation' => $request->input('occupation')
                ])
                ->log('Created a new Parent at ' . $school_name);
        }
        // event(new ParentAnalyticsEvent($active_term));
        parentAnalyticsreport($active_term);

        return response()->json(['parents' => $created_parent]);
    }

    // function to get all parent record to be displayed at the front end
    public function get_parents(Request $request)
    {
        //$parents = User::has('guardian')->with('guardian','lgas');
        $parents = Guardian::join('users as u', 'guardians.user_id', '=', 'u.id')
            ->leftJoin('state_lgas as sl', 'u.lga_id', '=', 'sl.id')
            ->leftJoin('states as s', 'sl.state_id', '=', 's.id')
            ->select(
                's.id as state_id',
                's.stname',
                'sl.id as lga_id',
                'sl.lganame',
                'u.id',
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
                'guardians.occupation',
                'guardians.marital_status'
            );
        if ($request->has('filters')) {
            //todo: query for filters
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $parents->where('u.lname', 'like', "%{$searchData}%")
                    ->orWhere('u.fname', 'like', "%{$searchData}%")
                    ->orWhere('u.mname', 'like', "%{$searchData}%")
                    ->orWhere('u.phone', 'like', "%{$searchData}%")
                    ->orWhere('u.email', 'like', "%{$searchData}%");
            }
        }

        return $parents->orderBy('lname')->paginate(10);
    }

    // function to update parent details
    public function update_parent(Request $request)
    {
        $active_term = getActiveTerm(Cookie::get('current_sub_school'));

        $user = User::where('id', $request->input('id'))->first();
        $guardian = Guardian::where('user_id', $request->input('id'))->first();

        $users = User::where('id', $request->input('id'))->first();
        $guardians = Guardian::where('user_id', $request->input('id'))->first();

        $school = School::select('*')->get();

        $school_name = $school[0]->sch_name;

        $old_lga = DB::table('state_lgas as sl')
            ->join('states as s', 'sl.state_id', '=', 's.id')
            ->select('s.stname', 'sl.lganame')
            ->where('sl.id', $users->lga_id)->get();

        if (intVal(count($old_lga)) == 0) {
            $old_lga = null;
        }

        // parent details update form validation
        $validatedData = $request->validate([
            'fname' => 'required',
            'lname' => 'required',
            $request->input('email') == '' ? '' : 'email' => 'max:255|unique:users,email,' . $request->input('id'),
            'phone' => 'max:255|required | unique:users,phone,' . $request->input('id'),
            'sex' => 'required'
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



        // save updated parent record into database
        $user->fname = $request->input('fname');
        $user->lname = $request->input('lname');
        $user->mname = $request->input('mname');
        if ($request->filled('email')) {
            $user->email = $request->input('email');
        }
        if ($request->filled('phone')) {
            $user->phone = $request->input('phone');
        }
        $user->sex = $request->input('sex');
        $request->input('dob') == '' ? '' : $user->dob = $request->input('dob');
        $user->address = $request->input('address');
        $user->lga_id = $request->input('lga_id');
        $request->input('religion') == '' ? '' : $user->religion = $request->input('religion');

        $request->input('occupation') == '' ? '' : $guardian->occupation = $request->input('occupation');
        $request->input('marital_status') == '' ? '' : $guardian->marital_status = $request->input('marital_status');

        $user->save();
        $guardian->save();

        activity()
            ->performedOn($user)
            ->withProperties([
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
                'Previous occupation' => $guardians->occupation,
                'New occupation' => $request->input('occupation')
            ])
            ->log('Updated a Parent\'s details at ' . $school_name);

        // event(new ParentAnalyticsEvent($active_term));
        parentAnalyticsreport($active_term);

        return true;
    }

    // function to update parent details
    public function delete_parent(Request $request)
    {

        $active_term = getActiveTerm(Cookie::get('current_sub_school'));

        $request = $request['data'];
        $user = User::where('id', $request['id'])->first();
        $guardian = Guardian::where('user_id', $request['id'])->first();

        $users = User::where('id', $request['id'])->first();

        $guardian_ward = DB::table('guardian_wards as gw')->where('gw.guardian_user_id', $request['id'])->count();

        $existedRecord = [];
        if ($guardian_ward > 0) {
            $existedRecord[] = 'Guardian  already been attached to a student';
            return $existedRecord;
        }
        $school = School::select('*')->get();

        $school_name = $school[0]->sch_name;

        // delete  parent record in database
        $guardian->delete();
        $user->delete();

        activity()
            ->performedOn($users)
            ->withProperties([
                'Fullname' => $users->lname . " " . $users->fname . "-" . $users->id,
            ])
            ->log('Deleted a Parent at ' . $school_name);

        // event(new ParentAnalyticsEvent($active_term));
        parentAnalyticsreport($active_term);
        return true;
    }
}
