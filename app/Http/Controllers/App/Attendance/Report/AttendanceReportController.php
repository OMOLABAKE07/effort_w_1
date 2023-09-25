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
use App\Tenant\ResumptionClosingDate;
use App\Tenant\WeekTerm;
use Carbon\Carbon;
use App\Tenant\StudentRegistration;
use App\Tenant\SessionTerm;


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
}
