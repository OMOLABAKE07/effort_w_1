<?php

namespace App\Http\Controllers\App;
use App\Http\Controllers\Controller;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\Tenant\Bursary\BursarySchedule;
use App\Tenant\ClassDescription;
use App\Tenant\Invoice;
use App\Tenant\StudentRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function generateInvoice(Request $request)
    {
        
        $studentReg = StudentRegistration::join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
                    ->join('bursary_payment_categories as bpc', 'bpc.id', 'student_registrations.bursary_payment_category_id')
                    ->join('users as u', 'u.id', 'student_registrations.user_id')
                    ->select("u.lname","u.mname", "u.fname", "u.email","u.sex","u.image","u.user_id as userid", "student_registrations.*", "bpc.name as cat_name")
                    ->where(["session_term_id" => $request->sessionTermID,
                            "class_description_id" => $request->classDescID])->get();

        $bursaryNameInfo = BursarySchedule::join('bursary_payment_categories as bpc', 'bpc.id', 'bursary_schedules.bursary_payment_category_id')
                        ->join('bursary_payment_names as bpn', 'bpn.id', 'bursary_schedules.bursary_payment_name_id')
                        ->select('*', 'bursary_schedules.id as id', 'bpn.id as pay_name_id')
                        ->where([
                            "bursary_schedules.session_term_id" => $request->sessionTermID,
                            "bursary_schedules.class_id" => $request->classID
                            ])->get()->toArray();



            $d = [];
            foreach ($studentReg as $k => $value) {
                foreach ($bursaryNameInfo as $key => $bname) {
                    if($value->bursary_payment_category_id == $bname['bursary_payment_category_id']){
                        $d[$k][]= [
                            "userid" => $value->userid,
                            "user_id" => $value->user_id,
                            "payment_name" => $bname['name'],
                            "payment_name_id" => $bname['pay_name_id'],
                            "payname_cartegory_id" => $value->bursary_payment_category_id,
                            "amount" => $bname['amount'],
                            "schedule_id" => $bname['id'],
                        ];
                    }
            
                }
            }

            foreach ($d as $key => $data) {
                foreach ($data as $key => $dat) {
                    $invoice = Invoice::updateOrCreate([
                        "user_id" => $dat['user_id'],
                        "session_term_id" => $request->sessionTermID,
                        "bursary_payment_name_id" =>  $dat['payment_name_id'],
                        "bursary_payment_category_id" =>  $dat['payname_cartegory_id'],
                        "class_id" => $request->classID,
                        "class_description_id" => $request->classDescID,
                        "bursary_schedule_id" => $dat['schedule_id'],
                        "amount" => $dat['amount'],
                    ]);
                }
            }

            return response()->json(["message" => "Invoice Generated"], 200);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getInvoiceRecord(Request $request)
    {

        $class_desc = ClassDescription::join('classes', 'classes.id', 'class_descriptions.class_id')
                                    ->select('class_descriptions.*', 'classes.class_name')->get();

        $invoices = Invoice::where(['invoices.session_term_id' => $request->sessionTermID,
                            'invoices.class_id' => $request->classID,
                            'invoices.class_description_id' => $request->classDescID,
                            ])->select(DB::raw('distinct bursary_schedule_id as id'))->get()->toArray();
                            
        $bursayPayment = BursaryPaymentTransaction::join('bursary_schedules as bs', 'bs.id', 'bursary_payment_transactions.bursary_schedule_id')
                    ->join('bursary_payment_names as bpn', 'bpn.id', 'bs.bursary_payment_name_id')
                    ->whereIn('bursary_schedule_id', array_column($invoices, 'id'))
                    ->where('bursary_payment_transactions.status', "APPROVED")
                    ->select(DB::raw('SUM(amount_paid) as calculated_amount'), 'user_id', 'bursary_schedule_id', "bs.bursary_payment_category_id as pay_cat_id", "pay_option")
                    ->orderBy('bursary_payment_transactions.user_id', 'asc')
                    ->orderBy('bursary_schedule_id', 'asc')
                    ->groupBy('bursary_schedule_id', 'user_id')->get();
      
        $studentReg = StudentRegistration::join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
                    ->join('bursary_payment_categories as bpc', 'bpc.id', 'student_registrations.bursary_payment_category_id')
                    ->join('users as u', 'u.id', 'student_registrations.user_id')
                    ->select("u.lname","u.mname", "u.fname", "u.email","u.sex","u.image","u.user_id as userid", "student_registrations.*", "bpc.name as cat_name")
                    ->where(["session_term_id" => $request->sessionTermID,
                            "class_description_id" => $request->classDescID])->get();

        $getAllPaymentName = DB::select("SELECT bpn.id as id, name, amount, pay_option FROM `bursary_schedules` bps join bursary_payment_names bpn on bpn.id = bps.bursary_payment_name_id 
                            where class_id = ? and session_term_id = ?  group by bpn.id order by pay_option, name asc", [$request->classID,  $request->sessionTermID]);
        $newPayName = [];
        foreach ($getAllPaymentName as $k => $pay) {
            $newPayName[$pay->pay_option][] = $pay;
        }

        $bursaryNameInfo = BursarySchedule::join('bursary_payment_categories as bpc', 'bpc.id', 'bursary_schedules.bursary_payment_category_id')
                        ->join('bursary_payment_names as bpn', 'bpn.id', 'bursary_schedules.bursary_payment_name_id')
                        ->select('*', 'bursary_schedules.id as id', 'bpn.id as pay_name_id')
                        ->where([
                            "bursary_schedules.session_term_id" => $request->sessionTermID,
                            "bursary_schedules.class_id" => $request->classID
                            ])->get()->toArray();
            $d = [];
            
            
              $stuArray = [];
              foreach ($bursayPayment as $key => $value) {
                $stuArray[$value->user_id][] = [
                    'bursary_schedule_id' => $value->bursary_schedule_id,
                    'calculated_amount' => $value->calculated_amount,
                    'pay_cat_id' => $value->pay_cat_id,
                    'pay_option' => $value->pay_option,
                ];
              } 
                   
            $invoices = Invoice::where(['session_term_id' => $request->sessionTermID,
                            "class_id" => $request->classID,
                            "class_description_id" => $request->classDescID])->get();
            
            foreach ($studentReg as $k => $value) {
                foreach ($bursaryNameInfo as $key => $bname) {
                    if($value->bursary_payment_category_id == $bname['bursary_payment_category_id']){
                        $d[$k][]= [
                            "user_id" => $value->user_id,
                            "lname" => $value->lname,
                            "mname" => $value->mname,
                            "fname" => $value->fname,
                            "email" => $value->email,
                            "sex" => $value->sex,
                            "image" => $value->image,
                            "userid" => $value->userid,
                            "payment_name" => $bname['name'],
                            "payment_name_id" => $bname['pay_name_id'],
                            "pay_option" => $bname['pay_option'],
                            "payname_cartegory_id" => $value->bursary_payment_category_id,
                            "name" => $bname['name'],
                            "amount" => $bname['amount'],
                            "schedule_id" => $bname['id'],
                            "cat_name" => $value->cat_name,
                        ];
                    }
            
                }
            }

            $data = [
                "payment_names" => $getAllPaymentName,
                "students" => $d,
                "newPaymentName" => $newPayName,
                "studentPayment" => $stuArray,
                "class_descriptions" => $class_desc,
            ];
            return $data;
        
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function show(Invoice $invoice)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function edit(Invoice $invoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Invoice $invoice)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function destroy(Invoice $invoice)
    {
        //
    }


    public function getInvoiceChart(Request $request)
    {
        // dd($request);
        

        $class_desc = ClassDescription::join('classes', 'classes.id', 'class_descriptions.class_id')
                                    ->select('class_descriptions.*', 'classes.class_name')->get();

        $invoices = Invoice::join('users', 'users.id', 'invoices.user_id')
                            ->join('session_terms', 'session_terms.id', 'invoices.session_term_id')
                            ->join('bursary_payment_names', 'bursary_payment_names.id', 'invoices.bursary_payment_names_id')
                            ->join('bursary_schedules', 'bursary_schedules.id', 'invoices.bursary_schedules_id')
                            ->join('bursary_payment_categories', 'bursary_payment_categories.id', 'invoices.bursary_payment_category_id' )
                            ->join('classes', 'classes.id', 'invoices.class_id' )
                            ->join('class_descriptions', 'class_descriptions.id', 'invoices.class_descriptions_id' )
                            ->where(['invoices.session_term_id' => $request->sessionTermID,
                            // 'invoices.class_id' => $request->classID,
                            // 'invoices.class_description_id' => $request->classDescID,
                            ])->select('users.fname', 'users.lname', 'users.mname',
                                        'session_terms.status', '')->get();
                            // select(DB::raw('distinct bursary_schedule_id as id'))->get()->toArray();
                            

        dd($invoices);


        $bursayPayment = BursaryPaymentTransaction::join('bursary_schedules as bs', 'bs.id', 'bursary_payment_transactions.bursary_schedule_id')
                    ->whereIn('bursary_schedule_id', array_column($invoices, 'id'))
                    ->where('status', "APPROVED")
                    ->select(DB::raw('SUM(amount_paid) as calculated_amount'), 'user_id', 'bursary_schedule_id', "bs.bursary_payment_category_id as pay_cat_id")
                    ->orderBy('bursary_payment_transactions.user_id', 'asc')
                    ->orderBy('bursary_schedule_id', 'asc')
                    ->groupBy('bursary_schedule_id', 'user_id')->get();
        
        $studentReg = StudentRegistration::join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
                    ->join('bursary_payment_categories as bpc', 'bpc.id', 'student_registrations.bursary_payment_category_id')
                    ->join('users as u', 'u.id', 'student_registrations.user_id')
                    ->select("u.lname","u.mname", "u.fname", "u.email","u.sex","u.image","u.user_id as userid", "student_registrations.*", "bpc.name as cat_name")
                    ->where(["session_term_id" => $request->sessionTermID,
                            "class_description_id" => $request->classDescID])->get();
                            
        $getAllPaymentName = DB::select("SELECT bpn.id as id, name, amount, pay_option FROM `bursary_schedules` bps join bursary_payment_names bpn on bpn.id = bps.bursary_payment_name_id 
                            where class_id = ? and session_term_id = ?  group by bpn.id order by pay_option, name asc", [$request->classID,  $request->sessionTermID]);
        $newPayName = [];
        foreach ($getAllPaymentName as $k => $pay) {
            $newPayName[$pay->pay_option][] = $pay;
        }

        $bursaryNameInfo = BursarySchedule::join('bursary_payment_categories as bpc', 'bpc.id', 'bursary_schedules.bursary_payment_category_id')
                        ->join('bursary_payment_names as bpn', 'bpn.id', 'bursary_schedules.bursary_payment_name_id')
                        ->select('*', 'bursary_schedules.id as id', 'bpn.id as pay_name_id')
                        ->where([
                            "bursary_schedules.session_term_id" => $request->sessionTermID,
                            "bursary_schedules.class_id" => $request->classID
                            ])->get()->toArray();
            $d = [];
            
            
              $stuArray = [];
              foreach ($bursayPayment as $key => $value) {
                $stuArray[$value->user_id][] = [
                    'bursary_schedule_id' => $value->bursary_schedule_id,
                    'calculated_amount' => $value->calculated_amount,
                    'pay_cat_id' => $value->pay_cat_id
                ];
              } 
                   
            $invoices = Invoice::where(['session_term_id' => $request->sessionTermID,
                            "class_id" => $request->classID,
                            "class_description_id" => $request->classDescID])->get();
            
            foreach ($studentReg as $k => $value) {
                foreach ($bursaryNameInfo as $key => $bname) {
                    if($value->bursary_payment_category_id == $bname['bursary_payment_category_id']){
                        $d[$k][]= [
                            "user_id" => $value->user_id,
                            "lname" => $value->lname,
                            "mname" => $value->mname,
                            "fname" => $value->fname,
                            "email" => $value->email,
                            "sex" => $value->sex,
                            "image" => $value->image,
                            "userid" => $value->userid,
                            "payment_name" => $bname['name'],
                            "payment_name_id" => $bname['pay_name_id'],
                            "payname_cartegory_id" => $value->bursary_payment_category_id,
                            "name" => $bname['name'],
                            "amount" => $bname['amount'],
                            "schedule_id" => $bname['id'],
                            "cat_name" => $value->cat_name,
                        ];
                    }
            
                }
            }

            $data = [
                "payment_names" => $getAllPaymentName,
                "students" => $d,
                "newPaymentName" => $newPayName,
                "studentPayment" => $stuArray,
                "class_descriptions" => $class_desc,
            ];
            return $data;
        
    }
}
