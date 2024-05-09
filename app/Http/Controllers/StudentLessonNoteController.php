<?php

namespace App\Http\Controllers;

use App\AppLessonNoteSchemeOfWork;
use App\Tenant\Quiz\Quiz;
use App\Tenant\Week;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class StudentLessonNoteController extends Controller
{
    
    private $subschid;

    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }


    public function fetchWeek()
    {
        // dd(123);
        $data = Week::all();
        // dd($weeks);
        return $data;
    }

}
