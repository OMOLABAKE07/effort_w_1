<?php

namespace App\Http\Controllers\App\Attendance\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use App\Tenant\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;
use App\Tenant\Attendance\Attendance;
use App\Tenant\Programme;
use App\Tenant\ResumptionClosingDate;
use App\Tenant\School;
use App\Tenant\WeekTerm;
use Carbon\Carbon;
use App\Tenant\StudentRegistration;
use App\Tenant\SessionTerm;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;



class AttendanceReportController extends Controller
{
    //
    private $subschool_id;

    public function __construct()
    {
        $this->subschool_id = Cookie::get('current_sub_school');
    }

    public function index()
    {
        return Inertia::render('App/Attendance/AttendanceReport/Index');
    }

    public function attendance_report_download()
    {
        return Inertia::render('App/Attendance/AttendanceReport/Partials/download-report');
    }



    public function get_classes()
    {

        $user = User::where('id', Auth::user()->id)->get();
        if ($user[0]->is_admin == 1 || $user[0]->is_admin == 2) {
            $classes = DB::table('class_descriptions as cd')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                // ->join('classes as c', 'c.id', '=', 'cd.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select('cd.id as class_description_id', 'c.class_name', 'cd.arm_name')
                ->where('d.sub_school_id', $this->subschool_id)->get();
        } else if ($user[0]->is_admin == null) {
            $teacher_id = Auth::user()->id;
            $classes = DB::table('class_teachers')
                ->join('class_descriptions as cd', 'cd.id', '=', 'class_teachers.class_description_id')
                // ->join('classes', 'classes.id', '=', 'class_descriptions.class_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions', 'c.division_id', '=', 'divisions.id')
                ->select('class_teachers.class_description_id', 'c.class_name', 'cd.arm_name')
                ->where(['class_teachers.user_id' => $teacher_id, 'divisions.sub_school_id' => $this->subschool_id])->get();
        }
        return $classes;
    }



    public function calculatePunctuality(Request $request)
    {
        $ses_term = getActiveTerm($this->subschool_id);
        $weekterm = WeekTerm::where('session_term_id', $ses_term->id)->whereNotNull(['start_date', 'end_date'])->get();

        $days = count($weekterm) * 5;

        $dt = Carbon::createFromFormat('Y-m-d', $weekterm[0]->start_date);
        $dt2 = Carbon::createFromFormat('Y-m-d', date('Y-m-d'));
        $different_days = $dt->diffInDaysFiltered(function (Carbon $date) {
            return !$date->isWeekend();
        }, $dt2);


        $classId = '';

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.classDescId'))) {
                $classId = $request->input('filters.classDescId');
            } else {
                $classes = $this->get_classes();
                $classId = $classes[0]->class_description_id;
            }

            $student_attendance = Attendance::join('student_registrations as sr', 'sr.id', '=', 'attendances.student_id')
                ->join('users as u', 'u.id', '=', 'sr.user_id')
                ->where(['sr.session_term_id' => $ses_term->id, 'sr.class_description_id' => $classId])
                ->count();


            $student_attendance_morning = Attendance::join('student_registrations as sr', 'sr.id', '=', 'attendances.student_id')
                ->join('users as u', 'u.id', '=', 'sr.user_id')
                ->where(['sr.session_term_id' => $ses_term->id, 'sr.class_description_id' => $classId])
                ->whereJsonContains('content->morning->is_present', 1)->count();

            $student_attendance_afternoon = Attendance::join('student_registrations as sr', 'sr.id', '=', 'attendances.student_id')
                ->join('users as u', 'u.id', '=', 'sr.user_id')
                ->where(['sr.session_term_id' => $ses_term->id, 'sr.class_description_id' => $classId])
                ->whereJsonContains('content->afternoon->is_present', 1)->count();



            $morning_percent = ($student_attendance > 0) ? ($student_attendance_morning / $student_attendance) * 100 : 0;
            $afternoon_percent = ($student_attendance > 0) ? ($student_attendance_afternoon / $student_attendance) * 100 : 0;
            $total_percent = $morning_percent + $afternoon_percent;


            $morning_percent_days = round($morning_percent) . '%';
            $afternoon_percent_days = round($afternoon_percent) . '%';
            $total_percent_days = round($total_percent) . '%';

            return response()->json(['days' => $days, 'days_used' => $different_days, 'morning' =>  $morning_percent_days, 'afternoon' => $afternoon_percent_days, 'total_percent' =>  $total_percent_days]);
        }
    }

    public function getWeeklyReport(Request $request)
    {
        // dd($request->all());
        $classId = '';
        $sestermId = '';

        // check if filters are being selected
        if ($request->has('filters')) {

            if (!is_null($request->input('filters.classDescId'))) {
                $classId = $request->input('filters.classDescId');
            } else {
                $classes = $this->get_classes();
                $classId = $classes[0]->class_description_id;
            }

            if (!is_null($request->input('filters.sesTermId'))) {
                $sestermId = $request->input('filters.sesTermId');
            } else {
                $ses_term = getActiveTerm($this->subschool_id);
                $sestermId = $ses_term->id;
            }

            ///Get all student record for that class and session/term
            $students = DB::table('student_registrations as sr')
                ->join('users as u', 'u.id', '=', 'sr.user_id')
                ->select('u.fname', 'u.mname', 'u.lname', 'u.user_id', 'sr.id')
                ->where(['sr.session_term_id' => $sestermId, 'sr.class_description_id' => $classId])
                ->get();

            $arr = [];

            //get record of all weeks 
            $weekterm = WeekTerm::where('session_term_id', $sestermId)->whereNotNull(['start_date', 'end_date'])->get();

            $total_days = count($weekterm) * 5;

            $presentArr = [];
            $weekName = [];
            $mark = [];

            foreach ($students as $key => $stu) {
                $presentArr = [];
                $weekName = [];
                $mark = [];

                foreach ($weekterm as $key => $wk) {
                    $attendance = Attendance::with(['student' => function ($query) use ($classId, $sestermId) {
                        $query->where(['class_description_id' => $classId, 'session_term_id' => $sestermId]);
                    }])->get();

                    //select from the the attendance table where the student id is the same as the one coming and count
                    $attendance = Attendance::where([['student_id', $stu->id], ['week_term_id', $wk->id]])->whereJsonContains('content->morning->is_present', 1)->count();

                    $data = [
                        'weeks' => 'Week' . $wk->id,
                        'present' => $attendance,
                    ];


                    array_push($weekName, 'Week' . ' ' . $wk->id);
                    array_push($mark, $attendance);
                    array_push($presentArr, $data);
                }

                $data = [
                    'name' => "(" . $stu->user_id . ")" . " " . $stu->lname . " " . $stu->fname . " " . $stu->mname,
                    'atten' => $presentArr,
                ];

                array_push($arr, $data);
            }
            return response()->json(['report' => $arr, 'weekName' => $weekName, 'atten' => $mark, 'weeks' => $weekterm, 'total_days' => $total_days]);
        }
    }

    public function attendance_report_overview(Request $request)
    {
        // dd($request->all());
        // dd($request->filters['classDescId']);

        $ses_term = $request->filters['sessTermId'];
        // $school_id = Cookie::get('current_sub_school');

        // dd($ses_term, $school_id);

        $students = Attendance::join('student_registrations as reg', 'reg.id', 'attendances.student_id')
            ->join('users', 'users.id', 'reg.user_id')
            ->join('class_descriptions as cd', 'cd.id', 'reg.class_description_id')
            ->join('programmes as cp', 'cp.id', 'reg.programme_id')
            ->select('reg.id', 'reg.user_id', 'users.sex', 'users.fname', 'users.mname', 'users.lname')
            ->where([
                'cp.id' => $request->filters['classDescId'],

                'reg.session_term_id' => $ses_term

            ])
            ->distinct('reg.user_id')
            ->orderBy('users.lname', 'ASC')
            ->orderBy('users.fname', 'ASC')
            ->orderBy('users.mname', 'ASC')
            ->get();

        $weeks = WeekTerm::join('weeks', 'week_terms.week_id', 'weeks.id')
            ->select('week_terms.id', 'weeks.week_name')
            ->where('week_terms.session_term_id', $ses_term)
            ->get();

        $days = [];
        foreach ($weeks as $week) {
            $weekId = $week->id;

            $dates = [];
            $weekterm = WeekTerm::where('id', $weekId)->first();
            $startDate = Carbon::parse($weekterm->start_date);
            $endDate = Carbon::parse($weekterm->end_date);

            while ($startDate <= $endDate) {
                $dates[] = $startDate->format('Y-m-d');
                $startDate->addDay(); // Move to the next day
            }

            $days[$weekId] = collect($dates)->map(function ($date) {
                return Carbon::parse($date)->englishDayOfWeek;
            })->values()->all();
        }


        foreach ($students as $student) {
            $studentId = $student->id;
            $attendanceData = []; // Initialize for each student

            foreach ($weeks as $week) {
                $weekId = $week->id;
                $dates = [];

                $weekterm = WeekTerm::where('id', $weekId)->first();
                $startDate = Carbon::parse($weekterm->start_date);
                $endDate = Carbon::parse($weekterm->end_date);

                while ($startDate <= $endDate) {
                    $dates[] = $startDate->format('Y-m-d');
                    $startDate->addDay(); // Move to the next day
                }

                // Generate empty attendance content for each day of the week
                $emptyAttendanceContent = collect($dates)->map(function ($date) use ($weekId, $studentId) {
                    return [
                        'id' => null,
                        'student_id' => $studentId,
                        'week_term_id' => $weekId,
                        'date' => $date,
                        'content' => [
                            'morning' => [
                                'is_present' => null,
                                'reason' => null,
                                'datetime' => null,
                            ],
                            'afternoon' => [
                                'is_present' => null,
                                'reason' => null,
                                'datetime' => null,
                            ],
                        ],
                    ];
                });

                $attendanceContent = Attendance::where('student_id', $studentId)
                    ->whereIn('date', $dates)
                    ->get();

                foreach ($emptyAttendanceContent as $emptyAttendance) {
                    $matchingContent = $attendanceContent->firstWhere('date', $emptyAttendance['date']);
                    if ($matchingContent) {
                        $emptyAttendance['id'] = $matchingContent['id'];
                        $emptyAttendance['content'] = json_decode($matchingContent['content'], true);
                    }
                    $attendanceData[] = $emptyAttendance; // Add to $attendanceData for each week
                }
            }

            $student->attendance = $attendanceData;
        }

        $weeks = $weeks->map(function ($week) use ($days) {
            $weekId = $week->id;
            $week->days = $days[$weekId];
            return $week;
        });

        $total_days_school = ResumptionClosingDate::where(['session_term_id' => $ses_term])->first();
        $result =  $total_days_school ? $total_days_school->days_school_open : NULL;

        // dd($days);
        // return $students;
        return response()->json(['weeks' => $weeks, 'students' => $students, 'opened' => $result]);
    }


    public function analyticsReport(Request $request)
    {


        $classId = '';
        $sestermId = '';

        if ($request->has('filters')) {

            if (!is_null($request->input('filters.classDescId'))) {
                $classId = $request->input('filters.classDescId');
            } else {
                $classes = $this->get_classes();
                $classId = $classes[0]->class_description_id;
            }

            if (!is_null($request->input('filters.sesTermId'))) {
                $sestermId = $request->input('filters.sesTermId');
            } else {
                $ses_term = getActiveTerm($this->subschool_id);
                $sestermId = $ses_term->id;
            }

            $rates = [];

            ///Get analytics data for male and female punctuality rates
            $male_morning_count = Attendance::join('student_registrations as sr', 'sr.id', '=', 'attendances.student_id')
                ->join('users as u', 'u.id', '=', 'sr.user_id')
                ->where(['sr.session_term_id' => $sestermId, 'sr.class_description_id' => $classId, 'u.sex' => 'male'])
                ->whereJsonContains('content->morning->is_present', 1)->count();


            $male_afternoon_count = Attendance::join('student_registrations as sr', 'sr.id', '=', 'attendances.student_id')
                ->join('users as u', 'u.id', '=', 'sr.user_id')
                ->where(['sr.session_term_id' => $sestermId, 'sr.class_description_id' => $classId, 'u.sex' => 'male'])
                ->whereJsonContains('content->afternoon->is_present', 1)->count();


            $male_total_count = Attendance::join('student_registrations as sr', 'sr.id', '=', 'attendances.student_id')
                ->join('users as u', 'u.id', '=', 'sr.user_id')
                ->where(['sr.session_term_id' => $sestermId, 'sr.class_description_id' => $classId, 'u.sex' => 'male'])
                ->count();

            $female_morning_count = Attendance::join('student_registrations as sr', 'sr.id', '=', 'attendances.student_id')
                ->join('users as u', 'u.id', '=', 'sr.user_id')
                ->where(['sr.session_term_id' => $sestermId, 'sr.class_description_id' => $classId, 'u.sex' => 'female'])
                ->whereJsonContains('content->morning->is_present', 1)->count();


            $female_afternoon_count = Attendance::join('student_registrations as sr', 'sr.id', '=', 'attendances.student_id')
                ->join('users as u', 'u.id', '=', 'sr.user_id')
                ->where(['sr.session_term_id' => $sestermId, 'sr.class_description_id' => $classId, 'u.sex' => 'female'])
                ->whereJsonContains('content->afternoon->is_present', 1)->count();


            $female_total_count = Attendance::join('student_registrations as sr', 'sr.id', '=', 'attendances.student_id')
                ->join('users as u', 'u.id', '=', 'sr.user_id')
                ->where(['sr.session_term_id' => $sestermId, 'sr.class_description_id' => $classId, 'u.sex' => 'female'])
                ->count();


            $male_morning_avg = ($male_total_count > 0) ? ($male_morning_count / $male_total_count) * 100 : 0;
            $male_afternoon_avg = ($male_total_count > 0) ? ($male_afternoon_count / $male_total_count) * 100 : 0;

            $female_morning_avg = ($female_total_count > 0) ? ($female_morning_count / $female_total_count) * 100 : 0;
            $female_afternoon_avg = ($female_total_count > 0) ? ($female_afternoon_count / $female_total_count) * 100 : 0;

            $data = [
                'male_morning' => round($male_morning_avg),
                'male_afternoon' => round($male_afternoon_avg),
                'female_morning' => round($female_morning_avg),
                'female_afternoon' => round($female_afternoon_avg),
            ];

            array_push($rates, $data);

            return response()->json(['rate' => $rates]);
        }
    }

    public function broadReport(Request $request)
    {

        $sestermId = '';
        if (!is_null($request->input('filters.sesTermId'))) {
            $sestermId = $request->input('filters.sesTermId');
        } else {
            $ses_term = getActiveTerm($this->subschool_id);
            $sestermId = $ses_term->id;
        }
        $classes = DB::table('class_descriptions as cd')
            // ->join('classes as c', 'c.id', '=', 'cd.class_id')
            ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
            ->join('classes as c', 'c.id', '=', 'pc.class_id')
            ->join('divisions as d', 'c.division_id', '=', 'd.id')
            ->select('cd.id as class_description_id', 'c.class_name', 'cd.arm_name')
            ->where('d.sub_school_id', $this->subschool_id)->get();
        $desc = [];
        $count = [];
        foreach ($classes as $class) {

            $class_count = Attendance::join('student_registrations as sr', 'sr.id', '=', 'attendances.student_id')
                ->where(['sr.session_term_id' => $sestermId, 'sr.class_description_id' => $class->class_description_id])
                ->whereJsonContains('content->morning->is_present', 1)
                ->count();
            array_push($count, $class_count);

            array_push($desc, $class->class_name . ' ' . $class->arm_name);
        }

        return response()->json(['class' => $desc, 'count' => $count]);
    }
    public function days_school_is_active(Request $request)
    {
        $session_term = getActiveTerm($this->subschool_id);
        $session_term_id = $session_term->id;
        $days_school_open = (int)$request->details;
        // dd($session_term_id, $days_school_open);
        $insert_date = ResumptionClosingDate::firstOrNew(['session_term_id' => $session_term_id]);
        $insert_date->days_school_open = $days_school_open;
        $insert_date->session_term_id = $session_term_id;
        $insert_date->save();
        if ($insert_date) {
            return response()->json(['status' => true, 'data' => $insert_date], 200);
        }
        return response()->json(['status' => false, 'err' => "Unable to add number of days"], 205);
    }
    public function get_days_school()
    {
        $session_term = getActiveTerm($this->subschool_id);
        $session_term_id = $session_term->id;
        $total_days_school = ResumptionClosingDate::where(['session_term_id' => $session_term_id])->first();
        $result =  $total_days_school ? $total_days_school->days_school_open : NULL;
        return response()->json(['status' => true, 'data' => $result], 200);
    }

    // function to export staff details Nominal Role
    public function attendance_report_excel_download(Request $request)
    {

        // dd($request->extractedContentsPerStudent);


        $subschid = Cookie::get('current_sub_school');
        $ses_term = $request->filters['sessTermId'];
        // $school_id = Cookie::get('current_sub_school');

        $prog = Programme::where('id', $request->filters['progId'])
            ->select('prog_code')
            ->first();


        $class_desc = DB::table('class_descriptions as cd')
            ->where('cd.id', $request->filters['classDescId'])
            ->select('arm_name')
            ->first();

        $className = $prog->prog_code . ' ' . $request->filters['classDescId'] . ' ' . $class_desc->arm_name;



        $students = Attendance::join('student_registrations as reg', 'reg.id', 'attendances.student_id')
            ->join('users', 'users.id', 'reg.user_id')
            ->join('class_descriptions as cd', 'cd.id', 'reg.class_description_id')
            ->join('programmes as cp', 'cp.id', 'reg.programme_id')
            ->select(
                'reg.id',
                'reg.user_id',
                'users.sex',
                'users.fname',
                'users.mname',
                'users.lname'
            )
            ->where([
                'cp.id' => $request->filters['classDescId'],

                'reg.session_term_id' => $ses_term

            ])
            ->distinct('reg.user_id')
            ->orderBy('users.lname', 'ASC')
            ->orderBy('users.fname', 'ASC')
            ->orderBy('users.mname', 'ASC')
            ->get();

        $weeks = WeekTerm::join('weeks', 'week_terms.week_id', 'weeks.id')
            ->select('week_terms.id', 'weeks.week_name')
            ->where('week_terms.session_term_id', $ses_term)
            ->get();

        $days = [];
        foreach ($weeks as $week) {
            $weekId = $week->id;

            $dates = [];
            $weekterm = WeekTerm::where('id', $weekId)->first();
            $startDate = Carbon::parse($weekterm->start_date);
            $endDate = Carbon::parse($weekterm->end_date);

            while (
                $startDate <= $endDate
            ) {
                $dates[] = $startDate->format('Y-m-d');
                $startDate->addDay(); // Move to the next day
            }

            $days[$weekId] = collect($dates)->map(function ($date) {
                return Carbon::parse($date)->englishDayOfWeek;
            })->values()->all();
        }


        foreach ($students as $student) {
            $studentId = $student->id;
            $attendanceData = []; // Initialize for each student

            foreach ($weeks as $week) {
                $weekId = $week->id;
                $dates = [];

                $weekterm = WeekTerm::where('id', $weekId)->first();
                $startDate = Carbon::parse($weekterm->start_date);
                $endDate = Carbon::parse($weekterm->end_date);

                while ($startDate <= $endDate) {
                    $dates[] = $startDate->format('Y-m-d');
                    $startDate->addDay(); // Move to the next day
                }

                // Generate empty attendance content for each day of the week
                $emptyAttendanceContent = collect($dates)->map(function ($date) use ($weekId, $studentId) {
                    return [
                        'id' => null,
                        'student_id' => $studentId,
                        'week_term_id' => $weekId,
                        'date' => $date,
                        'content' => [
                            'morning' => [
                                'is_present' => null,
                                'reason' => null,
                                'datetime' => null,
                            ],
                            'afternoon' => [
                                'is_present' => null,
                                'reason' => null,
                                'datetime' => null,
                            ],
                        ],
                    ];
                });

                $attendanceContent = Attendance::where('student_id', $studentId)
                    ->whereIn('date', $dates)
                    ->get();

                foreach ($emptyAttendanceContent as $emptyAttendance) {
                    $matchingContent = $attendanceContent->firstWhere('date', $emptyAttendance['date']);
                    if ($matchingContent) {
                        $emptyAttendance['id'] = $matchingContent['id'];
                        $emptyAttendance['content'] = json_decode($matchingContent['content'], true);
                    }
                    $attendanceData[] = $emptyAttendance; // Add to $attendanceData for each week
                }
            }

            $student->attendance = $attendanceData;
        }

        $weeks = $weeks->map(function ($week) use ($days) {
            $weekId = $week->id;
            $week->days = $days[$weekId];
            return $week;
        });

        $total_days_school = ResumptionClosingDate::where(['session_term_id' => $ses_term])->first();
        $result =  $total_days_school ? $total_days_school->days_school_open : NULL;

        // dd($attendanceData);
        response()->json(['weeks' => $weeks, 'students' => $students, 'opened' => $result]);

        $att_content = [];
        foreach ($attendanceData as $att) {
            $att_content[] = $att['content'];
        }

        // dd($att_content);

        $weekNames = [];
        $weekDays = [];

        // foreach ($weeks as $week) {
        //     $weekNames[] = $week->week_name;
        //     $weekDays[] = $week->days;
        // }

        $dayMap = [
            'Monday' => 'M',
            'Tuesday' => 'T',
            'Wednesday' => 'W',
            'Thursday' => 'Th',
            'Friday' => 'F',
            // Add more days as needed
        ];

        foreach ($weeks as $week) {
            $weekNames[] = $week->week_name;

            // Map days to their abbreviated forms
            $abbreviatedDays = array_map(function ($day) use ($dayMap) {
                // Use the day mapping or keep the original day if not found in the map
                return $dayMap[$day] ?? $day;
            }, $week->days);

            $weekDays[] = $abbreviatedDays;
        }


        // Your existing code for creating a staff record
        $school = School::select('*')->get();

        // ...
        $school_name = $school[0]->sch_name;                //  get school name
        $school_title = $school[0]->sch_title;

        // Collect staff data with additional fields
        // Create a new Excel spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A6', '#');                                            //  set cell A4 to hold serial number header


        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $styleArray = [
            'font' => [
                'bold' => true,
            ],

        ];
        $sheet->getStyle('A2:S2')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
        $sheet->getStyle('A2:S2')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A2 to S2
        $sheet->getStyle('A1:S1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A2 to S2
        $sheet->getStyle('A1:S1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A2 to S2
        $sheet->getStyle('A2:S2')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A2 to S2
        $sheet->getStyle('A2:S2')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A2 to S2

        // $sheet->setCellValue('A1', 'This excel sheet can not be edited but read-only');

        $sheet->getStyle('A2')->applyFromArray($styleArray);
        $sheet->setCellValue('A2', 'Attendance Report for ' . $className . ' ' . $school_name);
        $sheet->mergeCells('A2:S2');
        $sheet->mergeCells('B6:D6'); // merge cells A2 to S2
        // $sheet->mergeCells('F6:O6'); // merge cells A2 to S2
        // $sheet->mergeCells('P6:Y6'); // merge cells A2 to S2
        $sheet->getRowDimension(2)->setRowHeight(30); // Increase the row height


        // Headers in bold from B4 to S4
        $headerColumns = range('B', 'S');


        $number = 1; // Initialize the starting number
        $cell = 7; // Starting row number in the spreadsheet

        // Populate cell A4 with the heading and #
        $sheet->setCellValue('A6', '#');
        $sheet->getColumnDimension('A')->setWidth(5);      // set column width for column A
        $sheet->getStyle('A6')->applyFromArray($styleArray);

        // Set column headers
        $sheet->setCellValue('B6', 'Student');
        $sheet->getColumnDimension('B')->setWidth(21); // set column width for column B
        $sheet->getColumnDimension('C')->setWidth(23);
        $sheet->getColumnDimension('D')->setWidth(23);
        $sheet->setCellValue('E6', 'Gender');
        $sheet->getColumnDimension('E')->setWidth(10); // set column width for column C

        // Loop through the weeks and populate the headers dynamically
        foreach ($weekNames as $index => $weekName) {
            $startColumn = $index * 10 + 6; // Calculate the start column for each week with 10 columns spacing (2 for week, 8 for days)
            $sheet->setCellValueByColumnAndRow($startColumn, 5, $weekName);
            $sheet->getColumnDimensionByColumn($startColumn)->setWidth(8); // set column width for the week


            // Populate week days under the respective week spanning 2 columns each
            foreach ($weekDays[$index] as $dayIndex => $day) {
                $columnIndex = $startColumn + $dayIndex * 2;
                $sheet->setCellValueByColumnAndRow($columnIndex, 6, $day); // Set the row to 6 for all days
                $sheet->mergeCellsByColumnAndRow($columnIndex, 6, $columnIndex + 1, 6); // merge cells to span 2 columns
            }

            // Reset the cell to the starting row for the next week
            $cell = 7;
        }



        $extractedContents = $request->extractedContentsPerStudent;

        $totalContent = [];
        $percentageAttendance = [];
        foreach ($extractedContents as $content) {
            $totalContent[] = $content['totalContent'];
            $percentageAttendance[] = $content['percentageAttendance'];
        }

        // dd($totalContent, $percentageAttendance);

        $lastWeekIndex = count($weeks) - 1;
        $lastWeekDaysCount = count($weeks[$lastWeekIndex]->days);
        $lastWeekStartColumn = $lastWeekIndex * 10 + 6;
        $lastWeekEndColumn = $lastWeekStartColumn + ($lastWeekDaysCount * 2) - 1;

        $sheet->setCellValueByColumnAndRow($lastWeekEndColumn + 2, 6, 'Total');
        $sheet->setCellValueByColumnAndRow($lastWeekEndColumn + 3, 6, 'Percentage');



        // Optionally, you can merge the cells for better aesthetics
        $sheet->mergeCellsByColumnAndRow($lastWeekEndColumn + 2, 5, $lastWeekEndColumn + 3, 5);

        $number = 1; // Initialize the starting number
        $cell = 7; // Starting row number in the spreadsheet

        foreach ($students as $student) {
            $sheet->setCellValue('A' . $cell, $number); // Set the serial number in column A
            $sheet->setCellValue('B' . $cell, $student->fname);
            $sheet->setCellValue('C' . $cell, $student->lname);
            $sheet->setCellValue('D' . $cell, $student->mname);
            $sheet->setCellValue('E' . $cell, $student->sex);

            foreach ($weeks as $index => $week) {
                $weekId = $week->id;
                $dates = $days[$weekId]; // Use the days for the current week

                foreach ($dates as $dayIndex => $day) {
                    $columnIndex = $index * 10 + $dayIndex * 2 + 6; // Calculate the column index for the current day
                    $attendanceIndex = $index * count($dates) + $dayIndex; // Calculate the index for attendance data

                    $attendanceContent = $student->attendance[$attendanceIndex]['content'];

                    // Set morning attendance
                    $morningAttendance = $attendanceContent['morning']['is_present'];
                    $morningCellValue = ($morningAttendance === 1) ? '✔' : (($morningAttendance === 0) ? '✘' : '0');
                    $sheet->setCellValueByColumnAndRow($columnIndex, $cell, $morningCellValue);

                    // Set afternoon attendance
                    $afternoonAttendance = $attendanceContent['afternoon']['is_present'];
                    $afternoonCellValue = ($afternoonAttendance === 1) ? '✔' : (($afternoonAttendance === 0) ? '✘' : '0');
                    $sheet->setCellValueByColumnAndRow($columnIndex + 1, $cell, $afternoonCellValue);
                }
            }

            // Check if the index exists in the arrays before accessing
            $totalContentValue = isset($totalContent[$index]) ? $totalContent[$index] : '';
            $percentageAttendanceValue = isset($percentageAttendance[$index]) ? $percentageAttendance[$index] : '';
            // Check if the index exists in the arrays before accessing
            $totalContentValue = isset($totalContent[$cell - 7]) ? $totalContent[$cell - 7] : '';
            $percentageAttendanceValue = isset($percentageAttendance[$cell - 7]) ? $percentageAttendance[$cell - 7] : '';

            // Debug information
            // dd([
            //     'index' => $cell - 7,
            //     'totalContentValue' => $totalContentValue,
            //     'percentageAttendanceValue' => $percentageAttendanceValue,
            // ]);
            // Set Total and Percentage values
            $sheet->setCellValueByColumnAndRow($lastWeekEndColumn + 2, $cell, $totalContentValue);
            $sheet->setCellValueByColumnAndRow($lastWeekEndColumn + 3, $cell, $percentageAttendanceValue . '%');

            $number++; // Increment the serial number
            $cell++;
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

    public function attendance_report_excel__download(Request $request)
    {

        // dd($request->extractedContentsPerStudent);


        $subschid = Cookie::get('current_sub_school');
        $ses_term = $request->filters['sessTermId'];
        // $school_id = Cookie::get('current_sub_school');

        $prog = Programme::where('id', $request->filters['progId'])
            ->select('prog_code')
            ->first();


        $class_desc = DB::table('class_descriptions as cd')
            ->where('cd.id', $request->filters['classDescId'])
            ->select('arm_name')
            ->first();

        $className = $prog->prog_code . ' ' . $request->filters['classDescId'] . ' ' . $class_desc->arm_name;



        $students = Attendance::join('student_registrations as reg', 'reg.id', 'attendances.student_id')
            ->join('users', 'users.id', 'reg.user_id')
            ->join('class_descriptions as cd', 'cd.id', 'reg.class_description_id')
            ->join('programmes as cp', 'cp.id', 'reg.programme_id')
            ->select('reg.id', 'reg.user_id', 'users.sex', 'users.fname', 'users.mname', 'users.lname')
            ->where([
                'cp.id' => $request->filters['classDescId'],

                'reg.session_term_id' => $ses_term

            ])
            ->distinct('reg.user_id')
            ->orderBy('users.lname', 'ASC')
            ->orderBy('users.fname', 'ASC')
            ->orderBy('users.mname', 'ASC')
            ->get();

        $weeks = WeekTerm::join('weeks', 'week_terms.week_id', 'weeks.id')
            ->select('week_terms.id', 'weeks.week_name')
            ->where('week_terms.session_term_id', $ses_term)
            ->get();

        $days = [];
        foreach ($weeks as $week) {
            $weekId = $week->id;

            $dates = [];
            $weekterm = WeekTerm::where('id', $weekId)->first();
            $startDate = Carbon::parse($weekterm->start_date);
            $endDate = Carbon::parse($weekterm->end_date);

            while (
                $startDate <= $endDate
            ) {
                $dates[] = $startDate->format('Y-m-d');
                $startDate->addDay(); // Move to the next day
            }

            $days[$weekId] = collect($dates)->map(function ($date) {
                return Carbon::parse($date)->englishDayOfWeek;
            })->values()->all();
        }


        foreach ($students as $student) {
            $studentId = $student->id;
            $attendanceData = []; // Initialize for each student

            foreach ($weeks as $week) {
                $weekId = $week->id;
                $dates = [];

                $weekterm = WeekTerm::where('id', $weekId)->first();
                $startDate = Carbon::parse($weekterm->start_date);
                $endDate = Carbon::parse($weekterm->end_date);

                while ($startDate <= $endDate) {
                    $dates[] = $startDate->format('Y-m-d');
                    $startDate->addDay(); // Move to the next day
                }

                // Generate empty attendance content for each day of the week
                $emptyAttendanceContent = collect($dates)->map(function ($date) use ($weekId, $studentId) {
                    return [
                        'id' => null,
                        'student_id' => $studentId,
                        'week_term_id' => $weekId,
                        'date' => $date,
                        'content' => [
                            'morning' => [
                                'is_present' => null,
                                'reason' => null,
                                'datetime' => null,
                            ],
                            'afternoon' => [
                                'is_present' => null,
                                'reason' => null,
                                'datetime' => null,
                            ],
                        ],
                    ];
                });

                $attendanceContent = Attendance::where('student_id', $studentId)
                    ->whereIn('date', $dates)
                    ->get();

                foreach ($emptyAttendanceContent as $emptyAttendance) {
                    $matchingContent = $attendanceContent->firstWhere('date', $emptyAttendance['date']);
                    if ($matchingContent) {
                        $emptyAttendance['id'] = $matchingContent['id'];
                        $emptyAttendance['content'] = json_decode($matchingContent['content'], true);
                    }
                    $attendanceData[] = $emptyAttendance; // Add to $attendanceData for each week
                }
            }

            $student->attendance = $attendanceData;
        }

        $weeks = $weeks->map(function ($week) use ($days) {
            $weekId = $week->id;
            $week->days = $days[$weekId];
            return $week;
        });

        $total_days_school = ResumptionClosingDate::where(['session_term_id' => $ses_term])->first();
        $result =  $total_days_school ? $total_days_school->days_school_open : NULL;

        // dd($attendanceData);
        response()->json(['weeks' => $weeks, 'students' => $students, 'opened' => $result]);

        $att_content = [];
        foreach ($attendanceData as $att) {
            $att_content[] = $att['content'];
        }

        // dd($att_content);

        $weekNames = [];
        $weekDays = [];

        // foreach ($weeks as $week) {
        //     $weekNames[] = $week->week_name;
        //     $weekDays[] = $week->days;
        // }

        $dayMap = [
            'Monday' => 'M',
            'Tuesday' => 'T',
            'Wednesday' => 'W',
            'Thursday' => 'Th',
            'Friday' => 'F',
            // Add more days as needed
        ];

        foreach ($weeks as $week) {
            $weekNames[] = $week->week_name;

            // Map days to their abbreviated forms
            $abbreviatedDays = array_map(function ($day) use ($dayMap) {
                // Use the day mapping or keep the original day if not found in the map
                return $dayMap[$day] ?? $day;
            }, $week->days);

            $weekDays[] = $abbreviatedDays;
        }


        // Your existing code for creating a staff record
        $school = School::select('*')->get();

        // ...
        $school_name = $school[0]->sch_name;                //  get school name
        $school_title = $school[0]->sch_title;

        // Collect staff data with additional fields
        // Create a new Excel spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A6', '#');                                            //  set cell A4 to hold serial number header


        $sheet->getProtection()->setSheet(true);    //  prevent all other cells from being editable

        $styleArray = [
            'font' => [
                'bold' => true,
            ],

        ];
        $sheet->getStyle('A2:S2')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
        $sheet->getStyle('A2:S2')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A2 to S2
        $sheet->getStyle('A1:S1')->getFill()->setFillType(Fill::FILL_SOLID);            //  set solid background style for cell A2 to S2
        $sheet->getStyle('A1:S1')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A2 to S2
        $sheet->getStyle('A2:S2')->getFill()->getStartColor()->setARGB('FF0000');       //  set red background color for cell A2 to S2
        $sheet->getStyle('A2:S2')->getAlignment()->setWrapText(true);                   //  Add text wrap for cell A2 to S2

        // $sheet->setCellValue('A1', 'This excel sheet can not be edited but read-only');

        $sheet->getStyle('A2')->applyFromArray($styleArray);
        $sheet->setCellValue('A2', 'Attendance Report for ' . $className . ' ' . $school_name);
        $sheet->mergeCells('A2:S2');
        $sheet->mergeCells('B6:D6'); // merge cells A2 to S2
        // $sheet->mergeCells('F6:O6'); // merge cells A2 to S2
        // $sheet->mergeCells('P6:Y6'); // merge cells A2 to S2
        $sheet->getRowDimension(2)->setRowHeight(30); // Increase the row height


        // Headers in bold from B4 to S4
        $headerColumns = range('B', 'S');


        $number = 1; // Initialize the starting number
        $cell = 7; // Starting row number in the spreadsheet

        // Populate cell A4 with the heading and #
        $sheet->setCellValue('A6', '#');
        $sheet->getColumnDimension('A')->setWidth(5);      // set column width for column A
        $sheet->getStyle('A6')->applyFromArray($styleArray);

        // Set column headers
        $sheet->setCellValue('B6', 'Student');
        $sheet->getColumnDimension('B')->setWidth(21); // set column width for column B
        $sheet->getColumnDimension('C')->setWidth(23);
        $sheet->getColumnDimension('D')->setWidth(23);
        $sheet->setCellValue('E6', 'Gender');
        $sheet->getColumnDimension('E')->setWidth(10); // set column width for column C

        // Loop through the weeks and populate the headers dynamically
        foreach ($weekNames as $index => $weekName) {
            $startColumn = $index * 10 + 6; // Calculate the start column for each week with 10 columns spacing (2 for week, 8 for days)
            $sheet->setCellValueByColumnAndRow($startColumn, 5, $weekName);
            $sheet->getColumnDimensionByColumn($startColumn)->setWidth(8); // set column width for the week


            // Populate week days under the respective week spanning 2 columns each
            foreach ($weekDays[$index] as $dayIndex => $day) {
                $columnIndex = $startColumn + $dayIndex * 2;
                $sheet->setCellValueByColumnAndRow($columnIndex, 6, $day); // Set the row to 6 for all days
                $sheet->mergeCellsByColumnAndRow($columnIndex, 6, $columnIndex + 1, 6); // merge cells to span 2 columns
            }

            // Reset the cell to the starting row for the next week
            $cell = 7;
        }

        foreach ($students as $student) {
            $sheet->setCellValue('A' . $cell, $number); // Set the serial number in column A
            $sheet->setCellValue('B' . $cell, $student->fname);
            $sheet->setCellValue('C' . $cell, $student->lname);
            $sheet->setCellValue('D' . $cell, $student->mname);
            $sheet->setCellValue('E' . $cell, $student->sex);

            foreach ($weeks as $index => $week) {
                $weekId = $week->id;
                $dates = $days[$weekId]; // Use the days for the current week

                foreach ($dates as $dayIndex => $day) {
                    $columnIndex = $index * 10 + $dayIndex * 2 + 6; // Calculate the column index for the current day
                    $attendanceIndex = $index * count($dates) + $dayIndex; // Calculate the index for attendance data

                    $attendanceContent = $student->attendance[$attendanceIndex]['content'];

                    // Set morning attendance
                    $morningAttendance = $attendanceContent['morning']['is_present'];
                    $morningCellValue = ($morningAttendance === 1) ? '✔' : (($morningAttendance === 0) ? '✘' : '0');
                    $sheet->setCellValueByColumnAndRow($columnIndex, $cell, $morningCellValue);

                    // Set afternoon attendance
                    $afternoonAttendance = $attendanceContent['afternoon']['is_present'];
                    $afternoonCellValue = ($afternoonAttendance === 1) ? '✔' : (($afternoonAttendance === 0) ? '✘' : '0');
                    $sheet->setCellValueByColumnAndRow($columnIndex + 1, $cell, $afternoonCellValue);
                }
            }

            $number++; // Increment the serial number
            $cell++;
        }

        $extractedContents = $request->extractedContentsPerStudent;

        $totalContent = [];
        $percentageAttendance = [];
        foreach ($extractedContents as $content) {
            $totalContent[] = $content['totalContent'];
            $percentageAttendance[] = $content['percentageAttendance'];
        }

        dd($totalContent, $percentageAttendance);

        $lastWeekIndex = count($weeks) - 1;
        $lastWeekDaysCount = count($weeks[$lastWeekIndex]->days);
        $lastWeekStartColumn = $lastWeekIndex * 10 + 6;
        $lastWeekEndColumn = $lastWeekStartColumn + ($lastWeekDaysCount * 2) - 1;

        $sheet->setCellValueByColumnAndRow($lastWeekEndColumn + 2, 6, 'Total');
        $sheet->setCellValueByColumnAndRow($lastWeekEndColumn + 3, 6, 'Percentage');

        // Optionally, you can merge the cells for better aesthetics
        $sheet->mergeCellsByColumnAndRow($lastWeekEndColumn + 2, 5, $lastWeekEndColumn + 3, 5);

        // Create a new Xlsx writer
        $writer = new Xlsx($spreadsheet);

        // Set the response headers
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-disposition: attachment; filename=staff_list.xlsx');
        header('Cache-Control: max-age=0');

        // Save the spreadsheet to the output
        $writer->save('php://output');
    }
}
