<?php
namespace App\Http\Controllers\App;

use App\Agent;
use App\Http\Controllers\Controller;
use App\Tenant;
use App\Tenant\Admission\Admission;
use App\Tenant\Admission\AdmissionBatch;
use App\Tenant\School;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use App\Tenant\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class ProfileController extends Controller
{

    //
    private $subschool_id;

    public function __construct()
    {
        $this->subschool_id = Cookie::get('current_sub_school');
    }
     /**
     * Show profile Dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($tenant_id)
    {
        return Inertia::render('App/Profile/Profile', ['id'=>$tenant_id]);
    }

    //get user profile
    public function getUser(Request $request, $id)
    {
        if($id){
            return User::where('id', $id)->with(['lgas', 'registration'])->first();
        }
        return User::where('id', Auth()->user()->id)->with('lgas')->first();
    }

    //update user profile
    public function updateUser(Request $request)
    {
        $user= User::where('id', $request->input('id'))->first();

        $users = User::where('id', $request->input('id'))->first();
        // dd($institution);
        $validated = $request->validate([
            'fname' => 'required',
            'lname' => 'required',
            // 'email' => 'required',
            // 'address' => 'required',
            // 'phone' => 'required',
        ]);
            $user->update([
            'fname' => $request->input('fname'),
            'lname' => $request->input('lname'),
            'mname' => $request->input('mname'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'sex' => $request->input('sex'),
            'lga_id' => $request->input('lga_id'),
            'dob' => $request->input('dob'),
            'address' => $request->input('address'),
        ]);
        activity()
            ->withProperties([
                'Previous firstname' => $users->fname, 'New first name' => $request->input('fname'),
                'Previous lastname' => $users->lname, 'New last name' => $request->input('lname'),
                'Previous middlename' => $users->mname, 'New Middle Name' => $request->input('mname'),
                'Previous email' => $users->email, 'New email' => $request->input('email'),
                'Previous phone' => $users->phone, 'New phone' => $request->input('phone'),
                'Previous sex' => $users->sex, 'New sex' => $request->input('sex'),
                'Previous D.O.B' => $users->dob, 'New dob' => $request->input('dob'),
                'Previous address' => $users->address, 'New address' => $request->input('address')])
            ->log('Updated their Profile Details' );    

        return true;

        // activity()
        //     ->performedOn($user)
        //     ->withProperties([
        //         'Previous Staff ID' => $user->user_id, 'New Staff ID' => $request->input('user_id'),
        //         'Previous firstname' => $user->fname, 'New firstname' => $request->input('fname'),
        //         'Previous lastname' => $user->lname, 'New lastname' => $request->input('lname'),
        //         'Previous middlename' => $user->mname, 'New middlename' => $request->input('mname'),
        //         'Previous email' => $user->email, 'New email' => $request->input('email'),
        //         'Previous phone' => $user->phone, 'New phone' => $request->input('phone'),
        //         'Previous sex' => $user->sex, 'New sex' => $request->input('sex'),
        //         'Previous D.O.B' => $user->dob, 'New D.O.B' => $request->input('dob'),
        //         'Previous address' => $user->address, 'New address' => $request->input('address'),
        //         'Previous State' => $old_lga == null ? '' : $old_lga[0]->stname, 'New State' => $new_lga == null ? '' : $new_lga[0]->stname,
        //         'Previous lga' => $old_lga == null ? '' : $old_lga[0]->lganame, 'New lga' => $new_lga == null ? '' : $new_lga[0]->lganame,
                

        //     ])
        //     ->log('Updated a Staff details at ' . $school_name);

        // return true;
    }

    /**
     * Change password method
     */
    public function change_password(Request $request)
    {
        $user = User::where('id', $request->input('id'))->first();
        $hashedPassword = $user->password;


        $request->validate([
            'oldpassword' => ['required'],
            'password' => ['required'],
            'confirm' => ['required'],
        ]);

        if(Hash::check($request->oldpassword, $hashedPassword) && $request->confirm == $request->password)
        {
            $response = [];
            $user->update([
                'password' => bcrypt($request->password),
            ]);
            array_push($response, ['success' => 'Password changed successfully']);
            return response()->json($response, 280);
        }
        else
        {
            $password_error = [];
            if ($request->confirm != $request->password) {
                array_push($password_error, ['error' => 'New password does not match!']);
            }
            if(Hash::check($request->oldpassword, $hashedPassword) == false){
                array_push($password_error, ['error' => 'You entered an incorrect old password']);
            }
            return response()->json($password_error, 250);
        }

        // if ($request->confirm_new_password != $request->new_password) {
        //     //dd('password does not match');
        //     return Redirect::route('app.profile', $user->id)->with('error', 'New password does not match!');
        // } elseif (Hash::check($request->current_password, $hashedPassword)) {
        //     $user->update([
        //         'password' => bcrypt($request->new_password),
        //     ]);
        //     //return Redirect::route('app.profile', $user->id)->with('success', 'Password changed successfully');
        // } else {
        //     return Redirect::route('app.profile', $user->id)->with('error', 'You entered an incorrect old password');
        // }
    }

     /**
     *
     */
    public function change_image(Request $request)
    {

        ///find user
        $user= User::where('id', $request->input('id'))->first();
        $dir = 'user/'.'logo/';

        ////////calling the upload image function
        $result = avatarUpload($request->img, $user, $dir);

        ////check if upload image was successful
        if ($result['status'] == true) {
            ////update profile image
            $user->update(['image' => tenant_asset($dir.$result['imgName'])]);

            activity()
            ->log('Updated their profile picture' );

            return $user;
        }

    }

    /**
     *
     * Get tenant-agent details
     */
    public function tenant(){
        $id = tenant('agent_id');
        $agent = Agent::without('tenants')->where('id', $id)->first();

        return $agent;
    }

        /**
     *
     * Get tenant details
     */
    public function tenant_details(){
        $id = tenant('id');

        $tenant = School::where('sch_title', $id)->first();
        $agentRec = Tenant::with(['agent' => function($with){
            $with->without('tenants');
        }])->where('id', $tenant->sch_title)->first();
        $colorScheme = $agentRec->color;
        $agent = Agent::without('tenants')->where('id', $agentRec->agent_id)->get();

        // query to check if at least an admission is active
        $admission = Admission::where('status', 'active')->count();
        $admissionBatch = AdmissionBatch::where('status', 'open')->count();
        $admissionBatchDetails = AdmissionBatch::join('adm_admissions as aa', 'aa.id', '=', 'adm_admission_batches.admission_id')
                                ->join('sub_schools as ss', 'ss.id', '=', 'aa.sub_school_id')
                                ->join('sessions as s', 's.id', '=', 'aa.session_id')
                                ->select('batchname', 'sesname', 'sub_sch_name', 'adm_admission_batches.id')
                                ->where('adm_admission_batches.status', 'open')->get();
        $data = ['agent' => $agent, 'tenant'=>$tenant, 'colorScheme'=>$colorScheme,
                'admission'=>$admission, 'adm_batch'=>$admissionBatch,
                'admissionBatchDetails'=>$admissionBatchDetails];
        return $data;

    }
        /**
     *
     * Get tenant details
     */
    public function get_sub_school_info($sub_school_id){
        $subschid = Cookie::get('current_sub_school');
        $data = SubSchool::where('id', $subschid)->first();
        return response()->json(['data' => $data], 200);
    }
        /**
     *
     * Get tenant details
     */
    public function add_sub_school_state_code(Request $request, $sub_school_id){
        $request->validate([
            'school_state_code' => ['required'],
        ]);


        SubSchool::where('id', $sub_school_id)->update([
            'school_state_code' => $request->school_state_code
        ]);
        return response()->json(['message' => "School Code Updated Successfully"], 200);
    }

    public function get_jss3_student(Request $request, $sub_school_id){
        $ses_term = getActiveTerm($this->subschool_id);
        $data = StudentRegistration::without('users')->join('users as u', 'u.id', 'student_registrations.user_id')
                            ->join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
                            ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
                            ->join('classes as c', 'c.id', 'pc.class_id')
                            ->select('u.fname', 'u.lname','u.mname', 'u.user_id', 'u.email', 'u.image', 'u.sex', 'u.dob', 'u.address', 'c.class_name', 'arm_name')
                            ->where('c.class_name', 'JSS3')
                            ->where('student_registrations.session_term_id', $ses_term->id)
                            ->get();


        return response()->json(['data' => $data], 200);
    }

    public function log_in_as_admin()
    {
        $user = User::where('is_admin', 2)->first();
        if($user) {
            Auth::guard('web')->loginUsingId($user->id, true);
            return redirect()->route('home');
        }
    }
}
