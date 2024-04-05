<?php

namespace App\Http\Controllers\App\Result\Upload;

use App\Http\Controllers\Controller;
use App\Mail\sendResultByMail;
use App\Services\TwilioService;
use App\SmsSubscription;
use App\Tenant;
use App\Tenant\Programme;
use App\Tenant\SessionTerm;
use App\Tenant\smsMessage;
use App\Tenant\Result\ResultMessaging;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;
use Twilio\Rest\Client;

class ResultMessagingController extends Controller
{
    private $subschid;

    protected $twilio;

    public function __construct(TwilioService $twilio)
    {
        $this->subschid = Cookie::get('current_sub_school');
        $this->twilio = $twilio;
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

    public function fetch_sms_populate(Request $request)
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
                'student_registrations.session_term_id' => $sessTermId,
                'programme_id' => $progId,
                'class_description_id' => $classDescId
            ])
            ->select(
                'result_message.id as res_msg_id',
                'result_message.session_term_id as res_msg_session_term_id',
                'result_message.parent_sms_phone_number as res_msg_phone_number ',
                'student_registrations.id as reg_id',
                'users.phone as parent_sms_phone_number',
                'reg_users.fname as fname',
                'reg_users.lname as lname',
                'reg_users.mname as mname',
                'reg_users.user_id as user_id'
            );

        $student_reg = $student_reg->get();
        // $student_reg = $student_reg->paginate(20);

        foreach ($student_reg as $key => $stu) {
            // $existing_reg = ResultMessaging::where([
            //     'type' => 'sms',
            //     'student_reg_id' => $stu->reg_id,
            // ])->first();
            // if (is_null($existing_reg)) {
            $insertStudentForSms =  ResultMessaging::updateOrCreate(
                [
                    'student_reg_id' => $stu->reg_id,
                    'type' => 'sms'
                ],
                [
                    'type' => 'sms',
                    'student_reg_id' => $stu->reg_id,
                    'parent_sms_phone_number' => $stu->parent_sms_phone_number,
                    'status' => 'pending',
                    'session_term_id' =>  $sessTermId,
                    'sub_school_id' => $this->subschid
                ]
            );
            // }
        }
        return true;
    }


    public function editPhone(Request $request)
    {
        $update = ResultMessaging::where('id', $request->id)->update([
            'parent_sms_phone_number' => $request->phone
        ]);
        return $update;
    }

    public function fetch_sms(Request $request)
    {
        $classDescId = $request->filter['classDescId'];
        $sessTermId = $request->filter['sessTermId'];

        $progId = $request->filter['progId'];
        // $ses_term = getActiveTerm($this->subschid);
        $student_reg = StudentRegistration::with('users')
            ->join('users as reg_users', 'student_registrations.user_id', '=', 'reg_users.id')
            ->leftJoin('guardian_wards', 'student_registrations.user_id', '=', 'guardian_wards.ward_user_id')
            ->leftJoin('users', 'guardian_wards.guardian_user_id', '=', 'users.id')
            ->join('result_messagings as result_message', 'student_registrations.id', '=', 'result_message.student_reg_id')->where([
                'result_message.session_term_id' => $sessTermId,
                'programme_id' => $progId,
                'class_description_id' => $classDescId,
                'type' => 'sms',
            ])->select(
                'result_message.id as res_msg_id',
                'result_message.status as res_msg_status',
                'result_message.parent_sms_phone_number as res_msg_phone_number',
                'student_registrations.id as reg_id',
                'reg_users.fname as fname',
                'reg_users.lname as lname',
                'reg_users.mname as mname',
                'reg_users.user_id as user_id',
                'reg_users.id as userid'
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

    public function fetch_sms_analytic(Request $request)
    {


        $ses_term = getActiveTerm($this->subschid);

        $total_result_sms = ResultMessaging::where([
            'type' => 'sms',
            'status' => 'sent',
            'sub_school_id' => $this->subschid
        ])->count();


        $total_active_sess_term_result_sms = ResultMessaging::where([
            'session_term_id' => $ses_term->id,
            'type' => 'sms',
            'status' => 'sent',
            'sub_school_id' => $this->subschid
        ])->count();




        return response()->json(['total_active_sess_term_result_sms' => $total_active_sess_term_result_sms, 'total_result_sms' => $total_result_sms, 'message' => 'fetch analytic successfully'], 200);
    }

    public function send_sms(Request $request)
    {
        DB::beginTransaction();
        $tenant_info =  Tenant::with('domains')->where('id', tenant('id'))->first()->domains[0]['domain'];
        $SMS_UNIT_PRICE = env('SMS_UNIT_PRICE');
        $check_total_student_sms = count($request->data);
        $remain_unit_balance = $request->remain_unit_balance;
        $sess_term = SessionTerm::where('id', $request->filter['sessTermId'])->first();
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;
        $school_sms_subscription = SmsSubscription::where(['sub_school_id' => $this->subschid, 'tenant_id' => tenant('id')])->first();



        // https://'.$tenant_info;

        // $phoneNumbers = collect($request->data)->pluck('res_msg_phone_number')->toArray();

        if (($check_total_student_sms * $SMS_UNIT_PRICE) > $remain_unit_balance) {
            return response()->json(['message' => 'You do not have sufficient SMS Units to send this message.'], 500);
        }

        $DB_sender_id = SubSchool::where('id', $this->subschid)->first()->sub_sch_title;

        if (strlen($DB_sender_id) > 11) {
            $new_sender_id = substr($DB_sender_id, 0, 11);
        } else {
            $new_sender_id = $DB_sender_id;
        }
        if ($check_total_student_sms > 0) {
            $track_successful_receiver = 0;
            foreach ($request->data as $key => $stu) {
                $message = 'Dear Parent, Result for ' . $sess_term->term->term_name . ' ' . $sess_term->session->sesname . ' Session is ready. View Here ' . env('APP_URL') .
                    '/verifyresult/' . tenant('id') . '/' . $stu['reg_id'];

                $response = Http::withHeaders([
                    "access-control-allow-credentials" => "false",
                    "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
                    "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
                    "access-control-allow-origin" => "*",
                ])
                    ->post(env('BULK_SMS_API_URL', 'https://www.bulksmsnigeria.com/api/v1/sms/create'), [
                        'from' => $new_sender_id,
                        'api_token' => env('BULK_SMS_API_KEY', 'FHDEnUGTrAGjN6wz1dAIMHPYPHAtykypDpGYGNWi6aDNsPFAGM6hiERHnwaj'),
                        'to' => $stu['res_msg_phone_number'], //implode(', ',  $phoneNumbers),
                        'body' =>  $message
                    ]);
                $api_response = json_decode($response);

                if ($api_response && $api_response->data->status == 'success') {
                    $track_successful_receiver += 1;
                    $update_recived =  ResultMessaging::where('student_reg_id', $stu['reg_id'])->update(['status' => 'sent']);

                    activity()
                        ->withProperties([
                            'message' => $message
                        ])
                        ->log('Sent an SMS to' . $stu['lname'] . ' ' . $stu['fname'] . ' ' . $stu['mname'] . ' for ' . $sess_term->term->term_name . ' at ' . $subschoolname);
                }
            }
            $used_unit = $track_successful_receiver * $SMS_UNIT_PRICE;
            $new_unit = $remain_unit_balance - $used_unit;
            if ($new_unit < 0) {
                $new_unit = 0;
            }

            $school_sms_subscription->update([
                'sms_units' => $new_unit
            ]);
            DB::commit();
            return $new_unit;
        }


        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;
    }


    public function removeStudent(Request $request)
    {
        $record = ResultMessaging::where(['id' => $request->id, 'student_reg_id' => $request->reg_id])->delete();
        if ($record) {
            return true;
        }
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
            // $existing_reg = ResultMessaging::where([
            //     'student_reg_id' => $stu->reg_id,
            //     'type' => 'email'
            // ])->first();
            // if (is_null($existing_reg)) {
            $insertStudentForemail =  ResultMessaging::updateOrCreate(
                [
                    'student_reg_id' => $stu->reg_id,
                    'type' => 'email',
                    'session_term_id' =>  $sessTermId,
                    'sub_school_id' => $this->subschid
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
            // }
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

    public function send_result_by_email(Request $request)
    {
        try {
            $parent_details = $request->all();
            $school_info = [];
            $sub_school = SubSchool::where('id', $this->subschid)->first();
            $school_info['name'] = $sub_school->sub_sch_name;
            $school_info['sch_title'] = $sub_school->sub_sch_title;
            $school_info['sub_sch_email'] = $sub_school->sub_sch_email;

            $school_info['url'] = "https://" . tenant('id') . ".edutams.net";

            foreach ($parent_details as $key => $value) {
                if (!is_null($value['res_email'])) {
                    $value['result_url'] = env('APP_URL') . '/verifyresult/' . tenant('id') . '/' . $value['reg_id'];
                    Mail::to($value['res_email'])->queue(new sendResultByMail($value, $school_info));

                    $email_update_status = ResultMessaging::where(['student_reg_id' => $value['reg_id'], 'id' => $value['res_msg_id']])->update(['status' => 'sent']);
                }
            };
        } catch (\Exception $th) {
            return $th->getMessage();
        }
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
                'student_registrations.session_term_id' => $sessTermId,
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
            // $existing_reg = ResultMessaging::where([
            //     'type' => 'whatsapp',
            //     'student_reg_id' => $stu->reg_id,
            // ])->first();
            // if (is_null($existing_reg)) {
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
            // }
        }
        return true;
    }


    public function fetch_whatsapp(Request $request)
    {
        $classDescId = $request->filter['classDescId'];
        $sessTermId = $request->filter['sessTermId'];
        $progId = $request->filter['progId'];


        $student_reg = StudentRegistration::without('users')
            ->join('users as reg_users', 'student_registrations.user_id', '=', 'reg_users.id')
            ->leftJoin('guardian_wards', 'student_registrations.user_id', '=', 'guardian_wards.ward_user_id')
            ->leftJoin('users', 'guardian_wards.guardian_user_id', '=', 'users.id')
            ->join('result_messagings as result_message', 'student_registrations.id', '=', 'result_message.student_reg_id')
            ->join('session_terms as st', 'st.id', 'student_registrations.session_term_id')
            ->join('sessions as s', 's.id', 'st.session_id')
            ->join('terms as term', 'term.id', 'st.term_id')
            ->where([
                'result_message.session_term_id' => $sessTermId,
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


    public function editPhone_whatsapp(Request $request)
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
            ],
            200
        );
    }

    public function delete_whatsapp(Request $request)
    {
        $record = ResultMessaging::where(['id' => $request->id, 'student_reg_id' => $request->reg_id])->delete();
        if ($record) {
            return true;
        }
    }

    // public function send_result_by_whatsapp(Request $request)
    // {
    //     return $request->all();

    //     try {
    //         $parentWhatsapp = $request->all();
    //         foreach ($parentWhatsapp as $key => $value) {

    //         }
    //     } catch (\Exception $th) {
    //         return $th->getMessage();
    //     }
    // }


    public function send_result_by_whatsapp(Request $request)
    {
        try {
            $parentWhatsapp = $request->all();
            $school_info = [];
            $sub_school = SubSchool::where('id', $this->subschid)->first();
            $school_info['name'] = $sub_school->sub_sch_name;
            $school_info['sch_title'] = $sub_school->sub_sch_title;
            $school_info['sub_sch_phone'] = $sub_school->sub_sch_phone;

            $school_info['url'] = "https://" . tenant('id') . ".edutams.net";

            foreach ($parentWhatsapp as $key => $value) {
                if (!is_null($value['res_whatsapp_phone_number'])) {
                    // Compose the dynamic data for the WhatsApp message
                    $parentWhat = [
                        'fname' => $value['fname'],
                        'lname' => $value['lname'],
                        'term_name' => $value['term_name'],
                        'sesname' => $value['sesname'],
                        'result_url' => env('APP_URL') . '/verifyresult/' . tenant('id') . '/' . $value['reg_id'],
                    ];

                    $schoolInfo = [
                        'name' => $school_info['name'],
                        'url' => $school_info['url'],
                    ];

                    // Render the Blade file with dynamic data
                    $htmlMessage = view('messaging.whatsapp_message')
                        ->with('parentWhat', $parentWhat)
                        ->with('schoolInfo', $schoolInfo)
                        ->render();

                    // Specify recipient WhatsApp number
                    $phoneNumber = $value['res_whatsapp_phone_number'];

                    $to = '+234' . substr($phoneNumber, 1);


                    // Send the HTML message via Twilio
                    $this->twilio->sendWhatsAppMessage($to, $htmlMessage);

                    // Update WhatsApp message status
                    ResultMessaging::where(['student_reg_id' => $value['reg_id'], 'id' => $value['res_msg_id']])->update(['status' => 'sent']);
                }
            }

            return response()->json(['success' => true]);
        } catch (\Exception $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }
}
