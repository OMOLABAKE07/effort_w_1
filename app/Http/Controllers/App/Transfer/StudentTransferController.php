<?php

namespace App\Http\Controllers\App\Transfer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class StudentTransferController extends Controller
{
    //func to  render admin transfer to page
    public function AdminTransferToIndex()
    {
        return Inertia::render('App/Transfer/Admin/Index');
    }

    //func to  render admin transfer to page
    public function AdminTransferFromIndex()
    {
        return Inertia::render('App/Transfer/Admin/TranferFrom');
    }
    
    //func to render Student transfer page
    public function TransferIndex()
    {
        return Inertia::render('App/Transfer/Index');
    }

    //func to render transfer instruction page
    public function TransferInstruction()
    {
        return Inertia::render('App/Transfer/TransferInstruction');
    }

    //func to render transfer application form
    public function TransferApplication()
    {
        return Inertia::render('App/Transfer/TransferApplication');
    }

    //func to render transfer information 
    public function StudentInformation()
    {
        return Inertia::render('App/Transfer/StudentInformation');
    }

    //func to render approved transfer form 
    public function ApprovedTransfer()
    {
        return Inertia::render('App/Transfer/ApprovedTransfer');
    }
}
