<?php

namespace App\Http\Controllers\App\Bursary;

use Carbon\Carbon;
use App\Tenant\User;
use App\Tenant\Classes;
use App\Tenant\Session;
use App\Tenant\Division;
use App\Tenant\WeekTerm;
use App\Tenant\SubSchool;
use App\Tenant\SessionTerm;
use Illuminate\Http\Request;
use App\Tenant\ClassDescription;
use Illuminate\Support\Facades\DB;
use App\Tenant\StudentRegistration;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cookie;
use App\Tenant\Bursary\BursarySchedule;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Illuminate\Database\Eloquent\Builder;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\Tenant\Bursary\BursaryPaymentName;
use App\Tenant\Bursary\BursaryPaymentCategory;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use Illuminate\Support\Facades\Http;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class BursaryReportController extends Controller
{

    //get payment name
    public function getReportPayName()
    {
        $paynames = BursaryPaymentName::where(['applicable_to_prospective' => 'NO', 'status' => 'active'])->get();

        return $paynames;
    }

    /**
     *
     * Debtors list
     */
    public function debtorList(Request $request)
    {

        /*********************
         * Declear all variable needed for filter
         */
        $student = $request->input('filters.student');
        $gender = $request->input('filters.gender');
        $paynameID = $request->input('filters.paynameID');
        $classID = $request->input('filters.classID');
        $classDescID = $request->input('filters.classDescID');
        $divisionID = $request->input('filters.divisionID');
        $sessionTermID = $request->input('filters.sessionTermID');
        $subschool_id = Cookie::get('current_sub_school');

        /******************
         * get all registered students for the sessionterm
         */

        $lists = StudentRegistration::where([['session_term_id', $sessionTermID]])
            ->join('users as u', 'u.id', 'student_registrations.user_id')
            ->join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
            // ->join('classes as c', 'c.id', '=', 'cd.class_id')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            ->join('divisions as d', 'c.division_id', '=', 'd.id')
            ->where(function ($query) use ($classDescID, $student, $divisionID, $gender) {
                $student != "" ? $query->where('u.fname', 'like', "%{$student}%")->orWhere('u.mname', 'like', "%{$student}%")->orWhere('u.lname', 'like', "%{$student}%") : "";
                $classDescID != "" ? $query->where('cd.id', $classDescID) : "";
                $divisionID != "" ? $query->where('d.id', $divisionID) : "";
                $gender != "" ? $query->where('u.sex', $gender) : "";
            })
            ->select('u.id as uuid', 'u.user_id as uid', 'u.fname', 'u.mname', 'u.lname', 'u.image', 'student_registrations.bursary_payment_category_id', 'c.class_name')
            ->get();

        /******************
         * get all payment schedule attached to each student
         */
        $schedules = [];
        foreach ($lists as $key => $list) {
            $schedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['session_term_id', $sessionTermID], ['bursary_payment_category_id', $list->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query) use ($paynameID) {
                $paynameID != "" ? $query->where('id', $paynameID) : "";
            })->where(function ($query) use ($classID) {
                $classID != "" ? $query->where('class_id', $classID) : "";
            })->with('paymentname')->get()->toArray();

            foreach ($schedule as $key => $sche) {
                $sche['admission_no'] = $list->uid;
                $sche['user_id'] = $list->uid;
                $sche['fname'] = $list->fname;
                $sche['lname'] = $list->lname;
                $sche['mname'] = $list->mname;
                $sche['image'] = $list->image;
                $sche['class'] = $list->class_name;

                $scheTrans = checkPaid($list->uuid, $sche['id']);
                $sche['ammount_paid'] = $scheTrans;

                if ($scheTrans < $sche['amount']) {
                    array_push($schedules, $sche);
                }
            }
        }

        return $schedules;
    }



    /*********************************
     * function to get summary of all fees
     *
     * */
    public function summaryOFAllFees()
    {

        $now = Carbon::now();
        $subschool_id = Cookie::get('current_sub_school');

        ////today
        $date = $now->format('Y-m-d');
        $todayAmount = BursaryPaymentTransaction::where('status', 'APPROVED')->whereDate('trans_date', $date)->whereHas('payschedule', function (Builder $query) use ($subschool_id) {
            $query->where('sub_school_id', $subschool_id);
        })->sum('amount_paid');

        /////week
        $weekStartDate = $now->startOfWeek()->format('Y-m-d');
        $weekEndDate = $now->endOfWeek()->format('Y-m-d');
        $weekAmount = BursaryPaymentTransaction::where('status', 'APPROVED')->whereBetween('trans_date', [$weekStartDate, $weekEndDate])->whereHas('payschedule', function (Builder $query) use ($subschool_id) {
            $query->where('sub_school_id', $subschool_id);
        })->sum('amount_paid');

        ///////month
        $monthStartDate = $now->startOfMonth()->format('Y-m-d');
        $monthEndDate = $now->endOfMonth()->format('Y-m-d');
        $monthAmount = BursaryPaymentTransaction::where('status', 'APPROVED')->whereBetween('trans_date', [$monthStartDate, $monthEndDate])->whereHas('payschedule', function (Builder $query) use ($subschool_id) {
            $query->where('sub_school_id', $subschool_id);
        })->sum('amount_paid');

        ///////////get the start and end date of the week
        $ses_term = getActiveTerm($subschool_id);
        $start = WeekTerm::where('session_term_id', $ses_term->id)->get()->first()->start_date;
        $end = WeekTerm::where('session_term_id', $ses_term->id)->get()->last()->end_date;
        $termStartDate = Carbon::parse($start)->format('Y-m-d');
        $termhEndDate = Carbon::parse($end)->format('Y-m-d');
        $termAmount = BursaryPaymentTransaction::where('status', 'APPROVED')->whereBetween('trans_date', [$termStartDate, $termhEndDate])->whereHas('payschedule', function (Builder $query) use ($subschool_id) {
            $query->where('sub_school_id', $subschool_id);
        })->sum('amount_paid');

        ////year
        $from =  Carbon::createFromFormat('m', 1)->startOfMonth()->format('Y-m-d');
        $to = Carbon::createFromFormat('m', 12)->endOfMonth()->format('Y-m-d');
        $yearAmount = BursaryPaymentTransaction::where('status', 'APPROVED')->whereBetween('trans_date', [$from, $to])->whereHas('payschedule', function (Builder $query) use ($subschool_id) {
            $query->where('sub_school_id', $subschool_id);
        })->sum('amount_paid');

        return response()->json(['todayAmount' => $todayAmount, 'weekAmount' => $weekAmount, 'monthAmount' => $monthAmount, 'termAmount' => $termAmount, 'yearAmount' => $yearAmount]);
    }


    /*********************************
     * function to get summary of all fees
     *
     * */
    public function summaryOFFee($id)
    {

        $now = Carbon::now();
        $subschool_id = Cookie::get('current_sub_school');

        ////today
        $date = $now->format('Y-m-d');
        $todayAmount = BursaryPaymentTransaction::where('status', 'APPROVED')->whereDate('trans_date', $date)->whereHas('payschedule', function (Builder $query) use ($subschool_id, $id) {
            $query->where('sub_school_id', $subschool_id)->where('bursary_payment_name_id', $id);
        })->sum('amount_paid');

        /////week
        $weekStartDate = $now->startOfWeek()->format('Y-m-d');
        $weekEndDate = $now->endOfWeek()->format('Y-m-d');
        $weekAmount = BursaryPaymentTransaction::where('status', 'APPROVED')->whereBetween('trans_date', [$weekStartDate, $weekEndDate])->whereHas('payschedule', function (Builder $query) use ($subschool_id, $id) {
            $query->where('sub_school_id', $subschool_id)->where('bursary_payment_name_id', $id);
        })->sum('amount_paid');

        ///////month
        $monthStartDate = $now->startOfMonth()->format('Y-m-d');
        $monthEndDate = $now->endOfMonth()->format('Y-m-d');
        $monthAmount = BursaryPaymentTransaction::where('status', 'APPROVED')->whereBetween('trans_date', [$monthStartDate, $monthEndDate])->whereHas('payschedule', function (Builder $query) use ($subschool_id, $id) {
            $query->where('sub_school_id', $subschool_id)->where('bursary_payment_name_id', $id);
        })->sum('amount_paid');

        ///////////get the start and end date of the week
        $ses_term = getActiveTerm($subschool_id);
        $start = WeekTerm::where('session_term_id', $ses_term->id)->get()->first()->start_date;
        $end = WeekTerm::where('session_term_id', $ses_term->id)->get()->last()->end_date;
        $termStartDate = Carbon::parse($start)->format('Y-m-d');
        $termhEndDate = Carbon::parse($end)->format('Y-m-d');
        $termAmount = BursaryPaymentTransaction::where('status', 'APPROVED')->whereBetween('trans_date', [$termStartDate, $termhEndDate])->whereHas('payschedule', function (Builder $query) use ($subschool_id, $id) {
            $query->where('sub_school_id', $subschool_id)->where('bursary_payment_name_id', $id);
        })->sum('amount_paid');

        ////year
        $from =  Carbon::createFromFormat('m', 1)->startOfMonth()->format('Y-m-d');
        $to = Carbon::createFromFormat('m', 12)->endOfMonth()->format('Y-m-d');
        $yearAmount = BursaryPaymentTransaction::where('status', 'APPROVED')->whereBetween('trans_date', [$from, $to])->whereHas('payschedule', function (Builder $query) use ($subschool_id, $id) {
            $query->where('sub_school_id', $subschool_id)->where('bursary_payment_name_id', $id);
        })->sum('amount_paid');

        return response()->json(['todayAmount' => $todayAmount, 'weekAmount' => $weekAmount, 'monthAmount' => $monthAmount, 'termAmount' => $termAmount, 'yearAmount' => $yearAmount]);
    }

    /******************************
     * function to get filter details
     */
    public function filterDetails(Request $request)
    {

        $subschool_id = Cookie::get('current_sub_school');

        $PaynameDetails = BursaryPaymentName::where('id', $request->input('paynameID'))->first();
        $sessionTermDetails = getSessionTermDetails($subschool_id, $request->input('sessionTermID'));
        return response()->json(['PaynameDetails' => $PaynameDetails, 'sessionTermDetails' => $sessionTermDetails]);
    }

    /******************************
     * funcnction to get table report
     */
    public function getDivisionTableRecord(Request $request)
    {

        $subschool_id = Cookie::get('current_sub_school');
        $division = Division::join('classes as cls', 'divisions.id', 'cls.division_id')
            ->join('bursary_schedules as bs', 'bs.class_id', 'cls.id')
            ->select('divisions.id', 'divisions.div_title')
            ->where([
                'bs.bursary_payment_name_id' => $request->input('paynameID'),
                'bs.session_term_id' => $request->input('sessionTermID'),
                'divisions.sub_school_id' => $subschool_id
            ])->distinct()->get();


        $tableData = [];
        $amountData = [];
        $pnpT = 0;
        $regT = 0;
        foreach ($division as $key => $div) {

            $classes = Classes::where('division_id', $div['id'])->get();

            foreach ($classes as $key => $cl) {

                $studentReg = StudentRegistration::join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
                    ->join('program_class as pc', function ($join) use ($cl) {
                        $join->on('pc.id', 'cd.program_class_id');
                        $join->where('pc.class_id', $cl['id']);
                    })

                    // whereHas('class_description', function (Builder $query) use ($cl) {
                    //     $query->where('class_id', $cl['id']);
                    // })
                    ->where('session_term_id', $request->input('sessionTermID'))->get()->toArray();

                $pnpSum = 0;
                foreach ($studentReg as $key => $stu) {
                    $paid = payHeadPaid($stu['user_id'], $request->input('paynameID'), $request->input('sessionTermID'));
                    if ($paid >= 100 && $request->input('status') == "paid") {
                        $pnpSum = $pnpSum + 1;
                    }
                    if ($paid < 100 && $request->input('status') == "owing") {
                        $pnpSum = $pnpSum + 1;
                    }
                }

                $summary = $this->classOverviewTwo($cl['id'], $request->input('paynameID'), $request->input('sessionTermID'));



                $classArr = [
                    'class' => $cl['class_name'],
                    'class_id' => $cl['id'],
                    'reg' => count($studentReg),
                    'division' => $div['div_title'],
                    'pnpSum' => $pnpSum,
                    'amountData' => $summary
                ];

                array_push($tableData, $classArr);
            }
        }
        $collection = collect($tableData)->groupBy('division');
        $data = $collection->toArray();

        return response()->json(['tableReportBody' => $data, 'tableReportHead' => $tableData]);
    }

    //payment list controller
    public function paymentList(Request $request)
    {
        /*********************
         * all filter variables
         */
        $student = $request->input('filters.student');
        $gender = $request->input('filters.gender');
        $paynameID = $request->input('filters.paynameID');
        $classID = $request->input('filters.classID');
        $classDescID = $request->input('filters.classDescID');
        $divisionID = $request->input('filters.divisionID');
        $sessionTermID = $request->input('filters.sessionTermID');
        $subschool_id = Cookie::get('current_sub_school');


        /******************
         * get all registered students for the sessionterm
         */

        $lists = StudentRegistration::where([['session_term_id', $sessionTermID]])
            ->join('users as u', 'u.id', 'student_registrations.user_id')
            ->join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
            // ->join('classes as c', 'c.id', '=', 'cd.class_id')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            ->join('divisions as d', 'c.division_id', '=', 'd.id')
            ->where(function ($query) use ($classDescID, $student, $divisionID, $gender) {
                $student != "" ? $query->where('u.fname', 'like', "%{$student}%")->orWhere('u.mname', 'like', "%{$student}%")->orWhere('u.lname', 'like', "%{$student}%") : "";
                $classDescID != "" ? $query->where('cd.id', $classDescID) : "";
                $divisionID != "" ? $query->where('d.id', $divisionID) : "";
                $gender != "" ? $query->where('u.sex', $gender) : "";
            })
            ->select('u.id as uuid', 'u.user_id as uid', 'u.fname', 'u.mname', 'u.lname', 'u.image', 'student_registrations.bursary_payment_category_id', 'c.class_name')
            ->get();

        /******************
         * get all payment schedule attached to each student
         */
        $schedules = [];
        $comSum = 0;
        $optSum = 0;
        $totSum = 0;
        foreach ($lists as $key => $list) {
            $schedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['session_term_id', $sessionTermID], ['bursary_payment_category_id', $list->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query) use ($paynameID) {
                $paynameID != "" ? $query->where('id', $paynameID) : "";
            })->where(function ($query) use ($classID) {
                $classID != "" ? $query->where('class_id', $classID) : "";
            })->with('paymentname')->get()->toArray();

            foreach ($schedule as $key => $sche) {
                $sche['admission_no'] = $list->uid;
                $sche['user_id'] = $list->uid;
                $sche['fname'] = $list->fname;
                $sche['lname'] = $list->lname;
                $sche['mname'] = $list->mname;
                $sche['image'] = $list->image;
                $sche['class'] = $list->class_name;

                $scheTrans = checkPaid($list->uuid, $sche['id']);
                $sche['amount_paid'] = $scheTrans;
                $trans_date = BursaryPaymentTransaction::where([['user_id', $list->uuid], ['bursary_schedule_id', $sche['id']], ['status', 'APPROVED']])->latest('trans_date')->first();
                $sche['trans_date'] = $trans_date;

                if ($scheTrans > 0) {
                    array_push($schedules, $sche);
                    if ($sche['paymentname']['pay_option'] == 'COMPULSORY') {
                        $comSum = $comSum + $sche['amount_paid'];
                    }
                    if ($sche['paymentname']['pay_option'] == 'OPTIONAL') {
                        $optSum = $optSum + $sche['amount_paid'];
                    }

                    $totSum = $optSum + $comSum;
                }
            }
        }

        return response()->json(['schedules' => $schedules, 'comSum' => $comSum, 'optSum' => $optSum, 'totSum' => $totSum]);
    }

    //New Payment List 
    public function newPaymentList(Request $request)
    {
        // Get filter parameters from the request
        $filter = $request->input('filter');

        // Fetch all students based on the filter criteria
        $students = StudentRegistration::where('session_term_id', $filter['sessionTermID'])
            ->join('users', 'users.id', 'student_registrations.user_id')
            ->join('class_descriptions', 'class_descriptions.id', 'student_registrations.class_description_id')
            ->join('divisions', 'divisions.id', 'class_descriptions.division_id')
            ->when($filter['classDescID'], function ($query) use ($filter) {
                return $query->where('class_descriptions.id', $filter['classDescID']);
            })
            ->when($filter['divisionID'], function ($query) use ($filter) {
                return $query->where('divisions.id', $filter['divisionID']);
            })
            ->when($filter['gender'], function ($query) use ($filter) {
                return $query->where('users.sex', $filter['gender']);
            })
            ->when($filter['student'], function ($query) use ($filter) {
                return $query->where(function ($subquery) use ($filter) {
                    $subquery->where('users.fname', 'like', "%{$filter['student']}%")
                        ->orWhere('users.mname', 'like', "%{$filter['student']}%")
                        ->orWhere('users.lname', 'like', "%{$filter['student']}%");
                });
            })
            ->select('users.id as user_id', 'users.fname', 'users.mname', 'users.lname', 'users.image')
            ->get();

        // Initialize totals
        $compulsoryTotal = 0;
        $optionalTotal = 0;
        $outstandingTotal = 0;

        // Fetch aggregate payment data for compulsory and optional payments
        $compulsoryTotal = BursarySchedule::where('session_term_id', $filter['sessionTermID'])
            ->where('pay_option', 'COMPULSORY')
            ->sum('amount');

        $optionalTotal = BursarySchedule::where('session_term_id', $filter['sessionTermID'])
            ->where('pay_option', 'OPTIONAL')
            ->sum('amount');

        $outstandingTotal = BursaryPaymentTransaction::where('status', '!=', 'PAID')
            ->sum('amount');

        return response()->json([
            'students' => $students,
            'compulsoryTotal' => $compulsoryTotal,
            'optionalTotal' => $optionalTotal,
            'outstandingTotal' => $outstandingTotal,
        ]);
    }



    /****************
     * function to get term overview
     */
    public function getTermOveriew($id)
    {
        $subschool_id = Cookie::get('current_sub_school');

        $ses_term = SessionTerm::where('id', $id)->where('sub_school_id', $subschool_id)->first();

        $pay_name = [];
        $amount = [];


        $selects = array(
            "SUM(bpt.amount_paid) as amount",
            "bpn.name"
        );

        $report =  DB::table('bursary_payment_names as bpn')
            ->join('bursary_schedules as bs', 'bpn.id', 'bs.bursary_payment_name_id')
            ->join('bursary_payment_transactions as bpt', 'bs.id', 'bpt.bursary_schedule_id')
            ->selectRaw(implode(',', $selects))
            ->groupByRaw('bpn.name')
            ->where(['bpt.session_term_id' => $ses_term->id, 'bpt.status' => 'APPROVED'])->get()->toArray();

        foreach ($report as $key => $rep) {
            array_push($pay_name, $rep->name);
            array_push($amount, $rep->amount);
            //number_format($rep->amount, 0, '.',     ',')
        }


        return response()->json(['payName' => $pay_name, 'payAmount' => $amount]);
    }

    /***********************
     * function to get yearly data
     */
    public function getYearOveriew($id)
    {
        $monthlyTotal = [];
        $subschool_id = Cookie::get('current_sub_school');
        for ($i = 1; $i < 13; $i++) {

            $date = Carbon::createFromDate($id, $i, 1);

            $from = $date->startOfMonth()->format('Y-m-d');
            $to = $date->endOfMonth()->format('Y-m-d');

            $month = BursaryPaymentTransaction::where('status', 'APPROVED')->whereBetween('trans_date', [$from, $to])->whereHas('payschedule', function (Builder $query) use ($subschool_id) {
                $query->where('sub_school_id', $subschool_id);
            })->sum('amount_paid');

            array_push($monthlyTotal, $month);

            // dd($monthlyTotal);
        }

        return $monthlyTotal;
    }

    public function getAllOverview($id, $payname)
    {
        //return $id . ' ' .$payname;
        $subschool_id = Cookie::get('current_sub_school');
        $ses_term = SessionTerm::where('id', $id)->where('sub_school_id', $subschool_id)->first();
        $paynameID = $payname;
        $final_list = [];
        $class = [];
        $payments = [];
        $debtors = [];
        $amount_paid = [];
        $amount_owed = [];
        // $outstanding = [ $amount_owed - $amount_paid];

        $clas = DB::table('class_descriptions as cd')
            ->join('classes as cls', 'cls.id', 'cd.class_id')
            ->join('bursary_schedules as bs', 'bs.class_id', 'cd.class_id')
            ->select('cd.id as class_desc_id', 'cls.id as class_id', 'cls.class_name', 'cd.arm_name')
            ->where(['bs.bursary_payment_name_id' => $payname, 'bs.session_term_id' => $ses_term->id])
            ->distinct()->get();

        foreach ($clas as $key => $val) {
            /******************
             * get all registered students for the sessionterm
             */


            $classDescID =  $val->class_desc_id;


            $lists = StudentRegistration::where([['session_term_id', $ses_term->id]])
                ->join('users as u', 'u.id', 'student_registrations.user_id')
                ->join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
                // ->join('classes as c', 'c.id', '=', 'cd.class_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->where(function ($query) use ($classDescID) {
                    $classDescID != "" ? $query->where('cd.id', $classDescID) : "";
                })
                ->select('u.id as uuid', 'u.user_id as uid', 'u.fname', 'u.mname', 'u.lname', 'u.image', 'student_registrations.bursary_payment_category_id', 'cd.class_id', 'c.class_name', 'cd.arm_name')
                ->get();

            $payment_list = [];
            $debtor_list = [];
            $totalPaidSum = 0;
            $totalOweSum = 0;
            foreach ($lists as $key => $list) {
                $classID =  $list->class_id;
                $schedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['session_term_id', $ses_term->id], ['bursary_payment_category_id', $list->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query) use ($paynameID) {
                    $paynameID != "" ? $query->where('id', $paynameID) : "";
                })->where(function ($query) use ($classID) {
                    $classID != "" ? $query->where('class_id', $classID) : "";
                })->with('paymentname')->get()->toArray();

                foreach ($schedule as $key => $sche) {
                    $sche['admission_no'] = $list->uid;
                    $sche['user_id'] = $list->uid;
                    $sche['fname'] = $list->fname;
                    $sche['lname'] = $list->lname;
                    $sche['mname'] = $list->mname;
                    $sche['image'] = $list->image;
                    $sche['class'] = $list->class_name;
                    $sche['arm'] = $list->arm_name;

                    $scheTrans = checkPaid($list->uuid, $sche['id']);
                    $sche['ammount_paid'] = $scheTrans;
                    // dd($scheTrans);

                    if ($scheTrans > 0) {
                        $totalPaidSum += $scheTrans;
                        array_push($payment_list, $sche);
                    } else {
                        $totalOweSum += $sche['amount'];
                        array_push($debtor_list, $sche);
                    }
                }
            }
            array_push($final_list, [
                'payment' => [
                    'class' => $val->class_name . ' ' . $val->arm_name,
                    'paid' => count($payment_list),
                    'amount' => $totalPaidSum
                ],
                'debtors' => [
                    'class' => $val->class_name . ' ' . $val->arm_name,
                    'owing' => count($debtor_list),
                    'amount' => $totalOweSum
                ]
            ]);
        }

        // $class = [];
        foreach ($final_list as $key => $final) {
            array_push($class, $final['payment']['class']);
            array_push($payments, $final['payment']['paid']);
            array_push($amount_paid, $final['payment']['amount']);
            array_push($debtors, $final['debtors']['owing']);
            array_push($amount_owed, $final['debtors']['amount']);
        }
        return response()->json([
            'class' => $class, 'payments' => $payments, 'totalPaidAmount' => $amount_paid,
            'debtors' => $debtors, 'totalOwedAmount' => $amount_owed
        ]);
        /******************
         * get all payment schedule attached to each student
         */

        // $selects = array(
        //     "SUM(bpt.amount_paid) as amount",
        //     "bpn.name",
        //     'cls.class_name',
        //     'cd.arm_name'
        // );

        // $all_report = DB::table('classes as cls')
        //                 ->join('class_descriptions as cd', 'cls.id', 'cd.class_id')
        //                 ->leftJoin('bursary_schedules as bs', 'bs.class_id', 'cls.id')
        //                 ->leftJoin('bursary_payment_names as bpn', 'bpn.id', 'bs.bursary_payment_name_id')
        //                 ->leftJoin('bursary_payment_transactions as bpt', 'bs.id', 'bpt.bursary_schedule_id')
        //                 ->leftJoin('student_registrations as sr', 'sr.user_id', 'bpt.user_id')
        //                 ->selectRaw(implode(',', $selects))
        //                 ->groupByRaw('cls.class_name, cd.arm_name, bpn.name')
        //                 ->where(['bpt.session_term_id' => $ses_term->id, 'bpn.id' => $payname, 'bpt.status' => 'APPROVED'])->get()->toArray();


        // return $all_report;
    }

    /***********************
     * function to get yearly data
     */
    public function getYearDashboardOveriew($id)
    {

        $subschool_id = Cookie::get('current_sub_school');
        $monthlyTotalPaid = [];
        $monthlyTotalOwe = [];
        $sesterms = Session::join('session_terms', 'sessions.id', 'session_terms.session_id')->where('sesname', 'like', "%$id%")->select('session_terms.id')->get()->toArray();


        // $sum = 0;
        // $paycats = BursaryPaymentCategory::all();
        // foreach ($paycats as $key => $pc) {
        //     $sumsch = BursarySchedule::where('sub_school_id', $subschool_id)->whereIn('session_term_id', $sesterms)->where('bursary_payment_category_id', $pc->id)
        //     ->whereHas('paymentname', function (Builder $query) {
        //         $query->where('pay_option', 'COMPULSORY');
        //     })->sum('amount');
        //     $student = StudentRegistration::whereIn('session_term_id', $sesterms)->where('bursary_payment_category_id', $pc->id)->count();

        //     $sum = ($sumsch * $student) + $sum;
        // }

        for ($i = 1; $i < 13; $i++) {

            $date = Carbon::createFromDate($id, $i, 1);

            $from = $date->startOfMonth()->format('Y-m-d');
            $to = $date->endOfMonth()->format('Y-m-d');

            $paid =  BursaryPaymentTransaction::where('status', 'APPROVED')->whereBetween('trans_date', [$from, $to])
                ->whereHas('payschedule', function (Builder $query) use ($subschool_id) {
                    $query->where('sub_school_id', $subschool_id);
                })
                ->sum('amount_paid');
            // $owe =  $sum - $paid;

            array_push($monthlyTotalPaid, $paid);
            // array_push($monthlyTotalOwe, $owe);

        }

        return response()->json(['paidData' => $monthlyTotalPaid, 'oweData' => $monthlyTotalOwe]);
    }

    //function to get a class payment list
    public function classPaymentList(Request $request)
    {
        /*********************
         * all filter variables
         */
        $paynameID = $request->input('filters.paynameID');
        $classID = $request->input('classID');
        $sessionTermID = $request->input('filters.sessionTermID');
        $subschool_id = Cookie::get('current_sub_school');

        /******************
         * get all registered students for the sessionterm
         */

        $lists = StudentRegistration::where([['session_term_id', $sessionTermID]])->whereHas('class_description', function (Builder $query) use ($classID) {
            $classID != "" ? $query->where('class_id', $classID) : "";
        })->with('user', 'class_description.myClass')->get();

        /******************
         * get all payment schedule attached to each student
         */
        $schedules = [];
        $comSum = 0;
        $optSum = 0;
        $totSum = 0;
        foreach ($lists as $key => $list) {
            $schedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['session_term_id', $sessionTermID], ['bursary_payment_category_id', $list->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query) use ($paynameID) {
                $paynameID != "" ? $query->where('id', $paynameID) : "";
            })->where(function ($query) use ($classID) {
                $classID != "" ? $query->where('class_id', $classID) : "";
            })->with('paymentname')->get()->toArray();
            foreach ($schedule as $key => $sche) {
                $sche['admission_no'] = $list->user->user_id;
                $sche['user_id'] = $list->user_id;
                $sche['fname'] = $list->user->fname;
                $sche['lname'] = $list->user->lname;
                $sche['mname'] = $list->user->mname;
                $sche['image'] = $list->user->image;
                $sche['class'] = $list->class_description->myClass->class_name;

                $scheTrans = checkPaid($list->user_id, $sche['id']);
                $sche['amount_paid'] = $scheTrans;

                if ($scheTrans == $sche['amount']) {
                    array_push($schedules, $sche);
                }
            }
        }
        return $schedules;
    }

    //function to get a class debtors list
    public function classDebtorList(Request $request)
    {
        /*********************
         * all filter variables
         */
        $paynameID = $request->input('filters.paynameID');
        $classID = $request->input('classID');
        $sessionTermID = $request->input('filters.sessionTermID');
        $subschool_id = Cookie::get('current_sub_school');

        /******************
         * get all registered students for the sessionterm
         */

        $lists = StudentRegistration::where([['session_term_id', $sessionTermID]])->whereHas('class_description', function (Builder $query) use ($classID) {
            $classID != "" ? $query->where('class_id', $classID) : "";
        })->with('user', 'class_description.myClass')->get();

        /******************
         * get all payment schedule attached to each student
         */
        $schedules = [];
        $comSum = 0;
        $optSum = 0;
        $totSum = 0;
        foreach ($lists as $key => $list) {
            $schedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['session_term_id', $sessionTermID], ['bursary_payment_category_id', $list->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query) use ($paynameID) {
                $paynameID != "" ? $query->where('id', $paynameID) : "";
            })->where(function ($query) use ($classID) {
                $classID != "" ? $query->where('class_id', $classID) : "";
            })->with('paymentname')->get()->toArray();
            foreach ($schedule as $key => $sche) {
                $sche['admission_no'] = $list->user->user_id;
                $sche['user_id'] = $list->user_id;
                $sche['fname'] = $list->user->fname;
                $sche['lname'] = $list->user->lname;
                $sche['mname'] = $list->user->mname;
                $sche['image'] = $list->user->image;
                $sche['class'] = $list->class_description->myClass->class_name;

                $scheTrans = checkPaid($list->user_id, $sche['id']);
                $sche['amount_paid'] = $scheTrans;

                if ($scheTrans < $sche['amount']) {
                    array_push($schedules, $sche);
                }
            }
        }
        return $schedules;
    }

    public function classOverview(Request $request)
    {
        $classID = $request->input('classID');
        $sessionTermID = $request->input('sessionTermID');
        $paynameID = $request->input('paynameID');
        $subschool_id = Cookie::get('current_sub_school');

        // $lists = StudentRegistration::where([['session_term_id', $sessionTermID]])->whereHas('class_description', function (Builder $query) use ($classID) {
        //     $classID != "" ? $query->where('class_id', $classID) : "";
        // })->with('user')->get();

        $lists = StudentRegistration::join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
            ->join('program_class as pc', function ($join) use ($classID) {
                $join->on('pc.id', 'cd.program_class_id');
                $join->where('pc.class_id', $classID);
            })
            ->join('users', 'student_registrations.user_id', 'users.id')
            ->where([['session_term_id', $sessionTermID]])
            ->select('student_registrations.*', 'users.fname', 'users.mname', 'users.lname', 'users.user_id as user_uuid')
            ->get();

        $arrayData = [];
        $sum = 0;
        $sumFulPaid = 0;
        $sumPartPaid = 0;
        $sumOwing = 0;
        $sumFulPaidAmt = 0;
        $sumPartPaidAmt = 0;
        $sumOwingAmt = 0;

        foreach ($lists as $key => $list) {

            $schedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['session_term_id', $sessionTermID], ['bursary_payment_category_id', $list->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query) use ($paynameID) {
                $paynameID != "" ? $query->where('id', $paynameID) : "";
            })->where('class_id', $classID)->get()->toArray();

            foreach ($schedule as $key => $sche) {
                $sum = $sum + $sche['amount'];
            }

            $paid = payHeadPaid($list->user_id, $paynameID, $sessionTermID);
            if ($paid >= 100) {
                $sumFulPaid = $sumFulPaid + 1;
                $paidAmt =  payHeadPaidAmt($list->user_id, $paynameID, $sessionTermID);
                $sumFulPaidAmt = $sumFulPaidAmt + $paidAmt;
            }
            if ($paid > 0 && $paid < 100) {
                $sumPartPaid = $sumPartPaid + 1;
                $paidAmt =  payHeadPaidAmt($list->user_id, $paynameID, $sessionTermID);
                $sumPartPaidAmt = $sumPartPaidAmt + $paidAmt;
            }
            if ($paid == 0) {
                $sumOwing = $sumOwing + 1;
            }
        }

        $class = Classes::where('id', $classID)->first('class_name');
        $Payname = BursaryPaymentName::where('id', $paynameID)->first('name');
        $sessionTerm = getSessionTermDetails($subschool_id, $sessionTermID);
        $arrayData['totalReg'] = count($lists->toArray());
        $arrayData['totalRegAmt'] = $sum;
        $arrayData['sumFulPaid'] = $sumFulPaid;
        $arrayData['sumPartPaid'] = $sumPartPaid;
        $arrayData['sumOwing'] = $sumOwing;
        $arrayData['sumFulPaidAmt'] = $sumFulPaidAmt;
        $arrayData['sumPartPaidAmt'] = $sumPartPaidAmt;
        $arrayData['sumOwingAmt'] =  $sum - ($sumFulPaidAmt + $sumPartPaidAmt);
        $arrayData['Payname'] = $Payname->name;
        $arrayData['sesTerm'] = $sessionTerm->session->sesname . ' ' . $sessionTerm->term->term_name;
        $arrayData['Class'] = $class->class_name;

        return $arrayData;
    }

    public function classOverviewTwo($class_id, $payment_id, $sess_term_id)
    {
        $classID = $class_id;
        $sessionTermID = $sess_term_id;
        $paynameID = $payment_id;
        $subschool_id = Cookie::get('current_sub_school');

        // $lists = StudentRegistration::where([['session_term_id', $sessionTermID]])->whereHas('class_description', function (Builder $query) use ($classID) {
        //     $classID != "" ? $query->where('class_id', $classID) : "";
        // })->with('user')->get();

        $lists = StudentRegistration::join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
            ->join('program_class as pc', function ($join) use ($classID) {
                $join->on('pc.id', 'cd.program_class_id');
                $join->where('pc.class_id', $classID);
            })
            // whereHas('class_description', function (Builder $query) use ($classID) {
            //     $classID != "" ? $query->where('class_id', $classID) : "";
            // })
            ->join('users', 'student_registrations.user_id', 'users.id')
            ->where([['session_term_id', $sessionTermID]])
            ->select('student_registrations.*', 'users.fname', 'users.mname', 'users.lname', 'users.user_id as user_uuid')
            ->get();

        $arrayData = [];
        $sum = 0;
        $sumFulPaid = 0;
        $sumPartPaid = 0;
        $sumOwing = 0;
        $sumFulPaidAmt = 0;
        $sumPartPaidAmt = 0;
        $sumOwingAmt = 0;

        foreach ($lists as $key => $list) {

            $schedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['session_term_id', $sessionTermID], ['bursary_payment_category_id', $list->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query) use ($paynameID) {
                $paynameID != "" ? $query->where('id', $paynameID) : "";
            })->where('class_id', $classID)->get()->toArray();

            foreach ($schedule as $key => $sche) {
                $sum = $sum + $sche['amount'];
            }

            $paid = payHeadPaid($list->user_id, $paynameID, $sessionTermID);
            if ($paid >= 100) {
                $sumFulPaid = $sumFulPaid + 1;
                $paidAmt =  payHeadPaidAmt($list->user_id, $paynameID, $sessionTermID);
                $sumFulPaidAmt = $sumFulPaidAmt + $paidAmt;
            }
            if ($paid > 0 && $paid < 100) {
                $sumPartPaid = $sumPartPaid + 1;
                $paidAmt =  payHeadPaidAmt($list->user_id, $paynameID, $sessionTermID);
                $sumPartPaidAmt = $sumPartPaidAmt + $paidAmt;
            }
            if ($paid == 0) {
                $sumOwing = $sumOwing + 1;
            }
        }

        $class = Classes::where('id', $classID)->first('class_name');
        $Payname = BursaryPaymentName::where('id', $paynameID)->first('name');
        $sessionTerm = getSessionTermDetails($subschool_id, $sessionTermID);
        $arrayData['totalReg'] = count($lists->toArray());
        $arrayData['totalRegAmt'] = $sum;
        $arrayData['sumFulPaid'] = $sumFulPaid;
        $arrayData['sumPartPaid'] = $sumPartPaid;
        $arrayData['sumOwing'] = $sumOwing;
        $arrayData['sumFulPaidAmt'] = $sumFulPaidAmt;
        $arrayData['sumPartPaidAmt'] = $sumPartPaidAmt;
        $arrayData['sumOwingAmt'] =  $sum - ($sumFulPaidAmt + $sumPartPaidAmt);
        $arrayData['Payname'] = $Payname->name;
        $arrayData['sesTerm'] = $sessionTerm->session->sesname . ' ' . $sessionTerm->term->term_name;
        $arrayData['Class'] = $class->class_name;

        return $arrayData;
    }
    /**
     * Function to print excel payment list
     */
    public function paymentListExcel(Request $request)
    {

        /*********************
         * all filter variables
         */
        $student = $request->input('filters.student');
        $gender = $request->input('filters.gender');
        $paynameID = $request->input('filters.paynameID');
        $classID = $request->input('filters.classID');
        $classDescID = $request->input('filters.classDescID');
        $divisionID = $request->input('filters.divisionID');
        $sessionTermID = $request->input('filters.sessionTermID');
        $subschool_id = Cookie::get('current_sub_school');
        $subschoolname = SubSchool::where('id', $subschool_id)->first()->sub_sch_name;
        $sessionTerm = getSessionTermDetails($subschool_id, $sessionTermID);
        $payname = BursaryPaymentName::where('id', $paynameID)->first('name');
        $class = Classes::where('id', $classID)->first('class_name');
        $class_desc = ClassDescription::where('id', $classDescID)->first('arm_name');
        $class_desc_name = $class->class_name . ' ' . $class_desc->arm_name;


        /******************
         * get all registered students for the sessionterm
         */

        $lists = StudentRegistration::where([['session_term_id', $sessionTermID]])
            ->join('users as u', 'u.id', 'student_registrations.user_id')
            ->join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
            // ->join('classes as c', 'c.id', '=', 'cd.class_id')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            ->join('divisions as d', 'c.division_id', '=', 'd.id')
            ->where(function ($query) use ($classDescID, $student, $divisionID, $gender) {
                $student != "" ? $query->where('u.fname', 'like', "%{$student}%")->orWhere('u.mname', 'like', "%{$student}%")->orWhere('u.lname', 'like', "%{$student}%") : "";
                $classDescID != "" ? $query->where('cd.id', $classDescID) : "";
                $divisionID != "" ? $query->where('d.id', $divisionID) : "";
                $gender != "" ? $query->where('u.sex', $gender) : "";
            })
            ->select('u.id as uuid', 'u.user_id as uid', 'u.fname', 'u.mname', 'u.lname', 'u.image', 'student_registrations.bursary_payment_category_id', 'c.class_name')
            ->get();

        /******************
         * get all payment schedule attached to each student
         */
        $schedules = [];
        $comSum = 0;
        $optSum = 0;
        $totSum = 0;
        foreach ($lists as $key => $list) {
            $schedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['session_term_id', $sessionTermID], ['bursary_payment_category_id', $list->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query) use ($paynameID) {
                $paynameID != "" ? $query->where('id', $paynameID) : "";
            })->where(function ($query) use ($classID) {
                $classID != "" ? $query->where('class_id', $classID) : "";
            })->with('paymentname')->get()->toArray();

            foreach ($schedule as $key => $sche) {
                $sche['admission_no'] = $list->uid;
                $sche['user_id'] = $list->uid;
                $sche['fname'] = $list->fname;
                $sche['lname'] = $list->lname;
                $sche['mname'] = $list->mname;
                $sche['image'] = $list->image;
                $sche['class'] = $list->class_name;

                $scheTrans = checkPaid($list->uuid, $sche['id']);
                $sche['amount_paid'] = $scheTrans;

                if ($scheTrans > 0) {
                    array_push($schedules, $sche);
                    if ($sche['paymentname']['pay_option'] == 'COMPULSORY') {
                        $comSum = $comSum + $sche['amount_paid'];
                    }
                    if ($sche['paymentname']['pay_option'] == 'OPTIONAL') {
                        $optSum = $optSum + $sche['amount_paid'];
                    }

                    $totSum = $optSum + $comSum;
                }
            }
        }

        $schedule_count = count($schedules);                   //  get the count/ number of students that registered for the subject and selected class
        $row_number = ($schedule_count + 7) - 1;


        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword($subschoolname);

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator($subschoolname . ' ' . $sessionTerm->session->sesname . ' ' . $sessionTerm->term->term_name)
            ->setTitle($subschoolname . ' ' . $sessionTerm->session->sesname . ' ' . $sessionTerm->term->term_name)
            ->setSubject("Payment List")
            ->setManager("8ukkjkii")
            ->setDescription("Generated" . $subschoolname . ' ' . $sessionTerm->session->sesname . ' ' . $sessionTerm->term->term_name . ' Payment List')
            ->setKeywords("office 2007 openxml " . $sessionTerm->session->sesname . ' ' . $sessionTerm->term->term_name . " Result ")
            ->setCategory("Payment List");


        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:G6', $subschoolname);     //  protect cell A1 to G10 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $sheet->getColumnDimension('M')->setVisible(false);    // Hide column M (this holds the values of preogramme id, class Id, subschool title, file type, session term Id, category, type, subject id and user Id)
        $sheet->getColumnDimension('N')->setVisible(false);    // Hide column N (this holds the values of Course registration id)


        // Array containing different fomatting for cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];

        $sheet->mergeCells('A1:G1');

        $sheet->getStyle('A1:G1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to G1
        $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to G1
        $sheet->getStyle('A1:G1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to G1
        $sheet->getStyle('A1:G4')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to G8

        $sheet->getRowDimension('1')->setRowHeight(20);                                 //  set row height for row 1                                                //  merge cells A1 to F1
        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('A1', 'Payment List For ' . $subschoolname . ' ' . $sessionTerm->session->sesname . ' ' . $sessionTerm->term->term_name);
        $sheet->mergeCells('A2:G2');                                                //  merge cells A2 to G2
        $sheet->setCellValue('A2', 'Payment Name ' . $payname->name);          //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:G3');                                                //  mege cells A3 to G3
        $sheet->setCellValue('A3', 'Session Term  :- ' . $sessionTerm->session->sesname . ' ' . $sessionTerm->term->term_name);                     //  set non editable data to merged cells starting from cell A3
        $sheet->mergeCells('A4:G4');                                                //  merge cells A4 to G4
        $sheet->setCellValue('A4', 'Class:- ' . $class_desc_name);                     //  set non editable data to merged cells starting from cell A4                                        //  set cell A10 to hold serial number header
        $sheet->getColumnDimension('A')->setWidth(4);                               //  set column width for column A

        // auto generate serial numbers and fill into column A, starting from cell A11
        $number = 0;
        for ($cell = 7; $cell <= $row_number; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }

        //  auto fill student Details to appropriate column
        for ($cell = 0; $cell <= ($schedule_count - 1); $cell++) {
            $sheet->setCellValue('B' . ($cell + 7), $schedules[$cell]['user_id']);     //  auto fill student ID starting from column B
            $sheet->setCellValue('C' . ($cell + 7), $schedules[$cell]['fname']);       //  auto fill student Firstname starting from column C
            $sheet->setCellValue('D' . ($cell + 7), $schedules[$cell]['lname']);       //  auto fill student lastname starting from column D
            $sheet->setCellValue('E' . ($cell + 7), $schedules[$cell]['mname']);       //  auto fill student middlename starting from column E
            $sheet->setCellValue('F' . ($cell + 7), $schedules[$cell]['class'] . ' ' . $schedules[$cell]['paymentname']['name']);         //  auto fill student sex starting from column F
            $sheet->setCellValue('G' . ($cell + 7), number_format($schedules[$cell]['amount_paid'], 2));         //  auto fill student sex starting from column G
            $sheet->setCellValue('H' . ($cell + 7), $schedules[$cell]['amount_paid'] < $schedules[$cell]['amount'] ? 'INCOMPLETE' : 'COMPLETED');         //  auto fill student sex starting from column H
        }

        $sheet->setCellValue('B6', 'Student ID');           //  set cell B11 to non editable header (Student ID)
        $sheet->getColumnDimension('B')->setWidth(33);       //  set column width for column B
        $sheet->setCellValue('C6', 'First Name');           //  set cell C11 to non editable header (First Name)
        $sheet->getColumnDimension('C')->setWidth(30);       //  set column width for column C
        $sheet->setCellValue('D6', 'Last Name');            //  set cell D11 to non editable header (Last Name)
        $sheet->getColumnDimension('D')->setWidth(30);       //  set column width for column D
        $sheet->setCellValue('E6', 'Middle Name');          //  set cell E11 to non editable header (Middle Name)
        $sheet->getColumnDimension('E')->setWidth(30);       //  set column width for column E
        $sheet->setCellValue('F6', 'Payment Details');                  //  set cell F11 to non editable header (Payment Details)
        $sheet->getColumnDimension('F')->setWidth(30);        //  set column width for column F
        $sheet->setCellValue('G6', 'Amount Paid (NGN)');                  //  set cell F11 to non editable header (Amount Paid)
        $sheet->getColumnDimension('G')->setWidth(25);        //  set column width for column G
        $sheet->setCellValue('H6', 'Payment Status');                  //  set cell F11 to non editable header (Amount Paid)
        $sheet->getColumnDimension('H')->setWidth(25);        //  set column width for column G



        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }



    /**
     * Function to print excel debtors list
     */
    public function debtorListExcel(Request $request)
    {

        /*********************
         * all filter variables
         */
        $student = $request->input('filters.student');
        $gender = $request->input('filters.gender');
        $paynameID = $request->input('filters.paynameID');
        $classID = $request->input('filters.classID');
        $classDescID = $request->input('filters.classDescID');
        $divisionID = $request->input('filters.divisionID');
        $sessionTermID = $request->input('filters.sessionTermID');
        $subschool_id = Cookie::get('current_sub_school');
        $subschoolname = SubSchool::where('id', $subschool_id)->first()->sub_sch_name;
        $sessionTerm = getSessionTermDetails($subschool_id, $sessionTermID);
        $payname = BursaryPaymentName::where('id', $paynameID)->first('name');
        $class = Classes::where('id', $classID)->first('class_name');
        $class_desc = ClassDescription::where('id', $classDescID)->first('arm_name');
        $class_desc_name = $class->class_name . ' ' . $class_desc->arm_name;


        /******************
         * get all registered students for the sessionterm
         */

        $lists = StudentRegistration::where([['session_term_id', $sessionTermID]])
            ->join('users as u', 'u.id', 'student_registrations.user_id')
            ->join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
            // ->join('classes as c', 'c.id', '=', 'cd.class_id')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            ->join('divisions as d', 'c.division_id', '=', 'd.id')
            ->where(function ($query) use ($classDescID, $student, $divisionID, $gender) {
                $student != "" ? $query->where('u.fname', 'like', "%{$student}%")->orWhere('u.mname', 'like', "%{$student}%")->orWhere('u.lname', 'like', "%{$student}%") : "";
                $classDescID != "" ? $query->where('cd.id', $classDescID) : "";
                $divisionID != "" ? $query->where('d.id', $divisionID) : "";
                $gender != "" ? $query->where('u.sex', $gender) : "";
            })
            ->select('u.id as uuid', 'u.user_id as uid', 'u.fname', 'u.mname', 'u.lname', 'u.image', 'student_registrations.bursary_payment_category_id', 'c.class_name')
            ->get();

        /******************
         * get all payment schedule attached to each student
         */
        $schedules = [];
        foreach ($lists as $key => $list) {
            $schedule = BursarySchedule::where([['sub_school_id', $subschool_id], ['session_term_id', $sessionTermID], ['bursary_payment_category_id', $list->bursary_payment_category_id]])->whereHas('paymentname', function (Builder $query) use ($paynameID) {
                $paynameID != "" ? $query->where('id', $paynameID) : "";
            })->where(function ($query) use ($classID) {
                $classID != "" ? $query->where('class_id', $classID) : "";
            })->with('paymentname')->get()->toArray();

            foreach ($schedule as $key => $sche) {
                $sche['admission_no'] = $list->uid;
                $sche['user_id'] = $list->uid;
                $sche['fname'] = $list->fname;
                $sche['lname'] = $list->lname;
                $sche['mname'] = $list->mname;
                $sche['image'] = $list->image;
                $sche['class'] = $list->class_name;

                $scheTrans = checkPaid($list->uuid, $sche['id']);
                $sche['ammount_paid'] = $scheTrans;
                // dd($scheTrans);

                if ($scheTrans < $sche['amount']) {
                    array_push($schedules, $sche);
                }
            }
        }

        $schedule_count = count($schedules);                   //  get the count/ number of students that registered for the subject and selected class
        $row_number = ($schedule_count + 7) - 1;


        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword($subschoolname);

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator($subschoolname . ' ' . $sessionTerm->session->sesname . ' ' . $sessionTerm->term->term_name)
            ->setTitle($subschoolname . ' ' . $sessionTerm->session->sesname . ' ' . $sessionTerm->term->term_name)
            ->setSubject("Payment List")
            ->setManager("8ukkjkii")
            ->setDescription("Generated" . $subschoolname . ' ' . $sessionTerm->session->sesname . ' ' . $sessionTerm->term->term_name . ' Payment List')
            ->setKeywords("office 2007 openxml " . $sessionTerm->session->sesname . ' ' . $sessionTerm->term->term_name . " Result ")
            ->setCategory("Payment List");


        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:G6', $subschoolname);     //  protect cell A1 to G10 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $sheet->getColumnDimension('M')->setVisible(false);    // Hide column M (this holds the values of preogramme id, class Id, subschool title, file type, session term Id, category, type, subject id and user Id)
        $sheet->getColumnDimension('N')->setVisible(false);    // Hide column N (this holds the values of Course registration id)


        // Array containing different fomatting for cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];

        $sheet->mergeCells('A1:G1');

        $sheet->getStyle('A1:G1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to G1
        $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to G1
        $sheet->getStyle('A1:G1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to G1
        $sheet->getStyle('A1:G4')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to G8

        $sheet->getRowDimension('1')->setRowHeight(20);                                 //  set row height for row 1                                                //  merge cells A1 to F1
        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('A1', 'Debtors List For ' . $subschoolname . ' ' . $sessionTerm->session->sesname . ' ' . $sessionTerm->term->term_name);
        $sheet->mergeCells('A2:G2');                                                //  merge cells A2 to G2
        $sheet->setCellValue('A2', 'Payment Name ' . $payname->name);          //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:G3');                                                //  mege cells A3 to G3
        $sheet->setCellValue('A3', 'Session Term  :- ' . $sessionTerm->session->sesname . ' ' . $sessionTerm->term->term_name);                     //  set non editable data to merged cells starting from cell A3
        $sheet->mergeCells('A4:G4');                                                //  merge cells A4 to G4
        $sheet->setCellValue('A4', 'Class:- ' . $class_desc_name);                     //  set non editable data to merged cells starting from cell A4                                        //  set cell A10 to hold serial number header
        $sheet->getColumnDimension('A')->setWidth(4);                               //  set column width for column A

        // auto generate serial numbers and fill into column A, starting from cell A11
        $number = 0;
        for ($cell = 7; $cell <= $row_number; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }

        //  auto fill student Details to appropriate column
        for ($cell = 0; $cell <= ($schedule_count - 1); $cell++) {
            $sheet->setCellValue('B' . ($cell + 7), $schedules[$cell]['user_id']);     //  auto fill student ID starting from column B
            $sheet->setCellValue('C' . ($cell + 7), $schedules[$cell]['fname']);       //  auto fill student Firstname starting from column C
            $sheet->setCellValue('D' . ($cell + 7), $schedules[$cell]['lname']);       //  auto fill student lastname starting from column D
            $sheet->setCellValue('E' . ($cell + 7), $schedules[$cell]['mname']);       //  auto fill student middlename starting from column E
            $sheet->setCellValue('F' . ($cell + 7), $schedules[$cell]['class'] . ' ' . $schedules[$cell]['paymentname']['name']);         //  auto fill student sex starting from column F
            $sheet->setCellValue('G' . ($cell + 7), $schedules[$cell]['ammount_paid'] > 0 ? number_format($schedules[$cell]['ammount_paid'], 2) : 'NOT PAID');           //  auto fill student sex starting from column G
        }

        $sheet->setCellValue('B6', 'Student ID');           //  set cell B11 to non editable header (Student ID)
        $sheet->getColumnDimension('B')->setWidth(33);       //  set column width for column B
        $sheet->setCellValue('C6', 'First Name');           //  set cell C11 to non editable header (First Name)
        $sheet->getColumnDimension('C')->setWidth(30);       //  set column width for column C
        $sheet->setCellValue('D6', 'Last Name');            //  set cell D11 to non editable header (Last Name)
        $sheet->getColumnDimension('D')->setWidth(30);       //  set column width for column D
        $sheet->setCellValue('E6', 'Middle Name');          //  set cell E11 to non editable header (Middle Name)
        $sheet->getColumnDimension('E')->setWidth(30);       //  set column width for column E
        $sheet->setCellValue('F6', 'Payment Details');                  //  set cell F11 to non editable header (Payment Details)
        $sheet->getColumnDimension('F')->setWidth(30);        //  set column width for column F
        $sheet->setCellValue('G6', 'Payment Status');                  //  set cell F11 to non editable header (Amount Paid)
        $sheet->getColumnDimension('G')->setWidth(25);        //  set column width for column G



        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }

    //change pay schedules
    public function changeSchedule(Request $request)
    {
        $schedules = DB::table('bursary_schedules as bs')
            ->join('bursary_payment_names as bn', 'bs.bursary_payment_name_id', 'bn.id')
            ->select('bs.*', 'bn.name')
            ->where([
                'bs.class_id' => $request->class_id, 'bs.session_term_id' => $request->session_term_id,
                'bs.bursary_payment_category_id' => $request->bursary_payment_category_id,
                'bs.sub_school_id' => $request->sub_school_id,
                'bn.status' => 'active',
                'bs.status' => 'active'
            ])
            ->get();
        return $schedules;
    }

    //change schedule on bursary transaction table
    public function saveChangedSchedule(Request $request)
    {
        $transaction = BursaryPaymentTransaction::findOrFail($request->transaction['id']);

        if ($transaction) {

            $newschedule = DB::table('bursary_schedules as bs')
                ->join('bursary_payment_names as bn', 'bs.bursary_payment_name_id', 'bn.id')
                ->select('bn.name')
                ->where('bs.id', $request->sch_id)
                ->first();

            $user = User::findOrFail($request->transaction['user_id']);

            $transaction->update([
                'bursary_schedule_id' => $request->sch_id,
                'session_term_id' => $request->input('transaction.session_term_id')
            ]);

            activity()
                ->performedOn($transaction)
                ->withProperties([
                    'old schedule' => $request->transaction['name'],
                    'new schedule id' => $newschedule->name,
                    'Amount paid' => $request->transaction['amount_paid']
                ])
                ->log('Changed a payment schedule for' . ' ' . $user->lname . ' ' . $user->fname);
        }

        return true;
    }


    public function studentRegistrationCategory(request $request)
    {
        $payment_category_analytics = [];
        $subschool_id = Cookie::get('current_sub_school');
        $ses_term_id = getActiveTerm($subschool_id)->id;

        $bursary_payment_categories = BursaryPaymentCategory::select('*')->get()->toArray();

        foreach ($bursary_payment_categories as $key => $value) {
            $bpc_id = $value['id'];
            $st_reg_count = StudentRegistration::where([
                'session_term_id' => $ses_term_id,
                'bursary_payment_category_id' => $bpc_id
            ])->count();
            $payment_category_analytics[] = ["name" => $value["name"], "total_num" => (int) $st_reg_count];
        }
        return $payment_category_analytics;
    }
}
