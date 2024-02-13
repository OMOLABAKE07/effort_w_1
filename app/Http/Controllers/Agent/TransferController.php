<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TransferController extends Controller
{
    public function index()
    {
        return Inertia::render('Agent/Transfer/Index');
    }

    public function private_transfer_index()
    {
        return Inertia::render('Agent/Transfer/PrivateTransfer');
    }
}
