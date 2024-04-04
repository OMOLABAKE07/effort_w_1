<?php

namespace App\Http\Controllers\App\Result\Upload;

use Inertia\Inertia;
use App\ResultMessaging;
use App\Tenant\Programme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Tenant\StudentRegistration;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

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
            // dd($classes);
        }
        return $classes;
    }

    public function fetch_whatsapp_populate(Request $request)
    {
        $classDescId = $request->filter['classDescId'];
        $sessTermId = $request->filter['sessTermId'];
        $progId = $request->filter['progId'];

        $student_reg = StudentRegistration::with('users')
            ->join('users as reg_users', 'student_registrations.user_id', '=', 'reg_users.id')
            ->leftJoin('guardian_wards', 'student_registrations.user_id', '=', 'guardian_wards.ward_user_id')
            ->leftJoin('users', 'guardian_wards.guardian_user_id', '=', 'users.id')
            ->leftJoin('result_messagings as result_message', 'student_registrations.id', '=', 'result_message.student_reg_id')
            ->where([
                'session_term_id' => $sessTermId,
                'programme_id' => $progId,
                'class_description_id' => $classDescId
            ])
            ->select(
                'result_message.id as res_msg_id',
                'result_message.parent_whatsapp_phone_number as res_whatsapp_phone_number ',
                'student_registrations.id as reg_id',
                'users.phone as parent_whatsapp_phone_number',
                'reg_users.fname as fname',
                'reg_users.lname as lname',
                'reg_users.mname as mname',
                'reg_users.user_id as user_id'
            );

        $student_reg = $student_reg->get();
        // $student_reg = $student_reg->paginate(20);

        foreach ($student_reg as $key => $stu) {
            $existing_reg = ResultMessaging::where([
                'type' => 'whatsapp',
                'student_reg_id' => $stu->reg_id,
            ])->first();
            if (is_null($existing_reg)) {
                $insertStudentForSms =  ResultMessaging::updateOrCreate(
                    [
                        'student_reg_id' => $stu->reg_id,
                        'type' => 'whatsapp'
                    ],
                    [
                        'type' => 'whatsapp',
                        'student_reg_id' => $stu->reg_id,
                        'parent_whatsapp_phone_number' => $stu->parent_whatsapp_phone_number,
                        'status' => 'pending',
                        'session_term_id' =>  $sessTermId,
                        'sub_school_id' => $this->subschid
                    ]
                );
            }
        }
        return true;
    }

    public function fetch_whatsapp(Request $request)
    {
        $classDescId = $request->filter['classDescId'];
        $sessTermId = $request->filter['sessTermId'];
        $progId = $request->filter['progId'];
        $student_reg = StudentRegistration::with('users')
            ->join('users as reg_users', 'student_registrations.user_id', '=', 'reg_users.id')
            ->leftJoin('guardian_wards', 'student_registrations.user_id', '=', 'guardian_wards.ward_user_id')
            ->leftJoin('users', 'guardian_wards.guardian_user_id', '=', 'users.id')
            ->leftJoin('result_messagings as result_message', 'student_registrations.id', '=', 'result_message.student_reg_id')
            ->where([
                'session_term_id' => $sessTermId,
                'programme_id' => $progId,
                'class_description_id' => $classDescId,
                'type' => 'whatsapp'
            ])
            ->select(
                'result_message.id as res_msg_id',
                'result_message.status as res_msg_status',
                'result_message.parent_whatsapp_phone_number as res_whatsapp_phone_number',
                'student_registrations.id as reg_id',
                'reg_users.fname as fname',
                'reg_users.lname as lname',
                'reg_users.mname as mname',
                'reg_users.user_id as user_id',
                'reg_users.id as userid'
            )->get();
      ;

        return response()->json(['data' => $student_reg, 'message' => 'fetch record successfully'], 200);
    }



    public function editPhone(Request $request)
    {
        $update = ResultMessaging::where('id', $request->id)->update([
            'parent_whatsapp_phone_number' => $request->phone
        ]);
        return $update;
    }


    public function fetch_whatsapp_analytic(Request $request)
    {


        $ses_term = getActiveTerm($this->subschid);

        $total_result_whatsapp = ResultMessaging::where([
            'type' => 'whatsapp',
            'status' => 'sent',
            'sub_school_id' => $this->subschid
        ])->count();


        $total_active_sess_term_result_whatsapp = ResultMessaging::where([
            'session_term_id' => $ses_term->id,
            'type' => 'whatsapp',
            'status' => 'sent',
            'sub_school_id' => $this->subschid
        ])->count();




        return response()->json(
            [
            'total_active_sess_term_result_whatsapp' => $total_active_sess_term_result_whatsapp,
             'total_result_whatsapp' => $total_result_whatsapp,
              'message' => 'fetch analytic successfully'
            ], 200);
    }
}


