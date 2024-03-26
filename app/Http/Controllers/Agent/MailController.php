<?php

namespace App\Http\Controllers\Agent;

use App\Agent;
use App\Http\Controllers\Controller;
use App\Jobs\AgentMessaging;
use App\MailMessage;
use App\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class MailController extends Controller
{
    public function index()
    {
        return Inertia::render('Agent/Mails/Index');
    }

    // function to search users to be added to recipient list.......Returns 5 users at a time
    public function get_users(Request $request)
    {
        $user = Auth::user();
        if($user){
            $searchData = $request->receiver;

            $query = [];
            if($request->userCategory == 'individual'){
                $schools = Tenant::where('agent_id', $user->id);
                if(($request->userType == 'school') && (!is_null($request->receiver))){
                    $schools->where('tenant_name', 'like', "%$searchData%")
                            ->orWhere('tenant_short_name', 'like', "%$searchData%")
                            ->orWhere('admin_fname', 'like', "%$searchData%")
                            ->orWhere('admin_lname', 'like', "%$searchData%")
                            ->orWhere('admin_email', 'like', "%$searchData%");
                    return $schools->limit(5)->get();
                }
                elseif(($request->userType == 'agent') && ($request->userLevel == '2') && (!is_null($request->receiver))){
                    $agents = Agent::without('tenants')->where([['referer', $user->id], ['access_level', 2], ['org_name', 'like', "%$searchData%"]])
                            ->orWhere([['referer', $user->id], ['access_level', 2], ['org_title', 'like', "%$searchData%"]])
                            ->orWhere([['referer', $user->id], ['access_level', 2], ['name', 'like', "%$searchData%"]])
                            ->orWhere([['referer', $user->id],['access_level', 2], ['email', 'like', "%$searchData%"]]);
                    return $agents->limit(5)->get();
                }
                elseif(($request->userType == 'agent') && ($request->userLevel == '3') && (!is_null($request->receiver))){
                    $agents = Agent::without('tenants')->where([['referer', $user->id], ['access_level', 3], ['org_name', 'like', "%$searchData%"]])
                            ->orWhere([['referer', $user->id], ['access_level', 3], ['org_title', 'like', "%$searchData%"]])
                            ->orWhere([['referer', $user->id], ['access_level', 3], ['name', 'like', "%$searchData%"]])
                            ->orWhere([['referer', $user->id], ['access_level', 3], ['email', 'like', "%$searchData%"]]);
                    return $agents->limit(5)->get();
                }
                else{
                    return $query;
                }
            }
        }
    }

    // function to search users on enter key press to be added to Recipient list.......Returns a single user
    public function get_users_searched(Request $request)
    {
        $user = Auth::user();
        if($user->access_level == 1){
            $searchData = $request->receiver;

            $query = [];
            if($request->userCategory == 'individual'){
                $schools = Tenant::where('agent_id', $user->id);
                if(($request->userType == 'school') && (!is_null($request->receiver))){
                    $schools->where('tenant_name', 'like', "%$searchData%")
                            ->orWhere('tenant_short_name', 'like', "%$searchData%")
                            ->orWhere('admin_fname', 'like', "%$searchData%")
                            ->orWhere('admin_lname', 'like', "%$searchData%")
                            ->orWhere('admin_email', 'like', "%$searchData%");
                    return $schools->limit(1)->get();
                }
                elseif(($request->userType == 'agent') && ($request->userLevel == '2') && (!is_null($request->receiver))){
                    $agents = Agent::without('tenants')->where([['referer', $user->id], ['access_level', 2], ['org_name', 'like', "%$searchData%"]])
                            ->orWhere([['referer', $user->id], ['access_level', 2], ['org_title', 'like', "%$searchData%"]])
                            ->orWhere([['referer', $user->id], ['access_level', 2], ['name', 'like', "%$searchData%"]])
                            ->orWhere([['referer', $user->id],['access_level', 2], ['email', 'like', "%$searchData%"]]);
                    return $agents->limit(1)->get();
                }
                elseif(($request->userType == 'agent') && ($request->userLevel == '3') && (!is_null($request->receiver))){
                    $agents = Agent::without('tenants')->where([['referer', $user->id], ['access_level', 3], ['org_name', 'like', "%$searchData%"]])
                            ->orWhere([['referer', $user->id], ['access_level', 3], ['org_title', 'like', "%$searchData%"]])
                            ->orWhere([['referer', $user->id], ['access_level', 3], ['name', 'like', "%$searchData%"]])
                            ->orWhere([['referer', $user->id], ['access_level', 3], ['email', 'like', "%$searchData%"]]);
                    return $agents->limit(1)->get();
                }
                else{
                    return $query;
                }
            }
        }
    }

    //  function to get all agents
    public function get_all_agents(Request $request)
    {
        $user = Auth::user();
        if($user->access_level == 1){
            $agents = Agent::without('tenants')->where('referer', $user->id)->get();
            return $agents;
        }
    }

    //  function to get level 2, level 3 agents or all schools under crownbirth
    public function get_all_category(Request $request){
        $user = Auth::user();
        $recipient = [];
        if($user->access_level == 1){
            if($request->userType == 'school'){
                $recipient = Tenant::where('agent_id', $user->id)->get();
            }
            if($request->userType == 'agent' && $request->userLevel == '2'){
                $recipient = Agent::without('tenants')->where(['referer' => $user->id, 'access_level' => 2])->get();
            }
            if($request->userType == 'agent' && $request->userLevel == '3'){
                $recipient = Agent::without('tenants')->where(['referer' => $user->id, 'access_level' => 3])->get();
            }
        }
        return $recipient;
    }

    //  function to save messages in DB
    public function save_message(Request $request)
    {
        $user = Auth::user();
        $sender = $user->name;
        $sender_email = $user->access_level == 1 ? 'support@edutams.net' : $user->email;
        $file =$request->file('file');
        $file->storeAs('public/files' , $file->getClientOriginalName());
        $file_path =storage_path('app/public/files'. $file->getClientOriginalName());
        $receivers = json_decode($request->receivers, true);

        if(count($receivers) > 0)
        {
            foreach($receivers as $key => $value)
            {
                $fullname = $value['name'];
                if($value['email']){
                    $save_message = MailMessage::create([
                        'from' => $user->id,
                        'to' => $value['id'],
                        'subject' => $request->subject,
                        'message' => $request->message,
                        'is_read' => 0,
                    ]);
                    dispatch(new AgentMessaging($save_message, $fullname, $value, $sender, $sender_email, $file_path));
                }

                //broadcast(new MailEvent($save_message));
            }
            
            if(Storage::exists($file_path)){
                Storage::delete($file_path);
            }
            return 'success';
        }
    }

    //  function to get inbox messages
    public function get_inbox(Request $request)
    {
        $inbox_msgs = MailMessage::leftJoin('agents as ag', 'mail_messages.from', '=', 'ag.id')
                                    ->leftJoin('tenants as t', 'mail_messages.to', '=', 't.id')
                                    ->select('ag.id', 'ag.name', 'ag.email', 'ag.phone', 'mail_messages.*', 'ag.image',
                                            't.id as tenant_id', 't.tenant_name', 't.admin_email', 't.admin_phone')
                                    ->where('mail_messages.to', Auth::user()->id);

        return $inbox_msgs->orderBy('mail_messages.created_at', 'desc')->paginate(10);
    }

    //  function to get sent messages
    public function get_sent(Request $request)
    {
        $sent_msgs = MailMessage::leftJoin('agents as ag', 'mail_messages.to', '=', 'ag.id')
                                    ->leftJoin('tenants as t', 'mail_messages.to', '=', 't.id')
                                    ->select('ag.id', 'ag.name', 'ag.email', 'ag.phone', 'mail_messages.*', 'ag.image',
                                            't.id as tenant_id', 't.tenant_name', 't.admin_email', 't.admin_phone')
                                    ->where('mail_messages.from', Auth::user()->id);

        return $sent_msgs->orderBy('mail_messages.created_at', 'desc')->paginate(10);
    }

    //  function to get archived messages
    public function get_archive(Request $request)
    {
        $all_msgs = [];
        $inbox_msgs = MailMessage::onlyTrashed()
                                    ->leftJoin('agents as ag', 'mail_messages.from', '=', 'ag.id')
                                    ->leftJoin('tenants as t', 'mail_messages.to', '=', 't.id')
                                    ->select('ag.name', 'ag.email', 'ag.phone', 'mail_messages.*', 'ag.image',
                                            't.tenant_name', 't.admin_email', 't.admin_phone')
                                    ->where('mail_messages.to', Auth::user()->id);

        $sent_msgs = MailMessage::onlyTrashed()
                                    ->leftJoin('agents as ag', 'mail_messages.to', '=', 'ag.id')
                                    ->leftJoin('tenants as t', 'mail_messages.to', '=', 't.id')
                                    ->select('ag.name', 'ag.email', 'ag.phone', 'mail_messages.*', 'ag.image',
                                             't.tenant_name', 't.admin_email', 't.admin_phone')
                                    ->where('mail_messages.from', Auth::user()->id)
                                    ->unionAll($inbox_msgs);

        return $sent_msgs->orderBy('created_at', 'desc')->paginate(10);
    }

    public function view_inbox_msgs(Request $request)
    {
        $inbox_msg = MailMessage::leftJoin('agents as ag', 'mail_messages.from', '=', 'ag.id')
                                    ->leftJoin('tenants as t', 'mail_messages.to', '=', 't.id')
                                    ->select('ag.name', 'ag.email', 'ag.phone', 'mail_messages.*', 'ag.image',
                                            't.tenant_name', 't.admin_email', 't.admin_phone')
                                    ->where(['mail_messages.to' => Auth::user()->id, 'mail_messages.id' => $request->id])->get();

        $inbox = MailMessage::where(['mail_messages.to' => Auth::user()->id, 'mail_messages.id' => $request->id])->first();
                $inbox->update([
                    'is_read' => 1
                ]);

        return $inbox_msg;
    }

    public function view_sent_msgs(Request $request)
    {
        $sent_msg = MailMessage::leftJoin('agents as ag', 'mail_messages.to', '=', 'ag.id')
                                ->leftJoin('tenants as t', 'mail_messages.to', '=', 't.id')
                                ->select('ag.name', 'ag.email', 'ag.phone', 'mail_messages.*', 'ag.image',
                                        't.tenant_name', 't.admin_email', 't.admin_phone')
                                    ->where(['mail_messages.from' => Auth::user()->id, 'mail_messages.id' => $request->id])->get();

        $inbox = MailMessage::where(['mail_messages.from' => Auth::user()->id, 'mail_messages.id' => $request->id])->first();
                $inbox->update([
                    'is_read' => 1
                ]);

        return $sent_msg;
    }

    public function view_archive_msgs(Request $request)
    {
        $archived_msg = MailMessage::onlyTrashed()
                                    ->leftJoin('agents as ag', 'mail_messages.to', '=', 'ag.id')
                                    ->leftJoin('tenants as t', 'mail_messages.to', '=', 't.id')
                                    ->select('ag.name', 'ag.email', 'ag.phone', 'mail_messages.*', 'ag.image',
                                            't.tenant_name', 't.admin_email', 't.admin_phone')
                                    ->where('mail_messages.id', $request->id)->get();

        $inbox = MailMessage::withTrashed()
                ->where('mail_messages.id', $request->id)->first();
                $inbox->update([
                    'is_read' => 1
                ]);

        return $archived_msg;
    }

    //  function to get mail statistics
    public function get_mail_statistics()
    {
        $all_msgs = MailMessage::where('from', Auth::user()->id);


        $received_msgs = MailMessage::where('to', Auth::user()->id);

        $data = [
            'all' => $all_msgs->count(),
            'received' => $received_msgs->count()
        ];
        return response()->json(['data' => $data], 200);
    }

    //  function to archive inbox msgs
    public function archve_inbox(Request $request)
    {
        $inbox_msg = MailMessage::find($request->id);
        $inbox_msg->delete();
        return true;
    }

    //  function to archive inbox msgs
    public function delete_inbox(Request $request)
    {
        $inbox_msg = MailMessage::find($request->id);
        $inbox_msg->forceDelete();
        return true;
    }

    //  function to delete inbox msg permanently
    public function archve_sent(Request $request)
    {
        $sent_msg = MailMessage::find($request->id);
        $sent_msg->delete();
        return true;
    }

    //  function to delete sent msg permanently
    public function delete_sent(Request $request)
    {
        $sent_msg = MailMessage::find($request->id);
        $sent_msg->forceDelete();
        return true;
    }

    //  function to delete archive msg permanently
    public function delete_archive(Request $request)
    {
        $sent_msg = MailMessage::withTrashed()
                                ->find($request->id);
        $sent_msg->forceDelete();
        return true;
    }

    //  function to restore archive msg
    public function restore_archive(Request $request)
    {
        $sent_msg = MailMessage::withTrashed()
                                ->find($request->id);
        $sent_msg->restore();
        return true;
    }
}
