<?php

namespace App\Http\Controllers;

use App\PaymentTransaction;
use App\Subscription;
use App\Tenant\School;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class BeceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Inertia::render('App/Bece/Index.vue');
    }

    //  BECE result Index
    public function result_index()
    {
        return Inertia::render('App/Bece/Result/Index');
    }

    public function create_transaction(Request $request)
    {
        $transactionData=[];
        $randomBulk ="BULK_ID". Str::random(11);

        foreach ($request->data as $key => $value) {
            $random = Str::random(11);
            $transactionData[]=[
                "trans_id" => $random,
                "tenant_id" => tenant('id'),
                "payment_revenue_head_id" =>3,
                "user_id" => $value['id'],
                "bulk_transaction_id" => $randomBulk,
                "amount" => $request->price,
                "trans_status" => "pending",
                "trans_desc" => "BECE Result view",
                "trans_date" => Carbon::now()->toDateTimeString(),
                "created_at" =>Carbon::now()->toDateTimeString(),
                "updated_at" =>Carbon::now()->toDateTimeString()
            ];
        }

        PaymentTransaction::insert($transactionData);

        activity()->log('New payment transaction created for BECE Result view' . tenant('id'));
        return  response([
            "bulk_id" => $randomBulk,
            "price" => floor((int)$request->price * count($transactionData)),
            "revenue_code" => getPaymentRevenueHead(3)->code
        ]);
    }

    public function create_transaction_response(Request $request)
    {
        return $this->get_payment_status($request->get('transref'), env('AUTO_CREDIT_PRI_KEY'));

    }

    private function get_payment_status($transref, $private_key)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => env('AUTO_CREDIT_URL2', 'http://autocredit.cc') . "/payments/$transref?token=$private_key",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET"
        ));

        $response = curl_exec($curl);
        $result = json_decode($response, true);

        $status = $result['status'] ?? false;
        if ($status == 'success') {
            $data= PaymentTransaction::where([
                'bulk_transaction_id'=> $transref,
                'tenant_id'=> tenant('id'),
                'payment_revenue_head_id'=>3
            ])
            ->update([
                'trans_status' => 'approved', 'trans_response' => $response
            ]);

        }
        else if($status ==false){
            return PaymentTransaction::where([
                'bulk_transaction_id'=> $transref,
                'tenant_id'=> tenant('id'),
                'payment_revenue_head_id'=>3
            ])
            ->update([
                'trans_status' => 'failed', 'trans_response' => $response
            ]);

            return response('Action not successful', 500);
        }
        else {
            return PaymentTransaction::where('bulk_transaction_id', $transref)
                ->update([
                    'trans_status' => 'pending', 'trans_response' => $response
            ]);
        }
        curl_close($curl);

        return true;
    }
    
    public function verify_payment(Request $request) {
        $status = '';
        $bece_id = $request->bece_id;
        
        $verify_payment = PaymentTransaction::where(['user_id' => $bece_id, 'trans_status' => 'approved'])->first();
        
        if($verify_payment) {
            $status = 'yes';
        } else {
            $status = 'no';
        }
        
        return response()->json(['paid_status' => $status], 200);
    }

    public function pending_transactions(Request $request)
    {
        $data= PaymentTransaction::select(DB::raw("
            COUNT(trans_id) as total_users,
            SUM(amount) as total_amount

        "), 'bulk_transaction_id','trans_status', 'trans_desc', 'trans_response')->groupBy('bulk_transaction_id');
        if($request->has("filters")) {
            if(!is_null($request->input("filters.search"))) {
                $data->where('bulk_transaction_id', $request->input("filters.search"));
            }
            if(!is_null($request->input("filters.status"))) {
                $data->where('trans_status', $request->input("filters.status"));
            }
        }
        $data=$data->where([
            'tenant_id'=> tenant('id'),
            'payment_revenue_head_id'=>3
        ])->orderBy('created_at', 'desc')->paginate(20);
        return response($data, 200);
    }

    //  function to check if any transaction is pending for applicants
    public function check_unpaid_applicants(Request $request)
    {
        $applicants = $request->applicants;
        $paid_applicants = [];
        
        $trans = PaymentTransaction::where([
            'tenant_id'=> tenant('id'),
            'payment_revenue_head_id'=>3,
        ])->first();

        foreach ($applicants as $key => $applicant) {
            $paid = PaymentTransaction::where([
                'tenant_id'=> tenant('id'),
                'payment_revenue_head_id'=>3,
                'user_id' => $applicant['id'],
                'trans_status' => 'approved'
            ])->first();

            if($paid) {
                $paid_applicants[] = $paid->user_id;
                break;
            }
        }
        
        if($trans) {
            if(count($paid_applicants) > 0){
                return 1;
            } else {
                return 0;
            }
        } else {
            return 0;
        }
    }

    //  check if at least one applicant has transaction
    public function check_tenant_transactions()
    {
        $trans = PaymentTransaction::where([
            'tenant_id'=> tenant('id'),
            'payment_revenue_head_id'=>3,
        ])->get();

        return $trans;
    }

    public function download_broadsheet(Request $request)
    {
        $subjects = $request->input('reg.subjects');

        $counter = 1;

        // $score = ["C.A (30)", "Exam (70)", "Total (100)", "grade"];
        $score = ["grade"];
        $registration = $request->input('reg.registrations');                                     //  get current subschool Id
        $school = $request->input('reg.school');
        $session = $request->input('reg.session');
        $subschoolname = $school['school_name'];          //  get subschool name
        $subject_count = count($subjects);
        $no_of_count = ($subject_count * 4) - 1;
        $no_of_students =  count($registration);                          //  get the count/ number of applicants
        $row_number = ($no_of_students + 8) - 1;                       //  calculate the max row number for the selected class to be uploaded

        $cas = [];

        //  array to convert each Subject/respective CA to appropriate excel header columns starting from D
        $alphabet = array(
            'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z',
            'AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN', 'AO', 'AP', 'AQ', 'AR', 'AS', 'AT', 'AU', 'AV', 'AW', 'AX', 'AY', 'AZ',
            'BA', 'BB', 'BC', 'BD', 'BE', 'BF', 'BG', 'BH', 'BI', 'BJ', 'BK', 'BL', 'BM', 'BN', 'BO', 'BP', 'BQ', 'BR', 'BS', 'BT', 'BU', 'BV', 'BW', 'BX', 'BY', 'BZ',
            'CA', 'CB', 'CC', 'CD', 'CE', 'CF', 'CG', 'CH', 'CI', 'CJ', 'CK', 'CL', 'CM', 'CN', 'CO', 'CP', 'CQ', 'CR', 'CS', 'CT', 'CU', 'CV', 'CW', 'CX', 'CY', 'CZ',
            'DA', 'DB', 'DC', 'DD', 'DE', 'DF', 'DG', 'DH', 'DI', 'DJ', 'DK', 'DL', 'DM', 'DN', 'DO', 'DP', 'DQ', 'DR', 'DS', 'DT', 'DU', 'DV', 'DW', 'DX', 'DY', 'DZ',
            'EA', 'EB', 'EC', 'ED', 'EE', 'EF', 'EG', 'EH', 'EI', 'EJ', 'EK', 'EL', 'EM', 'EN', 'EO', 'EP', 'EQ', 'ER', 'ES', 'ET', 'EU', 'EV', 'EW', 'EX', 'EY', 'EZ',
            'FA', 'FB', 'FC', 'FD', 'FE', 'FF', 'FG', 'FH', 'FI', 'FJ', 'FK', 'FL', 'FM', 'FN', 'FO', 'FP', 'FQ', 'FR', 'FS', 'FT', 'FU', 'FV', 'FW', 'FX', 'FY', 'FZ',
            'GA', 'GB', 'GC', 'GD', 'GE', 'GF', 'GG', 'GH', 'GI', 'GJ', 'GK', 'GL', 'GM', 'GN', 'GO', 'GP', 'GQ', 'GR', 'GS', 'GT', 'GU', 'GV', 'GW', 'GX', 'GY', 'GZ',
            'HA', 'HB', 'HC', 'HD', 'HE', 'HF', 'HG', 'HH', 'HI', 'HJ', 'HK', 'HL', 'HM', 'HN', 'HO', 'HP', 'HQ', 'HR', 'HS', 'HT', 'HU', 'HV', 'HW', 'HX', 'HY', 'HZ'
        );

        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!OgunMoest2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
                    ->setCreator($subschoolname . ' Broadsheet')
                    ->setLastModifiedBy($subschoolname ." Admin")
                    ->setTitle("Broadsheet for ". $session['session_name'])
                    ->setSubject("broadsheet")
                    ->setManager("8ukkjkii")
                    ->setDescription("Generated Broadsheet for ".$subschoolname)
                    ->setKeywords("office 2007 openxml '.$subschoolname. ' Result Broadsheet ")
                    ->setCategory("Broadsheet format ");

        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->protectCells('A1:GZ150', 'crownbirth');     //  protect cell A1 to F7 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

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
        ];
        $sheet->getStyle('A1:' . $alphabet[$no_of_count] . '6')->applyFromArray($styleArray);
        $sheet->getStyle('A1:'. $alphabet[$no_of_count] . '6')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to F1

        $sheet->getRowDimension('1')->setRowHeight(40);            //  set row height for row
        $sheet->getRowDimension('4')->setRowHeight(40);            //  set row height for row
        $sheet->getRowDimension('5')->setRowHeight(40);            //  set row height for row
        $sheet->getRowDimension('6')->setRowHeight(40);            //  set row height for row
        $sheet->getRowDimension('7')->setRowHeight(90);            //  set row height for row

        for ($cell = 0; $cell <= ($no_of_students - 1); $cell++) {
            $sheet->getRowDimension($cell+8)->setRowHeight(20);            //  set row height for row
        }

        $sheet->mergeCells('A1:' . $alphabet[$no_of_count] . '3');
        $sheet->getStyle('A1:AA3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle('A1:AA3')->applyFromArray($sizeArray);
        $sheet->getCell('A1')->setValue("MINISTRY OF EDUCATION,\nSCIENCE AND TECHNOLOGY, ABEOKUTA.\n Year ". $session['session_name'] .
            " Basic Education Certification Broadsheet");

        //  Add Ogunstate Logo to cell A1
        $drawing = new Drawing;
        $drawing->setName('Ogunstate Logo');
        $drawing->setDescription('Ogunstate, Ministry of science and Technology Logo');
        $drawing->setPath('images/Ogun-State-logox80.png'); /* put your path and image here */
        $drawing->setCoordinates('A1');
        $drawing->setOffsetX(110);
        $drawing->setRotation(0);
        $drawing->getShadow()->setVisible(true);
        $drawing->getShadow()->setDirection(45);
        $drawing->setWorksheet($spreadsheet->getActiveSheet());



        $sheet->setCellValue('A4', '');
        $sheet->mergeCells('B4:c4');
        $sheet->setCellValue('B4', 'NAME OF SCHOOL');
        $sheet->getStyle('B4:C4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->mergeCells('B5:C5');
        $sheet->getStyle('B5:C5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('B5', 'SESSION');
        $sheet->mergeCells('D4:AP4');
        $sheet->getStyle('D4:AP4')->applyFromArray($styleArray);
        // $sheet->getStyle('D4:AP4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('D4', strtoupper($subschoolname));
        $sheet->mergeCells('D5:N5');
        $sheet->getStyle('D5:N5')->applyFromArray($styleArray);
        $sheet->getStyle('D5:N5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('D5', $session['session_name']);
        $sheet->mergeCells('O5:R5');
        $sheet->getStyle('O5:R5')->applyFromArray($styleArray);
        $sheet->getStyle('O5:R5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('O5', '');
        $sheet->mergeCells('S5:AP5');
        $sheet->getStyle('S5:AP5')->applyFromArray($styleArray);
        $sheet->getStyle('S5:AP5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('S5', '');
        $sheet->mergeCells('AQ5:AR5');
        $sheet->getStyle('A1:GZ150')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        // $sheet->getStyle('AQ5:AR5')->applyFromArray($styleArray);
        $sheet->getStyle('AQ5:AR5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('AQ5', '');
        $sheet->mergeCells('AS5:AU5');
        $sheet->getStyle('AS5:AU5')->applyFromArray($styleArray);
        $sheet->getStyle('AS5:AU5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->setCellValue('AS5', '');
        $sheet->mergeCells('A6:C6');
        $sheet->setCellValue('A6', '');
        $sheet->getStyle('A7:C7')->applyFromArray($styleArray);
        $sheet->getStyle('A7:C7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle('A7:C7')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('A7:C7')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to F1
        $sheet->getStyle('A7:C7')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to F1
        $sheet->getStyle('A7:C7')->getFill()->getStartColor()->setARGB('FF9152');       //  set red background color for cell A1 to F1
        $sheet->getStyle('A7')->applyFromArray($outlineArray);
        $sheet->getStyle('B7')->applyFromArray($outlineArray);
        $sheet->getStyle('C7')->applyFromArray($outlineArray);
        $sheet->setCellValue('A7', 'S/N');
        $sheet->setCellValue('B7', 'APPLICANT DETAILS');
        $sheet->setCellValue('C7', 'GENDER (M/F)');

        // $sheet->getStyle('A1:F1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to F1
        $sheet->getStyle('A6:' . $alphabet[$no_of_count] . '6')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to F1
        $sheet->getStyle('A6:' . $alphabet[$no_of_count] . '6')->getFill()->getStartColor()->setARGB('FFC003');       //  set red background color for cell A1 to F1

        //  fill subject names/codes to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            $sheet->mergeCells($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6');           //  merge cells that contains each subject name starting from D
            $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);  //  center align texts in cells containing each subject name starting from D                           //  merge cells in 3s to prefil subjects
            $sheet->setCellValue($alphabet[$cell_count] . '6', $subjects[$cell]['subject_name']);             //  Autofill subject names into appropriate columns starting from D
            $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->applyFromArray($outlineArray);                  //  apply outline from array to subject name cells from D
            $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + 3)] . '7')->applyFromArray($outlineArray);                  //  apply outline from array to CA cells from D
            // for ($i = 0; $i <= ($no_of_applicants - 1); $i++) {
            //     $sheet->getStyle($alphabet[$cell_count] . ($i + 7) . ':' . $alphabet[($cell_count + 2)] . ($i + 7))->applyFromArray($outlineArray);
            //     $sheet->getStyle($alphabet[$cell_count] . ($i + 7) . ':' . $alphabet[($cell_count + 2)] . ($i + 7))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            // }
            $cell_count += 4;
        }

        $sheet->mergeCells($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6');
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->applyFromArray($outlineArray);
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->applyFromArray($styleArray);
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle($alphabet[$cell_count] . '6:' . $alphabet[($cell_count + 3)] . '6')->getFill()->getStartColor()->setARGB('FFC003');

        $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + 3)] . '7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + 3)] . '7')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + 3)] . '7')->applyFromArray($outlineArray);
        $sheet->getStyle($alphabet[$cell_count] . '7:' . $alphabet[($cell_count + 3)] . '7')->applyFromArray($styleArray);

        for ($cell = $cell_count; $cell < ($cell_count + 4); $cell++) {
            $sheet->getStyle($alphabet[$cell] . '7')->getAlignment()->setTextRotation(90);
            $sheet->getColumnDimension($alphabet[$cell])->setWidth(8);
        }

        // $sheet->setCellValue($alphabet[$cell_count] . '6', 'SUMMARY');
        // $sheet->setCellValue($alphabet[$cell_count] . '7', 'CUMM. WEIGHTED
        // AVERAGE');
        // $sheet->setCellValue($alphabet[$cell_count + 1] . '7', 'POSITION');
        $sheet->setCellValue($alphabet[$cell_count] . '7', 'NUMBER
        OF SUBJECT TAKEN');
        // $sheet->setCellValue($alphabet[$cell_count + 3] . '7', 'REMARKS');

        // auto generate serial numbers and fill into column A, starting from cell A11
        $number = 0;
        for ($cell = 8; $cell <= $row_number; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }

        //   push marks config into array
        foreach ($subjects as $subj) {
            foreach ($score as $sc) {
                array_push($cas, $sc);
            }
        }

        //  auto fill applicants Details to appropriate column
        for ($cell = 0; $cell <= ($no_of_students - 1); $cell++) {
            $sheet->getStyle('A' . ($cell + 8))->applyFromArray($outlineArray);

            $sheet->getRowDimension($cell + 8)->setRowHeight(35);
            $sheet->setCellValue('B' . ($cell + 8), $registration[$cell]['lname'] . " " . $registration[$cell]['fname'] . " ". $registration[$cell]['mname'].
            ($registration[$cell]['applicant_no'] ? " - (" . $registration[$cell]['applicant_no'] . ") \n" . "(LIN: ".$registration[$cell]['learner_id'] .")" : ""));     //  auto fill student name starting from column B

            $sheet->getStyle('B' . ($cell + 8))->applyFromArray($outlineArray);
            $sheet->setCellValue('C' . ($cell + 8), $registration[$cell]['gender'] == 'Female' ? 'F' : 'M');               //  auto fill applicant fullname starting from column C
            $sheet->getStyle('C' . ($cell + 8))->applyFromArray($outlineArray);

            $cell_count = 0;
            foreach ($registration[$cell]['results'] as $regs) {
                $temp_array = [];
                for ($i = $cell_count; $i < ($cell_count + 4); $i++) {
                    array_push($temp_array, $alphabet[$i]);
                }
                $sheet->getStyle($temp_array[0] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                // $sheet->getStyle($temp_array[1] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                // $sheet->getStyle($temp_array[2] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                // $sheet->getStyle($temp_array[3] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                if($regs['score'] == null) {
                    //  $no_of_subject_taken += 1;
                    $sheet->setCellValue($temp_array[0] . ($cell + 8), '');
                    // $sheet->setCellValue($temp_array[1] . ($cell + 8), '');
                    // $sheet->setCellValue($temp_array[2] . ($cell + 8), '');
                    // $sheet->setCellValue($temp_array[3] . ($cell + 8), '');
                }
                else {
                    $sheet->mergeCells($temp_array[0] . ($cell + 8) .':' . $temp_array[3] . ($cell + 8));

                    // $sheet->setCellValue($temp_array[0] . ($cell + 8), $regs['score'] ? $regs['score']['ca_computed'] : '');
                    // $sheet->setCellValue($temp_array[1] . ($cell + 8), $regs['score'] ? round((int)$regs['score']['exam_computed']) : '');
                    // $sheet->setCellValue($temp_array[2] . ($cell + 8), round((int)$regs['score']['total_score']));
                    $sheet->setCellValue($temp_array[0] . ($cell + 8), $regs['score'] ? $regs['score']['grade'] : '');
                }
                $cell_count += 4;
            }
            $last_column = array_search($temp_array[3], $alphabet);
            $unused_column = array_slice($alphabet, $last_column + 1);

            $sheet->getStyle($unused_column[0] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            // $sheet->getStyle($unused_column[1] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            // $sheet->getStyle($unused_column[2] . ($cell + 8))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sheet->setCellValue($unused_column[0] . ($cell + 8), $registration[$cell]['subjects_taken']);
            // $sheet->setCellValue($unused_column[1] . ($cell + 8), $registration[$cell]['overall_class_position']);
            // $sheet->setCellValue($unused_column[2] . ($cell + 8), $registration[$cell]['total_subjects']);
        }

        //  fill CA anxd Exam to appropriate column
        $cell_count = 0;
        for ($cell = 0; $cell <= ($subject_count - 1); $cell++) {
            for ($i = $cell_count; $i < ($cell_count + 4); $i++) {
                $sheet->mergeCells($alphabet[$i] . '7:' . $alphabet[($cell_count + 3)] . '7');
                $sheet->setCellValue($alphabet[$i] . '7', strtoupper($cas[0]));
                $sheet->getStyle($alphabet[$i] . '7')->getAlignment()->setTextRotation(90);
                $sheet->getColumnDimension($alphabet[$i])->setWidth(5);
            }
            $cell_count += 4;
        }

        $sheet->getColumnDimension('A')->setWidth(7);
        $sheet->getStyle('A')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getColumnDimension('B')->setWidth(55);
        $sheet->getColumnDimension('C')->setWidth(8);
        $sheet->getStyle('C')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
        $sheet->getStyle('D7:' . $alphabet[$no_of_count] . '7')->applyFromArray($styleArray);
        $sheet->getStyle('D7:' . $alphabet[$no_of_count] . '7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }

    // check if school has active subscription for a session
    public function check_school_subscription($session)
    {
        $subschid = Cookie::get('current_sub_school');

        $school = School::first();

        $check_subscription = Subscription::whereHas('my_plans', function ($q) {
                                    $q->whereNotIn('plan_id', [22, 29, 30]);
                                })
                                ->where(['tenant_id' => $school->sch_title, 'sub_school_id' => $subschid,
                                'session_id' => $session, 'term_id' => 3, 'status' => 'active'])->get();

        return $check_subscription;
    }

}
