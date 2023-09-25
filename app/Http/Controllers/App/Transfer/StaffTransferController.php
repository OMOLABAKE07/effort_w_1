<?php

namespace App\Http\Controllers\App\Transfer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class StaffTransferController extends Controller
{
    //func to  render admin transfer to page
    public function AdminTransferToIndex()
    {
        return Inertia::render('App/Transfer/Admin/Staff/Index');
    }

    //func to  render admin transfer to page
    public function AdminTransferFromIndex()
    {
        return Inertia::render('App/Transfer/Admin/Staff/TranferFrom');
    }
    
    //func to render Staff transfer page
    public function TransferIndex()
    {
        return Inertia::render('App/Transfer/Staff/Index');
    }

    //func to render transfer instruction page
    public function TransferInstruction()
    {
        return Inertia::render('App/Transfer/Staff/TransferInstruction');
    }

    //func to render transfer application form
    public function TransferApplication()
    {
        return Inertia::render('App/Transfer/Staff/TransferApplication');
    }

    //func to render transfer information 
    public function StaffInformation()
    {
        return Inertia::render('App/Transfer/Staff/StaffInformation');
    }

    //func to render approved transfer form 
    public function ApprovedTransfer()
    {
        return Inertia::render('App/Transfer/Staff/ApprovedTransfer');
    }
}
