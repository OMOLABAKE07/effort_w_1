<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TransferController extends Controller
{
    public function transfer()
    {
        return Inertia::render('Agent/Transfer/Index');
    }
}
