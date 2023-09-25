<?php

namespace App\Http\Controllers\App\Bursary\Setup;

use App\Http\Controllers\Controller;
use App\Tenant\Bursary\BursaryInstalment;
use Illuminate\Http\Request;

class InstalmentController extends Controller
{
    //function to get payment installment
    public function getInstalment()
    {
        $getinstall = BursaryInstalment::orderBy('updated_at','desc')->paginate(10);
        return $getinstall;
    }

    //function to create payment installment
    public function createInstalment(Request $request)
    {
        $validatedData = $request->validate([
            'first_installment' => 'required|numeric|unique:bursary_instalments,inst1',
            'second_installment' => 'required|numeric|unique:bursary_instalments,inst2',
            'status' => 'required'
        ]);
        if($request->input('first_installment') + $request->input('second_installment') === 100 ){
            $create = BursaryInstalment::create([
                'inst1' => $request->input('first_installment'),
                'inst2' => $request->input('second_installment'),
                'status' => $request->input('status'),

                activity()
                    ->withProperties(['first installment' => $request->input('first_installment'),
                     'second installment' => $request->input('second_installment'),'status' => $request->input('status'),])
                    ->log('Created a Payment Installment' )
            ]);
            return true;
        } else {
            return response()->json(['message' => 'Please Make Sure the Sum of the First and Second Installment is equal to 100 Percent'], 422);
        }      
    }
    
    //function to edit payment installment
    public function editInstalment(Request $request)
    {
        $installEdit = BursaryInstalment::where('id', $request->input('id'));

         // get the old request and store it in a variable to use to log activity 
         $logEdit = BursaryInstalment::where('id', $request->input('id'))->first();

        $validatedData = $request->validate([
            'inst1' => 'required|numeric|unique:bursary_instalments,inst1',
            'inst2' => 'required|numeric|unique:bursary_instalments,inst2',
            'status' => 'required'
        ]);
        if($request->input('inst1') + $request->input('inst2') === 100 ){
            $installEdit->update([
                'inst1' => $request->input('inst1'),
                'inst2' => $request->input('inst2'),
                'status' => $request->input('status'),
            ]);
            activity()
                    ->performedOn($installEdit)
                    ->withProperties(['Previous first installment' => $logEdit->inst1, 
                                    'New first installment' => $request->input('inst1'), 
                                    'Previous second installment' => $logEdit->inst2,
                                    'New second installment' => $request->input('inst2'),
                                    'Previous status' => $logEdit->status,
                                    'New status' => $request->input('status'),])
                    ->log('Updated a Payment Installment' );
            return true;
        } else {
            return response()->json(['message' => 'Please Make Sure the Sum of the First and Second Installment is equal to 100 Percent'], 422);
        }      
    }

    /*
    ** function to change installment status 
    */
    public function manage_status(Request $request)
    {
        activity()
                ->log('Switched the status of a payment instalment to '.$request->get('status'));
        return $this->switch_install_status($request->get('id'), $request->get('status'));
    }

    private function switch_install_status($id, $status)
    {
        return BursaryInstalment::where('id', $id)
            ->update([
                'status' => $status,
            ]);
    }


}
