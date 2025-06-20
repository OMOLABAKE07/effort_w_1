<?php

namespace App\Http\Controllers;

use App\GuardianWard;
use App\Tenant\Bursary\BursaryPaymentCategory;
use App\Tenant\Curriculum;
use App\Tenant\Guardian;
use App\Tenant\Role;
use App\Tenant\School;
use App\Tenant\Staff;
use App\Tenant\Student;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use App\Tenant\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class DownloadCsvSampleController extends Controller
{
    //  function to export spreadsheet for download
    public function export_students(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');                                      //  get current subschool Id
        $ses_term = getActiveTerm($subschid);                                               //  get active session-term details
        $ses_term_name = $ses_term->session->sesname . ' - ' . $ses_term->term->term_name;      //  get the session-term name from session and term
        $ses_term_id = $ses_term->id;                                                       //  get session-term Id
        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;          //  get subschool name
        $subschoolTitle = SubSchool::where('id', $subschid)->first()->sub_sch_title;        //  get subschool title

        $prog_id = $request->input('progId');                   //  get program Id from input data sent from the Vue end and hold in variable
        $prog_name = $request->input('progName');               //  get program name from input data sent from the Vue end and hold in variable
        $class_desc_id = $request->input('classId');            //  get class description Id from input data sent from the Vue end and hold in variable
        $class_desc_name = $request->input('classname');        //  get class descritpion name from input data sent from the Vue end and hold in variable
        $study_mode = $request->input('studyMode');             //  get program Id from input data sent from the Vue end and hold in variable

        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        $security = $spreadsheet->getSecurity();

        $security->setLockWindows(true);
        $security->setLockStructure(true);
        $security->setWorkbookPassword("!" . $subschoolname . "2#");

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator($subschoolname . ' Student Upload')
            ->setLastModifiedBy($subschoolname . " Admin")
            ->setTitle("Student List for " . $ses_term_name)
            ->setSubject("student")
            ->setManager("8ukkjkii")
            ->setDescription("Generated Registered student for " . $subschoolname)
            ->setKeywords("office 2007 openxml '.$subschoolname. ' Student List ")
            ->setCategory("Uploadable Student format ");


        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:F7', 'James');     //  protect cell A1 to F7 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $sheet->getStyle('B8:I107')->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);    //  make cell B8 to F107 (100) editable

        $sheet->getColumnDimension('G')->setVisible(false);    // Hide column G (this holds the values of preogramme id, class Id, subschool title, filet type, studymode Id and session term Id)
        $sheet->getColumnDimension('H')->setVisible(false);    // Hide column H (this holds the values of subschool title and file type)

        // loop to set validation on sex input in cells F8 to F107 and make sure it only contains male or female sex specifications
        for ($cell = 8; $cell <= 107; $cell++) {
            $validation = $sheet->getCell('F' . $cell)->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setAllowBlank(false);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setErrorTitle('Sex Input error');
            $validation->setError('Value is not in list.');
            $validation->setPromptTitle('Pick from list');
            $validation->setPrompt('Please pick a value from the drop-down list.');
            $validation->setFormula1('"male,female"');

            $spreadsheet->getActiveSheet()->getStyle('I' . $cell)->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_DATE_YYYYMMDDSLASH);
        }

        // Array containing different fomatting for cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];
        $sheet->getStyle('A2:I7')->applyFromArray($styleArray);     // set cells A2 to F7 to be bold by picking formatting from the style array

        $sheet->mergeCells('A1:F1');

        $sheet->getStyle('A1:F1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to F1
        $sheet->getStyle('A1:F1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to F1
        $sheet->getStyle('A1:F1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to F1
        $sheet->getStyle('A1:D4')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to F1

        $sheet->getRowDimension('1')->setRowHeight(30);            //  set row height for row 1                                                //  merge cells A1 to F1
        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('A1', 'This excel sheet can only accomodate 100 students at a time. Download another worksheet to add more students');
        $sheet->mergeCells('A2:F2');                                                //  merge cells A2 to F2
        $sheet->setCellValue('A2', 'Student Registration for ' . $ses_term_name);   //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:F3');                                                //  mege cells A3 to F3
        $sheet->setCellValue('A3', 'Programme:- ' . $prog_name);                     //  set non editable data to merged cells starting from cell A3
        $sheet->mergeCells('A4:F4');                                                //  merge cells A4 to F4
        $sheet->setCellValue('A4', 'Session Term  :- ' . $ses_term_name);           //  set non editable data to merged cells starting from cell A4
        $sheet->mergeCells('A5:F5');                                                //  merge cells A5 to F5
        $sheet->setCellValue('A5', 'Class:- ' . $class_desc_name);                  //  set non editable data to merged cells starting from cell A5
        $sheet->mergeCells('A6:F6');                                                //  merge cells A6 to F6
        $sheet->setCellValue('A6', '');                                             //  set cell to be empty as a space starting from A6
        $sheet->setCellValue('A7', '#');                                            //  set cell A7 to hold serial number header
        $sheet->getColumnDimension('A')->setWidth(4);                               //  set column width for column A

        // auto generate serial numbers and fill into column A, starting from cell A8
        $number = 0;
        for ($cell = 8; $cell <= 107; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }


        $sheet->setCellValue('B7', 'Student ID');           //  set cell B7 to non editable header (Student ID)
        $sheet->getColumnDimension('B')->setWidth(13);      //  set column width for column B
        $sheet->setCellValue('C7', 'First Name');           //  set cell C7 to non editable header (First Name)
        $sheet->getColumnDimension('C')->setWidth(20);      //  set column width for column C
        $sheet->setCellValue('D7', 'Surname');            //  set cell D7 to non editable header (Last Name)
        $sheet->getColumnDimension('D')->setWidth(20);      //  set column width for column D
        $sheet->setCellValue('E7', 'Middle Name');          //  set cell E7 to non editable header (Middle Name)
        $sheet->getColumnDimension('E')->setWidth(20);      //  set column width for column E
        $sheet->setCellValue('F7', 'Sex');                  //  set cell F7 to non editable header (Sex)
        $sheet->getColumnDimension('F')->setWidth(8);       //  set column width for column F

        $sheet->setCellValue('H1', $subschoolTitle);        //  set hidden cell H1 to non editable value (Subschool ID)
        $sheet->setCellValue('H2', 'student');              //  set hidden cell H2 to non editable value (student)
        $sheet->setCellValue('G3', $prog_id);               //  set hidden cell G3 to non editable value (Programme ID)
        $sheet->setCellValue('G4', $ses_term_id);           //  set hidden cell G4 to non editable value (Session-term ID)
        $sheet->setCellValue('G5', $class_desc_id);         //  set hidden cell G5 to non editable value (Class Description ID)
        $sheet->setCellValue('G6', $study_mode);            //  set hidden cell G6 to non editable value (Study mode ID)
        $sheet->setCellValue('I7', 'DOB (YYYY-MM-DD)');                  //  set cell F7 to non editable header (Sex)
        $sheet->getColumnDimension('I')->setWidth(18);

        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }


    //  function to read uploaded spreadsheet, decode it and store data into database
    public function upload_students(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');                                         //  get current subschool ID
        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;            //  get subschool title
        $subschoolTitle = SubSchool::where('id', $subschid)->first()->sub_sch_title;         //  get subschool title

        $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
        $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
        $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting


        //  read and decode uploaded file
        $spreadsheet = IOFactory::load($request->file('file'));

        //  get active sheed from the uploaded and read spreadsheet
        $sheet = $spreadsheet->getActiveSheet();

        $highestRow = $sheet->getHighestRow();      //get the highest row earlier defined during upload (i.e. 100);

        $fileSubschoolTitle = $sheet->getCell('H1')->getValue();     // read and get the hidden subschool title from the excel file
        $fileType = $sheet->getCell('H2')->getValue();              //  read the hidden file type (i.e student)

        if ($fileSubschoolTitle != '' && $fileSubschoolTitle == $subschoolTitle && $fileType == 'student') {
            $response = [];       //   Array to hold duplicate student name
            //  loop through cells to get corresponding data and store in variables to be used for storing into database, starting from Row 8 cell 2
            for ($row = 8; $row <= $highestRow; $row++) {

                $student_id = (string)$sheet->getCellByColumnAndRow(2, $row)->getValue();
                $fname = (string)$sheet->getCellByColumnAndRow(3, $row)->getValue();
                $lname = (string)$sheet->getCellByColumnAndRow(4, $row)->getValue();
                $mname = (string)$sheet->getCellByColumnAndRow(5, $row)->getValue();
                $sex = (string)$sheet->getCellByColumnAndRow(6, $row)->getValue();
                $dob = $sheet->getCellByColumnAndRow(9, $row)->getFormattedValue();
                $date = date_create(str_replace('/', '-', $dob));
                $dob  = date_format($date, "Y-m-d");

                $full_details = 'Student ID: ' . $student_id . ' already exists for ' . $lname . ' ' . $fname . ' ' . $mname;

                //  check if student exists in the DB already
                $existing_student = User::where('user_id', $student_id)->count();

                //  if Yes, return error, push error to $response array
                if ($existing_student > 0) {
                    array_push($response, ['duplicate' => $full_details]);
                    //Storage::delete('public/multiple_upload/files/'.$filename);
                } else {
                    //  check to ensure empty rows returns a message that it's empty and also not store empty rows in DB
                    if ($student_id != '' && $fname != '' && $lname != '' && $sex != '' && $dob != '') {
                        // store newly created student record into Users table in database
                        $created_user = User::create([
                            'user_id' => $student_id,
                            'fname' => $fname,
                            'lname' => $lname,
                            'mname' => $mname,
                            'sex' => $sex,
                            'dob' => $dob,
                            'image' => 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848',
                            'password' => bcrypt('12345'),
                            'lga_id' => 565,
                        ]);

                        //  if record successfully enters users table, store User Id in Students table and student registration table with additional info
                        if ($created_user) {
                            Student::create([
                                'user_id' => $created_user->id,
                            ]);


                            $programme_id = $sheet->getCellByColumnAndRow(7, 3)->getValue();             // get programme id from hidden column F
                            $sess_term_id = $sheet->getCellByColumnAndRow(7, 4)->getValue();;            // get session term id from hidden column F
                            $class_description_id  = $sheet->getCellByColumnAndRow(7, 5)->getValue();;   // get class description id from hidden column F
                            $study_mod_id = $sheet->getCellByColumnAndRow(7, 6)->getValue();             // get study mode id from hidden column F

                            // get current sub-school Id
                            $subschid = Cookie::get('current_sub_school');

                            // get active curriculum
                            $active_curr = Curriculum::select('id')->where(['status' => 'active', 'sub_school_id' => $subschid])->get();

                            // get curriculum Id
                            $curriculum_id = $active_curr[0]->id;

                            // get pay category for returning students
                            $paycategory = BursaryPaymentCategory::where('code', 'returning')->first();
                            // store created user additional details into student registration table
                            $student_reg = StudentRegistration::create([
                                'user_id' => $created_user->id,
                                'study_mod_id' => $study_mod_id,
                                'session_term_id' => $sess_term_id,
                                'curriculum_id' => $curriculum_id,
                                'programme_id' => $programme_id,
                                'class_description_id' => $class_description_id,
                                'bursary_payment_category_id' => $paycategory->id,
                            ]);
                            array_push($response, ['student' => $created_user]);  //  push uploaded student detail to $response array
                        }
                    } else {
                        //  push empty data error message to $response array
                        array_push($response, ['emptyData' => 'Check uploaded excel file to make sure one of the student details is not left empty!']);
                    }
                }
            }
            return response()->json($response, 280);
        } else {
            $file_error = [];
            if ($fileSubschoolTitle != $subschoolTitle) {
                array_push($file_error, ['error' => 'This file does not belong to ' . $subschoolname . '. Try downloading the correct file for this school']);
            }
            if ($fileType != 'student') {
                array_push($file_error, ['error' => 'The file you are trying to upload is not a Student List file. Download the appropriate file to upload students']);
            }
            return response()->json($file_error, 250);
        }
    }


    //  function to export spreadsheet for download
    public function export_staff(Request $request)
    {
        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        //$security = $spreadsheet->getSecurity();

        // $security->setLockWindows(true);
        // $security->setLockStructure(true);
        // $security->setWorkbookPassword("!TasuedICT2#");

        $school = School::select('*')->get();

        $school_name = $school[0]->sch_name;                //  get school name
        $school_title = $school[0]->sch_title;              //  get school title

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator($school_name . " Staff")
            ->setLastModifiedBy("Admin")
            ->setTitle("Student List for " . $school_name)
            ->setSubject("Staff")
            ->setManager("8ukkjkii")
            ->setDescription("Generated Staff List for " . $school_name)
            ->setKeywords("office 2007 openxml" . $school_name . " Staff List")
            ->setCategory("Uploadable Staff format ");


        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:G4', 'James');     //  protect cell A1 to F7 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $sheet->getStyle('B5:H104')->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);    //  make cell B8 to F107 (100) editable

        $sheet->getColumnDimension('I')->setVisible(false);    // Hide column H (this holds the values of school title and file type)

        // loop to set validation on phone input in cells F5 to F104 and make sure it only contain numbers specifications
        for ($cell = 5; $cell <= 104; $cell++) {
            $sheet->setCellValueExplicit('F' . $cell, '', DataType::TYPE_STRING);
        }

        // loop to set validation on sex input in cells G5 to G104 and make sure it only contains male or female sex specifications
        for ($cell = 5; $cell <= 104; $cell++) {
            $validation = $sheet->getCell('H' . $cell)->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setAllowBlank(false);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setErrorTitle('Sex Input error');
            $validation->setError('Value is not in list.');
            $validation->setPromptTitle('Pick from list');
            $validation->setPrompt('Please pick a value from the drop-down list.');
            $validation->setFormula1('"male,female"');
        }

        // loop to set validation on sex input in cells H5 to H104 and make sure it only contains teaching or non teaching staff type specifications
        for ($cell = 5; $cell <= 104; $cell++) {
            $validation = $sheet->getCell('I' . $cell)->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setAllowBlank(false);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setErrorTitle('Staff Type Input error');
            $validation->setError('Value is not in list.');
            $validation->setPromptTitle('Pick from list');
            $validation->setPrompt('Please pick a value from the drop-down list.');
            $validation->setFormula1('"male,female"');
        }


        $school = School::select('*')->get();
        $school_name = $school[0]->sch_name;
        // Array containing different fomatting for cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];
        $sheet->getStyle('A2:H4')->applyFromArray($styleArray);     // set cells A2 to G4 to be bold by picking formatting from the style array

        $sheet->mergeCells('A1:G1');

        $sheet->getStyle('A1:G1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to G1
        $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to G1
        $sheet->getStyle('A1:G1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to G1
        $sheet->getStyle('A1:G1')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to G1

        $sheet->getRowDimension('1')->setRowHeight(20);            //  set row height for row 1                                                //  merge cells A1 to F1
        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('A1', 'This excel sheet can only accomodate 100 staff at a time. Download another worksheet to add more staff');
        $sheet->mergeCells('A2:G2');                                                //  merge cells A2 to G2
        $sheet->setCellValue('A2', 'Staff Upload for ' . $school_name);              //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:G3');                                                //  merge cells A3 to G3
        $sheet->setCellValue('A3', '');                                             //  set cell to be empty as a space starting from A3
        $sheet->setCellValue('A4', '#');                                            //  set cell A4 to hold serial number header
        $sheet->getColumnDimension('A')->setWidth(4);                               //  set column width for column A

        // auto generate serial numbers and fill into column A, starting from cell A5
        $number = 0;
        for ($cell = 5; $cell <= 104; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }


        $sheet->setCellValue('B4', 'Staff ID');           //  set cell B5 to non editable header (Staff ID)
        $sheet->getColumnDimension('B')->setWidth(13);      //  set column width for column B
        $sheet->setCellValue('C4', 'First Name');           //  set cell C5 to non editable header (First Name)
        $sheet->getColumnDimension('C')->setWidth(20);      //  set column width for column C
        $sheet->setCellValue('D4', 'Last Name');            //  set cell D5 to non editable header (Last Name)
        $sheet->getColumnDimension('D')->setWidth(20);      //  set column width for column D
        $sheet->setCellValue('E4', 'Middle Name');          //  set cell E5 to non editable header (Middle Name)
        $sheet->getColumnDimension('E')->setWidth(20);      //  set column width for column E
        $sheet->setCellValue('F4', 'Phone');                //  set cell E5 to non editable header (Phone Number)
        $sheet->getColumnDimension('F')->setWidth(15);      //  set column width for column F
        $sheet->setCellValue('G4', 'Sex');                  //  set cell G5 to non editable header (Sex)
        $sheet->getColumnDimension('G')->setWidth(8);       //  set column width for column G
        $sheet->setCellValue('H4', 'Staff Type');            //  set cell G5 to non editable header (Sex)
        $sheet->getColumnDimension('H')->setWidth(10);       //  set column width for column G

        $sheet->setCellValue('I1', $school_title);          //  set hidden cell H1 to non editable value (school title)
        $sheet->setCellValue('I2', 'staff');                //  set hidden cell H2 to non editable value (staff)

        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }


    // function to export staff details Nominal Role
    public function get_staffs_print(Request $request)
    {
        $staffs = User::where('is_admin', '!=', 1)->has('staff')->with('lgas', 'staff');
        $staffs = Staff::with(['teachersQualification'])
            ->join('users as u', 'u.id', '=', 'staff.user_id')
            ->leftJoin('subjects as sub', 'sub.id', '=', 'staff.major_subject_id')
            ->leftJoin('subjects as su', 'su.id', '=', 'staff.minor_subject_id')
            ->leftJoin('state_lgas as sl', 'u.lga_id', '=', 'sl.id')
            ->leftJoin('states as s', 'sl.state_id', '=', 's.id')
            ->leftJoin('guardians as g', 'g.user_id', 'staff.user_id')
            ->select(
                's.id as state_id',
                's.stname',
                'sl.id as lga_id',
                'sl.lganame',
                'u.fname',
                'u.lname',
                'u.mname',
                'u.email',
                'u.phone',
                'u.sex',
                'u.dob',
                'u.image',
                'u.address',
                'u.lga_id',
                'u.religion',
                'u.user_id',
                'u.id',
                'u.google2fa_enable',
                'u.google2fa_verified',
                'u.google2fa_secret',
                'staff.emp_date',
                'staff.confirm_date',
                'staff.guarantor_name',
                'staff.guarantor_address',
                'staff.guarantor_phone',
                'staff.nxt_kin_name',
                'staff.nxt_kin_phone',
                'staff.nxt_kin_address',
                'staff.nxt_kin_relationship',
                'staff.staff_type',
                'staff.staff_status',
                'g.user_id as parent_id',
                'staff.date_of_first_appointment',
                'staff.employment_status_id',
                'staff.specialization_id',
                'staff.grade_id',
                'staff.major_subject_id',
                'staff.minor_subject_id',
                'staff.date_posted_to_school',
                'sub.subject_name as major_subject',
                'su.subject_name as minor_subject'

            )
            ->where('is_admin', '!=', 1)
            ->orWhere('is_admin', '=', null)
            ->get();


        // Your existing code for creating a staff record
        $school = School::select('*')->get();

        // ...
        $school_name = $school[0]->sch_name;                //  get school name
        $school_title = $school[0]->sch_title;

        // Collect staff data with additional fields


        // Create a new Excel spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A4', '#');                                            //  set cell A4 to hold serial number header


        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $styleArray = [
            'font' => [
                'bold' => true,
            ],

        ];
        $sheet->getStyle('A2:S2')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A2 to S2
        $sheet->getStyle('A2:S2')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A2 to S2
        $sheet->getStyle('A1:S1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A2 to S2
        $sheet->getStyle('A1:S1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A2 to S2
        $sheet->getStyle('A2:S2')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A2 to S2
        $sheet->getStyle('A2:S2')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A2 to S2

        // $sheet->setCellValue('A1', 'This excel sheet can not be edited but read-only');

        $sheet->getStyle('A2')->applyFromArray($styleArray);
        $sheet->setCellValue('A2', 'Staff List for ' . $school_name);
        $sheet->mergeCells('A2:S2'); // merge cells A2 to S2
        $sheet->getRowDimension(2)->setRowHeight(30); // Increase the row height


        // Headers in bold from B4 to S4
        $headerColumns = range('B', 'S');
        foreach ($headerColumns as $column) {
            $cell = $column . '4';
            $sheet->setCellValue($cell, $sheet->getCell($cell)->getValue());
            $sheet->getStyle($cell)->applyFromArray($styleArray);
        }


        foreach ($headerColumns as $column) {
            $cell = $column . '4';
            $sheet->setCellValue($cell, $sheet->getCell($cell)->getValue());
            $sheet->getStyle($cell)->applyFromArray($styleArray);
        }

        $number = 1; // Initialize the starting number
        $cell = 5; // Starting row number in the spreadsheet

        foreach ($staffs as $staff) {
            $sheet->setCellValue('A' . $cell, $number);
            // ... (other data population)

            $number++; // Increment the number
            $cell++; // Move to the next row in the spreadsheet
        }
        // Populate cell A4 with the heading and #
        $sheet->setCellValue('A4', '#');
        $sheet->getColumnDimension('A')->setWidth(5);      //  set column width for column A

        $sheet->getStyle('A4')->applyFromArray($styleArray);

        // Set column headers
        $sheet->setCellValue('B4', 'Staff ID');
        $sheet->getColumnDimension('B')->setWidth(13);      //  set column width for column B
        $sheet->setCellValue('C4', 'First Name');
        $sheet->getColumnDimension('C')->setWidth(20);      //  set column width for column C
        $sheet->setCellValue('D4', 'Last Name');
        $sheet->getColumnDimension('D')->setWidth(20);      //  set column width for column C
        $sheet->setCellValue('E4', 'Middle Name');
        $sheet->getColumnDimension('E')->setWidth(20);      //  set column width for column C

        $sheet->setCellValue('F4', 'Phone');
        $sheet->getColumnDimension('F')->setWidth(20);      //  set column width for column C

        $sheet->setCellValue('G4', 'Sex');
        $sheet->getColumnDimension('G')->setWidth(10);      //  set column width for column C

        $sheet->setCellValue('H4', 'Staff Type');
        $sheet->getColumnDimension('H')->setWidth(20);      //  set column width for column C

        $sheet->setCellValue('I4', 'Date of First Appointment');
        $sheet->getColumnDimension('I')->setWidth(20);      //  set column width for column C

        $sheet->setCellValue('J4', 'Date Posted to School');
        $sheet->getColumnDimension('J')->setWidth(20);      //  set column width for column C

        $sheet->setCellValue('K4', 'DOB');
        $sheet->getColumnDimension('K')->setWidth(15);      //  set column width for column C

        $sheet->setCellValue('L4', 'Employment Date');
        $sheet->getColumnDimension('L')->setWidth(20);      //  set column width for column C

        $sheet->setCellValue('M4', 'Employment Status');
        $sheet->getColumnDimension('M')->setWidth(20);      //  set column width for column C

        $sheet->setCellValue('N4', 'Address');
        $sheet->getColumnDimension('N')->setWidth(50);      //  set column width for column C

        $sheet->setCellValue('O4', 'Confirmation Date');
        $sheet->getColumnDimension('O')->setWidth(20);      //  set column width for column C

        $sheet->setCellValue('P4', 'Grade');
        $sheet->getColumnDimension('P')->setWidth(20);      //  set column width for column C

        $sheet->setCellValue('Q4', 'LGA Name');
        $sheet->getColumnDimension('Q')->setWidth(20);      //  set column width for column C

        $sheet->setCellValue('R4', 'Major Subject');
        $sheet->getColumnDimension('R')->setWidth(20);      //  set column width for column C

        $sheet->setCellValue('S4', 'Minor Subject');
        $sheet->getColumnDimension('S')->setWidth(20);      //  set column width for column C

        // Add 'Teachers Qualification' if needed
        // $sheet->setCellValue('T4', 'Teachers Qualification');

        // Populate the spreadsheet with staff data and additional fields
        $row = 5;
        foreach ($staffs as $staff) {
            $sheet->setCellValue('B' . $row, $staff->user_id);
            $sheet->setCellValue('C' . $row, $staff->fname);
            $sheet->setCellValue('D' . $row, $staff->lname);
            $sheet->setCellValue('E' . $row, $staff->mname);
            $sheet->setCellValue('F' . $row, $staff->phone);
            $sheet->setCellValue('G' . $row, $staff->sex);
            $sheet->setCellValue('H' . $row, $staff->staff_type);
            $sheet->setCellValue('I' . $row, $staff->date_of_first_appointment);
            $sheet->setCellValue('J' . $row, $staff->date_posted_to_school);
            $sheet->setCellValue('K' . $row, $staff->dob);
            $sheet->setCellValue('L' . $row, $staff->emp_date);
            // Fetch 'Employment Status' from the database
            $sheet->setCellValue('M' . $row, $staff->employment_status);
            $sheet->setCellValue('N' . $row, $staff->address);
            $sheet->setCellValue('O' . $row, $staff->confirm_date);
            // Fetch 'Grade' from the database
            $sheet->setCellValue('P' . $row, $staff->grade);
            $sheet->setCellValue('Q' . $row, $staff->lganame);
            // Fetch 'Major Subject' and 'Minor Subject' from the database
            $sheet->setCellValue('R' . $row, $staff->major_subject);
            $sheet->setCellValue('S' . $row, $staff->minor_subject);
            // Add 'Teachers Qualification' if needed
            // $sheet->setCellValue('T' . $row, $staff->teachersQualification);

            $row++;
        }

        // Create a new Xlsx writer
        $writer = new Xlsx($spreadsheet);

        // Set the response headers
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=staff_list.xlsx');
        header('Cache-Control: max-age=0');

        // Save the spreadsheet to the output
        $writer->save('php://output');
    }
    //  function to read uploaded spreadsheet, decode it and store data into database
    public function upload_staff(Request $request)
    {
        $subschid = Cookie::get('current_sub_school');                                         //  get current subschool ID
        $subschoolname = SubSchool::where('id', $subschid)->first()->sub_sch_name;            //  get subschool title
        $subschoolTitle = SubSchool::where('id', $subschid)->first()->sub_sch_title;         //  get subschool title

        $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
        $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
        $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting


        //  read and decode uploaded file
        $spreadsheet = IOFactory::load($request->file('file'));

        //  get active sheed from the uploaded and read spreadsheet
        $sheet = $spreadsheet->getActiveSheet();

        // $highestRow = $sheet->getHighestRow();      //get the highest row earlier defined during upload (i.e. 100);

        $startRow = 8;
        $lastRowWithData = $startRow;

        for ($row = $startRow; $row <= $sheet->getHighestRow(); $row++) {
            $studentId = trim($sheet->getCell('B' . $row)->getValue());

            if (!empty($studentId)) {
                $lastRowWithData = $row; // update last row with actual data
            }
        }

        for ($row = $startRow; $row <= $lastRowWithData; $row++)
            // dd($lastRowWithData);

            $fileSubschoolTitle = $sheet->getCell('H1')->getValue();     // read and get the hidden subschool title from the excel file
        $fileType = $sheet->getCell('H2')->getValue();              //  read the hidden file type (i.e student)

        if ($fileSubschoolTitle != '' && $fileSubschoolTitle == $subschoolTitle && $fileType == 'student') {
            $response = [];       //   Array to hold duplicate student name
            //  loop through cells to get corresponding data and store in variables to be used for storing into database, starting from Row 8 cell 2
            for ($row = $startRow; $row <= $lastRowWithData; $row++) {

                $student_id = (string)$sheet->getCellByColumnAndRow(2, $row)->getValue();
                $fname = (string)$sheet->getCellByColumnAndRow(3, $row)->getValue();
                $lname = (string)$sheet->getCellByColumnAndRow(4, $row)->getValue();
                $mname = (string)$sheet->getCellByColumnAndRow(5, $row)->getValue();
                $sex = (string)$sheet->getCellByColumnAndRow(6, $row)->getValue();
                $dob = $sheet->getCellByColumnAndRow(9, $row)->getFormattedValue();
                $parentfname = (string)$sheet->getCellByColumnAndRow(10, $row)->getValue();
                $parentlname = (string)$sheet->getCellByColumnAndRow(11, $row)->getValue();
                $parentphone = (string)$sheet->getCellByColumnAndRow(12, $row)->getValue();
                $parentemail = (string)$sheet->getCellByColumnAndRow(13, $row)->getValue();

                $date = date_create(str_replace('/', '-', $dob));
                $dob = '2021-02-20';
                // $dob  = date_format($date, "Y-m-d");

                $full_details = 'Student ID: ' . $student_id . ' already exists for ' . $lname . ' ' . $fname . ' ' . $mname;

                //  check if student exists in the DB already
                $existing_student = User::where('user_id', $student_id)->count();

                //  if Yes, return error, push error to $response array
                if ($existing_student > 0) {
                    array_push($response, ['duplicate' => $full_details]);
                    //Storage::delete('public/multiple_upload/files/'.$filename);
                } else {
                    //  check to ensure empty rows returns a message that it's empty and also not store empty rows in DB
                    if ($student_id != '' && $fname != '' && $lname != '' && $sex != '' && $dob != '') {
                        // store newly created student record into Users table in database

                        DB::beginTransaction();
                        $created_user = User::create([
                            'user_id' => $student_id,
                            'fname' => $fname,
                            'lname' => $lname,
                            'mname' => $mname,
                            'sex' => $sex,
                            'dob' => $dob,
                            'image' => 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848',
                            'password' => bcrypt('12345'),
                            'lga_id' => 565,
                        ]);

                        //  if record successfully enters users table, store User Id in Students table and student registration table with additional info
                        if ($created_user) {
                            Student::create([
                                'user_id' => $created_user->id,
                            ]);


                            $programme_id = $sheet->getCellByColumnAndRow(7, 3)->getValue();             // get programme id from hidden column F
                            $sess_term_id = $sheet->getCellByColumnAndRow(7, 4)->getValue();;            // get session term id from hidden column F
                            $class_description_id  = $sheet->getCellByColumnAndRow(7, 5)->getValue();;   // get class description id from hidden column F
                            $study_mod_id = $sheet->getCellByColumnAndRow(7, 6)->getValue();             // get study mode id from hidden column F

                            // get current sub-school Id
                            $subschid = Cookie::get('current_sub_school');

                            // get active curriculum
                            $active_curr = Curriculum::select('id')->where(['status' => 'active', 'sub_school_id' => $subschid])->get();

                            // get curriculum Id
                            $curriculum_id = $active_curr[0]->id;

                            // get pay category for returning students
                            $paycategory = BursaryPaymentCategory::where('code', 'returning')->first();
                            // store created user additional details into student registration table
                            $student_reg = StudentRegistration::create([
                                'user_id' => $created_user->id,
                                'study_mod_id' => $study_mod_id,
                                'session_term_id' => $sess_term_id,
                                'curriculum_id' => $curriculum_id,
                                'programme_id' => $programme_id,
                                'class_description_id' => $class_description_id,
                                'bursary_payment_category_id' => $paycategory->id,
                            ]);
                            array_push($response, ['student' => $created_user]);  //  push uploaded student detail to $response array
                        }

                        if ($created_user) {
                            // Check if the guardian already exists by email
                            $existing_guardian_user = User::where('email', $parentemail)->first();

                            if (!$existing_guardian_user) {
                                // Create a new guardian user if not already existing
                                $create_parent = User::create([
                                    // 'user_id' => NULL,
                                    'fname' => $parentfname,
                                    'lname' => $parentlname,
                                    'phone' => $parentphone,
                                    'email' => $parentemail,
                                    'image' => 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848',
                                    'password' => bcrypt('12345'),
                                    'lga_id' => 565,
                                ]);

                                // Assign 'parent' role to the user
                                // $roles = Role::where('name', 'parent')->first();
                                // $create_parent->assignRole($roles);

                                // Create a guardian linked to the user
                                $parent_upload = Guardian::create([
                                    'user_id' => $create_parent->id,
                                ]);

                                $guardian_user_id = $create_parent->id;
                            } else {
                                // Use the existing guardian's user_id
                                $guardian_user_id = $existing_guardian_user->id;

                                // Ensure the guardian exists in the 'guardians' table
                                Guardian::firstOrCreate([
                                    'user_id' => $guardian_user_id,
                                ]);
                            }

                            GuardianWard::updateOrCreate([
                                'guardian_user_id' => $guardian_user_id,
                                'ward_user_id' => $created_user->id,
                            ]);
                        }
                        DB::commit();
                    } else {
                        //  push empty data error message to $response array
                        array_push($response, ['emptyData' => 'Check uploaded excel file to make sure one of the student details is not left empty!']);
                    }
                }
            }
            return response()->json($response, 280);
        } else {
            $file_error = [];
            if ($fileSubschoolTitle != $subschoolTitle) {
                array_push($file_error, ['error' => 'This file does not belong to ' . $subschoolname . '. Try downloading the correct file for this school']);
            }
            if ($fileType != 'student') {
                array_push($file_error, ['error' => 'The file you are trying to upload is not a Student List file. Download the appropriate file to upload students']);
            }
            return response()->json($file_error, 250);
        }
    }

    //  function to export spreadsheet for download
    public function export_parents(Request $request)
    {
        //  declare a new spreadsheet class
        $spreadsheet = new Spreadsheet();
        //$security = $spreadsheet->getSecurity();

        // $security->setLockWindows(true);
        // $security->setLockStructure(true);
        // $security->setWorkbookPassword("!TasuedICT2#");
        $school = School::select('*')->get();

        $school_name = $school[0]->sch_name;                //  get school name
        $school_title = $school[0]->sch_title;              //  get school title

        //  set workbook metadata
        $spreadsheet->getProperties()
            ->setCreator($school_name . "Parent Upload")
            ->setLastModifiedBy("Admin")
            ->setTitle("Parents List for " . $school_name)
            ->setSubject("parents")
            ->setManager("8ukkjkii")
            ->setDescription("Generated Parents List for " . $school_name)
            ->setKeywords("office 2007 openxml" . $school_name . " Parents List")
            ->setCategory("Uploadable Parent format ");


        //  get active sheet from the spreadsheet class
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->protectCells('A1:F4', 'James');     //  protect cell A1 to F4 with password to avoid editing
        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $sheet->getStyle('B5:G104')->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);    //  make cell B8 to F107 (100) editable

        $sheet->getColumnDimension('H')->setVisible(false);    // Hide column H (this holds the values of school title and file type)

        // loop to set validation on phone input in cells E5 to E104 and make sure it only contain numbers specifications
        for ($cell = 5; $cell <= 104; $cell++) {
            $sheet->setCellValueExplicit(
                'E' . $cell,
                '',
                DataType::TYPE_STRING
            );
        }

        // loop to set validation on sex input in cells F5 to F104 and make sure it only contains male or female sex specifications
        for ($cell = 5; $cell <= 104; $cell++) {
            $validation = $sheet->getCell('G' . $cell)->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setAllowBlank(false);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setErrorTitle('Sex Input error');
            $validation->setError('Value is not in list.');
            $validation->setPromptTitle('Pick from list');
            $validation->setPrompt('Please pick a value from the drop-down list.');
            $validation->setFormula1('"male,female"');
        }

        $school = School::select('*')->get();
        $school_name = $school[0]->sch_name;
        // Array containing different fomatting for cells
        $styleArray = [
            'font' => [
                'bold' => true,
            ]
        ];
        $sheet->getStyle('A2:G4')->applyFromArray($styleArray);     // set cells A2 to F4 to be bold by picking formatting from the style array

        $sheet->mergeCells('A1:F1');

        $sheet->getStyle('A1:F1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);  //  set white font color for cell A1 to F1
        $sheet->getStyle('A1:F1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A1 to F1
        $sheet->getStyle('A1:F1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A1 to F1
        $sheet->getStyle('A1:F1')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A1 to F1

        $sheet->getRowDimension('1')->setRowHeight(30);            //  set row height for row 1                                                //  merge cells A1 to F1
        //  set non editable data to merged cells starting from cell A1
        $sheet->setCellValue('A1', 'This excel sheet can only accomodate 100 Parents at a time. Download another worksheet to add more Parents');
        $sheet->mergeCells('A2:F2');                                                //  merge cells A2 to F2
        $sheet->setCellValue('A2', 'Parents upload for ' . $school_name);              //  set non editable data to merged cells starting from cell A2
        $sheet->mergeCells('A3:F3');                                                //  merge cells A3 to F3
        $sheet->setCellValue('A3', '');                                             //  set cell to be empty as a space starting from A3
        $sheet->setCellValue('A4', '#');                                            //  set cell A4 to hold serial number header
        $sheet->getColumnDimension('A')->setWidth(4);                               //  set column width for column A

        // auto generate serial numbers and fill into column A, starting from cell A5
        $number = 0;
        for ($cell = 5; $cell <= 104; $cell++) {
            $sheet->setCellValue('A' . $cell, $number += 1);
        }


        $sheet->setCellValue('B4', 'First Name');           //  set cell B4 to non editable header (First Name)
        $sheet->getColumnDimension('B')->setWidth(20);      //  set column width for column B
        $sheet->setCellValue('C4', 'Last Name');            //  set cell C4 to non editable header (Last Name)
        $sheet->getColumnDimension('C')->setWidth(20);      //  set column width for column C
        $sheet->setCellValue('D4', 'Middle Name');          //  set cell D4 to non editable header (Middle Name)
        $sheet->getColumnDimension('D')->setWidth(20);      //  set column width for column E
        $sheet->setCellValue('E4', 'Phone');                //  set cell E4 to non editable header (Phone Number)
        $sheet->getColumnDimension('E')->setWidth(15);      //  set column width for column E
        $sheet->setCellValue('F4', 'Email Address');                //  set cell E4 to non editable header (Phone Number)
        $sheet->getColumnDimension('F')->setWidth(33);      //  set column width for column E
        $sheet->setCellValue('G4', 'Sex');                  //  set cell F4 to non editable header (Sex)
        $sheet->getColumnDimension('G')->setWidth(8);       //  set column width for column F

        $sheet->setCellValue('H1', $school_title);          //  set hidden cell H1 to non editable value (school title)
        $sheet->setCellValue('H2', 'parent');                //  set hidden cell H2 to non editable value (parent)

        $writer = new Xlsx($spreadsheet);       // instantiate the writer class to identify data as a spreadsheet

        //     set header info
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=hello world.xlsx');
        header('Cache-Control: max-age=0');

        //  return spreadsheet to the client side for download
        return $writer->save('php://output');
    }


    //  function to read uploaded spreadsheet, decode it and store data into database
    public function upload_parents(Request $request)
    {
        $inputFileType = 'Xls';                                 //  specify the filetype of the file to be read
        $reader = IOFactory::createReader($inputFileType);      //  read file type to make sure it corresponds to uploaded file type
        $reader->setReadDataOnly(true);                         //  read cell data only and ignore any cell formatting


        //  read and decode uploaded file
        $spreadsheet = IOFactory::load($request->file('file'));

        //  get active sheed from the uploaded and read spreadsheet
        $sheet = $spreadsheet->getActiveSheet();

        $highestRow = $sheet->getHighestRow();      //get the highest row earlier defined during upload (i.e. 100);

        $fileSchoolTitle = $sheet->getCell('H1')->getValue();     // read and get the hidden school title from the excel file
        $fileType = $sheet->getCell('H2')->getValue();            //  read the hidden file type (i.e parent)
        $school = School::select('*')->get();
        $school_title = $school[0]->sch_title;                    //  get school title
        $school_name = $school[0]->sch_name;                    //  get school name

        if ($fileSchoolTitle != '' && $fileSchoolTitle == $school_title && $fileType == 'parent') {
            $response = [];       //   Array to hold duplicate student name
            //  loop through cells to get corresponding data and store in variables to be used for storing into database, starting from Row 8 cell 2
            for ($row = 5; $row <= $highestRow; $row++) {
                $fname = (string)$sheet->getCellByColumnAndRow(2, $row)->getValue();
                $lname = (string)$sheet->getCellByColumnAndRow(3, $row)->getValue();
                $mname = (string)$sheet->getCellByColumnAndRow(4, $row)->getValue();
                $phone = (string)$sheet->getCellByColumnAndRow(5, $row)->getValue();
                $email = (string)$sheet->getCellByColumnAndRow(6, $row)->getValue();
                $sex = (string)$sheet->getCellByColumnAndRow(7, $row)->getValue();

                $full_details =  'Phone Number: ' . $phone . ' already exists for ' . $lname . ' ' . $fname . ' ' . $mname;

                if ($phone != '') {
                    //  check if staff details exists in the DB already
                    $existing_parent = User::where(['phone' => $phone])->count();

                    //  if Yes, return error, push error to $response array
                    if ($existing_parent > 0) {
                        array_push($response, ['duplicate' => $full_details]);
                        // Storage::delete('public/multiple_upload/files/'.$filename);
                    } else {
                        //  check to ensure empty rows returns a message that it's empty and also not store empty rows in DB
                        if (
                            $fname != '' && $lname != '' && $phone != '' && $email != '' && $sex != ''
                        ) {
                            // store newly created student record into Users table in database
                            $created_user = User::create([
                                'fname' => $fname,
                                'lname' => $lname,
                                'mname' => $mname,
                                'phone' => $phone,
                                'email' => $email,
                                'sex' => $sex,
                                'image' => 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848',
                                'password' => bcrypt('12345'),
                                'lga_id' => 565,
                            ]);

                            //  if record successfully enters users table, store User Id in Guardians table with additional info
                            if ($created_user) {
                                $parent_upload = Guardian::create([
                                    'user_id' => $created_user->id,
                                ]);

                                //  if parent details is successully stored in Db, delete excel file from storage
                                // if ($parent_upload){

                                // }

                                array_push($response, ['parent' => $created_user]);  //  push uploaded parent detail to $response array
                            }
                        } else {
                            //  push empty data error message to $response array
                            array_push($response, ['emptyData' => 'Check uploaded excel file to make sure one of the Parent details is not left empty!']);
                        }
                    }
                }
            }
            return response()->json($response, 280);
        } else {
            $file_error = [];
            if ($fileSchoolTitle != $school_title) {
                array_push($file_error, ['error' => 'This file does not belong to ' . $school_name . '. Try downloading the correct file for this school']);
            }
            if ($fileType != 'parent') {
                array_push($file_error, ['error' => 'The file you are trying to upload is not a Parents list file. Download the appropriate file to upload Parents']);
            }
            return response()->json($file_error, 250);
        }
    }
}
