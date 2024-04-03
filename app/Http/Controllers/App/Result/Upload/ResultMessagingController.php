<?php

namespace App\Http\Controllers\App\Result\Upload;

use App\Http\Controllers\Controller;
use App\Mail\sendResultByMail;
use App\ResultMessaging;
use App\Tenant\Programme;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;

class ResultMessagingController extends Controller
{
    private $subschid;

    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }
    public function result_message_index()
    {
        return Inertia::render('App/Result/Uploads/ResultMessage/Index');
    }
    public function result_message()
    {
        return Inertia::render('App/Result/Uploads/ResultMessage/MailResult');
    }


    //  function to get programme
    public function get_programme_result_message()
    {
        $user = Auth::user();
        $sess_term = getActiveTerm($this->subschid);
        $active_session_term_id = $sess_term->id;

        if ($user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])) {
            $programme = Programme::join('divisions as d', 'programmes.division_id', '=', 'd.id')
                ->select('programmes.*')
                ->where('d.sub_school_id', $this->subschid)->get();
        } else if (($user->is_admin == null) && $user->hasRole('classteacher')) {
            $teacher_id = $user->id;
            $programme = DB::table('class_teachers as cls_teacher')
                ->join('class_descriptions as cd', 'cd.id', '=', 'cls_teacher.class_description_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('programmes as prog', 'prog.id', '=', 'pc.program_id')
                ->join('divisions as d', 'prog.division_id', '=', 'd.id')
                ->select('prog.*')
                ->where([
                    'cls_teacher.user_id' => $teacher_id,
                    'cls_teacher.session_term_id' => $active_session_term_id,
                    'd.sub_school_id' => $this->subschid
                ])->distinct()->get();
        }
        return $programme;
    }

    //  function to get classes
    public function get_all_classes_result_message(Request $request)
    {
        $user = Auth::user();
        $sess_term = getActiveTerm($this->subschid);
        $active_session_term_id = $sess_term->id;
        $prog_id = $request->progId;


        if ($user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])) {
            $classes = DB::table('program_class as pc')
                ->join('class_descriptions as cd', 'cd.program_class_id', '=', 'pc.id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select('cd.id as class_description_id', 'c.class_name', 'cd.arm_name', 'c.id as cID')
                ->where(['pc.program_id' => $prog_id, 'd.sub_school_id' => $this->subschid])->orderBy('c.class_name')->get();
        } else if (($user->is_admin == null) && $user->hasRole('classteacher')) {

            $teacher_id = $user->id;

            $classes = DB::table('class_teachers as ct')
                ->join('class_descriptions as cd', 'cd.id', '=', 'ct.class_description_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('programmes as prog', 'prog.id', '=', 'pc.program_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select('ct.class_description_id', 'c.class_name', 'cd.arm_name')
                ->where([
                    'ct.user_id' => $teacher_id,
                    'd.sub_school_id' => $this->subschid,
                    'ct.session_term_id' => $active_session_term_id,
                    'pc.program_id' => $prog_id
                ])->distinct()->orderBy('c.class_name')->get();
        }
        return $classes;
    }

    public function email_message(Request $request)
    {
        $sessTermId = $request->filter['sessTermId'];
        $progId = $request->filter['progId'];
        $classDescId = $request->filter['classDescId'];

        $student_reg = StudentRegistration::with('users')
            ->join('users as reg_users', 'student_registrations.user_id', '=', 'reg_users.id')
            ->leftJoin('guardian_wards', 'student_registrations.user_id', '=', 'guardian_wards.ward_user_id')
            ->leftJoin('users', 'guardian_wards.guardian_user_id', '=', 'users.id')
            ->leftJoin('result_messagings as result_msg', 'student_registrations.id', '=', 'result_msg.student_reg_id')
            ->where([
                'student_registrations.session_term_id' => $sessTermId,
                'programme_id' => $progId,
                'class_description_id' => $classDescId
            ])
            ->select(
                'result_msg.id as res_msg_id',
                'result_msg.parent_email as res_email',
                'student_registrations.id as reg_id',
                'users.email as parent_email',
                'reg_users.fname as fname',
                'reg_users.lname as lname',
                'reg_users.mname as mname',
                'reg_users.user_id as user_id'
            );
        $student_reg = $student_reg->get();
        // return $student_reg;
        // $student_reg = $student_reg->paginate(20);

        // $count = 0;
        foreach ($student_reg as $key => $stu) {
            $existing_reg = ResultMessaging::where([
                'student_reg_id' => $stu->reg_id,
                'type' => 'email'
            ])->first();
            if (is_null($existing_reg)) {
                $insertStudentForemail =  ResultMessaging::updateOrCreate(
                    [
                        'student_reg_id' => $stu->reg_id,
                        'type' => 'email'
                    ],
                    [
                        'type' => 'email',
                        'student_reg_id' => $stu->reg_id,
                        'parent_email' => $stu->parent_email,
                        'status' => 'pending',
                        'session_term_id' =>  $sessTermId,
                        'sub_school_id' => $this->subschid
                    ]
                );
            }
        }
        return true;
    }

    public function fetch_email(Request $request)
    {
        $sessTermId = $request->filter['sessTermId'];
        $progId = $request->filter['progId'];
        $classDescId = $request->filter['classDescId'];

        $student_reg = StudentRegistration::without('users')
            ->join('users as reg_users', 'student_registrations.user_id', '=', 'reg_users.id')
            ->leftJoin('guardian_wards', 'student_registrations.user_id', '=', 'guardian_wards.ward_user_id')
            ->leftJoin('users', 'guardian_wards.guardian_user_id', '=', 'users.id')
            ->join('result_messagings as result_msg', 'student_registrations.id', '=', 'result_msg.student_reg_id')
            ->join('session_terms as st', 'st.id', 'student_registrations.session_term_id')
            ->join('sessions as s', 's.id', 'st.session_id')
            ->join('terms as term', 'term.id', 'st.term_id')
            ->where([
                'result_msg.session_term_id' => $sessTermId,
                'programme_id' => $progId,
                'class_description_id' => $classDescId,
                'type' => 'email'
            ])
            ->select(
                'result_msg.id as res_msg_id',
                'result_msg.status as res_msg_status',
                'result_msg.parent_email as res_email',
                'student_registrations.id as reg_id',
                'reg_users.fname as fname',
                'reg_users.lname as lname',
                'reg_users.mname as mname',
                'reg_users.user_id as user_id',
                'reg_users.id as userid',
                'term.term_name',
                's.sesname'
            );
        $data =  $student_reg->get();

        $search = $request->filter['search'];
        if (!empty($search)) {
            $data = $data->filter(function ($item) use ($search) {
                return stripos($item->fname, $search) !== false ||
                    stripos($item->lname, $search) !== false ||
                    stripos($item->mname, $search) !== false ||
                    stripos($item->user_id, $search) !== false;
            });
        }
        return response()->json(['data' => $data, 'message' => 'fetch record successfully'], 200);
    }

    public function edit_email(Request $request)
    {
        $editEmail = ResultMessaging::where('id', $request->id)
            ->update(['parent_email' => $request->email]);

        return $editEmail;
    }

    public function delete_email(Request $request)
    {
        $record = ResultMessaging::where(['id' => $request->id, 'student_reg_id' => $request->reg_id])->delete();
        if ($record) {
            return true;
        }
    }

    public function fetch_email_analytics(Request $request)
    {

        $ses_term = getActiveTerm($this->subschid);

        $total_result_email = ResultMessaging::where([
            'type' => 'email',
            'status' => 'sent',
            'sub_school_id' => $this->subschid
        ])->count();


        $total_active_sess_term_result_email = ResultMessaging::where([
            'session_term_id' => $ses_term->id,
            'type' => 'email',
            'status' => 'sent',
            'sub_school_id' => $this->subschid
        ])->count();




        return response()->json(
            [
                'total_active_sess_term_result_sms' => $total_active_sess_term_result_email,
                'total_result_sms' => $total_result_email, 'message' => 'fetch analytic successfully'
            ],
            200
        );
    }

    public function send_result_by_email(Request $request)
    {
        try {
            $parent_details = $request->all();
            $school_info = [];
            $sub_school = SubSchool::where('id', $this->subschid)->first();
            $school_info['name'] = $sub_school->sub_sch_name;
            $school_info['url'] = "https://" . tenant('id') . ".edutams.net";

            foreach ($parent_details as $key => $value) {
                // return $value;
                $value['result_url'] = env('APP_URL') . '/verifyresult/' . tenant('id') . '/' . $value['reg_id'];
                Mail::to($value['res_email'])->send(new sendResultByMail($value, $school_info));

                $email_update_status = ResultMessaging::where(['student_reg_id' => $value['reg_id'], 'id' => $value['res_msg_id']])->update(['status' => 'sent']);
            };
        } catch (\Exception $th) {
            return $th->getMessage();
        }
    }
}
