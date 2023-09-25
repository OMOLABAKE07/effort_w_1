<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MessagingController extends Controller
{
    //  function to render messaging index page
    public function message_view()
    {
        return Inertia::render('App/Messaging/Index');
    }
}
