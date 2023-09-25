<?php

namespace App\Http\Controllers\App\Messaging;

use App\Events\MailEvent;
use App\Http\Controllers\Controller;
use App\Jobs\SubSchoolMessaging;
use App\Mail\SubSchoolMessage;
use App\Package;
use App\Tenant\ClassTeacher;
use App\Tenant\mailMessage;
use App\Tenant\Staff;
use App\Tenant\SubSchool;
use App\Tenant\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    // function to search users to be added to recipient list.......Returns 5 users at a time
    public function get_users(Request $request)
    {
        $staff = Staff::join('users as u', 'u.id', '=', 'staff.user_id')
                        ->select('u.id', 'u.lname', 'u.mname', 'u.fname', 'u.email', 'u.user_id', 'u.phone');

        $student = DB::table('class_teachers as ct')
                        ->join('student_registrations as sr', 'ct.class_description_id', '=', 'sr.class_description_id')
                        ->join('users as u', 'u.id', '=', 'sr.user_id')
                        ->select('u.id', 'u.lname', 'u.mname', 'u.fname', 'u.email', 'u.user_id', 'u.phone');;

        $parent = DB::table('class_teachers as ct')
                        ->join('student_registrations as sr', 'ct.class_description_id', '=', 'sr.class_description_id')
                        ->join('guardian_wards as gw', 'gw.ward_user_id', '=', 'sr.user_id')
                        ->join('users as u', 'u.id', '=', 'gw.guardian_user_id')
                        ->select('u.id','u.lname', 'u.mname', 'u.fname', 'u.email', 'u.user_id', 'u.phone');;

        if (!is_null($request->input('filters'))) {
            $searchData = $request->input('filters');
            $user = User::where('id', Auth::user()->id)->first();
            $teacher = ClassTeacher::where('user_id', Auth::user()->id)->count();

            if ($user->is_admin == 1){
                $recipient = User::where([['is_admin', 2], ['lname', 'like', "%$searchData%"]])
                                        ->orWhere([['is_admin', 2],['fname', 'like', "%$searchData%"]])
                                        ->orWhere([['is_admin', 2],['mname', 'like', "%$searchData%"]])
                                        ->orWhere([['is_admin', 2],['user_id', 'like', "%$searchData%"]])
                                        ->orWhere([['is_admin', 2],['email', 'like', "%$searchData%"]])
                                        ->orWhere([['is_admin', '=', NULL],['lname', 'like', "%$searchData%"]])
                                        ->orWhere([['is_admin', '=', NULL],['fname', 'like', "%$searchData%"]])
                                        ->orWhere([['is_admin', '=', NULL],['mname', 'like', "%$searchData%"]])
                                        ->orWhere([['is_admin', '=', NULL],['user_id', 'like', "%$searchData%"]])
                                        ->orWhere([['is_admin', '=', NULL],['email', 'like', "%$searchData%"]])->limit(5)->get();
                return $recipient;
            }
            //  if the admin is the school admin, exclude him and the superadmin from the list of users to be returned
            if ($user->is_admin == 2){
                $recipient = User::where([['is_admin', '=', NULL], ['lname', 'like', "%$searchData%"]])
                                    ->orWhere([['is_admin', '=', NULL], ['fname', 'like', "%$searchData%"]])
                                    ->orWhere([['is_admin', '=', NULL], ['mname', 'like', "%$searchData%"]])
                                    ->orWhere([['is_admin', '=', NULL], ['user_id', 'like', "%$searchData%"]])
                                    ->orWhere([['is_admin', '=', NULL], ['email', 'like', "%$searchData%"]])->limit(5)->get();
                return $recipient;
            }
            if ($teacher > 0){
                $recipient = [];
                $search_staff = $staff->where([['u.lname', 'like', "%$searchData%"], ['u.id', '!=', Auth::user()->id]])
                                    ->orWhere([['u.fname', 'like', "%$searchData%"], ['u.id', '!=', Auth::user()->id]])
                                    ->orWhere([['u.mname', 'like', "%$searchData%"], ['u.id', '!=', Auth::user()->id]])
                                    ->orWhere([['u.user_id', 'like', "%$searchData%"], ['u.id', '!=', Auth::user()->id]])
                                    ->orWhere([['u.email', 'like', "%$searchData%"], ['u.id', '!=', Auth::user()->id]])
                                    ->limit(5)->get();
                if ($search_staff){
                    foreach($search_staff as $key => $value){
                        array_push($recipient, $value);
                    }
                }

                $search_student = $student->where([['u.lname', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->orWhere([['u.fname', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->orWhere([['u.mname', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->orWhere([['u.user_id', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->orWhere([['u.email', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->limit(5)->get();
                

                $search_parent = $parent->where([['u.lname', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->orWhere([['u.fname', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->orWhere([['u.mname', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->orWhere([['u.user_id', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->orWhere([['u.email', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->limit(5)->get();

                if ($search_parent){
                    foreach($search_parent as $key => $value){
                        array_push($recipient, $value);
                    }
                }
                
                return response()->json($recipient);
            }
        }
        
    }

    // function to search users on enter key press to be added to Recipient list.......Returns a single user
    public function get_users_searched(Request $request)
    {
        $staff = Staff::join('users as u', 'u.id', '=', 'staff.user_id')
                        ->select('u.id', 'u.lname', 'u.mname', 'u.fname', 'u.email', 'u.user_id', 'u.phone');

        $student = DB::table('class_teachers as ct')
                        ->join('student_registrations as sr', 'ct.class_description_id', '=', 'sr.class_description_id')
                        ->join('users as u', 'u.id', '=', 'sr.user_id')
                        ->select('u.id', 'u.lname', 'u.mname', 'u.fname', 'u.email', 'u.user_id', 'u.phone');;

        $parent = DB::table('class_teachers as ct')
                        ->join('student_registrations as sr', 'ct.class_description_id', '=', 'sr.class_description_id')
                        ->join('guardian_wards as gw', 'gw.ward_user_id', '=', 'sr.user_id')
                        ->join('users as u', 'u.id', '=', 'gw.guardian_user_id')
                        ->select('u.id','u.lname', 'u.mname', 'u.fname', 'u.email', 'u.user_id', 'u.phone');;

        if (!is_null($request->input('filters'))) {
            $searchData = $request->input('filters');
            $user = User::where('id', Auth::user()->id)->first();
            $teacher = ClassTeacher::where('user_id', Auth::user()->id)->count();

            if ($user->is_admin == 1){
                $recipient = User::where([['is_admin', 2], ['lname', 'like', "%$searchData%"]])
                                        ->orWhere([['is_admin', 2],['fname', 'like', "%$searchData%"]])
                                        ->orWhere([['is_admin', 2],['mname', 'like', "%$searchData%"]])
                                        ->orWhere([['is_admin', 2],['user_id', 'like', "%$searchData%"]])
                                        ->orWhere([['is_admin', 2],['email', 'like', "%$searchData%"]])
                                        ->orWhere([['is_admin', '=', NULL],['lname', 'like', "%$searchData%"]])
                                        ->orWhere([['is_admin', '=', NULL],['fname', 'like', "%$searchData%"]])
                                        ->orWhere([['is_admin', '=', NULL],['mname', 'like', "%$searchData%"]])
                                        ->orWhere([['is_admin', '=', NULL],['user_id', 'like', "%$searchData%"]])
                                        ->orWhere([['is_admin', '=', NULL],['email', 'like', "%$searchData%"]])->limit(1)->get();
                return $recipient;
            }
            //  if the admin is the school admin, exclude him and the superadmin from the list of users to be returned
            if ($user->is_admin == 2){
                $recipient = User::where([['is_admin', '=', NULL], ['lname', 'like', "%$searchData%"]])
                                    ->orWhere([['is_admin', '=', NULL], ['fname', 'like', "%$searchData%"]])
                                    ->orWhere([['is_admin', '=', NULL], ['mname', 'like', "%$searchData%"]])
                                    ->orWhere([['is_admin', '=', NULL], ['user_id', 'like', "%$searchData%"]])
                                    ->orWhere([['is_admin', '=', NULL], ['email', 'like', "%$searchData%"]])->limit(1)->get();
                return $recipient;
            }
            if ($teacher > 0){
                $recipient = [];
                $search_staff = $staff->where([['u.lname', 'like', "%$searchData%"], ['u.id', '!=', Auth::user()->id]])
                                    ->orWhere([['u.fname', 'like', "%$searchData%"], ['u.id', '!=', Auth::user()->id]])
                                    ->orWhere([['u.mname', 'like', "%$searchData%"], ['u.id', '!=', Auth::user()->id]])
                                    ->orWhere([['u.user_id', 'like', "%$searchData%"], ['u.id', '!=', Auth::user()->id]])
                                    ->orWhere([['u.email', 'like', "%$searchData%"], ['u.id', '!=', Auth::user()->id]])
                                    ->limit(1)->get();
                if ($search_staff){
                    foreach($search_staff as $key => $value){
                        array_push($recipient, $value);
                    }
                }

                $search_student = $student->where([['u.lname', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->orWhere([['u.fname', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->orWhere([['u.mname', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->orWhere([['u.user_id', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->orWhere([['u.email', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->limit(1)->get();
                

                $search_parent = $parent->where([['u.lname', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->orWhere([['u.fname', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->orWhere([['u.mname', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->orWhere([['u.user_id', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->orWhere([['u.email', 'like', "%$searchData%"], ['ct.user_id', Auth::user()->id]])
                                            ->limit(1)->get();

                if ($search_parent){
                    foreach($search_parent as $key => $value){
                        array_push($recipient, $value);
                    }
                }
                
                return response()->json($recipient);
            }
        }
        
    }

    //  function to save messages in DB
    public function save_msg(Request $request)
    {
        // get current sub-school Id
        $subschid = Cookie::get('current_sub_school');

        $ses_term = getActiveTerm($subschid);                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname.' - '.$ses_term->term->term_name;      //  get the session-term name from session and term 
        $ses_term_id = $ses_term->id;

        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;

        $sender = Auth::user()->lname . ' ' . Auth::user()->fname. ' '.Auth::user()->mname;
        $sender_email = SubSchool::where('id', $subschid)->first()->sub_sch_email;

        // if(count($request->receivers) > 0)
        // {
        //     foreach($request->receivers as $key => $value)
        //     {
        //         $fullname = $value['fullname'];
        //         $save_message = mailMessage::create([
        //             'from' => Auth::user()->id,
        //             'to' => $value['id'],
        //             'subject' => $request->subject,
        //             'message' => $request->message,
        //             'is_read' => 0,
        //             'session_term_id' => $ses_term_id
        //         ]);
        //         dispatch(new SubSchoolMessaging($save_message, $fullname, $value, $sender, $sender_email));

        //         broadcast(new MailEvent($save_message));
                
        //         activity()
        //                 ->withProperties([
        //                     'message' => $request->message
        //                 ])
        //                 ->log('Sent a Mail to' . $value['fullname'].' for ' . $ses_term_name . ' at ' . $subschoolname);
        //     }
        //     return 'success';
        // }
    }

    //  function to get inbox messages
    public function get_inbox(Request $request)
    {
        $inbox_msgs = mailMessage::join('users as u', 'mail_messages.from', '=', 'u.id')
                                    ->select('u.id', 'u.fname', 'u.lname', 'u.mname', 'u.email', 
                                            'u.phone', 'u.user_id', 'mail_messages.*', 'u.image')
                                    ->where('mail_messages.to', Auth::user()->id);

        return $inbox_msgs->orderBy('mail_messages.created_at', 'desc')->paginate(10);
    }

    //  function to get sent messages
    public function get_sent(Request $request)
    {
        $sent_msgs = mailMessage::join('users as u', 'mail_messages.to', '=', 'u.id')
                                    ->select('u.id', 'u.fname', 'u.lname', 'u.mname', 'u.email', 
                                            'u.phone', 'u.user_id', 'mail_messages.*')
                                    ->where('mail_messages.from', Auth::user()->id);

        return $sent_msgs->orderBy('mail_messages.created_at', 'desc')->paginate(10);
    }

    //  function to get archived messages
    public function get_archive(Request $request)
    {
        $all_msgs = [];
        $inbox_msgs = mailMessage::onlyTrashed() 
                                    ->join('users as u', 'mail_messages.from', '=', 'u.id')
                                    ->select( 'u.fname', 'u.lname', 'u.mname', 'u.email', 
                                            'u.phone', 'u.user_id', 'mail_messages.*')
                                    ->where('mail_messages.to', Auth::user()->id);

        $sent_msgs = mailMessage::onlyTrashed()
                                    ->join('users as u', 'mail_messages.to', '=', 'u.id')
                                    ->select('u.fname', 'u.lname', 'u.mname', 'u.email', 
                                            'u.phone', 'u.user_id', 'mail_messages.*')
                                    ->where('mail_messages.from', Auth::user()->id)
                                    ->unionAll($inbox_msgs);
        
        return $sent_msgs->orderBy('created_at', 'desc')->paginate(10);
    }

    public function view_inbox_msgs(Request $request)
    {
        $inbox_msg = mailMessage::join('users as u', 'mail_messages.from', '=', 'u.id')
                                    ->select('u.id', 'u.fname', 'u.lname', 'u.mname', 'u.email', 
                                            'u.phone', 'u.user_id', 'u.image', 'mail_messages.*', 'u.image')
                                    ->where(['mail_messages.to' => Auth::user()->id, 'mail_messages.id' => $request->id])->get();

        $inbox = mailMessage::where(['mail_messages.to' => Auth::user()->id, 'mail_messages.id' => $request->id])->first();
                $inbox->update([
                    'is_read' => 1
                ]);

        return $inbox_msg;
    }

    public function view_sent_msgs(Request $request)
    {
        $sent_msg = mailMessage::join('users as u', 'mail_messages.to', '=', 'u.id')
                                    ->select('u.id', 'u.fname', 'u.lname', 'u.mname', 'u.email', 
                                            'u.phone', 'u.user_id', 'mail_messages.*', 'u.image')
                                    ->where(['mail_messages.from' => Auth::user()->id, 'mail_messages.id' => $request->id])->get();

        $inbox = mailMessage::where(['mail_messages.from' => Auth::user()->id, 'mail_messages.id' => $request->id])->first();
                $inbox->update([
                    'is_read' => 1
                ]);

        return $sent_msg;
    }

    public function view_archive_msgs(Request $request)
    {
        $archived_msg = mailMessage::onlyTrashed()
                                    ->join('users as u', 'mail_messages.to', '=', 'u.id')
                                    ->select('u.id', 'u.fname', 'u.lname', 'u.mname', 'u.email', 
                                            'u.phone', 'u.user_id', 'mail_messages.*', 'u.image')
                                    ->where('mail_messages.id', $request->id)->get();

        $inbox = mailMessage::withTrashed() 
                ->where('mail_messages.id', $request->id)->first();
                $inbox->update([
                    'is_read' => 1
                ]);

        return $archived_msg;
    }

    //  function to get unread message count
    public function count_unread()
    {
        $unread_count = mailMessage::where(['to' => Auth::user()->id, 'is_read' => 0]);
        $count = [
            'count' => $unread_count->count()
        ];

        // return messages
        return  $count;
    }

    //  method to get packages attached to the plan the school subscribed to
    public function get_packages()
    {
        /////get plaID with active subscription 
        $sub_school_id = Cookie::get('current_sub_school');
        $subscription = getActiveSubscription($sub_school_id);

            $planID = $subscription->plan_id;

            $menus = Package::with(['modules' => function ($query) use ($planID){

                $query->whereHas('plans', function ($query) use ($planID) {
                   $query->where('plan_id', $planID);
                });

            }])->get(); 

        return $menus;
    }

    //  function to get mail statistics
    public function get_mail_statistics()
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);

        $all_msgs = mailMessage::join('session_terms as st', 'mail_messages.session_term_id', '=', 'st.id')
                                ->where(['st.sub_school_id' => $subschid, 'mail_messages.from' => Auth::user()->id]);

        $active_term_msgs = mailMessage::join('session_terms as st', 'mail_messages.session_term_id', '=', 'st.id')
                                ->where(['st.sub_school_id' => $subschid, 
                                        'mail_messages.session_term_id' => $ses_term->id, 'mail_messages.from' => Auth::user()->id]);

        $received_msgs = mailMessage::join('session_terms as st', 'mail_messages.session_term_id', '=', 'st.id')
                                ->where(['st.sub_school_id' => $subschid, 'mail_messages.to' => Auth::user()->id]);

        $data = [
            'all' => $all_msgs->count(),
            'term_message' => $active_term_msgs->count(),
            'received' => $received_msgs->count()
        ];
        return response()->json(['data' => $data], 200);
    }

    //  function to archive inbox msgs
    public function archve_inbox(Request $request)
    {
        $inbox_msg = mailMessage::find($request->id);
        $inbox_msg->delete();
        return true;
    }

    //  function to archive inbox msgs
    public function delete_inbox(Request $request)
    {
        $inbox_msg = mailMessage::find($request->id);
        $inbox_msg->forceDelete();
        return true;
    }

    //  function to delete inbox msg permanently
    public function archve_sent(Request $request)
    {
        $sent_msg = mailMessage::find($request->id);
        $sent_msg->delete();
        return true;
    }

    //  function to delete sent msg permanently
    public function delete_sent(Request $request)
    {
        $sent_msg = mailMessage::find($request->id);
        $sent_msg->forceDelete();
        return true;
    }

    //  function to delete archive msg permanently
    public function delete_archive(Request $request)
    {
        $sent_msg = mailMessage::withTrashed()
                                ->find($request->id);
        $sent_msg->forceDelete();
        return true;
    }

    //  function to restore archive msg
    public function restore_archive(Request $request)
    {
        $sent_msg = mailMessage::withTrashed()
                                ->find($request->id);
        $sent_msg->restore();
        return true;
    }
}
