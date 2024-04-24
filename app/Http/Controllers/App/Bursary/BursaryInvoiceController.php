<?php

namespace App\Http\Controllers\App\Bursary;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessBursaryInvoices;
use App\Tenant\Bursary\BursaryPaymentCategory;
use App\Tenant\Bursary\BursaryPaymentName;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\Tenant\BursaryInvoice;
use App\Tenant\StudentRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class BursaryInvoiceController extends Controller
{
    public function view_pay_schedule()
    {
        return Inertia::render('App/Bursary/ManagePayCategory/PayCategoriesDisplay');
    }

    //function to render invoice page created on 04/15/2024
    public function school_invoice()
    {
        return Inertia::render('App/Bursary/InvoiceGeneral/Index');
    }


    public function fetch_schedule(Request $request)
    {
        // dd($request->all());
        $subschid = Cookie::get('current_sub_school');

        $fetchPaymentName = BursaryPaymentName::whereHas('payschedules', function ($query) use ($subschid, $request) {
            $query->where([['sub_school_id', $subschid], ['session_term_id', $request->input('selectedSessterm')], ['class_id', $request->input('selectedClass')]]);
        })
            ->with(['payschedules' => function ($query) use ($subschid, $request) {
                $query->where([['sub_school_id', $subschid], ['session_term_id', $request->input('selectedSessterm')], ['class_id', $request->input('selectedClass')]]);
            }])->where('applicable_to_prospective', 'NO')->where('status', 'active')
            ->orderBy('name', 'ASC')
            ->get();

        // return $fetchPaymentName;

        $fetchPaymentCategory = BursaryPaymentCategory::leftJoin('bursary_schedules as bs', function ($q) use ($subschid, $request) {
            $q->on('bursary_payment_categories.id', '=', 'bs.bursary_payment_category_id')
                ->where([
                    'bs.sub_school_id' => $subschid,
                    'bs.session_term_id' => $request->input('selectedSessterm'),
                    'bs.class_id' => $request->input('selectedClass')
                ]);
        })

            ->select('bursary_payment_categories.*')
            ->groupBy('bursary_payment_categories.id')
            ->where('bursary_payment_categories.status', 'active')
            ->orderBy('bursary_payment_categories.name', 'ASC')
            ->get();

        // return $fetchPaymentCategory;

        $pay_name = [];

        foreach ($fetchPaymentName as $key => $payment_name) {
            $pay_name[$key]['id'] = $payment_name->id;
            $pay_name[$key]['name'] = $payment_name->name;
            $pay_name[$key]['pay_option'] = $payment_name->pay_option;

            $category_array = [];
            foreach ($fetchPaymentCategory as $cat_key => $pay_category) {
                $category_array[$cat_key] = [
                    'category_id' => $pay_category->id,
                    'category_name' => $pay_category->name,
                    'schedule_amount' => '-'
                ];

                foreach ($payment_name->payschedules as $schedule) {
                    if ($pay_category->id == $schedule->bursary_payment_category_id) {
                        $category_array[$cat_key]['schedule_amount'] = $schedule->amount ? $schedule->amount : '-';
                        $category_array[$cat_key]['schedule_id'] = $schedule->id ? $schedule->id : null;
                    }
                }
            }
            $pay_name[$key]['category'] = $category_array;
        }

        $data = [
            'payment_names' => $pay_name,
            'payment_categories' => $fetchPaymentCategory
        ];

        return $data;
    }


    public function generate(Request $request)
    {
        $selectedSessterm = $request->selectedSessterm;
        $selectedClass = $request->selectedClass;
        $categoryData = $request->categoryData;

        $student_registration = StudentRegistration::join('class_descriptions as cd', 'student_registrations.class_description_id', 'cd.id')
            ->join('program_class as pc', 'pc.program_id', 'student_registrations.programme_id')
            ->where([
                'student_registrations.session_term_id' => $selectedSessterm,
                'pc.class_id' => $selectedClass
            ])->select('student_registrations.bursary_payment_category_id', 'student_registrations.user_id as user_id')
            ->get()->toArray();
            
        // Dispatch the job for bursary-invoiceee
        ProcessBursaryInvoices::dispatch($student_registration, $categoryData, $selectedSessterm);

        return response()->json(['message' => 'Data saved successfully']);
    }

    public function analytics(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $selectedSessterm = $request->selectedSessterm;

        $classes = DB::table('classes as cl')
        ->join('divisions as div', 'div.id', 'cl.division_id')
        ->where('div.sub_school_id', $subschid)
        ->select('cl.*')->get();

        // $getStudentBursaryInvoice = BursaryInvoice::join('bursary_schedules as bs', 'bs.id', 'bursary_invoices.bursary_schedule_id')
        // ->join('bursary_payment_categories as bpc', 'bpc.id', 'bs.bursary_payment_category_id')
        // ->join('student_registrations as reg', 'reg.bursary_payment_category_id', 'bpc.id')
        // // ->join('class_descriptions as cd', 'reg.class_description_id', 'cd.id')
        // ->join('program_class as pc', 'pc.program_id', 'reg.programme_id')
        // ->where([
        //             'reg.session_term_id' => $selectedSessterm,
        //             'bs.class_id' => $selectedClass
        //         ])->get()->toArray();
    

        foreach ($classes as $key => $class) {
            
            # code...
            $getStudentBursaryInvoice = BursaryInvoice::join('bursary_schedules as bs', 'bs.id', 'bursary_invoices.bursary_schedule_id')
            ->where(['bs.class_id'=>$class->id,'bursary_invoices.session_term_id'=>$selectedSessterm])->first();

            if(is_null($getStudentBursaryInvoice)) {
                $class->invoice_status = 'no';
            } else {
                $class->invoice_status = 'yes';
            }
        };

        // $getStudentBursaryInvoice = BursaryInvoice::where(['user_id'=>$user_id,'session_term_id'=>$sessTermId])->get();
        return response()->json(['data'=>$classes, 'message' => 'Data saved successfully']);

        
    }



    public function fetch_invoice($user_id ,$sessTermId)
    {
        $getStudentBursaryInvoice = BursaryInvoice::where(['user_id'=>$user_id,'session_term_id'=>$sessTermId])->get();
        return response()->json(['data'=>$getStudentBursaryInvoice, 'message' => 'Data saved successfully']);
    }
}
