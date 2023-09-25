<?php

namespace App\Http\Controllers\Agent;

use App\Agent;
use App\Message;
use App\Events\ChatEvent;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Psy\Util\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
     /**
     * This is the constructor path
     */
    public function __construct()
    {
        $this->middleware(['auth']);
    }

     /**
     * this is the index
     *
     */
    public function index(Request $request)
    {
        return Inertia::render('Agent/Chat/Index');
    }

     /**
     * function to get agents
     */
    public function get_chat_agents(Request $request)
    {
        // query to get chat agents except the authenticated user based on access level;
        $level = Agent::without('tenants')->where('id', Auth::id())->first();

        //  if authenticated user is level 1 agent
        if ($level->access_level == 1){
            $auth_agent = Agent::without('tenants')->where('id', Auth::id())->first();
            $agents = Agent::without('tenants')->where([['referer', $auth_agent->id], ['id', '!=', Auth::id()]])->get();
        }

        //  if authenticated user is level 2 agent
        if ($level->access_level == 2){
            $auth_agent = Agent::without('tenants')->where('id', Auth::id())->first();
            $referer = Agent::without('tenants')->where([['referer', $auth_agent->id], ['id', '!=', Auth::id()]]);

            $agents = Agent::without('tenants')->where('access_level', 1)
                            ->union($referer)->get();
        }

        //  if authenticated user is level 3 agent
        if ($level->access_level == 3){
            $auth_agent = Agent::without('tenants')->where('id', Auth::id())->first();
            $referer = Agent::without('tenants')->where([['id', $auth_agent->referer], ['id', '!=', Auth::id()]]);

            $agents = Agent::without('tenants')->where('access_level', 1)
                            ->union($referer)->get();
        }

        // query to get unread messages sent to the authenticated user
        $unreadIds = Message::select(DB::raw('`from` as sender_id, count(`from`) as messages_count'))
            ->where('to', Auth::id())
            ->where('is_read', 0)
            ->groupBy('from')
            ->get();

            $agents = $agents->map(function($agent) use ($unreadIds){
            $agentUnread = $unreadIds->where('sender_id', $agent->id)->first();

            $agent->unread = $agentUnread ? $agentUnread->messages_count : 0;

            return $agent;
        });

        // return the agents
        return response()->json($agents);
    }


     /**
     * this gets all messages
     */

    public function get_messages(Request $request)
    {
        // set the receiver and sender agent Ids
        $receiver_id = $request->get('id');
        $sender_id = Auth::id();

        // mark all messages with the selected agent as read
        Message::where('from', $receiver_id)->where('to', Auth::id())->update(['is_read' => 1]);


        /**
         * this gets all messages that are from the logged in user to the receiver
         * and also all messages
         */

        $Newmessages = Message::where(function ($query) use ($sender_id, $receiver_id) {
            $query->where('from', $sender_id)->where('to', $receiver_id);
        })->orWhere(function ($query) use ($sender_id, $receiver_id){
            $query->where('from',$receiver_id)->where('to', $sender_id);
        })->get();
        $messages = [];

        /*
            ## formats the messages created_at timestamp to human readable form and
            ## creates a new array with the formatted timestamp
        */
        foreach($Newmessages as $msg){
            $messages[] = [
                'id' => $msg->id,
                'created_at' => $msg->created_at->diffForHumans(),
                'from' => $msg->from,
                'is_read' => $msg->is_read,
                'message' => $msg->message,
                'to' => $msg->to,
                'updated_at' => $msg->updated_at,
            ];
        }

        // return messages
       return response()->json(['message'=>$messages]);
    }

    /*
        create message in database
    */
    public function create_chat(Request $request)
    {
        //dd($request->all());


        // query to save messages inside database
        $newMessages = Message::create([
                'from' => Auth::id(),
                'to' => $request->input('receiverId'),
                'message' => $request->input('message'),
                'is_read' => 0
        ]);


        broadcast(new ChatEvent($newMessages->load('agentFrom')));

        // return messages
        return  response()->json(['message'=> $newMessages]);
    }

    public function send_file(Request $request){
        $pos  = strpos($request->input('fileData'), ';');
        $type = explode(':', substr($request->input('fileData'), 0, $pos))[1];
        $name = time();
        $typeExt = explode('/',$type)[1];
        $ext='';
        $filename = '';
        $tags = '';
        $url='';

        $allowedTypes = ['jpeg', 'jpg', 'gif', 'png', 'mp4', 'mpeg', 'avi', 'pdf', 'x-msvideo'];
        if(!in_array($typeExt, $allowedTypes)){
            return response()->json(['error' => 'file type not supported'], 404);
        }



        if (strpos($request->input('fileData'), ',') != false) {
            $data = explode(',', $request->input('fileData'))[1];
        }

        $data = base64_decode($data);
        $path = storage_path('app/public/chat/files/');
        if(!File::isDirectory($path)){
            File::makeDirectory($path, 0777, true, true);
        }

        if ($typeExt == 'jpeg' || $typeExt == 'gif' || $typeExt == 'png'){
            $ext = 'jpg';
            $filename  = $name.'.'.$ext;
            $url = url('/') . '/storage' . '/'. 'chat/files/' . $name.'.'.$ext;
            $tags = "<a href='$url' target='_blank'><img src='$url' class='img-fluid' style='max-width: 100%; max-height: 150px;'></a>";

        }
        if ($typeExt == 'mp4' || $typeExt == 'x-msvideo' || $typeExt == 'avi'){
            $ext = 'mp4';
            $filename  = $name.'.'.$ext;
            $url = url('/') . '/storage' . '/'. 'chat/files/' . $name.'.'.$ext;
            $tags="
                <video controls style='max-width: 100%; max-height: 150px;'>
                    <source src='$url'>
                </video>
            ";
        }
        if ($typeExt == 'pdf'){
            $ext = 'pdf';
            $filename  = $name.'.'.$ext;
            $url = url('/') . '/storage' . '/'. 'chat/files/' . $name.'.'.$ext;
            $tags = "<object data='$url'></object><a title='Download' target='_blank' href='$url'><i class='fa fa-download fa-x2 ml-3'></i></a>";
        }
        if ($typeExt == 'mpeg'){
            $ext = 'mp3';
            $filename  = $name.'.'.$ext;
            $url = url('/') . '/storage' . '/'. 'chat/files/' . $name.'.'.$ext;
            $tags = "
                <audio controls style='max-width: 100%; max-height: 150px;'>
                    <source src='$url'>
                </audio>
            ";
        }

        file_put_contents($path.$filename, $data);
            $newMessages = Message::create([
                'from' => Auth::id(),
                'to' => $request->input('receiverId'),
                'message' => $tags,
                'is_read' => 0,
                'filename' => $filename
            ]);

        broadcast(new ChatEvent($newMessages->load('agentFrom')));

        return  response()->json(['message'=> $newMessages]);
    }

    public function delete_chat(Request $request){
        $message = Message::find($request->input('id'));
        $message->delete();
        Storage::delete('public/chat/files/'.$message->filename);
    }
}
