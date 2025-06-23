<?php

namespace App\Http\Controllers\App\Bursary;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessBursaryInvoices;
use App\Tenant\Bursary\BursaryPaymentCategory;
use App\Tenant\Bursary\BursaryPaymentName;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\Tenant\Bursary\BursarySchedule;
use App\Tenant\BursaryInvoice;
use App\Tenant\Classes;
use App\Tenant\Result\ResultCommentNomenclature;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use App\Tenant\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class BursaryInvoiceController extends Controller
{
    public function view_pay_schedule()
    {
        return Inertia::render('App/Bursary/ManagePayCategory/PayCategoriesDisplay');
    }

    //function to render invoice page created on 04/15/2024
    public function index($tenant_id, $user_id, $session_term_id)
    {
        tenancy()->initialize($tenant_id);

        $student_info =  DB::table('student_registrations as sr')
            ->join('session_terms as st', 'st.id', 'sr.session_term_id')
            ->join('sessions as sess', 'sess.id', 'st.session_id')
            ->join('terms as t', 't.id', 'st.term_id')
            ->join('class_descriptions as cd', 'cd.id', 'sr.class_description_id')
            ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
            ->join('classes as cls', 'cls.id', 'pc.class_id')
            ->join('programmes as prog', 'prog.id', 'pc.program_id')
            ->join('sub_schools as sub_sch', 'sub_sch.id', 'st.sub_school_id')
            ->join('users as u', 'u.id', 'sr.user_id')
            ->select(
                'u.lname',
                'u.fname',
                'u.mname',
                'u.image',
                'cls.class_name',
                'cd.arm_name',
                'prog.prog_name',
                'st.sub_school_id',
                'sess.sesname',
                't.term_name',
                'sub_sch.sub_sch_name',
                'sub_sch.sub_sch_email',
                'sub_sch.sub_sch_phone',
                'sub_sch.image as school_image',
                'sub_sch.sub_sch_address',
                'sub_sch.sub_sch_email',
                'sub_sch.sub_sch_phone',
                'sr.session_term_id',
                'sr.user_id'
            )
            ->where(['sr.user_id' => $user_id, 'sr.session_term_id' => $session_term_id])
            ->first();

        return Inertia::render('App/Bursary/InvoiceGeneral/Index', [
            'tenantId' => $tenant_id,
            'student' => $student_info
        ]);
    }


    public function fetch_schedule(Request $request)
    {
        // dd($request->all());
        $subschid = Cookie::get('current_sub_school');

        $fetchPaymentName = BursaryPaymentName::whereHas('payschedules', function ($query) use ($subschid, $request) {
            $query->where([['sub_school_id', $subschid], ['session_term_id', $request->input('selectedSessterm')], ['class_id', $request->input('selectedClass')], ['status', 'active']]);
        })
            ->with(['payschedules' => function ($query) use ($subschid, $request) {
                $query->where([['sub_school_id', $subschid], ['session_term_id', $request->input('selectedSessterm')], ['class_id', $request->input('selectedClass')], ['status', 'active']]);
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


    public function generateInvoice(Request $request)
    {
        $selectedSessterm = $request->selectedSessterm;
        $selectedClass = $request->selectedClass;
        $categoryData = [];

        $invoice_data = $this->fetch_schedule($request);

        foreach ($invoice_data['payment_names'] as $pay_name) {
            if ($pay_name['pay_option'] === "COMPULSORY") {
                foreach ($pay_name['category'] as $category) {
                    if (isset($category['schedule_id'])) {
                        $categoryData[] = [
                            "paymentId" => $pay_name['id'],
                            "categoryId" => $category['category_id'],
                            "schedule_id" => $category['schedule_id'],
                            "scheduleAmount" => $category['schedule_amount'],
                        ];
                    }
                }
            }
        }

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

        foreach ($classes as $key => $class) {

            # code...
            $getStudentBursaryInvoice = BursaryInvoice::join('bursary_schedules as bs', 'bs.id', 'bursary_invoices.bursary_schedule_id')
                ->where(['bs.class_id' => $class->id, 'bursary_invoices.session_term_id' => $selectedSessterm])->first();

            if (is_null($getStudentBursaryInvoice)) {
                $class->invoice_status = 'no';
            } else {
                $class->invoice_status = 'yes';
            }
        };

        // $getStudentBursaryInvoice = BursaryInvoice::where(['user_id'=>$user_id,'session_term_id'=>$sessTermId])->get();
        return response()->json(['data' => $classes, 'message' => 'Data saved successfully']);
    }



    public function fetch_invoice(Request $request, $tenant_id, $sub_school_id)
    {
        tenancy()->initialize($tenant_id);
        $compulsory_invoice = [];
        $optional_invoice = [];
        $compulsory_total = ['schedule_amount' => 0, 'paid_amount' => 0, 'balance' => 0];
        $optional_total = ['schedule_amount' => 0, 'paid_amount' => 0, 'balance' => 0];
        $total_balance = 0;
        $invoice_number = '';
        $due_balance = 0;

        $nomenclature = ResultCommentNomenclature::where(['sub_school_id' => $sub_school_id, 'id' => 1])->first();


        $invoices = BursaryInvoice::join('bursary_schedules as bs', 'bursary_invoices.bursary_schedule_id', 'bs.id')
            ->join('bursary_payment_names as bpn', 'bpn.id', 'bs.bursary_payment_name_id')
            ->select('bursary_invoices.*')
            ->where(['bursary_invoices.user_id' => $request->user_id, 'bursary_invoices.session_term_id' => $request->session_term_id])->get();


        $outstanding_invoices = BursaryInvoice::where('bursary_invoices.user_id', $request->user_id)
            ->where('bursary_invoices.session_term_id', '!=', $request->session_term_id)
            ->sum('balance');

        foreach ($invoices as $invoice) {

            if (isset($invoice->scheduleInfo) && isset($invoice->scheduleInfo['paymentname'])) {
                $invoice_number = $invoice->invoice_number;

                $total_balance += $invoice->balance;
                $due_balance =   $total_balance + $outstanding_invoices;
                // Check if pay_option is compulsory
                if ($invoice->scheduleInfo['paymentname']['pay_option'] === 'COMPULSORY') {
                    $compulsory_invoice[] = $invoice;
                    $compulsory_total['schedule_amount'] += $invoice->schedule_amount;
                    $compulsory_total['paid_amount'] += $invoice->paid_amount;
                    $compulsory_total['balance'] += $invoice->balance;
                } else {
                    $optional_invoice[] = $invoice;
                    $optional_total['schedule_amount'] += $invoice->schedule_amount;
                    $optional_total['paid_amount'] += $invoice->paid_amount;
                    $optional_total['balance'] += $invoice->balance;
                }
            }
        }
        return response()->json([
            'compulsory_invoice' => $compulsory_invoice,
            'optional_invoice' => $optional_invoice,
            'compulsory_total' => $compulsory_total,
            'optional_total' => $optional_total,
            'total_balance' => $total_balance,
            'invoice_number' => $invoice_number,
            'nomenclature' => $nomenclature,
            'outstanding_balance' => $outstanding_invoices,
            'due_balance' => $due_balance,
            'message' => 'Data saved successfully'
        ]);
    }

    public function revenue_amount(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $from_date = $request->input('filters.from');
        $to_date = $request->input('filters.to');
        $search = $request->input('filters.search');

        $revenue_amount = DB::table('bursary_payment_names as bpn')
            ->join('bursary_schedules as bs', 'bs.bursary_payment_name_id', 'bpn.id')
            ->join('bursary_payment_transactions as bpt', 'bpt.bursary_schedule_id', 'bs.id')
            ->select(
                'bpn.id as bursary_payment_id',
                'bpn.name as revenue_name',
                'bpn.rev_code as revenue_code',
                'bpt.trans_date',
                DB::raw('COUNT(bpt.id) as transaction_count'),
                DB::raw('SUM(bpt.amount_paid) as amount'),
            )
            ->where(['bs.sub_school_id' => $subschid, 'bpt.status' => 'APPROVED'])
            ->groupBy('bpn.name')
            ->orderBy('bpn.rev_code');

        if ($request->has('filters')) {
            if (!is_null($from_date) && !is_null($to_date)) {
                $revenue_amount->whereBetween('bpt.trans_date', [$from_date, $to_date]);
            }

            if (!is_null($search)) {
                $revenue_amount->where('bpn.name', 'LIKE', "%{$search}%")
                    ->orWhere('bpn.rev_code', 'LIKE', "%{$search}%");
            }
        }
        return $revenue_amount->paginate(10);
    }

    public function bursaryTransDetails(Request $request)
    {
        // dd($request->payment_id);

        $from_date = $request->input('filters.from');
        $to_date = $request->input('filters.to');
        $search = $request->input('filters.search');


        $subschid = Cookie::get('current_sub_school');
        $revenue_amount = DB::table('bursary_payment_transactions as bpt')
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
                'bpt.payment_type',
                'bpn.name',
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
                'bs.sub_school_id' => $subschid,
                'bpn.id' => $request->payment_id
            ])
            ->groupBy('bpt.orderid');


        if ($request->has('filters')) {
            if (!is_null($from_date) && !is_null($to_date)) {
                $revenue_amount->whereBetween('bpt.trans_date', [$from_date, $to_date]);
            }

            if (!is_null($search)) {
                $revenue_amount->where('bpn.name', 'LIKE', "%{$search}%")
                    ->orWhere('bpn.rev_code', 'LIKE', "%{$search}%");
            }
        }

        $revenue_amount_data = $revenue_amount->paginate(20);

        return $revenue_amount_data;
    }


    public function generate_reveneue_csv(Request $request)
    {
        $from_date = $request->input('filters.from');
        $to_date = $request->input('filters.to');
        $search = $request->input('filters.search');

        $subschool_id = Cookie::get('current_sub_school');
        $subschool_details = SubSchool::where('id', $subschool_id)->first()->sub_sch_name;

        $revenue_name = $request->input('revenue_name');


        $subschid = Cookie::get('current_sub_school');
        $revenue_amount = DB::table('bursary_payment_transactions as bpt')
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
                'bpt.payment_type',
                'bpn.name',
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
                'bs.sub_school_id' => $subschid,
                'bpn.id' => $request->payment_id
            ])
            ->groupBy('bpt.orderid');

        if ($request->has('filters')) {
            if (!is_null($from_date) && !is_null($to_date)) {
                $revenue_amount->whereBetween('bpt.trans_date', [$from_date, $to_date]);
            }

            if (!is_null($search)) {
                $revenue_amount->where('bpn.name', 'LIKE', "%{$search}%")
                    ->orWhere('bpn.rev_code', 'LIKE', "%{$search}%");
            }
        }

        $revenue_amount_data = $revenue_amount->get();

        // dd($revenue_amount_data);

        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();


        // Set workbook security
        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword($subschool_details);


        $spreadsheet->getProperties()
            ->setCreator($subschool_details)
            ->setTitle($subschool_details)
            ->setSubject("Revenue Transaction")
            ->setManager("8ukkjkii")
            ->setDescription("Revenue Transaction")
            ->setKeywords("office 2007 openxml Result ")
            ->setCategory("Revenue Transaction");

        $sheet = $spreadsheet->getActiveSheet();

        // Set protection for cells
        $sheet->protectCells('A1:G6', $subschool_details);
        $sheet->getProtection()->setSheet(true);


        // Merge cells and set styles
        $sheet->mergeCells('A1:G1');
        // $sheet->getStyle('A1:G1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
        $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID);
        // $sheet->getStyle('A1:G1')->getFill()->getStartColor()->setARGB('FF0000');
        $sheet->getStyle('A1:G4')->getAlignment()->setWrapText(true);
        $sheet->getRowDimension('1')->setRowHeight(20);

        $sheet->setCellValue('A1', 'Revenue Transaction For '. '-'. ' ' . $subschool_details);
        $sheet->mergeCells('A2:G2');
        // $sheet->setCellValue('A2', 'Payment Name');
        $sheet->mergeCells('A3:G3');
        $sheet->setCellValue('A3', 'Revenue Transaction Name: ' . $revenue_name);
        // $sheet->mergeCells('A4:G4');
        // $sheet->setCellValue('A4', 'Class:- ' . $classes->class_name);
        $sheet->getColumnDimension('A')->setWidth(4);

        // Style title
        $styleArray = [
            'font' => [
                'bold' => true,
                'size' => 18,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ];
        $sheet->getStyle('A1:G1')->applyFromArray($styleArray);
        $sheet->getRowDimension('1')->setRowHeight(40);

        $styleNameArray = [
            'font' => [
                'bold' => true,
                'size' => 16,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ];
        $sheet->getStyle('A3:G3')->applyFromArray($styleNameArray);
        $sheet->getRowDimension('1')->setRowHeight(20);


        // Loop through data and add it to the sheet
        $row = 7; // Start adding data from row 7
        $counter = 1;
        foreach ($revenue_amount_data as $data) {
            // Access properties correctly, e.g. $data->bulk_orderid
            $sheet->setCellValue('A' . $row, $counter); // Transaction ID
            $sheet->setCellValue('B' . $row, $data->bulk_orderid); // Transaction ID
            $sheet->setCellValue('C' . $row, $data->lname . ' ' . $data->fname . ' ' . $data->mname); // Paid By
            $sheet->setCellValue('D' . $row, $data->description); // Payment Description
            $sheet->setCellValue('E' . $row, $data->amount_paid); // Amount Paid
            $sheet->setCellValue('F' . $row, $data->trans_date); // Transaction Date
            $sheet->setCellValue('G' . $row, $data->payment_type); // Transaction Date

            $counter++;

            $row++;
        }

        // Set headers and column widths
        $sheet->setCellValue('A6', '#');
        $sheet->getColumnDimension('A')->setWidth(7);
        $sheet->setCellValue('B6', 'Transaction ID');
        $sheet->getColumnDimension('B')->setWidth(60);
        $sheet->setCellValue('C6', 'Paid By');
        $sheet->getColumnDimension('C')->setWidth(40);
        $sheet->setCellValue('D6', 'Payment Description');
        $sheet->getColumnDimension('D')->setWidth(40);
        $sheet->setCellValue('E6', 'Amount Paid');
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->setCellValue('F6', 'Transaction Date');
        $sheet->getColumnDimension('F')->setWidth(30);
        $sheet->setCellValue('G6', 'Payment Type');
        $sheet->getColumnDimension('G')->setWidth(15);

        $styleArrayHeader = [
            'font' => [
                'bold' => true,
                'size' => 14,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
        ];

        $sheet->getStyle('A6:G6')->applyFromArray($styleArrayHeader);


        // return $revenue_amount;

        $writer = new Xlsx($spreadsheet);
        return $writer->save('php://output');
    }

    public function fetch_settlement_excel(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');
        $paymentId = $request->payment_id;

        $revenueAmount = DB::table('bursary_payment_transactions as bpt')
            ->join('bursary_schedules as bs', 'bpt.bursary_schedule_id', '=', 'bs.id')
            ->join('bursary_payment_names as bpn', 'bs.bursary_payment_name_id', '=', 'bpn.id')
            ->join('program_class as pc', 'pc.class_id', '=', 'bs.class_id')
            ->join('classes as cls', 'cls.id', '=', 'pc.class_id')
            ->join('class_descriptions as cd', 'cd.program_class_id', '=', 'pc.id')
            ->join('users as u', 'u.id', '=', 'bpt.user_id')
            ->select(
                'bpt.bulk_orderid',
                'bpt.description',
                'bpt.amount_paid',
                'bpt.trans_date',
                'bpn.name',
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
                ['bpt.status', '=', 'APPROVED'],
                ['bs.sub_school_id', '=', $subschid],
                ['bpn.id', '=', $paymentId]
            ])
            ->groupBy('bpt.orderid')
            ->get();

        // Create a new Spreadsheet object
        $spreadsheet = new Spreadsheet();

        // Get the active sheet in the spreadsheet
        $sheet = $spreadsheet->getActiveSheet();

        // Set column headers
        $sheet->setCellValue('A1', 'Transaction ID');
        $sheet->setCellValue('B1', 'Paid By');
        $sheet->setCellValue('C1', 'Payment Description');
        $sheet->setCellValue('D1', 'Amount Paid');
        $sheet->setCellValue('E1', 'Transaction Date');

        $sheet->getColumnDimension('A')->setWidth(50);       //  set column width for column B
        $sheet->getColumnDimension('B')->setWidth(60);       //  set column width for column B
        $sheet->getColumnDimension('C')->setWidth(50);       //  set column width for column B
        $sheet->getColumnDimension('D')->setWidth(20);       //  set column width for column B
        $sheet->getColumnDimension('E')->setWidth(40);


        // Array containing Bold fomatting for defined cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];
        $sizeArray = [
            'font' => [
                'bold' => true,
                'size' => 18
            ]
        ];
        //  Array containing border outline for defined cells
        $outlineArray = [
            'borders' => [
                'outline' => [
                    'borderStyle' => Border::BORDER_THIN,
                    //'color' => ['argb' => 'FFFF0000'],
                ],
            ],
        ]; //  set column width for column B
        $sheet->getStyle('A1')->applyFromArray($outlineArray);
        $sheet->getStyle('B1')->applyFromArray($outlineArray);
        $sheet->getStyle('C1')->applyFromArray($outlineArray);
        $sheet->getStyle('D1')->applyFromArray($outlineArray);
        $sheet->getStyle('E1')->applyFromArray($outlineArray);
        // Add more column headers as needed

        $sheet->getRowDimension('1')->setRowHeight(20);            //  set row height for row
        $sheet->getStyle('D')->getAlignment()->setHorizontal('center');            //  set row height for row



        // Populate the rows with data from the query
        $row = 2; // Start from the second row (1-based index)
        foreach ($revenueAmount as $data) {
            $sheet->setCellValue('A' . $row, $data->bulk_orderid);
            $sheet->setCellValue('B' . $row, ($data->lname . ' ' . $data->fname . ' ' . $data->mname));
            $sheet->setCellValue('C' . $row, $data->description);
            $sheet->setCellValue('D' . $row, $data->amount_paid);
            $sheet->setCellValue('E' . $row, $data->trans_date);
            $sheet->getRowDimension($row)->setRowHeight(20);

            // Add more cell values as needed
            $row++; // Move to the next row
        }

        // Set response headers for Excel file download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="settlement_data.xlsx"');
        header('Cache-Control: max-age=0');


        // Create Excel file and output to browser
        $writer = new Xlsx($spreadsheet);
        return $writer->save('php://output');

        // Terminate script after file download
    }

    public function outstanding_transaction_details(Request $request)
    {
        // dd($request->payment_id);
        $subschid = Cookie::get('current_sub_school');
        $revenue_amount = DB::table('bursary_payment_transactions as bpt')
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
                'bpn.name',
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
                'bs.sub_school_id' => $subschid,
                'bpn.id' => $request->payment_id,
                'bpt.settlement_id' => NULL
            ])
            ->groupBy('bpt.orderid')
            ->paginate(40);

        return $revenue_amount;
    }

    public function revenue_summary()
    {
        $result = BursaryPaymentTransaction::select(
            DB::raw('SUM(CASE WHEN DATE(trans_date) = CURDATE() THEN amount_paid ELSE 0 END) AS today_total'),
            DB::raw('SUM(CASE WHEN YEARWEEK(trans_date) = YEARWEEK(NOW()) THEN amount_paid ELSE 0 END) AS this_week_total'),
            DB::raw('SUM(CASE WHEN YEAR(trans_date) = YEAR(NOW()) AND MONTH(trans_date) = MONTH(NOW()) THEN amount_paid ELSE 0 END) AS this_month_total'),
            DB::raw('SUM(CASE WHEN YEAR(trans_date) = YEAR(NOW()) THEN amount_paid ELSE 0 END) AS this_year_total')
        )
            ->where('status', "APPROVED")->first();

        return $result;
    }

    public function RevenueChartData(Request $request)
    {
        $payment_names = BursaryPaymentName::where('status', 'active')->get()->toArray();
        $duration_check = '';
        $revenue_amount_array = [];
        $payment_names_array = [];

        if ($request->duration == 'week') {
            // Get the start and end dates of the current week
            $startOfWeek = now()->startOfWeek()->format('Y-m-d');
            $endOfWeek = now()->endOfWeek()->format('Y-m-d');
            $duration_check = " AND  bpt.trans_date BETWEEN '$startOfWeek'  AND '$endOfWeek'";
        }

        if ($request->duration == 'month') {
            // Get the start and end dates of the current month
            $startOfMonth = now()->startOfMonth()->format('Y-m-d');
            $endOfMonth = now()->endOfMonth()->format('Y-m-d');
            $duration_check = " AND  bpt.trans_date BETWEEN '$startOfMonth'  AND '$endOfMonth'";
        }

        $revenue_details = DB::select("
            SELECT SUM(bpt.amount_paid) as total_amount, bpn.name, bpn.id as payment_name_id
            FROM bursary_payment_transactions bpt
            JOIN bursary_schedules bs ON bs.id = bpt.bursary_schedule_id
            JOIN bursary_payment_names bpn ON bpn.id = bs.bursary_payment_name_id
            WHERE bpt.status = 'APPROVED' $duration_check
            GROUP BY bpn.id
        ");

        foreach ($payment_names as $key => $payment) {
            $record = array_search($payment['id'], array_column($revenue_details, 'payment_name_id'));
            $revenue_amount_array[$key] = is_int($record) ? intval($revenue_details[$record]->total_amount) : 0;
            $payment_names_array[$key] = $payment['name'];
        }

        return response()->json(['payment_names' => $payment_names_array, 'revenue_total' => $revenue_amount_array]);
    }

    public function viewClassInvoice($classId, $sessTermId)
    {
        return Inertia::render('App/Bursary/InvoiceGeneral/classInvoice', ['classId' => $classId, 'sessTermId' => $sessTermId]);
    }

    public function generateClassInvoice(Request $request)
    {
        $sub_school_id = Cookie::get('current_sub_school');
        $subschool_info = SubSchool::where('id', $sub_school_id)->first();

        $nomenclature = ResultCommentNomenclature::where(['sub_school_id' => $sub_school_id, 'id' => 1])->first();

        $student_info =  StudentRegistration::with(['class_description' => function ($class) {
            $class->with('myClass.myClass')
                ->with('myClass.myProgramme');
        }])
            ->whereHas('bursaryInvoice', function ($q) use ($request) {
                $q->where('session_term_id', $request->session_term_id);
            })
            ->with(['bursaryInvoice' => function ($q) use ($request) {
                $q->where('session_term_id', $request->session_term_id);
            }])
            ->withCount(['bursaryInvoice' => function ($q) use ($request) {
                $q->where('session_term_id', '!=', $request->session_term_id)
                    ->select(DB::raw('SUM(balance)'));
            }])
            ->join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
            ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
            ->join('users as u', 'u.id', 'student_registrations.user_id')
            ->where(['pc.class_id' => $request->classId, 'student_registrations.session_term_id' => $request->session_term_id])
            ->orderBy('u.lname', 'ASC')
            ->orderBy('u.fname', 'ASC')
            ->orderBy('u.mname', 'ASC')
            ->get();

        foreach ($student_info as $key => $student) {
            // dd($student->class_description->myClass->myClass->class_name);
            $compulsory_invoice = [];
            $optional_invoice = [];
            $compulsory_total = ['schedule_amount' => 0, 'paid_amount' => 0, 'balance' => 0];
            $optional_total = ['schedule_amount' => 0, 'paid_amount' => 0, 'balance' => 0];
            $total_balance = 0;
            $invoice_number = '';
            $due_balance = 0;
            $outstanding_invoices = $student->bursary_invoice_count ? $student->bursary_invoice_count : 0;


            foreach ($student->bursaryInvoice as $invoice) {

                if (isset($invoice->scheduleInfo) && isset($invoice->scheduleInfo['paymentname'])) {
                    $invoice_number = $invoice->invoice_number;

                    $total_balance += $invoice->balance;
                    $due_balance =   $total_balance + $outstanding_invoices;
                    // Check if pay_option is compulsory
                    if ($invoice->scheduleInfo['paymentname']['pay_option'] === 'COMPULSORY') {
                        $compulsory_invoice[] = $invoice;
                        $compulsory_total['schedule_amount'] += $invoice->schedule_amount;
                        $compulsory_total['paid_amount'] += $invoice->paid_amount;
                        $compulsory_total['balance'] += $invoice->balance;
                    } else {
                        $optional_invoice[] = $invoice;
                        $optional_total['schedule_amount'] += $invoice->schedule_amount;
                        $optional_total['paid_amount'] += $invoice->paid_amount;
                        $optional_total['balance'] += $invoice->balance;
                    }
                }
            }

            $student_info[$key] = [
                'compulsory_invoice' => $compulsory_invoice,
                'optional_invoice' => $optional_invoice,
                'compulsory_total' => $compulsory_total,
                'optional_total' => $optional_total,
                'total_balance' => $total_balance,
                'invoice_number' => $invoice_number,
                'nomenclature' => $nomenclature,
                'outstanding_balance' => $outstanding_invoices,
                'due_balance' => $due_balance,
                'student' => [
                    'lname' =>  $student->users->lname,
                    'fname' => $student->users->fname,
                    'mname' => $student->users->mname,
                    'image' => $student->users->image,
                    'class_name' => $student->class_description->myClass->myClass->class_name,
                    'arm_name' => $student->class_description->arm_name,
                    'prog_name' => $student->class_description->myClass->myProgramme->prog_name,
                    'sub_school_id' => $sub_school_id,
                    'sesname' => $student->session_term->session->sesname,
                    'term_name' => $student->session_term->term->term_name,
                    'sub_sch_name' => $subschool_info->sub_sch_name,
                    'sub_sch_email' => $subschool_info->sub_sch_email,
                    'sub_sch_phone' => $subschool_info->sub_sch_phone,
                    'school_image' => $subschool_info->image,
                    'sub_sch_address' => $subschool_info->sub_sch_address,
                    'session_term_id' => $student->session_term_id,
                    'user_id' => $student->user_id
                ]
            ];
        }

        return $student_info;
    }
}
