<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class SchemeOfWorkForLessonNoteController extends Controller
{
    public function index()
    {
        return Inertia::render('Agent/SchemeOfWork/Index');
    }
}
