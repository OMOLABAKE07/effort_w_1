<?php

namespace App\Http\Controllers\App\Messaging;

use App\Events\ChatEvent;
use App\Http\Controllers\Controller;
use App\Tenant\chatMessage;
use App\Tenant\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    // function to get all users
    public function get_users(Request $request)
    {
        $chat_users = User::where('is_admin', '!=', 1)
                            ->where('id', '!=', Auth::id())
                            ->orWhere('is_admin', NULL);
        // check if filters are being selected
        if ($request->has('filters')) {
            // check if filter is by text search field
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $chat_users->where('lname', 'like', "%$searchData%")
                            ->orWhere('fname', 'like', "%$searchData%")
                            ->orWhere('mname', 'like', "%$searchData%")
                            ->orWhere('user_id', 'like', "%$searchData%")
                            ->orWhere('email', 'like', "%$searchData%")
                            ->orWhere('phone', 'like', "%$searchData%");
            }
        }
        return $chat_users->get();
    }

    //  function to get messages for a user
    public function get_messages(Request $request)
    {
        // set the receiver and sender agent Ids
        $receiver_id = $request->get('id');
        $sender_id = Auth::id();

        // mark all messages with the selected agent as read
        chatMessage::where('from', $receiver_id)->where('to', Auth::id())->update(['is_read' => 1]);


        /**
         * this gets all messages that are from the logged in user to the receiver
         * and also all messages
         */

        $Newmessages = chatMessage::where(function ($query) use ($sender_id, $receiver_id) {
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

    //  function to create message and save in DB
    public function create_chat(Request $request)
    {
        // query to save messages inside database
        $newMessages =  chatMessage::create([
            'from' => Auth::id(),
            'to' => $request->input('receiverId'),
            'message' => $request->input('message'),
            'is_read' => 0
        ]);


        broadcast(new ChatEvent($newMessages->load('userFrom')));

        // return messages
        return  response()->json(['message'=> $newMessages]);
    }


    //  function to save attached file into DB
    public function save_file(Request $request)
    {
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
       

        
        if (strpos($request->input('fileData'), ',') !== false) {
            $data = explode(',', $request->input('fileData'))[1];
        }

        $data = base64_decode($data);
        $path = storage_path('app/public/messaging/chat/files/');     //   define the file storage path to store the file 
        if(!File::isDirectory($path)){
            File::makeDirectory($path, 0777, true, true);
        }
        
        if ($typeExt == 'jpeg' || $typeExt == 'gif' || $typeExt == 'png'){
            $ext = 'jpg';
            $filename  = $name.'.'.$ext;
            $url = tenant_asset('messaging/chat/files/'. $name.'.'.$ext);

            $tags = "<a href='$url' target='_blank'><img src='$url' class='img-fluid' style='max-width: 100%; max-height: 150px;'></a>";
            
        }

        
        if ($typeExt == 'mp4' || $typeExt == 'x-msvideo' || $typeExt == 'avi'){
            $ext = 'mp4';
            $filename  = $name.'.'.$ext;
            $url = tenant_asset('messaging/chat/files/'. $name.'.'.$ext);
            $tags="
                <video controls style='max-width: 100%; max-height: 150px;'>
                    <source src='$url'>
                </video>
            ";
        }
        if ($typeExt == 'pdf'){
            $ext = 'pdf';
            $filename  = $name.'.'.$ext;
            $url = tenant_asset('messaging/chat/files/'. $name.'.'.$ext);
            $tags = "<object data='$url'></object><a title='Download' target='_blank' href='$url'><i class='fa fa-download fa-x2 ml-3'></i></a>";
        }
        if ($typeExt == 'mpeg'){
            $ext = 'mp3';
            $filename  = $name.'.'.$ext;
            $url = tenant_asset('messaging/chat/files/'. $name.'.'.$ext);
            $tags = "
                <audio controls style='max-width: 100%; max-height: 150px;'>
                    <source src='$url'>
                </audio>
            ";
        }
        
        file_put_contents($path.$filename, $data);
            $newMessages = chatMessage::create([
                'from' => Auth::id(),
                'to' => $request->input('receiverId'),
                'message' => $tags,
                'is_read' => 0,
                'filename' => $filename
            ]);

        broadcast(new ChatEvent($newMessages->load('userFrom')));

        return  response()->json(['message'=> $newMessages]);  
    }

    //  function to delete messages
    public function delete_file(Request $request)
    {
        $message = chatMessage::find($request->input('id'));
        $message->delete();
        Storage::delete('public/messaging/chat/files/'.$message->filename);
    }
}
