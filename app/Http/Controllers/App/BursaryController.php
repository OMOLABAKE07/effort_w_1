<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Tenant\Bursary\BursaryPaymentName;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\Tenant\Bursary\BursarySchedule;
use App\Tenant\Bursary\BursarySettlement;
use App\Tenant\Bursary\BursaySettlement;
use App\Tenant\BursaryInvoice;
use App\Tenant\Classes;
use App\Tenant\Programme;
use App\Tenant\SessionTerm;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use App\Tenant\User;
use App\TenantGateway;
use Facade\Ignition\QueryRecorder\Query;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;


class BursaryController extends Controller
{


    public function bursary()
    {
        return Inertia::render('App/Bursary/Index');
    }

    //function to render pay info page
    public function payment_info()
    {
        return Inertia::render('App/Bursary/PayInfo/Index');
    }

    public function showSetup()
    {
        return Inertia::render('App/Bursary/BursarySetup/Index');
    }

    public function config()
    {
        return Inertia::render('App/Bursary/BursarySetup/BursarySettings/Index');
    }

    public function class_ledger()
    {
        return Inertia::render('App/Bursary/NewPaymentList/ClassLedger');
    }

    //function to render pay history page
    public function payment_history(Request $request, $id = null)
    {
        $type = '';

        if ($request->has('type')) {
            $type = $request->type;
        }

        if ($id == null) {
            $id = Auth::user()->id;
        } else {
            $id = $id;
        }

        return Inertia::render('App/Bursary/PayHistory/Index', ['id' => $id, 'type' => $type]);
    }

    //function to render pay overview page
    public function payment_overview()
    {
        return Inertia::render('App/Bursary/PayOverview/Index');
    }

    //function to render pay list page
    public function payment_list()
    {
        return Inertia::render('App/Bursary/PayList/Index');
    }

    //function to render class payment list page **(**&*&*&*(**))
    public function studentPay()
    {
        return Inertia::render('App/Bursary/NewPaymentList/StudentPay');
    }


    public function newPaymentList()
    {
        return Inertia::render('App/Bursary/NewPaymentList/ClassPayment');
    }

    //function to render debtors list page
    public function debtor_list()
    {
        return Inertia::render('App/Bursary/DebtorList/Index');
    }

    //function to render Online Transaction page
    public function onlineTransaction()
    {
        return Inertia::render('App/Bursary/OnlineTransactions/Index');
    }
    public function onlineTransaction2($user_id = null)
    {
        return Inertia::render('App/Bursary/OnlineTransactions2/Index', ['userId' => $user_id]);
    }

    public function settlements()
    {
        return Inertia::render('App/Bursary/Settlements/Index');
    }

    public function settlements2()
    {
        return Inertia::render('App/Bursary/Settlements2/Index');
    }

    //function to render pay schedule page
    public function pay_schedule($sessTerm = null, $payCatId = null)
    {
        return Inertia::render('App/Bursary/PaySchedule/Index', ['sessTerm' => $sessTerm, 'payCategoryId' => $payCatId]);
    }

    //function to render edit payment page
    public function pay_edit()
    {
        return Inertia::render('App/Bursary/EditPay/Index');
    }

    //function to render cash payment page
    public function pay_cash($studentId = null)
    {
        return Inertia::render('App/Bursary/CashPay/Index', ['studentId' => $studentId]);
    }

    //function to render revenue amount page
    public function RevenueAmount()
    {
        return Inertia::render('App/Bursary/RevenueAmount/Index');
    }


    //function to render settlement reconciliation page
    public function SettlementReconciliation()
    {
        return Inertia::render('App/Bursary/SettlementReconciliation/Index');
    }
    public function paymentType(Request $request)
    {
        $paymentType = BursaryPaymentName::where([
            ['status', 'active']
        ])->select("bursary_payment_names.pay_option")->distinct()->get();

        return $paymentType;
    }

    public function newClassPayment(Request $request)
    {
        // dd($request->all());

        $subschool_id = Cookie::get('current_sub_school');
        $burActiveSesTerm = getActiveBursarySesTerm($subschool_id)->value;
        $activeseesTerm = getActiveTerm($subschool_id)->id;
        $classDescID = $request->filters['classDescId'];
        $progId = $request->filters['progId'];
        $subschool_details = $request->get('sub_sch_name');
        $searchData = $request->input('filters.searchData');
        $paymentStatus = $request->input('filters.paymentStatus');
        $activesessionTermID = $request['filters']['activesessionTermID'];




        $classes = DB::table('class_descriptions as cd')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            ->join('divisions as d', 'c.division_id', '=', 'd.id')
            ->select('cd.id as class_description_id', 'c.class_name', 'cd.arm_name')
            ->where(['d.sub_school_id' => $subschool_id, 'cd.id' => $classDescID])->orderBy('c.class_name')->first();


        $query = StudentRegistration::with('user')
            ->join('users', 'users.id', 'student_registrations.user_id')
            ->select('student_registrations.user_id')
            ->groupBy('student_registrations.user_id')
            ->where('programme_id', $progId)
            ->where('class_description_id', $classDescID)
            ->where('session_term_id', $activeseesTerm)
            ->orderBy('users.lname', 'ASC')
            ->orderBy('users.fname', 'ASC')
            ->orderBy('users.mname', 'ASC');

        if (!is_null($request->user_id)) {
            $query = StudentRegistration::with('user')
                ->join('users', 'users.id', 'student_registrations.user_id')
                ->select('student_registrations.user_id')
                ->groupBy('student_registrations.user_id')
                // ->where('programme_id', $progId)
                // ->where('class_description_id', $classDescID)
                ->orderBy('users.lname', 'ASC')
                ->orderBy('users.fname', 'ASC')
                ->orderBy('users.mname', 'ASC')
                ->where('users.id', $request->user_id);
            // dd($query->get());
        }



        // if (!is_null($searchData)) {
        //     $query->where('fname', 'like', "%{$searchData}%")
        //         ->orWhere('lname', 'like', "%{$searchData}%")
        //         ->orWhere('mname', 'like', "%{$searchData}%")
        //         ->orWhere('users.user_id', 'like', "%{$searchData}%")
        //         ->orWhere('email', 'like', "%{$searchData}%");
        // }

        // Execute the query and retrieve results
        $student_registration = $query->paginate(30);

        foreach ($student_registration as $key => $stu_reg) {
            $compulsory_invoice = BursaryInvoice::whereHas('scheduleInfo.paymentname', function ($q) {
                $q->where('pay_option', 'COMPULSORY');
            })
                ->where('user_id', $stu_reg['user_id']);

            if (!empty($activesessionTermID)) {
                $compulsory_invoice->where('session_term_id', $burActiveSesTerm);
            }

            $optional_invoice = BursaryInvoice::whereHas('scheduleInfo.paymentname', function ($q) {
                $q->where('pay_option', 'OPTIONAL');
            })
                ->where('user_id', $stu_reg['user_id']);

            if (!empty($activesessionTermID)) {
                $optional_invoice->where('session_term_id', $burActiveSesTerm);
            }
            $student_registration[$key]['total_compulsory'] = $compulsory_invoice->sum('schedule_amount');
            $student_registration[$key]['total_optional'] = $optional_invoice->sum('schedule_amount');
            $student_registration[$key]['total_payable'] = $optional_invoice->sum('schedule_amount') + $compulsory_invoice->sum('schedule_amount');
            $student_registration[$key]['total_balance'] = $optional_invoice->sum('balance') + $compulsory_invoice->sum('balance');
            $student_registration[$key]['total_paid'] = $optional_invoice->sum('paid_amount') + $compulsory_invoice->sum('paid_amount');
        }
        $student = $student_registration->toArray();

        if (!is_null($paymentStatus)) {
            if ($request->input('filters.paymentStatus') == 'owing') {

                $student = ["data" => $student_registration->filter(function ($student) {
                    return $student['total_balance'] > 0;
                })->values()->toArray()];
            }

            if ($request->input('filters.paymentStatus') == 'cleared') {
                // Filter those who have cleared their payments
                $student = ["data" => $student_registration->filter(function ($student) {
                    return $student['total_balance'] == 0;
                })->values()->toArray()];
            }
        }

        $subschool_details = SubSchool::where('id', $subschool_id)->first();
        return response()->json(
            [
                'students' => $student,
                'subschool_details' => $subschool_details->sub_sch_name,
                'class_name' =>  $classes->class_name,
                'arm_name' => $classes->arm_name,
            ]
        );
    }

    // ----------------------------------------------------------
    // Funtion to generate Class Ledger Excel.              //
    //-----------------------------------------------------------
    public function generateExcel(Request $request)
    {
        $subschool_id = Cookie::get('current_sub_school');
        $burActiveSesTerm = getActiveBursarySesTerm($subschool_id)->value;
        $activeseesTerm = getActiveTerm($subschool_id)->id;
        $sessTerm = getActiveTerm($subschool_id)->term_name;
        $classDescID = $request->filters['classDescId'];
        $progId = $request->filters['progId'];
        $subschool_details = $request->get('sub_sch_name');
        $searchData = $request->input('filters.searchData');
        $paymentStatus = $request->input('filters.paymentStatus');
        $activesessionTermID = $request['filters']['activesessionTermID'];


        $classes = DB::table('class_descriptions as cd')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            ->join('divisions as d', 'c.division_id', '=', 'd.id')
            ->select('cd.id as class_description_id', 'c.class_name', 'cd.arm_name')
            ->where(['d.sub_school_id' => $subschool_id, 'cd.id' => $classDescID])->orderBy('c.class_name')->first();



        $student_registration =
            StudentRegistration::with('user')
            ->join('users', 'users.id', 'student_registrations.user_id')
            ->select('student_registrations.user_id', 'users.fname', 'users.lname', 'users.mname')
            ->groupBy('student_registrations.user_id')
            ->where('programme_id', $progId)
            ->where('class_description_id', $classDescID)
            ->where('session_term_id', $activeseesTerm)
            ->orderBy('users.lname', 'ASC')
            ->orderBy('users.fname', 'ASC')
            ->orderBy('users.mname', 'ASC');

        if (!is_null($searchData)) {
            $student_registration->where(function ($query) use ($searchData) {
                $query->where('fname', 'like', "%{$searchData}%")
                    ->orWhere('lname', 'like', "%{$searchData}%")
                    ->orWhere('mname', 'like', "%{$searchData}%")
                    ->orWhere('users.user_id', 'like', "%{$searchData}%")
                    ->orWhere('email', 'like', "%{$searchData}%");
            });
        }

        $student_registration = $student_registration->get(); // Execute the query and retrieve results

        // dd($student_registration);


        foreach ($student_registration as $key => $stu_reg) {
            $compulsory_invoice = BursaryInvoice::whereHas('scheduleInfo.paymentname', function ($q) {
                $q->where('pay_option', 'COMPULSORY');
            })
                ->where('user_id', $stu_reg->user_id); // Use arrow notation to access property

            if (!empty($activesessionTermID)) {
                $compulsory_invoice->where('session_term_id', $burActiveSesTerm);
            }

            $optional_invoice = BursaryInvoice::whereHas('scheduleInfo.paymentname', function ($q) {
                $q->where('pay_option', 'OPTIONAL');
            })
                ->where('user_id', $stu_reg->user_id); // Use arrow notation to access property

            if (!empty($activesessionTermID)) {
                $optional_invoice->where('session_term_id', $burActiveSesTerm);
            }

            $student_registration[$key]->total_compulsory = $compulsory_invoice->sum('schedule_amount');
            $student_registration[$key]->total_optional = $optional_invoice->sum('schedule_amount');
            $student_registration[$key]->total_payable = $optional_invoice->sum('schedule_amount') + $compulsory_invoice->sum('schedule_amount');
            $student_registration[$key]->total_balance = $optional_invoice->sum('balance') + $compulsory_invoice->sum('balance');
            $student_registration[$key]->total_paid = $optional_invoice->sum('paid_amount') + $compulsory_invoice->sum('paid_amount');
        }

        $subschool_details = SubSchool::where('id', $subschool_id)->first()->sub_sch_name;

        // Create the spreadsheet
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        // Set workbook security
        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword($subschool_details);

        // Set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator($subschool_details)
            ->setTitle($subschool_details)
            ->setSubject("Class Ledger")
            ->setManager("8ukkjkii")
            ->setDescription("Generated Class Ledger")
            ->setKeywords("office 2007 openxml Result ")
            ->setCategory("Class Ledger");

        // Get active sheet
        $sheet = $spreadsheet->getActiveSheet();

        // Set protection for cells
        $sheet->protectCells('A1:G6', $subschool_details);
        $sheet->getProtection()->setSheet(true);

        // Hide columns
        $sheet->getColumnDimension('M')->setVisible(false);
        $sheet->getColumnDimension('N')->setVisible(false);

        // Merge cells and set styles
        $sheet->mergeCells('A1:G1');
        $sheet->getStyle('A1:G1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
        $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('A1:G1')->getFill()->getStartColor()->setARGB('FF0000');
        $sheet->getStyle('A1:G4')->getAlignment()->setWrapText(true);
        $sheet->getRowDimension('1')->setRowHeight(20);

        // Set non-editable data
        $sheet->setCellValue('A1', 'Payment List For ' . $subschool_details);
        $sheet->mergeCells('A2:G2');
        $sheet->setCellValue('A2', 'Payment Name');
        $sheet->mergeCells('A3:G3');
        $sheet->setCellValue('A3', 'Session Term  :- ' . $sessTerm);
        $sheet->mergeCells('A4:G4');
        $sheet->setCellValue('A4', 'Class:- ' . $classes->class_name);
        $sheet->getColumnDimension('A')->setWidth(4);

        // Auto generate serial numbers
        $number = 0;
        for ($cell = 7; $cell <= count($student_registration) + 7; $cell++) {
            $sheet->setCellValue('A' . $cell, ++$number);
        }

        // Auto fill student details

        // dd($student_registration);
        foreach ($student_registration as $key => $stu_reg) {
            $fullName =  $stu_reg->fname . ' ' . $stu_reg->lname . ' ' . $stu_reg->mname;
            $sheet->setCellValue('B' . ($key + 7), $fullName);
            $sheet->setCellValue('C' . ($key + 7), number_format($stu_reg->total_compulsory));
            $sheet->setCellValue('D' . ($key + 7), number_format($stu_reg->total_optional));
            $sheet->setCellValue('E' . ($key + 7), number_format($stu_reg->total_payable));
            $sheet->setCellValue('F' . ($key + 7), number_format($stu_reg->total_paid, 2));
            $sheet->setCellValue('G' . ($key + 7), number_format($stu_reg->total_balance));
        }

        // Set headers and column widths
        $sheet->setCellValue('B6', 'Student Name');
        $sheet->getColumnDimension('B')->setWidth(33);
        $sheet->setCellValue('C6', 'Total Compulsory Bill (NGN)');
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->setCellValue('D6', 'Total Optional Bill (NGN)');
        $sheet->getColumnDimension('D')->setWidth(30);
        $sheet->setCellValue('E6', 'Total Payable (NGN)');
        $sheet->getColumnDimension('E')->setWidth(30);
        $sheet->setCellValue('F6', 'Total Paid (NGN)');
        $sheet->getColumnDimension('F')->setWidth(30);
        $sheet->setCellValue('G6', 'Balance (NGN)');
        $sheet->getColumnDimension('G')->setWidth(25);

        // Instantiate the writer class
        $writer = new Xlsx($spreadsheet);

        // Set headers for download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=payment_list.xlsx');
        header('Cache-Control: max-age=0');

        // Return spreadsheet to the client side for download
        return $writer->save('php://output');
    }


    public function getClassesForClassLedger(Request $request)
    {
        $subschool_id = Cookie::get('current_sub_school');

        $classes = DB::table('class_descriptions as cd')
            // ->join('classes as c', 'c.id', '=', 'cd.class_id')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            ->join('divisions as d', 'c.division_id', '=', 'd.id')
            ->select('cd.id as class_description_id', 'c.class_name', 'cd.arm_name')
            ->where('d.sub_school_id', $subschool_id)
            ->orderBy('c.class_name')
            ->get();

        return response()->json(['classes' => $classes]);
    }

    public function getProgrammesForClassLedger(Request $request)
    {
        $subschool_id = Cookie::get('current_sub_school');

        $programme = Programme::join('divisions as d', 'programmes.division_id', '=', 'd.id')
            ->select('programmes.*')
            ->where('d.sub_school_id', $subschool_id)
            ->get();


        return response()->json(['programmes' => $programme]);
    }


    public function fetchModalData(Request $request)
    {
        $user_id = $request->user_id;
        $subschid = Cookie::get('current_sub_school');
        $burActiveSesTerm = getActiveBursarySesTerm($subschid);
        $sesterm = getAllSesTerm($subschid);

        $class_ledger = DB::table('bursary_invoices as bur')
            ->join('bursary_schedules as bsc', 'bur.bursary_schedule_id', 'bsc.id')
            ->join('bursary_payment_names as bpn', 'bsc.bursary_payment_name_id', 'bpn.id')
            ->join('session_terms as sest', 'sest.id', "bur.session_term_id")
            ->join('sessions as sess', 'sess.id', 'sest.session_id')
            ->join('terms', 'terms.id', 'sest.term_id')
            ->select(
                'bur.id as invoice_id',
                'bpn.name as payment_item',
                'bur.id',
                'bur.schedule_amount as sched_amount',
                'bur.paid_amount as amount_paid',
                'bur.balance as balance_amount',
                'sess.sesname as session_name',
                'terms.term_name as term_name',
                'bur.session_term_id'
            )
            ->where('bur.user_id', $user_id)
            ->where('bsc.sub_school_id', $subschid)
            ->distinct()
            ->get();
        return $class_ledger;
    }
    public function settlementReconciliationData(Request $request)
    {

        // dd($request->all());

        $subschid = Cookie::get('current_sub_school');
        $from_date = $request->input('filters.from');
        $to_date = $request->input('filters.to');
        $search = $request->input('filters.search');

        $query = DB::table('bursary_payment_names as bpn')
            ->join('bursary_schedules as bs', 'bs.bursary_payment_name_id', 'bpn.id')
            ->join('bursary_payment_transactions as bpt', function ($q) {
                $q->on('bpt.bursary_schedule_id', 'bs.id')
                    ->where('bpt.status', 'APPROVED');
            })
            ->select(
                'bpn.id as bursary_payment_id',
                'bpn.name as revenue_name',
                'bpn.rev_code as revenue_code',
                'bpt.trans_date',
                DB::raw('COUNT(bpt.id) as transaction_count'),
                DB::raw('SUM(bpt.amount_paid) as expected_amount'),
                DB::raw('SUM(CASE WHEN bpt.settlement_id IS NOT NULL THEN bpt.amount_paid ELSE 0 END) as settled_amount'),
                DB::raw('COUNT(IF(bpt.settlement_id IS NULL, 1, NULL)) as outstanding_transactions'),
                DB::raw('SUM(bpt.amount_paid) - SUM(CASE WHEN bpt.settlement_id IS NOT NULL THEN bpt.amount_paid ELSE 0 END) as outstanding_balance')
            )
            ->where(['bs.sub_school_id' => $subschid])
            ->groupBy('bpn.name')
            ->orderBy('bpn.rev_code');

        if ($request->has('filters')) {
            if (!is_null($from_date) && !is_null($to_date)) {
                $query->whereBetween('bpt.trans_date', [$from_date, $to_date]);
            }

            if (!is_null($search)) {
                $query->where('bpn.name', 'LIKE', "%{$search}%")
                    ->orWhere('bpn.rev_code', 'LIKE', "%{$search}%");
            }
        }

        $settlementReconciliationdata = $query->paginate(20);

        return $settlementReconciliationdata;


        // dd($settlementReconciliationdata->get()->toArray());
        // if ($request->has('filters')) {
        //     if (!is_null($from_date) && !is_null($to_date)) {
        //         $settlementReconciliationdata->whereBetween('bpt.trans_date', [$from_date, $to_date]);
        //     }

        //     if (!is_null($search)) {
        //         $settlementReconciliationdata->where('bpn.name', 'LIKE', "%{$search}%")
        //             ->orWhere('bpn.rev_code', 'LIKE', "%{$search}%");
        //     }
        // }
        // return $settlementReconciliationdata->paginate(10);
    }

    public function settlementReconciliationValues(Request $request)
    { {
            $settlementValues = BursaryPaymentTransaction::select(
                DB::raw('SUM(CASE WHEN DATE(trans_date) = CURDATE() THEN amount_paid ELSE 0 END) AS today_total'),
                DB::raw('SUM(CASE WHEN YEARWEEK(trans_date) = YEARWEEK(NOW()) THEN amount_paid ELSE 0 END) AS this_week_total'),
                DB::raw('SUM(CASE WHEN YEAR(trans_date) = YEAR(NOW()) AND MONTH(trans_date) = MONTH(NOW()) THEN amount_paid ELSE 0 END) AS this_month_total'),
                DB::raw('SUM(CASE WHEN YEAR(trans_date) = YEAR(NOW()) THEN amount_paid ELSE 0 END) AS this_year_total')
            )
                ->where(['status' => 'APPROVED', 'payment_type' => 'CARD'])
                ->first();

            return $settlementValues;
            // dd($settlementValues);
        }
    }
    public function settlementReconciliationChartData(Request $request)
    {

        $subschid = Cookie::get('current_sub_school');
        $payment_names = BursaryPaymentName::where('status', 'active')->get()->toArray();
        $duration_check = '';
        $outstanding_amount = [];
        $settled_amount = [];
        $settlement_revenue_name = [];

        // Retrieve the from and to dates from the request
        $from_date = $request->input('filters.from');
        $to_date = $request->input('filters.to');

        if ($request->duration == 'week') {
            // Get the start and end dates of the current week
            $startOfWeek = now()->startOfWeek()->format('Y-m-d');
            $endOfWeek = now()->endOfWeek()->format('Y-m-d');
            $duration_check = " AND bpt.trans_date BETWEEN '$startOfWeek' AND '$endOfWeek'";
        }

        if ($request->duration == 'month') {
            // Get the start and end dates of the current month
            $startOfMonth = now()->startOfMonth()->format('Y-m-d');
            $endOfMonth = now()->endOfMonth()->format('Y-m-d');
            $duration_check = " AND bpt.trans_date BETWEEN '$startOfMonth' AND '$endOfMonth'";
        }

        // Check if from and to dates are provided and add to the duration check
        if ($request->has('filters')) {
            if (!is_null($from_date) && !is_null($to_date)) {
                $duration_check = " AND bpt.trans_date BETWEEN '$from_date' AND '$to_date'";
            }
        }

        $settlementReconciliationdata = DB::select(
            "
        SELECT
            bpn.id as payment_name_id,
            bpn.name as payment_name,
            bpn.rev_code as revenue_code,
            bpt.trans_date,
            COUNT(bpt.id) as transaction_count,
            SUM(bpt.amount_paid) as expected_amount,
            SUM(CASE WHEN bpt.settlement_id IS NOT NULL THEN bpt.amount_paid ELSE 0 END) as settled_amount,
            COUNT(IF(bpt.settlement_id IS NULL, 1, NULL)) as outstanding_transactions,
            SUM(bpt.amount_paid) - SUM(CASE WHEN bpt.settlement_id IS NOT NULL THEN bpt.amount_paid ELSE 0 END) as outstanding_balance
        FROM
            bursary_payment_names bpn
            JOIN bursary_schedules bs ON bs.bursary_payment_name_id = bpn.id
            JOIN bursary_payment_transactions bpt ON bpt.bursary_schedule_id = bs.id
        WHERE
            bpt.status = 'APPROVED'
            AND bs.sub_school_id = :subschid
            $duration_check
        GROUP BY
            bpn.name
        ORDER BY
            bpn.rev_code
    ",
            ['subschid' => $subschid]
        );

        foreach ($payment_names as $key => $payment) {
            $record = array_search($payment['id'], array_column($settlementReconciliationdata, 'payment_name_id'));
            $settled_amount[$key] = is_int($record) ? intval($settlementReconciliationdata[$record]->settled_amount) : 0;
            $expected_amount[$key] = is_int($record) ? intval($settlementReconciliationdata[$record]->expected_amount) : 0;
            $settlement_revenue_name[$key] = $payment['name'];
        }

        return response()->json([
            'settlement_names' => $settlement_revenue_name,
            'expected_amount' => $expected_amount,
            'settled_amount' => $settled_amount
        ]);
    }


    public function sessfetchAnalytics(Request $request)
    {
        $ses_term = $request->filters['sessionTermID'];
        $classDescID = $request->filters['classDescId'];
        $subschool_id = Cookie::get('current_sub_school');

        $class_details = DB::table('class_descriptions as cd')
            ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
            ->where('cd.id', $classDescID)->first();

        $totalCompschedule = BursaryInvoice::join('bursary_schedules', 'bursary_invoices.bursary_schedule_id', 'bursary_schedules.id')->join('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', 'bursary_payment_names.id')
            ->where('bursary_payment_names.pay_option', 'COMPULSORY')
            ->where('bursary_schedules.sub_school_id', $subschool_id)
            // ->where('bursary_invoices.session_term_id',$ses_term)
            // ->where('bursary_schedules.session_term_id',$ses_term)
            ->sum('schedule_amount');

        $totalComptransaction = BursaryInvoice::join('bursary_schedules', 'bursary_invoices.bursary_schedule_id', 'bursary_schedules.id')->join('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', 'bursary_payment_names.id')
            ->where('bursary_payment_names.pay_option', 'COMPULSORY')
            ->where('bursary_schedules.sub_school_id', $subschool_id)
            ->where('bursary_invoices.status', 'complete')
            // ->where('bursary_invoices.session_term_id',$ses_term)
            // ->where('bursary_schedules.session_term_id',$ses_term)
            ->sum('bursary_invoices.paid_amount');

        $totalCompbalance = $totalCompschedule - $totalComptransaction;

        // $totalCompbalance = BursaryInvoice::join('bursary_schedules','bursary_invoices.bursary_schedule_id','bursary_schedules.id')->join('bursary_payment_names','bursary_schedules.bursary_payment_name_id','bursary_payment_names.id')
        // ->where('bursary_payment_names.pay_option','COMPULSORY')
        // ->where('bursary_schedules.sub_school_id',$subschool_id)->sum('balance');

        // $total_schedule = BursaryInvoice::join('bursary_schedules','bursary_invoices.bursary_schedule_id','bursary_schedules.id')->join('bursary_payment_names','bursary_schedules.bursary_payment_name_id','bursary_payment_names.id')
        // ->where('bursary_payment_names.pay_option','COMPULSORY')
        // ->where('bursary_schedules.sub_school_id',$subschool_id)->sum('schedule_amount');
        // dd($total_schedule, $totalCompscheduleTrans, $total_comp_balance);

        // return $totalCompschedule;

        $totalOptionschedule = BursaryInvoice::join('bursary_schedules', 'bursary_invoices.bursary_schedule_id', 'bursary_schedules.id')->join('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', 'bursary_payment_names.id')
            ->where('bursary_payment_names.pay_option', 'OPTIONAL')
            ->where('bursary_schedules.sub_school_id', $subschool_id)
            // ->where('bursary_invoices.session_term_id',$ses_term)
            // ->where('bursary_schedules.session_term_id',$ses_term)
            ->sum('schedule_amount');



        $totalOptransaction = BursaryInvoice::join('bursary_schedules', 'bursary_invoices.bursary_schedule_id', 'bursary_schedules.id')->join('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', 'bursary_payment_names.id')
            ->where('bursary_payment_names.pay_option', 'OPTIONAL')
            ->where('bursary_schedules.sub_school_id', $subschool_id)
            // ->where('bursary_invoices.status','complete')
            // ->where('bursary_invoices.session_term_id',$ses_term)
            //  ->where('bursary_schedules.session_term_id',$ses_term)
            ->sum('bursary_invoices.paid_amount');

        $totalOptbalance = $totalOptionschedule - $totalOptransaction;


        // $totalOptbalance = BursaryInvoice::join('bursary_schedules','bursary_invoices.bursary_schedule_id','bursary_schedules.id')->join('bursary_payment_names','bursary_schedules.bursary_payment_name_id','bursary_payment_names.id')
        // ->where('bursary_payment_names.pay_option','OPTIONAL')
        // ->where('bursary_schedules.sub_school_id',$subschool_id)->sum('balance');



        // return [ $totalCompscheduleTrans,$totalOptionscheduleTrans,$totalCompschedule,$totalOptionschedule];




        // Fetching payments for compulsory schedule
        // $totalCompschedule = BursarySchedule::where([
        //     ['sub_school_id', $subschool_id],
        //     ['session_term_id', $ses_term],
        //     ['class_id', $class_details->class_id],
        //     ['status', 'active']
        // ])->whereHas('paymentname', function ($query) {
        //     $query->where(['pay_option' => 'COMPULSORY', 'status' => 'active']);
        // })->sum('amount');

        // Fetching payments for optional schedule
        // $totalOptionschedule = BursarySchedule::where([
        //     ['sub_school_id', $subschool_id],
        //     ['session_term_id', $ses_term],
        //     ['class_id', $class_details->class_id],
        //     ['status', 'active']
        // ])->whereHas('paymentname', function ($query) {
        //     $query->where(['pay_option' => 'OPTIONAL', 'status' => 'active']);
        // })->sum('amount');

        // // Fetching compulsory transactions
        // $totalComptransaction = BursaryPaymentTransaction::join('bursary_schedules', function($query) {
        //         $query->on('bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
        //                 ->where('bursary_schedules.status', 'active');
        //     })
        //     ->join('bursary_payment_names', function ($q) {
        //         $q->on('bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
        //             ->where('bursary_payment_names.status', 'active');
        //     })
        //     ->where('bursary_schedules.sub_school_id', $subschool_id)
        //     ->where('bursary_schedules.class_id', $class_details->class_id)
        //     ->where('bursary_payment_names.pay_option', 'COMPULSORY')
        //     ->where('bursary_payment_transactions.session_term_id', $ses_term)
        //     ->where('bursary_payment_transactions.status', 'APPROVED')
        //     ->sum('amount_paid');

        // // Fetching optional transactions
        // $totalOptransaction = BursaryPaymentTransaction::join('bursary_schedules', function($query) {
        //     $query->on('bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
        //             ->where('bursary_schedules.status', 'active');
        // })
        // ->join('bursary_payment_names', function ($q) {
        //     $q->on('bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
        //         ->where('bursary_payment_names.status', 'active');
        // })
        // ->where('bursary_schedules.sub_school_id', $subschool_id)
        // ->where('bursary_schedules.class_id', $class_details->class_id)
        // ->where('bursary_payment_names.pay_option', 'OPTIONAL')
        // ->where('bursary_payment_transactions.session_term_id', $ses_term)
        // ->where('bursary_payment_transactions.status', 'APPROVED')
        // ->sum('amount_paid');

        // Calculate totals
        // $totalCompbalance = $totalCompschedule - $totalComptransaction;
        // $totalOptbalance = $totalOptionschedule - $totalOptransaction;
        $outstandingBalance = $totalCompbalance + $totalOptbalance;

        return response()->json([
            'totalCompschedule' => $totalCompschedule,
            'totalOptionschedule' => $totalOptionschedule,
            'totalComptransaction' => $totalComptransaction,
            'totalOptransaction' => $totalOptransaction,
            'totalCompbalance' => $totalCompbalance,
            'totalOptbalance' => $totalOptbalance,
            'outstandingBalance' => $outstandingBalance,
            'subschool_id' => $subschool_id,
            'class_id' => $class_details->class_id,
            'ses_term' => $ses_term
        ]);
    }

    public function fetchAnalytics(Request $request)
    {
        $ses_term = $request->filters['sessionTermID'];
        $classDescID = $request->filters['classDescId'];
        $prog_id = $request->filters['progId'];
        $subschool_id = Cookie::get('current_sub_school');

        $class_details = DB::table('class_descriptions as cd')
            ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
            ->where('cd.id', $classDescID)->first();
        $filters = $request->filters ?? [];

        $totalCompschedule = BursaryInvoice::join('bursary_schedules', 'bursary_invoices.bursary_schedule_id', '=', 'bursary_schedules.id')
            ->join('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', '=', 'bursary_payment_names.id')
            ->join('classes', 'bursary_schedules.class_id', '=', 'classes.id')
            ->join('programmes', 'programmes.division_id', '=', 'classes.division_id')
            ->where('bursary_payment_names.pay_option', 'COMPULSORY')
            ->where('bursary_schedules.sub_school_id', $subschool_id)


            ->when(!empty($filters['sessionTermID']), function ($query) use ($ses_term) {
                $query->where('bursary_invoices.session_term_id', $ses_term);
            })
            ->when(!empty($filters['classDescId']), function ($query) use ($classDescID) {
                $query->where('bursary_schedules.class_id', $classDescID);
            })
            ->when(!empty($filters['progId']), function ($query) use ($prog_id) {
                $query->where('programmes.id', $prog_id);
            })

            ->sum('schedule_amount');

        $totalComptransaction = BursaryInvoice::join('bursary_schedules', 'bursary_invoices.bursary_schedule_id', 'bursary_schedules.id')

            ->join('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', '=', 'bursary_payment_names.id')
            ->join('classes', 'bursary_schedules.class_id', '=', 'classes.id')
            ->join('programmes', 'programmes.division_id', '=', 'classes.division_id')
            ->where('bursary_payment_names.pay_option', 'COMPULSORY')
            ->where('bursary_schedules.sub_school_id', $subschool_id)
            ->where('bursary_invoices.status', 'complete')



            ->when(!empty($filters['sessionTermID']), function ($query) use ($ses_term) {
                $query->where('bursary_invoices.session_term_id', $ses_term);
            })
            ->when(!empty($filters['classDescId']), function ($query) use ($classDescID) {
                $query->where('bursary_schedules.class_id', $classDescID);
            })
            ->when(!empty($filters['progId']), function ($query) use ($prog_id) {
                $query->where('programmes.id', $prog_id);
            })

            ->sum('bursary_invoices.paid_amount');


        $totalCompbalance = $totalCompschedule - $totalComptransaction;


        $totalOptionschedule = BursaryInvoice::join('bursary_schedules', 'bursary_invoices.bursary_schedule_id', 'bursary_schedules.id')
            ->join('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', 'bursary_payment_names.id')
            ->join('classes', 'bursary_schedules.class_id', '=', 'classes.id')
            ->join('programmes', 'programmes.division_id', '=', 'classes.division_id')
            ->where('bursary_payment_names.pay_option', 'OPTIONAL')
            ->where('bursary_schedules.sub_school_id', $subschool_id)


            ->when(!empty($filters['sessionTermID']), function ($query) use ($ses_term) {
                $query->where('bursary_invoices.session_term_id', $ses_term);
            })
            ->when(!empty($filters['classDescId']), function ($query) use ($classDescID) {
                $query->where('bursary_schedules.class_id', $classDescID);
            })
            ->when(!empty($filters['progId']), function ($query) use ($prog_id) {
                $query->where('programmes.id', $prog_id);
            })

            ->sum('schedule_amount');


        $totalOptransaction = BursaryInvoice::join('bursary_schedules', 'bursary_invoices.bursary_schedule_id', 'bursary_schedules.id')
            ->join('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', 'bursary_payment_names.id')
            ->join('classes', 'bursary_schedules.class_id', '=', 'classes.id')
            ->join('programmes', 'programmes.division_id', '=', 'classes.division_id')
            ->where('bursary_payment_names.pay_option', 'OPTIONAL')
            ->where('bursary_schedules.sub_school_id', $subschool_id)



            ->when(!empty($filters['sessionTermID']), function ($query) use ($ses_term) {
                $query->where('bursary_invoices.session_term_id', $ses_term);
            })
            ->when(!empty($filters['classDescId']), function ($query) use ($classDescID) {
                $query->where('bursary_schedules.class_id', $classDescID);
            })
            ->when(!empty($filters['progId']), function ($query) use ($prog_id) {
                $query->where('programmes.id', $prog_id);
            })

            ->sum('bursary_invoices.paid_amount');


        $totalOptbalance = $totalOptionschedule - $totalOptransaction;


        // $totalOptbalance = BursaryInvoice::join('bursary_schedules','bursary_invoices.bursary_schedule_id','bursary_schedules.id')->join('bursary_payment_names','bursary_schedules.bursary_payment_name_id','bursary_payment_names.id')
        // ->where('bursary_payment_names.pay_option','OPTIONAL')
        // ->where('bursary_schedules.sub_school_id',$subschool_id)->sum('balance');



        // return [ $totalCompscheduleTrans,$totalOptionscheduleTrans,$totalCompschedule,$totalOptionschedule];




        // Fetching payments for compulsory schedule
        // $totalCompschedule = BursarySchedule::where([
        //     ['sub_school_id', $subschool_id],
        //     ['session_term_id', $ses_term],
        //     ['class_id', $class_details->class_id],
        //     ['status', 'active']
        // ])->whereHas('paymentname', function ($query) {
        //     $query->where(['pay_option' => 'COMPULSORY', 'status' => 'active']);
        // })->sum('amount');

        // Fetching payments for optional schedule
        // $totalOptionschedule = BursarySchedule::where([
        //     ['sub_school_id', $subschool_id],
        //     ['session_term_id', $ses_term],
        //     ['class_id', $class_details->class_id],
        //     ['status', 'active']
        // ])->whereHas('paymentname', function ($query) {
        //     $query->where(['pay_option' => 'OPTIONAL', 'status' => 'active']);
        // })->sum('amount');

        // // Fetching compulsory transactions
        // $totalComptransaction = BursaryPaymentTransaction::join('bursary_schedules', function($query) {
        //         $query->on('bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
        //                 ->where('bursary_schedules.status', 'active');
        //     })
        //     ->join('bursary_payment_names', function ($q) {
        //         $q->on('bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
        //             ->where('bursary_payment_names.status', 'active');
        //     })
        //     ->where('bursary_schedules.sub_school_id', $subschool_id)
        //     ->where('bursary_schedules.class_id', $class_details->class_id)
        //     ->where('bursary_payment_names.pay_option', 'COMPULSORY')
        //     ->where('bursary_payment_transactions.session_term_id', $ses_term)
        //     ->where('bursary_payment_transactions.status', 'APPROVED')
        //     ->sum('amount_paid');

        // // Fetching optional transactions
        // $totalOptransaction = BursaryPaymentTransaction::join('bursary_schedules', function($query) {
        //     $query->on('bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
        //             ->where('bursary_schedules.status', 'active');
        // })
        // ->join('bursary_payment_names', function ($q) {
        //     $q->on('bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
        //         ->where('bursary_payment_names.status', 'active');
        // })
        // ->where('bursary_schedules.sub_school_id', $subschool_id)
        // ->where('bursary_schedules.class_id', $class_details->class_id)
        // ->where('bursary_payment_names.pay_option', 'OPTIONAL')
        // ->where('bursary_payment_transactions.session_term_id', $ses_term)
        // ->where('bursary_payment_transactions.status', 'APPROVED')
        // ->sum('amount_paid');

        // Calculate totals
        // $totalCompbalance = $totalCompschedule - $totalComptransaction;
        // $totalOptbalance = $totalOptionschedule - $totalOptransaction;
        $outstandingBalance = $totalCompbalance + $totalOptbalance;
        return response()->json([
            'totalCompschedule' => $totalCompschedule,
            'totalOptionschedule' => $totalOptionschedule,
            'totalComptransaction' => $totalComptransaction,
            'totalOptransaction' => $totalOptransaction,
            'totalCompbalance' => $totalCompbalance,
            'totalOptbalance' => $totalOptbalance,
            'outstandingBalance' => $outstandingBalance,
            'subschool_id' => $subschool_id,
            'class_id' => $class_details->class_id,
            'ses_term' => $ses_term
        ]);
    }


    ///function to print receipt
    public function printReceipt(Request $request)
    {
        $id = $request->get('id');
        $user_id = $request->get('user_id');
        $stid = $request->get('stid');
        $subschid = Cookie::get('current_sub_school');
        // $shortname = tenant('id');
        $shortname = SubSchool::where('id', $subschid)->first();
        $total = 0;



        $subschid = Cookie::get('current_sub_school');
        $getTransaction = DB::table('bursary_payment_transactions')
            ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
            ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
            ->where('bursary_schedules.sub_school_id', $subschid)
            ->where('bursary_payment_transactions.orderid', $id)
            ->where('bursary_payment_transactions.user_id', $user_id)
            ->where('bursary_payment_transactions.status', 'APPROVED')
            ->select('bursary_payment_transactions.*', 'bursary_payment_names.name', 'bursary_payment_names.id as pnid')->latest()->get();

        foreach ($getTransaction as $key => $tran) {
            $tran->invoiceno = $shortname->sub_sch_title . '-' . substr($tran->trans_date, 0, 4) . '-' . substr($tran->orderid, -6);
            $total += intval($tran->amount_paid);
        }

        $user = User::where('id', $user_id)->first();
        $sessionDetails = getSessionTermDetails($subschid, $stid);

        return Inertia::render('App/Bursary/PayHistory/PrintReceipt', [
            'getTransaction' => $getTransaction,
            'user' => $user,
            'session' => $sessionDetails,
            'total_paid' => $total
        ]);
    }

    ///function to print bulk receipt
    public function printBulkReceipt(Request $request)
    {
        $user_id = $request->get('user_id');
        $stid = $request->get('stid');
        $subschid = Cookie::get('current_sub_school');
        $shortname = SubSchool::where('id', $subschid)->first();
        $total = 0;
        // $shortname = tenant('id');


        $subschid = Cookie::get('current_sub_school');
        $getTransaction = DB::table('bursary_payment_transactions')
            ->join('bursary_schedules', 'bursary_schedules.id', '=', 'bursary_payment_transactions.bursary_schedule_id')
            ->join('bursary_payment_names', 'bursary_payment_names.id', '=', 'bursary_schedules.bursary_payment_name_id')
            ->where('bursary_schedules.sub_school_id', $subschid)
            ->where('bursary_payment_transactions.user_id', $user_id)
            ->where('bursary_payment_transactions.session_term_id', $stid)
            ->where('bursary_payment_transactions.status', 'APPROVED')
            ->select('bursary_payment_transactions.*', 'bursary_payment_names.name', 'bursary_payment_names.id as pnid')->get();
        // ->latest()

        foreach ($getTransaction as $key => $tran) {
            $tran->invoiceno = $shortname->sub_sch_title . '-' . substr($tran->trans_date, 0, 4) . '-' . substr($tran->orderid, -5);
            $total += intval($tran->amount_paid);
        }

        $user = User::where('id', $user_id)->first();
        $sessionDetails = getSessionTermDetails($subschid, $stid);

        return Inertia::render('App/Bursary/PayHistory/PrintBulkReceipt', [
            'getTransaction' => $getTransaction,
            'user' => $user,
            'session' => $sessionDetails,
            'total_paid' => $total
        ]);
    }

    ///function to show registered students for bursar
    public function bursary_pay_category()
    {
        return Inertia::render('App/Bursary/ManagePayCategory/Index');
    }


    public function getAllOnlineTransactions()
    {

        $tenant_id = tenant('id');
        $tenant = TenantGateway::where('tenant_id', $tenant_id)->firstOrFail();
        $gateway_merchant_id = $tenant->gateway_merchant_id;

        $page = request()->page;

        $response = Http::get("https://test.creditpay.ng/api/transactions", [
            'api_token' => '$2y$10$Q2d4tKpHORo0fX7z5ZTVCeNs5DhzZefHMTI2e602QEbfpbB8V8y',
            'merchant_id' => $gateway_merchant_id,
            'page' => $page,
        ]);

        $data = $response->body();
        return $data;
    }


    public function getAllSettlements()
    {

        $tenant_id = tenant('id');
        $tenant = TenantGateway::where('tenant_id', $tenant_id)->firstOrFail();
        $gateway_merchant_id = $tenant->gateway_merchant_id;
        $page = request()->page;


        $response = Http::get('https://test.creditpay.ng/api/settlements', [
            'api_token' => '$2y$10$Q2d4tKpHORo0fX7z5ZTVCeNs5DhzZefHMTI2e602QEbfpbB8V8y',
            'merchant_id' => $gateway_merchant_id,
            'page' => $page
        ]);


        $data = $response->body();

        return $data;
    }

    public function onlineTransactionAnalytics(Request $request)
    {
        $from_date = $request->input('filters.from');
        $to_date = $request->input('filters.to');
        $search = $request->input('filters.search');
        $user_id = $request->input('filters.userId');
        $status = $request->input('filters.status');

        $onlineTransactionAnalytics = DB::table('bursary_payment_transactions as bpt')
            ->join('bursary_schedules as bs', 'bpt.bursary_schedule_id', '=', 'bs.id')
            ->join('bursary_payment_names as bpn', 'bs.bursary_payment_name_id', '=', 'bpn.id')
            ->join('classes as cls', 'cls.id', 'bs.class_id')
            ->join('program_class as pc', 'pc.class_id', 'cls.id')
            // ->join('class_descriptions as cd', 'cd.program_class_id', 'pc.id')
            ->join('users as u', 'u.id', 'bpt.user_id')
            ->select(
                'bpt.bulk_orderid',
                'bpt.description',
                'bpt.amount_paid',
                'bpt.trans_date',
                'bpt.status',
                'bpt.id',
                'bpt.session_term_id',
                'bpt.user_id',
                'bpt.orderid',
                'u.lname',
                'u.fname',
                'u.mname',
                'cls.class_name',
                // 'cd.arm_name'
            )
            ->where('bpt.payment_type', 'CARD')
            ->groupBy('bpt.orderid', 'bpt.bursary_schedule_id');

        if ($request->has('filters')) {
            if (!is_null($from_date) && !is_null($to_date)) {
                $onlineTransactionAnalytics->whereBetween('bpt.trans_date', [$from_date, $to_date]);
            }

            if (!is_null($user_id)) {
                $onlineTransactionAnalytics->where('bpt.user_id', $user_id);
            }

            if (!is_null($search)) {
                $onlineTransactionAnalytics->where('bpn.name', 'LIKE', "%{$search}%")
                    ->orWhere('bpt.bulk_orderid', 'LIKE', "%{$search}%");
            }

            if (!is_null($status)) {
                $onlineTransactionAnalytics->where('bpt.status', $status);
            }
        }

        return $onlineTransactionAnalytics->paginate(40);
    }

    public function onlineTransactionValues()
    {
        $result = BursaryPaymentTransaction::select(
            DB::raw('SUM(CASE WHEN DATE(trans_date) = CURDATE() THEN amount_paid ELSE 0 END) AS today_total'),
            DB::raw('SUM(CASE WHEN YEARWEEK(trans_date) = YEARWEEK(NOW()) THEN amount_paid ELSE 0 END) AS this_week_total'),
            DB::raw('SUM(CASE WHEN YEAR(trans_date) = YEAR(NOW()) AND MONTH(trans_date) = MONTH(NOW()) THEN amount_paid ELSE 0 END) AS this_month_total'),
            DB::raw('SUM(CASE WHEN YEAR(trans_date) = YEAR(NOW()) THEN amount_paid ELSE 0 END) AS this_year_total')
        )
            ->where(['status' => 'APPROVED', 'payment_type' => 'CARD'])
            ->first();

        return $result;
    }

    public function onlineTransactionsChartData(Request $request)
    {
        $response = [];
        $days = [];
        $days_value = [];



        if ($request->duration == 'week') {
            $startOfWeek = now()->startOfWeek()->format('Y-m-d');
            $endOfWeek = now()->endOfWeek()->format('Y-m-d');

            // Initialize an array to store the select expressions for each day
            $selectExpressions = [];

            // Loop through each day of the week
            for ($i = 0; $i <= 6; $i++) {
                $day = now()->startOfWeek()->addDays($i - 1)->format('Y-m-d');
                $days[] = 'Day ' . ($i + 1);
                $selectExpressions[] = DB::raw("SUM(CASE WHEN DATE(trans_date) = '$day' THEN amount_paid ELSE 0 END) AS day{$i}_total");
            }

            // Construct the query
            $result = BursaryPaymentTransaction::select($selectExpressions)
                ->where(['payment_type' => 'CARD', 'status' => 'APPROVED'])
                ->whereBetween('trans_date', [$startOfWeek, $endOfWeek])
                ->first();

            foreach ($selectExpressions as $key => $value) {
                $day_total = $result->{"day{$key}_total"};
                $days_value[] = $day_total ? intval($day_total) : 0;
            }

            $response['days_title'] = $days;
            $response['total_amount'] = $days_value;

            return $response;
        }

        if ($request->duration == 'month') {
            // Get the start and end dates of the current month
            $startOfMonth = now()->startOfMonth()->format('Y-m-d');
            $endOfMonth = now()->endOfMonth()->format('Y-m-d');

            // Initialize an array to store the select expressions for each day
            $selectExpressions = [];

            // Get the total number of days in the current month
            $totalDaysInMonth = now()->daysInMonth;

            // Loop through each day of the month
            for ($i = 1; $i <= $totalDaysInMonth; $i++) {
                $day = now()->startOfMonth()->addDays($i)->format('Y-m-d');
                $days[] = 'Day ' . $i;
                $selectExpressions[] = DB::raw("SUM(CASE WHEN DATE(trans_date) = '$day' THEN amount_paid ELSE 0 END) AS day{$i}_total");
            }

            // Construct the query
            $result = BursaryPaymentTransaction::select($selectExpressions)
                ->whereBetween('trans_date', [$startOfMonth, $endOfMonth])
                ->first();

            foreach ($selectExpressions as $key => $value) {
                $day_total = $result->{"day{$key}_total"};
                $days_value[] = $day_total ? intval($day_total) : 0;
            }

            $response['days_title'] = $days;
            $response['total_amount'] = $days_value;

            return $response;
        }
    }

    //login as
    public function bursarPayforStudentOnline(Request $request)
    {
        $admin = Auth::user();
        session(['previous_user' => $admin]);
        Auth::loginUsingId($request->user_id, true);

        activity()
            ->log('Account was Logged In to by ' . $admin->lname . ' ' . $admin->fname);
        return true;
    }

    public function fetchSettlements(Request $request)
    {
        $from = $request->input('filters.from');
        $to = $request->input('filters.to');
        $searchData =  $request->input('filters.search');

        $settlements = BursarySettlement::with(['transactions' => function ($q) {
            $q->with('payschedule.paymentname');
        }]);


        if ($request->has('filters')) {
            if (!is_null($from) && !is_null($to)) {
                $settlements->whereBetween('date_paid', [$from, $to]);
            }

            if (!is_null($searchData)) {
                $settlements->whereHas(['transactions.payschedule.paymentname' => function ($q) use ($searchData) {
                    $q->where('rev_code', 'LIKE', "%{$searchData}%");
                }]);
            }
        }


        $settlements = $settlements->paginate(40);


        foreach ($settlements as $key => $settlement) {
            $settlement_details = DB::table('bursary_settlements as bur_settlements')
                ->join('bursary_payment_transactions', 'bur_settlements.settlement_id', 'bursary_payment_transactions.settlement_id')
                ->join('bursary_schedules as bs', 'bursary_payment_transactions.bursary_schedule_id', 'bs.id')
                ->join('bursary_payment_names as bpn', 'bs.bursary_payment_name_id', 'bpn.id')
                ->select(DB::raw("COUNT(bur_settlements.id) as revenue_count"))
                ->where('bur_settlements.id', $settlement->id)
                ->groupBy('bpn.name')
                ->get()->toArray();

            // Extract the 'revenue_count' values into a separate array
            $revenueCounts = array_column($settlement_details, 'revenue_count');

            // Sum the values using array_sum
            $sum = array_sum($revenueCounts);

            $settlements[$key]['revenue_count'] = $sum;
        }
        return $settlements;
    }


    public function bursarySettlementValues()
    {
        $result = BursarySettlement::select(
            DB::raw('SUM(CASE WHEN DATE(date_paid) = CURDATE() THEN amount ELSE 0 END) AS today_total'),
            DB::raw('SUM(CASE WHEN YEARWEEK(date_paid) = YEARWEEK(NOW()) THEN amount ELSE 0 END) AS this_week_total'),
            DB::raw('SUM(CASE WHEN YEAR(date_paid) = YEAR(NOW()) AND MONTH(date_paid) = MONTH(NOW()) THEN amount ELSE 0 END) AS this_month_total'),
            DB::raw('SUM(CASE WHEN YEAR(date_paid) = YEAR(NOW()) THEN amount ELSE 0 END) AS this_year_total')
        )
            ->where(['status' => 'approved'])
            ->first();

        return $result;
    }


    public function settlementChartData(Request $request)
    {
        $response = [
            'banks' => [],
            'amount' => []
        ];

        if ($request->duration == 'week') {
            // Get the start and end dates of the current week
            $startOfWeek = now()->startOfWeek()->format('Y-m-d');
            $endOfWeek = now()->endOfWeek()->format('Y-m-d');

            // Construct the query
            $result = BursarySettlement::whereBetween('date_paid', [$startOfWeek, $endOfWeek])
                ->select(DB::raw('SUM(amount) as total_paid, bank_name, account_number'))
                ->groupBy('account_number')
                ->get();

            // Group transactions by account number
            foreach ($result as $settlement) {
                $response['banks'][] = $settlement->bank_name . " - " . $settlement->account_number;
                $response['amount'][] = $settlement->total_paid;
            }



            return $response;
        }

        if ($request->duration == 'month') {
            // Get the start and end dates of the current month
            $startOfMonth = now()->startOfMonth()->format('Y-m-d');
            $endOfMonth = now()->endOfMonth()->format('Y-m-d');

            // Construct the query
            $result = BursarySettlement::whereBetween('date_paid', [$startOfMonth, $endOfMonth])
                ->select(DB::raw('SUM(amount) as total_paid, bank_name, account_number'))
                ->groupBy('account_number')
                ->get();

            // Group transactions by account number
            foreach ($result as $settlement) {
                $response['banks'][] = $settlement->bank_name . " - " . $settlement->account_number;
                $response['amount'][] = $settlement->total_paid;
            }



            return $response;
        }
    }

    public function settlementTransactions(Request $request)
    {
        $transactions =  DB::table('bursary_payment_transactions as bpt')
            ->join('bursary_schedules as bs', 'bpt.bursary_schedule_id', 'bs.id')
            ->join('program_class as pc', 'pc.class_id', 'bs.class_id')
            ->join('classes as cls', 'cls.id', 'pc.class_id')
            ->join('class_descriptions as cd', 'cd.program_class_id', 'pc.id')
            ->join('users as u', 'u.id', 'bpt.user_id')
            ->select(
                'bpt.bulk_orderid',
                'bpt.description',
                'bpt.amount_paid',
                'bpt.trans_date',
                'bpt.id',
                'bpt.orderid',
                'u.lname',
                'u.fname',
                'u.mname',
                'cls.class_name',
                'cd.arm_name',
                'bs.id as schedule_id'
            )
            ->where([
                'bpt.status' => 'APPROVED',
                'bpt.settlement_id' => $request->settlement_id
            ])
            ->groupBy('bpt.orderid')
            ->paginate(40);





        return $transactions;
    }

    public function settlementRevenueTransactions(Request $request)
    {
        $settlement_details = DB::table('bursary_payment_transactions')
            ->join('bursary_schedules as bs', 'bursary_payment_transactions.bursary_schedule_id', 'bs.id')
            ->join('bursary_payment_names as bpn', 'bs.bursary_payment_name_id', 'bpn.id')
            ->select([
                DB::raw("COUNT(bursary_payment_transactions.id) as transactions_count"),
                DB::raw("SUM(bursary_payment_transactions.amount_paid) as transactions_sum"),
                'bpn.name as rev_name',
                'bpn.rev_code as rev_code',
                'bpn.id as payment_id',
                'bursary_payment_transactions.settlement_id as settlement_id',

            ])
            ->where([
                'bursary_payment_transactions.settlement_id' => $request->settlement_id
            ])
            ->groupBy('bpn.name')
            ->paginate(2);

        return $settlement_details;
    }


    public function getRevenueTransaction(Request $request)
    {
        $revenue_transaction = DB::table('bursary_payment_transactions as bpt')
            ->join('bursary_schedules as bs', 'bpt.bursary_schedule_id', 'bs.id')
            ->join('bursary_payment_names as bpn', 'bs.bursary_payment_name_id', 'bpn.id')
            ->join('program_class as pc', 'pc.class_id', 'bs.class_id')
            ->join('classes as cls', 'cls.id', 'pc.class_id')
            ->join('class_descriptions as cd', 'cd.program_class_id', 'pc.id')
            ->join('users as u', 'u.id', 'bpt.user_id')
            ->select(
                'bpt.bulk_orderid',
                'bpt.description',
                'bpt.amount_paid',
                'bpt.trans_date',
                'bpt.id',
                'bpt.orderid',
                'u.lname',
                'u.fname',
                'u.mname',
                'cls.class_name',
                'cd.arm_name',
                'bs.id as schedule_id',
                'bpn.name'
            )
            ->where('bpn.id', $request->rev_transaction_id)
            ->groupBy('bpn.name')
            ->paginate(10);
        return $revenue_transaction;
    }

    public function get_settlement_reconciliation_data(Request $request)
    {

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json'
        ])

            ->post('https://ogsera.ogunstate.gov.ng/api/transfer/get_api_transfer/' . $request->school_code, ["filters" => $request->filters]);


        $api_response = $response->json();
        return $api_response;
    }

    public function fetch_settlement_data_from_gateway(Request $request)
    {
        try {
            $settlements = $this->fetch_settlements($request);


            if ($settlements && $settlements['data']) {
                foreach ($settlements['data'] as $settlement) {
                    if ($settlement['id']) {

                        $transactions = $this->fetch_settlement_transactions($settlement['settlement_id']);

                        $store_settlement = BursarySettlement::firstOrNew(['settlement_id' => $settlement['settlement_id']]);
                        $store_settlement->bank_name = $settlement['settlement_bank_name'];
                        $store_settlement->account_number = $settlement['settlement_bank_nuban'];
                        $store_settlement->amount = $settlement['amount'];
                        $store_settlement->date_paid = $settlement['updated_at'];
                        $store_settlement->status = $settlement['settlement_status'] == 'settled' ? 'approved' : 'pending';
                        $store_settlement->save();

                        $transactions = $this->fetch_settlement_transactions($settlement['settlement_id']);


                        if ($transactions && $transactions['data']) {
                            dispatch(function () use ($transactions, $settlement) {
                                foreach ($transactions['data'] as $transaction) {
                                    BursaryPaymentTransaction::where('bulk_orderid', $transaction['transaction']['transaction_request_id'])->update([
                                        'settlement_id' => $settlement['settlement_id'],
                                        'settlement_status' => 'approved'
                                    ]);
                                }
                            });
                        }
                    }
                }
            }
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function fetch_settlements($request)
    {
        $tenant_id = $request->tenantId;

        $tenantGatewayData  = TenantGateway::where('tenant_id', $tenant_id)->select('gateway_merchant_id', 'gateway_public_key', 'gateway_private_key')
            ->first();

        $merchantId = $tenantGatewayData->gateway_merchant_id;
        // dd(config('skoolpay.url') . '/api/school_settlements/' . $merchantId);

        $response = Http::withHeaders([
            "access-control-allow-credentials" => "false",
            "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
            "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
            "access-control-allow-origin" => "*",
            "accept" => 'application/json',
            'publicKey' => $tenantGatewayData->gateway_public_key, // Include publicKey in headers
            'privateKey' => $tenantGatewayData->gateway_private_key, // Include privateKey in headers
        ])
            ->post(config('skoolpay.url') . '/api/school_settlements/' . $merchantId,  [
                // 'merchant_id' => $merchantId,
                'date_from' => $request->from,
                'date_to' => $request->to
            ]);

        return $response->json();
    }

    public function fetch_settlement_transactions($settlementId)
    {
        try {
            $tenant_id = tenant('id');

            $tenantGatewayData = TenantGateway::where('tenant_id', $tenant_id)
                ->select('gateway_merchant_id', 'gateway_public_key', 'gateway_private_key')
                ->first();

            $merchantId = $tenantGatewayData->gateway_merchant_id;

            $response = Http::withHeaders([
                "access-control-allow-credentials" => "false",
                "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
                "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
                "access-control-allow-origin" => "*",
                "accept" => 'application/json',
                'publicKey' => $tenantGatewayData->gateway_public_key, // Include publicKey in headers
                'privateKey' => $tenantGatewayData->gateway_private_key, // Include privateKey in headers
            ])
                ->post(config('skoolpay.url') . '/api/school_settlement_transactions/' . $merchantId,  [
                    'settlement_id' => $settlementId
                ]);

            return  $response->json();
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function deleteInvoice(Request $request)
    {
        $request->validate([
            'invoice_id' => 'required|integer|exists:bursary_invoices,id',
        ]);

        try {
            DB::table('bursary_invoices')
                ->where('id', $request->invoice_id)
                ->delete();

            return response()->json(['message' => 'Invoice deleted successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete invoice'], 500);
        }
    }

    /**
     * Fetch outstanding analytics data for chart and table.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function outstandingAnalytics(Request $request)
    {
        $subschool_id = Cookie::get('current_sub_school');
        $filters = $request->input('filters', []);
        $ses_term = $filters['sessionTermID'] ?? null;
        $classDescId = $filters['classDescId'] ?? null;
        $progId = $filters['progId'] ?? null;
        $activeSessionTermID = $filters['activesessionTermID'] ?? null;

        // Use active session term if activesessionTermID is 'active' and no sessionTermID is provided
        if (empty($ses_term) && $activeSessionTermID === 'active') {
            $activeSessionTerm = getActiveBursarySesTerm($subschool_id);
            if (!$activeSessionTerm || !isset($activeSessionTerm->id)) {
                return response()->json(['error' => 'No active session term found'], 404);
            }
            $ses_term = $activeSessionTerm->id;
        }

        // Validate inputs
        if ($classDescId && !DB::table('class_descriptions')->where('id', $classDescId)->exists()) {
            return response()->json(['error' => 'Invalid class description ID'], 400);
        }

        // Base query for analytics
        $baseQuery = function () use ($subschool_id, $progId, $classDescId, $ses_term) {
            return BursaryInvoice::query()
                ->join('bursary_schedules', 'bursary_invoices.bursary_schedule_id', '=', 'bursary_schedules.id')
                ->join('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', '=', 'bursary_payment_names.id')
                ->join('class_descriptions', 'bursary_schedules.class_id', '=', 'class_descriptions.id')
                ->join('program_class', 'class_descriptions.program_class_id', '=', 'program_class.id')
                ->join('classes', 'program_class.class_id', '=', 'classes.id')
                ->join('programmes', 'programmes.division_id', '=', 'classes.division_id')
                ->join('student_registrations', function ($join) use ($ses_term) {
                    $join->on('student_registrations.user_id', '=', 'bursary_invoices.user_id')
                        ->when($ses_term, function ($query) use ($ses_term) {
                            $query->where('student_registrations.session_term_id', '=', $ses_term);
                        });
                })
                ->join('session_terms', 'bursary_invoices.session_term_id', '=', 'session_terms.id')
                ->join('sessions', 'session_terms.session_id', '=', 'sessions.id')
                ->where('bursary_schedules.sub_school_id', $subschool_id)
                ->where('student_registrations.class_description_id', $classDescId)
                ->when($progId, fn($query) => $query->where('programmes.id', $progId))
                ->when($ses_term, fn($query) => $query->where('bursary_invoices.session_term_id', $ses_term));
        };

        // Total expected and paid
        $analyticsQuery = $baseQuery()
            ->selectRaw('
                sessions.sesname as session,
                SUM(bursary_invoices.schedule_amount) as total_expected,
                SUM(CASE WHEN bursary_invoices.status = "complete" THEN bursary_invoices.paid_amount ELSE 0 END) as total_paid
            ')
            ->groupBy('sessions.sesname');

        $analytics = $analyticsQuery->get()->map(function ($item) {
            return [
                'session' => $item->session,
                'total_expected' => $item->total_expected,
                'total_paid' => $item->total_paid,
                'balance' => $item->total_expected - $item->total_paid
            ];
        })->filter(fn($item) => $item['balance'] > 0)->values();

        // Paid students
        $paidStudentsQuery = DB::table('student_registrations')
            ->join('users', 'users.id', '=', 'student_registrations.user_id')
            ->leftJoin('bursary_invoices', function ($join) use ($ses_term) {
                $join->on('student_registrations.user_id', '=', 'bursary_invoices.user_id')
                    ->when($ses_term, function ($query) use ($ses_term) {
                        $query->where('bursary_invoices.session_term_id', '=', $ses_term);
                    })
                    ->where('bursary_invoices.status', 'complete');
            })
            ->leftJoin('bursary_schedules', 'bursary_invoices.bursary_schedule_id', '=', 'bursary_schedules.id')
            ->leftJoin('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', '=', 'bursary_payment_names.id')
            ->leftJoin('class_descriptions', 'student_registrations.class_description_id', '=', 'class_descriptions.id')
            ->leftJoin('program_class', 'class_descriptions.program_class_id', '=', 'program_class.id')
            ->leftJoin('classes', 'program_class.class_id', '=', 'classes.id')
            ->leftJoin('programmes', 'programmes.division_id', '=', 'classes.division_id')
            ->leftJoin('session_terms', 'bursary_invoices.session_term_id', '=', 'session_terms.id')
            ->leftJoin('sessions', 'session_terms.session_id', '=', 'sessions.id')
            ->where('student_registrations.class_description_id', $classDescId)
            ->where('bursary_schedules.sub_school_id', $subschool_id)
            ->when($ses_term, fn($query) => $query->where('student_registrations.session_term_id', $ses_term))
            ->when($progId, fn($query) => $query->where('programmes.id', $progId))
            ->selectRaw('
                student_registrations.user_id,
                sessions.sesname as session,
                users.fname,
                users.lname,
                SUM(COALESCE(bursary_invoices.paid_amount, 0)) as paid_amount
            ')
            ->groupBy('student_registrations.user_id', 'sessions.sesname', 'users.fname', 'users.lname')
            ->havingRaw('SUM(COALESCE(bursary_invoices.paid_amount, 0)) > 0');

        $paidStudents = $paidStudentsQuery->get()
            ->groupBy('session')
            ->map(function ($group, $session) {
                return [
                    'session' => $session,
                    'students' => $group->map(fn($student) => [
                        'student_name' => $student->fname . ' ' . $student->lname,
                        'paid_amount' => $student->paid_amount
                    ])->values()->toArray()
                ];
            })->values()->toArray();

        // Owing students
        $owingStudentsQuery = DB::table('student_registrations')
            ->join('users', 'users.id', '=', 'student_registrations.user_id')
            ->leftJoin('bursary_invoices', function ($join) use ($ses_term) {
                $join->on('student_registrations.user_id', '=', 'bursary_invoices.user_id')
                    ->when($ses_term, function ($query) use ($ses_term) {
                        $query->where('bursary_invoices.session_term_id', '=', $ses_term);
                    });
            })
            ->leftJoin('bursary_schedules', 'bursary_invoices.bursary_schedule_id', '=', 'bursary_schedules.id')
            ->leftJoin('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', '=', 'bursary_payment_names.id')
            ->leftJoin('class_descriptions', 'student_registrations.class_description_id', '=', 'class_descriptions.id')
            ->leftJoin('program_class', 'class_descriptions.program_class_id', '=', 'program_class.id')
            ->leftJoin('classes', 'program_class.class_id', '=', 'classes.id')
            ->leftJoin('programmes', 'programmes.division_id', '=', 'classes.division_id')
            ->leftJoin('session_terms', 'bursary_invoices.session_term_id', '=', 'session_terms.id')
            ->leftJoin('sessions', 'session_terms.session_id', '=', 'sessions.id')
            ->where('student_registrations.class_description_id', $classDescId)
            ->where('bursary_schedules.sub_school_id', $subschool_id)
            ->when($ses_term, fn($query) => $query->where('student_registrations.session_term_id', $ses_term))
            ->when($progId, fn($query) => $query->where('programmes.id', $progId))
            ->selectRaw('
                student_registrations.user_id,
                sessions.sesname as session,
                users.fname,
                users.lname,
                SUM(COALESCE(bursary_invoices.schedule_amount, 0)) as schedule_amount,
                SUM(COALESCE(bursary_invoices.paid_amount, 0)) as paid_amount
            ')
            ->groupBy('student_registrations.user_id', 'sessions.sesname', 'users.fname', 'users.lname')
            ->havingRaw('SUM(COALESCE(bursary_invoices.schedule_amount, 0)) > SUM(COALESCE(bursary_invoices.paid_amount, 0))');

        $owingStudents = $owingStudentsQuery->get()
            ->groupBy('session')
            ->map(function ($group, $session) {
                return [
                    'session' => $session,
                    'students' => $group->map(fn($student) => [
                        'student_name' => $student->fname . ' ' . $student->lname,
                        'balance' => $student->schedule_amount - $student->paid_amount
                    ])->values()->toArray()
                ];
            })->values()->toArray();

        return response()->json([
            'analytics' => $analytics,
            'paid_students' => $paidStudents,
            'owing_students' => $owingStudents
        ]);
    }
    public function generateOutstandingAnalyticsExcel(Request $request)
    {
        $subschool_id = Cookie::get('current_sub_school');
        $filters = $request->input('filters', []);
        $progId = $filters['progId'] ?? null;
        $classDescId = $filters['classDescId'] ?? null;
        $sessionTermID = $filters['sessionTermID'] ?? null;
        $activeSessionTermID = $filters['activesessionTermID'] ?? null;
        $subschool_details = SubSchool::where('id', $subschool_id)->first()->sub_sch_name;

        // Validate classDescId
        if ($classDescId && !DB::table('class_descriptions')->where('id', $classDescId)->exists()) {
            return response()->json(['error' => 'Invalid class description ID'], 400);
        }

        // Base query for analytics
        $baseQuery = function () use ($subschool_id, $progId, $classDescId, $sessionTermID, $activeSessionTermID) {
            $query = BursaryInvoice::query()
                ->join('bursary_schedules', 'bursary_invoices.bursary_schedule_id', '=', 'bursary_schedules.id')
                ->join('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', '=', 'bursary_payment_names.id')
                ->join('class_descriptions', 'bursary_schedules.class_id', '=', 'class_descriptions.id')
                ->join('program_class', 'class_descriptions.program_class_id', '=', 'program_class.id')
                ->join('classes', 'program_class.class_id', '=', 'classes.id')
                ->join('programmes', 'programmes.division_id', '=', 'classes.division_id')
                ->join('student_registrations', function ($join) use ($sessionTermID, $activeSessionTermID, $subschool_id) {
                    $join->on('student_registrations.user_id', '=', 'bursary_invoices.user_id')
                        ->when($sessionTermID, function ($query) use ($sessionTermID) {
                            $query->where('student_registrations.session_term_id', '=', $sessionTermID);
                        })
                        ->when($activeSessionTermID === 'active' && empty($sessionTermID), function ($query) use ($subschool_id) {
                            $activeSessionTerm = getActiveBursarySesTerm($subschool_id);
                            if ($activeSessionTerm) {
                                $query->where('student_registrations.session_term_id', $activeSessionTerm->id);
                            }
                        });
                })
                ->join('session_terms', 'bursary_invoices.session_term_id', '=', 'session_terms.id')
                ->join('sessions', 'session_terms.session_id', '=', 'sessions.id')
                ->where('bursary_schedules.sub_school_id', $subschool_id)
                ->where('student_registrations.class_description_id', $classDescId)
                ->when($progId, fn($query) => $query->where('programmes.id', $progId))
                ->when($sessionTermID, fn($query) => $query->where('bursary_invoices.session_term_id', $sessionTermID))
                ->when($activeSessionTermID === 'active' && empty($sessionTermID), function ($query) use ($subschool_id) {
                    $activeSessionTerm = getActiveBursarySesTerm($subschool_id);
                    if ($activeSessionTerm) {
                        $query->where('bursary_invoices.session_term_id', $activeSessionTerm->id);
                    }
                });

            return $query;
        };

        // Total expected and paid
        $analyticsQuery = $baseQuery()
            ->selectRaw('
                sessions.sesname as session,
                SUM(bursary_invoices.schedule_amount) as total_expected,
                SUM(CASE WHEN bursary_invoices.status = "complete" THEN bursary_invoices.paid_amount ELSE 0 END) as total_paid
            ')
            ->groupBy('sessions.sesname');

        $analytics = $analyticsQuery->get()->map(function ($item) {
            return [
                'session' => $item->session,
                'total_expected' => $item->total_expected,
                'total_paid' => $item->total_paid,
                'balance' => $item->total_expected - $item->total_paid
            ];
        })->filter(fn($item) => $item['balance'] > 0)->values();

        // Generate CSV
        $filename = 'Outstanding_Analytics_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Cache-Control' => 'max-age=0',
        ];

        $callback = function () use ($analytics, $subschool_details) {
            $file = fopen('php://output', 'w');

            // Add CSV headers
            fputcsv($file, ['Outstanding Analytics for ' . $subschool_details]);
            fputcsv($file, ['Session', 'Total Expected (NGN)', 'Total Paid (NGN)', 'Total Balance (NGN)']);

            if ($analytics->isEmpty()) {
                fputcsv($file, ['No data available']);
                fclose($file);
                return;
            }

            foreach ($analytics as $row) {
                fputcsv($file, [
                    $row['session'],
                    number_format($row['total_expected'], 2),
                    number_format($row['total_paid'], 2),
                    number_format($row['balance'], 2)
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Fetch breakdown of outstanding balances for a specific session and class description.
     *
     * @param Request $request
     * @param string $session
     * @return \Illuminate\Http\JsonResponse
     */
    public function outstandingBreakdown(Request $request, $session)
    {
        $session = urldecode($session);
        $subschool_id = Cookie::get('current_sub_school');
        $filters = $request->input('filters', []);
        $progId = $filters['progId'] ?? null;
        $classDescId = $filters['classDescId'] ?? null;
        $sessionTermID = $filters['sessionTermID'] ?? null;
        $activeSessionTermID = $filters['activesessionTermID'] ?? null;

        // Get session terms for the specified session
        $sessionTerms = SessionTerm::whereHas('session', fn($query) => $query->where('sesname', $session))
            ->pluck('id');

        if ($sessionTerms->isEmpty()) {
            return response()->json(['data' => []], 200);
        }

        // Use active session term if activesessionTermID is 'active' and no sessionTermID is provided
        if (empty($sessionTermID) && $activeSessionTermID === 'active') {
            $activeSessionTerm = getActiveBursarySesTerm($subschool_id);
            if (!$activeSessionTerm || !isset($activeSessionTerm->id)) {
                return response()->json(['error' => 'No active session term found'], 404);
            }
            $sessionTerms = [$activeSessionTerm->id];
        } elseif (!empty($sessionTermID)) {
            $sessionTerms = [$sessionTermID];
        }

        // Validate inputs
        if ($classDescId && !DB::table('class_descriptions')->where('id', $classDescId)->exists()) {
            return response()->json(['error' => 'Invalid class description ID'], 400);
        }

        // Base query for owing students
        $owingStudentsQuery = DB::table('student_registrations')
            ->join('users', 'users.id', '=', 'student_registrations.user_id')
            ->leftJoin('bursary_invoices', fn($join) => $join->on('student_registrations.user_id', '=', 'bursary_invoices.user_id')
                ->whereIn('bursary_invoices.session_term_id', $sessionTerms))
            ->leftJoin('bursary_schedules', 'bursary_invoices.bursary_schedule_id', '=', 'bursary_schedules.id')
            ->leftJoin('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', '=', 'bursary_payment_names.id')
            ->leftJoin('class_descriptions', 'student_registrations.class_description_id', '=', 'class_descriptions.id')
            ->leftJoin('program_class', 'class_descriptions.program_class_id', '=', 'program_class.id')
            ->leftJoin('classes', 'program_class.class_id', '=', 'classes.id')
            ->leftJoin('programmes', 'programmes.division_id', '=', 'classes.division_id')
            ->leftJoin('session_terms', 'bursary_invoices.session_term_id', '=', 'session_terms.id')
            ->leftJoin('terms', 'session_terms.term_id', '=', 'terms.id')
            ->whereIn('student_registrations.session_term_id', $sessionTerms)
            ->where('student_registrations.class_description_id', $classDescId)
            ->where('bursary_schedules.sub_school_id', $subschool_id)
            ->when($progId, fn($query) => $query->where('programmes.id', $progId))
            ->when($sessionTermID, fn($query) => $query->where('bursary_invoices.session_term_id', $sessionTermID))
            ->selectRaw('
                terms.term_name,
                classes.class_name,
                class_descriptions.arm_name,
                student_registrations.user_id,
                users.fname,
                users.lname,
                SUM(COALESCE(bursary_invoices.schedule_amount, 0)) as schedule_amount,
                SUM(COALESCE(bursary_invoices.paid_amount, 0)) as paid_amount
            ')
            ->groupBy('terms.term_name', 'classes.class_name', 'class_descriptions.arm_name', 'student_registrations.user_id', 'users.fname', 'users.lname')
            ->havingRaw('SUM(COALESCE(bursary_invoices.schedule_amount, 0)) > SUM(COALESCE(bursary_invoices.paid_amount, 0))');

        $owingStudents = $owingStudentsQuery->get()
            ->groupBy('term_name')
            ->map(function ($termGroup, $term_name) use ($classDescId) {
                return [
                    'term' => $term_name,
                    'classes' => $termGroup->groupBy('class_name')->map(function ($classGroup, $class_name) use ($classDescId) {
                        return [
                            'class_name' => $class_name,
                            'arms' => $classGroup->groupBy('arm_name')->map(function ($armGroup, $arm_name) use ($classDescId) {
                                return [
                                    'arm_name' => $arm_name,
                                    'students' => $armGroup->map(function ($student) use ($classDescId) {
                                        return [
                                            'name' => $student->fname . ' ' . $student->lname,
                                            'amount_owed' => $student->schedule_amount - $student->paid_amount
                                        ];
                                    })->values()->toArray()
                                ];
                            })->values()->toArray()
                        ];
                    })->values()->toArray()
                ];
            })->filter(fn($term) => !empty($term['classes']))->values()->toArray();

        return response()->json(['data' => $owingStudents]);
    }


    /**
     * Generate Excel (CSV) for outstanding breakdown by session.
     *
     * @param Request $request
     * @param string $session
     * @return \Illuminate\Http\StreamedResponse
     */
    public function generateOutstandingBreakdownExcel(Request $request, $session)
    {
        $session = urldecode($session);
        $subschool_id = Cookie::get('current_sub_school');
        $filters = $request->input('filters', []);
        $progId = $filters['progId'] ?? null;
        $classDescId = $filters['classDescId'] ?? null;
        $sessionTermID = $filters['sessionTermID'] ?? null;
        $activeSessionTermID = $filters['activesessionTermID'] ?? null;
        $subschool_details = SubSchool::where('id', $subschool_id)->first()->sub_sch_name;

        // Validate classDescId
        if ($classDescId && !DB::table('class_descriptions')->where('id', $classDescId)->exists()) {
            return response()->json(['error' => 'Invalid class description ID'], 400);
        }

        // Fetch session terms for the given session
        $sessionTerms = SessionTerm::whereHas('session', fn($query) => $query->where('sesname', $session))
            ->pluck('id');

        if ($sessionTerms->isEmpty()) {
            return response()->json(['data' => []], 200);
        }

        if (empty($sessionTermID) && $activeSessionTermID === 'active') {
            $activeSessionTerm = getActiveBursarySesTerm($subschool_id);
            if (!$activeSessionTerm || !isset($activeSessionTerm->id)) {
                return response()->json(['error' => 'No active session term found'], 404);
            }
            $sessionTerms = [$activeSessionTerm->id];
        } elseif (!empty($sessionTermID)) {
            $sessionTerms = [$sessionTermID];
        }

        // Query for owing students
        $owingStudentsQuery = DB::table('student_registrations')
            ->join('users', 'users.id', '=', 'student_registrations.user_id')
            ->leftJoin('bursary_invoices', fn($join) => $join->on('student_registrations.user_id', '=', 'bursary_invoices.user_id')
                ->whereIn('bursary_invoices.session_term_id', $sessionTerms))
            ->leftJoin('bursary_schedules', 'bursary_invoices.bursary_schedule_id', '=', 'bursary_schedules.id')
            ->leftJoin('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', '=', 'bursary_payment_names.id')
            ->leftJoin('class_descriptions', 'student_registrations.class_description_id', '=', 'class_descriptions.id')
            ->leftJoin('program_class', 'class_descriptions.program_class_id', '=', 'program_class.id')
            ->leftJoin('classes', 'program_class.class_id', '=', 'classes.id')
            ->leftJoin('programmes', 'programmes.division_id', '=', 'classes.division_id')
            ->leftJoin('session_terms', 'bursary_invoices.session_term_id', '=', 'session_terms.id')
            ->leftJoin('terms', 'session_terms.term_id', '=', 'terms.id')
            ->whereIn('student_registrations.session_term_id', $sessionTerms)
            ->where('student_registrations.class_description_id', $classDescId)
            ->where('bursary_schedules.sub_school_id', $subschool_id)
            ->when($progId, fn($query) => $query->where('programmes.id', $progId))
            ->when($sessionTermID, fn($query) => $query->where('bursary_invoices.session_term_id', $sessionTermID))
            ->selectRaw('
                terms.term_name,
                classes.class_name,
                class_descriptions.arm_name,
                student_registrations.user_id,
                CONCAT(users.fname, " ", users.lname, " ", COALESCE(users.mname, "")) as name,
                SUM(COALESCE(bursary_invoices.schedule_amount, 0)) as schedule_amount,
                SUM(COALESCE(bursary_invoices.paid_amount, 0)) as paid_amount
            ')
            ->groupBy('terms.term_name', 'classes.class_name', 'class_descriptions.arm_name', 'student_registrations.user_id', 'users.fname', 'users.lname', 'users.mname')
            ->havingRaw('SUM(COALESCE(bursary_invoices.schedule_amount, 0)) > SUM(COALESCE(bursary_invoices.paid_amount, 0))');

        $owingStudents = $owingStudentsQuery->get()
            ->groupBy('term_name')
            ->map(function ($termGroup, $term_name) use ($classDescId) {
                return [
                    'term' => $term_name,
                    'classes' => $termGroup->groupBy('class_name')->map(function ($classGroup, $class_name) use ($classDescId) {
                        return [
                            'class_name' => $class_name,
                            'arms' => $classGroup->groupBy('arm_name')->map(function ($armGroup, $arm_name) use ($classDescId) {
                                return [
                                    'arm_name' => $arm_name,
                                    'students' => $armGroup->map(function ($student) use ($classDescId) {
                                        return [
                                            'name' => $student->name,
                                            'amount_owed' => $student->schedule_amount - $student->paid_amount
                                        ];
                                    })->values()->toArray()
                                ];
                            })->values()->toArray()
                        ];
                    })->values()->toArray()
                ];
            })->filter(fn($term) => !empty($term['classes']))->values()->toArray();

        // Generate CSV
        $filename = 'Outstanding_Breakdown_' . str_replace('/', '_', $session) . '_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Cache-Control' => 'max-age=0',
        ];

        $callback = function () use ($owingStudents, $subschool_details, $session) {
            $file = fopen('php://output', 'w');

            // Add CSV headers
            fputcsv($file, ['Outstanding Breakdown for ' . $subschool_details . ' - Session: ' . $session]);
            fputcsv($file, []); // Empty row for spacing

            if (empty($owingStudents)) {
                fputcsv($file, ['No data available']);
                fclose($file);
                return;
            }

            foreach ($owingStudents as $termData) {
                fputcsv($file, ['Term: ' . $termData['term']]);
                foreach ($termData['classes'] as $classData) {
                    fputcsv($file, ['Class: ' . $classData['class_name']]);
                    foreach ($classData['arms'] as $armData) {
                        fputcsv($file, ['Arm: ' . $armData['arm_name']]);
                        fputcsv($file, ['S/N', 'Student Name', 'Total Amount Owed (NGN)']);
                        foreach ($armData['students'] as $index => $student) {
                            fputcsv($file, [
                                $index + 1,
                                $student['name'],
                                number_format($student['amount_owed'], 2)
                            ]);
                        }
                        fputcsv($file, []); // Empty row for spacing
                    }
                }
                fputcsv($file, []); // Empty row for spacing
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function compulsoryAnalytics(Request $request)
    {
        $ses_term = $request->filters['sessionTermID'] ?? null;
        $classDescID = $request->filters['classDescId'] ?? null;
        $prog_id = $request->filters['progId'] ?? null;
        $subschool_id = Cookie::get('current_sub_school');

        $filters = $request->filters ?? [];

        // Query for total expected (schedule amount) grouped by class and arm
        $totalCompschedule = BursaryInvoice::join('bursary_schedules', 'bursary_invoices.bursary_schedule_id', '=', 'bursary_schedules.id')
            ->join('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', '=', 'bursary_payment_names.id')
            ->join('class_descriptions', 'bursary_schedules.class_id', '=', 'class_descriptions.id')
            ->join('classes', 'class_descriptions.class_id', '=', 'classes.id')
            ->join('programmes', 'programmes.division_id', '=', 'classes.division_id')
            ->where('bursary_payment_names.pay_option', 'COMPULSORY')
            ->where('bursary_schedules.sub_school_id', $subschool_id)
            ->when(!empty($filters['sessionTermID']), function ($query) use ($ses_term) {
                $query->where('bursary_invoices.session_term_id', $ses_term);
            })
            ->when(!empty($filters['classDescId']), function ($query) use ($classDescID) {
                $query->where('bursary_schedules.class_id', $classDescID);
            })
            ->when(!empty($filters['progId']), function ($query) use ($prog_id) {
                $query->where('programmes.id', $prog_id);
            })
            ->selectRaw('classes.class_name, class_descriptions.arm_name, SUM(bursary_invoices.schedule_amount) as total_expected')
            ->groupBy('classes.class_name', 'class_descriptions.arm_name')
            ->get();

        // Query for total paid (transaction amount) grouped by class and arm
        $totalComptransaction = BursaryInvoice::join('bursary_schedules', 'bursary_invoices.bursary_schedule_id', '=', 'bursary_schedules.id')
            ->join('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', '=', 'bursary_payment_names.id')
            ->join('class_descriptions', 'bursary_schedules.class_id', '=', 'class_descriptions.id')
            ->join('classes', 'class_descriptions.class_id', '=', 'classes.id')
            ->join('programmes', 'programmes.division_id', '=', 'classes.division_id')
            ->where('bursary_payment_names.pay_option', 'COMPULSORY')
            ->where('bursary_schedules.sub_school_id', $subschool_id)
            ->where('bursary_invoices.status', 'complete')
            ->when(!empty($filters['sessionTermID']), function ($query) use ($ses_term) {
                $query->where('bursary_invoices.session_term_id', $ses_term);
            })
            ->when(!empty($filters['classDescId']), function ($query) use ($classDescID) {
                $query->where('bursary_schedules.class_id', $classDescID);
            })
            ->when(!empty($filters['progId']), function ($query) use ($prog_id) {
                $query->where('programmes.id', $prog_id);
            })
            ->selectRaw('classes.class_name, class_descriptions.arm_name, SUM(bursary_invoices.paid_amount) as total_paid')
            ->groupBy('classes.class_name', 'class_descriptions.arm_name')
            ->get();
        // Merge the data and calculate balance
        $analytics = [];
        foreach ($totalCompschedule as $schedule) {
            $class_identifier = $schedule->class_name . ' ' . strtoupper($schedule->arm_name);
            $paid = $totalComptransaction->first(function ($item) use ($schedule) {
                return $item->class_name === $schedule->class_name && $item->arm_name === $schedule->arm_name;
            });
            $analytics[] = [
                'class_name' => $class_identifier, // e.g., JSS1 Red
                'total_expected' => $schedule->total_expected,
                'total_paid' => $paid ? $paid->total_paid : 0,
                'balance' => $schedule->total_expected - ($paid ? $paid->total_paid : 0),
            ];
        }

        return response()->json([
            'analytics' => $analytics,
        ]);
    }

    public function fetchOptionalAnalytics(Request $request)
    {
        $filters = $request->filters ?? [];
        $ses_term = $filters['sessionTermID'] ?? null;
        $classDescID = $filters['classDescId'] ?? null;
        $prog_id = $filters['progId'] ?? null;
        $subschool_id = Cookie::get('current_sub_school');

        if (!$classDescID || !DB::table('class_descriptions')->where('id', $classDescID)->exists()) {
            return response()->json(['error' => 'Invalid class description ID'], 400);
        }

        // Fetch class name and arm
        $class = DB::table('class_descriptions')
            ->join('program_class', 'class_descriptions.program_class_id', '=', 'program_class.id')
            ->join('classes', 'program_class.class_id', '=', 'classes.id')
            ->where('class_descriptions.id', $classDescID)
            ->select('classes.class_name', 'class_descriptions.arm_name')
            ->first();

        $className = $class ? $class->class_name . ' ' . strtoupper($class->arm_name) : 'Unknown';

        // Total expected
        $totalExpected = BursaryInvoice::join('bursary_schedules', 'bursary_invoices.bursary_schedule_id', '=', 'bursary_schedules.id')
            ->join('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', '=', 'bursary_payment_names.id')
            ->join('student_registrations', function ($join) use ($ses_term) {
                $join->on('student_registrations.user_id', '=', 'bursary_invoices.user_id')
                    ->where('student_registrations.session_term_id', '=', $ses_term);
            })
            ->where('student_registrations.class_description_id', $classDescID)
            ->where('bursary_payment_names.pay_option', 'OPTIONAL')
            ->where('bursary_schedules.sub_school_id', $subschool_id)
            ->when($prog_id, fn($query) => $query->where('student_registrations.programme_id', $prog_id))
            ->when($ses_term, fn($query) => $query->where('bursary_invoices.session_term_id', $ses_term))
            ->sum('bursary_invoices.schedule_amount');

        // Total paid
        $totalPaid = BursaryInvoice::join('bursary_schedules', 'bursary_invoices.bursary_schedule_id', '=', 'bursary_schedules.id')
            ->join('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', '=', 'bursary_payment_names.id')
            ->join('student_registrations', function ($join) use ($ses_term) {
                $join->on('student_registrations.user_id', '=', 'bursary_invoices.user_id')
                    ->where('student_registrations.session_term_id', '=', $ses_term);
            })
            ->where('student_registrations.class_description_id', $classDescID)
            ->where('bursary_payment_names.pay_option', 'OPTIONAL')
            ->where('bursary_schedules.sub_school_id', $subschool_id)
            ->where('bursary_invoices.status', 'complete')
            ->when($prog_id, fn($query) => $query->where('student_registrations.programme_id', $prog_id))
            ->when($ses_term, fn($query) => $query->where('bursary_invoices.session_term_id', $ses_term))
            ->sum('bursary_invoices.paid_amount');

        $paidStudents = $this->getPaidOptionalStudents($ses_term, $classDescID, $prog_id, $subschool_id);

        $owingStudents = $this->getOwingOptionalStudents($ses_term, $classDescID, $prog_id, $subschool_id);

        // Final JSON response
        return response()->json([
            'analytics' => [
                [
                    'class_name' => $className,
                    'total_expected' => $totalExpected,
                    'total_paid' => $totalPaid,
                    'balance' => $totalExpected - $totalPaid
                ]
            ],
            'paid_students' => $paidStudents,
            'owing_students' => $owingStudents,
        ]);
    }
    private function getPaidOptionalStudents($ses_term, $classDescID, $prog_id, $subschool_id)
    {
        return DB::table('student_registrations')
            ->join('users', 'users.id', '=', 'student_registrations.user_id')
            ->leftJoin('bursary_invoices', function ($join) use ($ses_term) {
                $join->on('student_registrations.user_id', '=', 'bursary_invoices.user_id')
                    ->where('bursary_invoices.session_term_id', '=', $ses_term)
                    ->where('bursary_invoices.status', 'complete');
            })
            ->leftJoin('bursary_schedules', 'bursary_invoices.bursary_schedule_id', '=', 'bursary_schedules.id')
            ->leftJoin('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', '=', 'bursary_payment_names.id')
            ->leftJoin('class_descriptions', 'student_registrations.class_description_id', '=', 'class_descriptions.id')
            ->leftJoin('program_class', 'class_descriptions.program_class_id', '=', 'program_class.id')
            ->leftJoin('classes', 'program_class.class_id', '=', 'classes.id')
            ->leftJoin('programmes', 'programmes.division_id', '=', 'classes.division_id')
            ->leftJoin('session_terms', 'bursary_invoices.session_term_id', '=', 'session_terms.id')
            ->leftJoin('terms', 'session_terms.term_id', '=', 'terms.id')
            ->leftJoin('sessions', 'session_terms.session_id', '=', 'sessions.id')
            ->where('student_registrations.session_term_id', $ses_term)
            ->where('student_registrations.class_description_id', $classDescID)
            ->where('bursary_payment_names.pay_option', 'OPTIONAL')
            ->where('bursary_schedules.sub_school_id', $subschool_id)
            ->when($prog_id, fn($q) => $q->where('programmes.id', $prog_id))
            ->selectRaw('
            student_registrations.user_id,
            classes.class_name,
            class_descriptions.arm_name,
            terms.term_name,
            sessions.sesname as session_name,
            users.fname,
            users.lname,
            SUM(COALESCE(bursary_invoices.paid_amount, 0)) as paid_amount
        ')
            ->groupBy(
                'student_registrations.user_id',
                'classes.class_name',
                'class_descriptions.arm_name',
                'terms.term_name',
                'sessions.sesname',
                'users.fname',
                'users.lname'
            )
            ->havingRaw('SUM(COALESCE(bursary_invoices.paid_amount, 0)) > 0')
            ->get()
            ->groupBy('session_name')
            ->map(function ($termGroup, $session_name) {
                return [
                    'session_name' => $session_name,
                    'term' => $termGroup->groupBy('term_name')->map(function ($group, $term_name) {
                        return [
                            'term' => $term_name,
                            'classes' => $group->groupBy('class_name')->map(function ($classGroup, $class_name) {
                                return [
                                    'class_name' => $class_name,
                                    'arms' => $classGroup->groupBy('arm_name')->map(function ($armGroup, $arm_name) {
                                        return [
                                            'arm_name' => $arm_name,
                                            'students' => $armGroup->map(function ($student) {
                                                return [
                                                    'student_name' => $student->fname . ' ' . $student->lname,
                                                    'paid_amount' => $student->paid_amount,
                                                ];
                                            })->values()->toArray(),
                                        ];
                                    })->values()->toArray(),
                                ];
                            })->values()->toArray(),
                        ];
                    })->values()->toArray(),
                ];
            })->values()->toArray();
    }
    private function getOwingOptionalStudents($ses_term, $classDescID, $prog_id, $subschool_id)
    {
        return DB::table('student_registrations')
            ->join('users', 'users.id', '=', 'student_registrations.user_id')
            ->leftJoin('bursary_invoices', function ($join) use ($ses_term) {
                $join->on('student_registrations.user_id', '=', 'bursary_invoices.user_id')
                    ->where('bursary_invoices.session_term_id', '=', $ses_term);
            })
            ->leftJoin('bursary_schedules', 'bursary_invoices.bursary_schedule_id', '=', 'bursary_schedules.id')
            ->leftJoin('bursary_payment_names', 'bursary_schedules.bursary_payment_name_id', '=', 'bursary_payment_names.id')
            ->leftJoin('class_descriptions', 'student_registrations.class_description_id', '=', 'class_descriptions.id')
            ->leftJoin('program_class', 'class_descriptions.program_class_id', '=', 'program_class.id')
            ->leftJoin('classes', 'program_class.class_id', '=', 'classes.id')
            ->leftJoin('programmes', 'programmes.division_id', '=', 'classes.division_id')
            ->leftJoin('session_terms', 'bursary_invoices.session_term_id', '=', 'session_terms.id')
            ->leftJoin('terms', 'session_terms.term_id', '=', 'terms.id')
            ->leftJoin('sessions', 'session_terms.session_id', '=', 'sessions.id')
            ->where('student_registrations.session_term_id', $ses_term)
            ->where('student_registrations.class_description_id', $classDescID)
            ->where('bursary_payment_names.pay_option', 'OPTIONAL')
            ->where('bursary_schedules.sub_school_id', $subschool_id)
            ->when($prog_id, fn($q) => $q->where('programmes.id', $prog_id))
            ->selectRaw('
            student_registrations.user_id,
            classes.class_name,
            class_descriptions.arm_name,
            terms.term_name,
            sessions.sesname as session_name,
            users.fname,
            users.lname,
            SUM(COALESCE(bursary_invoices.schedule_amount, 0)) as schedule_amount,
            SUM(COALESCE(bursary_invoices.paid_amount, 0)) as paid_amount
        ')
            ->groupBy(
                'student_registrations.user_id',
                'classes.class_name',
                'class_descriptions.arm_name',
                'terms.term_name',
                'sessions.sesname',
                'users.fname',
                'users.lname'
            )
            ->havingRaw('SUM(COALESCE(bursary_invoices.schedule_amount, 0)) > SUM(COALESCE(bursary_invoices.paid_amount, 0))')
            ->get()
            ->groupBy('session_name')
            ->map(function ($termGroup, $session_name) {
                return [
                    'session_name' => $session_name,
                    'term' => $termGroup->groupBy('term_name')->map(function ($group, $term_name) {
                        return [
                            'term' => $term_name,
                            'classes' => $group->groupBy('class_name')->map(function ($classGroup, $class_name) {
                                return [
                                    'class_name' => $class_name,
                                    'arms' => $classGroup->groupBy('arm_name')->map(function ($armGroup, $arm_name) {
                                        return [
                                            'arm_name' => $arm_name,
                                            'students' => $armGroup->map(function ($student) {
                                                return [
                                                    'student_name' => $student->fname . ' ' . $student->lname,
                                                    'balance' => $student->schedule_amount - $student->paid_amount,
                                                ];
                                            })->values()->toArray(),
                                        ];
                                    })->values()->toArray(),
                                ];
                            })->values()->toArray(),
                        ];
                    })->values()->toArray(),
                ];
            })->values()->toArray();
    }

    public function generateOptionalAnalyticsExcel(Request $request)
    {
        $subschool_id = Cookie::get('current_sub_school');
        $subschool_details = SubSchool::where('id', $subschool_id)->first()->sub_sch_name;

        // Get data from request
        $analytics = $request->input('analytics', []);
        $paid_students = $request->input('paid_students', []);
        $owing_students = $request->input('owing_students', []);

        // Generate CSV
        $filename = 'Optional_Analytics_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Cache-Control' => 'max-age=0',
        ];

        $callback = function () use ($analytics, $paid_students, $owing_students, $subschool_details) {
            $file = fopen('php://output', 'w');

            // CSV headers and analytics section
            fputcsv($file, ['Optional Analytics for ' . $subschool_details]);
            fputcsv($file, ['Session', 'Class', 'Total Expected (NGN)', 'Total Paid (NGN)', 'Balance (NGN)']);

            foreach ($analytics as $row) {
                preg_match('/^([^-\s]+)\s*-\s*(.+)$/', $row['class_name'], $matches);
                $session = $matches[1] ?? 'N/A';
                $class = $matches[2] ?? $row['class_name'];
                fputcsv($file, [
                    $session,
                    $class,
                    number_format($row['total_expected'], 2),
                    number_format($row['total_paid'], 2),
                    number_format($row['balance'], 2),
                ]);
            }

            // paid students section
            if (!empty($paid_students)) {
                fputcsv($file, ['']);
                fputcsv($file, ['Paid Students']);
                fputcsv($file, ['Session', 'Term', 'Class', 'Arm', 'Student Name', 'Amount Paid (NGN)']);
                foreach ($paid_students as $paid) {
                    foreach ($paid['term'] as $term) {
                        foreach ($term['classes'] as $class) {
                            foreach ($class['arms'] as $arm) {
                                foreach ($arm['students'] as $student) {
                                    fputcsv($file, [
                                        $paid['session_name'],
                                        $term['term'],
                                        $class['class_name'],
                                        $arm['arm_name'],
                                        $student['student_name'],
                                        number_format($student['paid_amount'], 2),
                                    ]);
                                }
                            }
                        }
                    }
                }
            }

            // owing students section
            if (!empty($owing_students)) {
                fputcsv($file, ['']);
                fputcsv($file, ['Owing Students']);
                fputcsv($file, ['Session', 'Term', 'Class', 'Arm', 'Student Name', 'Amount Owed (NGN)']);
                foreach ($owing_students as $owing) {
                    foreach ($owing['term'] as $term) {
                        foreach ($term['classes'] as $class) {
                            foreach ($class['arms'] as $arm) {
                                foreach ($arm['students'] as $student) {
                                    fputcsv($file, [
                                        $owing['session_name'],
                                        $term['term'],
                                        $class['class_name'],
                                        $arm['arm_name'],
                                        $student['student_name'],
                                        number_format($student['balance'], 2),
                                    ]);
                                }
                            }
                        }
                    }
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function generateOptionalBreakdownExcel(Request $request)
    {
        $subschool_id = Cookie::get('current_sub_school');
        $subschool_details = SubSchool::where('id', $subschool_id)->first()->sub_sch_name ?? 'Unknown Subschool';
        $session = $request->input('session');
        $metric = $request->input('metric');
        $data = $request->input('data', []);

        // Generate CSV
        $filename = "Optional_{$metric}_Breakdown_" . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Cache-Control' => 'max-age=0',
        ];

        $callback = function () use ($data, $subschool_details, $metric, $session) {
            $file = fopen('php://output', 'w');

            // Add CSV headers
            fputcsv($file, ["Optional {$metric} Breakdown for {$subschool_details} - Session: {$session}"]);
            fputcsv($file, ['Term', 'Student Name', ($metric === 'paid' ? 'Amount Paid (NGN)' : 'Amount Owed (NGN)')]);

            // Add data rows
            foreach ($data as $termData) {
                fputcsv($file, [$termData['term'], '', '']); // Term header
                foreach ($termData['students'] as $index => $student) {
                    fputcsv($file, [
                        '',
                        $student['name'],
                        number_format($metric === 'paid' ? $student['amount_paid'] : $student['amount_owed'], 2),
                    ]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
