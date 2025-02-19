<?php

namespace App\Http\Controllers\App\Attendance\TakeAttendance;

use App\Holiday;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Auth;
use App\Tenant\User;
use Illuminate\Support\Facades\DB;
use App\Tenant\StudentRegistration;
use App\Tenant\Attendance\Attendance;
use App\Tenant\Attendance\AttendanceConfiguration;
use App\Tenant\WeekTerm;

class TakeAttendanceController extends Controller
{
    //
    private $subschool_id;

    public function __construct()
    {
        $this->subschool_id = Cookie::get('current_sub_school');
    }
    public function index()
    {
        return Inertia::render('App/Attendance/TakeAttendance/Index');
    }

    public function get_classes()
    {
        $subschid = Cookie::get('current_sub_school');
        $ses_term = getActiveTerm($subschid);
        // dd($ses_term);
        $user = User::where('id', Auth::user()->id)->first();

        // $user->hasRole('admin') || in_array($user->is_admin, ['1', '2'])
        if ($user->hasPermissionTo('attendance.view.admin.features')) {
            $classes = DB::table('class_descriptions as cd')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                // ->join('classes as c', 'c.id', '=', 'cd.class_id')
                ->join('divisions as d', 'c.division_id', '=', 'd.id')
                ->select('cd.id as class_description_id', 'c.class_name', 'cd.arm_name')
                ->where('d.sub_school_id', $this->subschool_id)
                ->groupBy('class_description_id', 'c.class_name', 'cd.arm_name')
                ->distinct()
                ->get();
        } else {
            $teacher_id = Auth::user()->id;
            $classes = DB::table('class_teachers')
                ->join('class_descriptions as cd', 'cd.id', '=', 'class_teachers.class_description_id')
                // ->join('classes', 'classes.id', '=', 'class_descriptions.class_id')
                ->join('program_class as pc', 'pc.id', '=', 'cd.program_class_id')
                ->join('classes as c', 'c.id', '=', 'pc.class_id')
                ->join('divisions', 'c.division_id', '=', 'divisions.id')
                ->select('class_teachers.class_description_id', 'c.class_name', 'cd.arm_name')
                ->where([
                    'class_teachers.user_id' => $teacher_id, 'divisions.sub_school_id' => $this->subschool_id,
                    'class_teachers.session_term_id' => $ses_term->id
                ])
                ->groupBy('class_teachers.class_description_id', 'c.class_name', 'cd.arm_name')
                ->distinct()
                ->get();
        }
        return $classes;
    }

    /*
      function to get    range
   */
    private function getDateRange($date1, $date2, $format = 'Y-m-d')
    {
        $dates = array();
        $start = strtotime($date1);
        $end = strtotime($date2);
        $stepVal = '+1 day';
        while ($start <= $end) {
            $dates[] = date($format, $start);
            $start = strtotime($stepVal, $start);
        }
        return $dates;
    }

    /*
      function to get date range of a week by the id of a week
   */
    // public function getDateRangeByWeekIdd(Request $request)
    // {

    //     $dates = [];

    //     $get_holiday = Holiday::all();

    //     if ($request->has('filters')) {
    //         if (!is_null($request->input('filters.weekId'))) {
    //             $weekid = $request->input('filters.weekId');
    //             $weekterm = WeekTerm::where('id', $weekid)->first();
    //             $dates = $this->getDateRange($weekterm->start_date, $weekterm->end_date);
    //         } else {

    //             $activeweek = getActiveWeek($this->subschool_id);
    //             $weekid = $activeweek->id;
    //             $dates = $this->getDateRange($activeweek->start_date, $activeweek->end_date);
    //         }
    //     }


    //     return $dates;
    // }

    public function getDateRangeByWeekId(Request $request)
    {
        // dd($request->all());

        $dates = [];
        $filteredDates = [];

        $get_holiday = Holiday::all();
        // dd($get_holiday);
        // Assuming you have the $dates array and $get_holiday collection already defined

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.weekId'))) {
                $weekid = $request->input('filters.weekId');
                $weekterm = WeekTerm::where('id', $weekid)->first();
                $dates = $this->getDateRange($weekterm->start_date, $weekterm->end_date);
            } else {
                $activeweek = getActiveWeek($this->subschool_id);
                $weekid = $activeweek->id;
                $dates = $this->getDateRange($activeweek->start_date, $activeweek->end_date);
            }
        }

        // Filter out dates that are not in the holiday collection
        foreach ($dates as $date) {
            $isHoliday = $get_holiday->contains('holiday_date', $date);
            if (!$isHoliday) {
                $filteredDates[] = $date;
            }
        }

        // dd($filteredDates);

        return $filteredDates;
    }


    /*
      function to process and generate list of student per class for attendance
   */
    public function getAttendanceRecord(Request $request)
    {

        $ses_term = getActiveTerm($this->subschool_id);

        // check if filters are being selected
        if ($request->has('filters')) {


            $dates = [];

            if (!is_null($request->input('filters.classDescId'))) {
                $classId = $request->input('filters.classDescId');
            } else {
                $classes = $this->get_classes();
                $classId = $classes[0]->class_description_id;
            }

            if (!is_null($request->input('filters.weekId'))) {

                $weekid = $request->input('filters.weekId');
                $weekterm = WeekTerm::where('id', $weekid)->first();
                $dates = $this->getDateRange($weekterm->start_date, $weekterm->end_date);
            } else {

                $activeweek = getActiveWeek($this->subschool_id);
                $weekid = $activeweek->id;
                $dates = $this->getDateRange($activeweek->start_date, $activeweek->end_date);
            }


            ///Get all students record for that class and session/term
            $students = DB::table('student_registrations as sr')
                ->join('users as u', 'u.id', '=', 'sr.user_id')
                ->select('u.fname', 'u.mname', 'u.lname', 'u.user_id', 'sr.id')
                ->where(['sr.session_term_id' => $ses_term->id, 'sr.class_description_id' => $classId])
                ->orderBy('u.lname', 'ASC')
                ->orderBy('u.fname', 'ASC')
                ->get();

            //loop through each student and check if the student exists for that student and week
            foreach ($students as $student) {

                foreach ($dates as $date) {

                    $attendance = Attendance::firstOrNew(['student_id' => $student->id, 'date' => $date]);
                    $attendance->student_id = $student->id;
                    $attendance->week_term_id = $weekid;
                    $attendance->date = $date;

                    if ($attendance->content == null) {
                        $attendance->content = json_encode(['morning' => ['is_present' => null, 'reason' => null, 'datetime' => null], 'afternoon' => ['is_present' => null, 'reason' => null, 'datetime' => null]]);
                    }
                    $attendance->save();
                }
            }

            //get all the student record from the attendnace table
            // $student_attendance = DB::table('attendances as at')
            //     ->join('student_registrations as sr', 'sr.id', '=', 'at.student_id')
            //     ->select('at.*')
            //     ->where(['at.week_term_id' => $weekid, 'sr.session_term_id' => $ses_term->id, 'sr.class_description_id' => $classId])
            //     ->get();

            $student_attendance = DB::table('attendances as at')
                ->join('student_registrations as sr', 'sr.id', '=', 'at.student_id')
                ->leftJoin('holidays as h', 'h.holiday_date', 'at.date')
                ->select('at.*', 'h.holiday_description')
                ->where(['at.week_term_id' => $weekid, 'sr.session_term_id' => $ses_term->id, 'sr.class_description_id' => $classId])
                ->get();


            $stdRecord = [];

            //loop the student record to get the attendance of each student for each day of the week
            foreach ($students as $student) {

                foreach ($student_attendance as $value) {

                    if ($student->id == $value->student_id) {
                        $stdRecord[$student->user_id . ' - ' . $student->lname . ' ' . $student->fname . ' ' . $student->mname][] = $value;
                    }
                }
            }
            return $stdRecord;
        }
    }

    /*
      function to mark attendnace for each student
   */
    public function markAttendance(Request $request)
    {
        $mark = Attendance::where('id', $request->input('id'))->first();

        // $student = StudentRegistration::with('user','class_description')->where('id', $mark->student_id)->first();

        $student = DB::table('student_registrations as sr')
            ->join('users as u', 'u.id', '=', 'sr.user_id')
            ->join('class_descriptions as cd', 'cd.id', '=', 'sr.class_description_id')
            ->select('u.fname', 'u.mname', 'u.lname', 'u.user_id')
            ->where('sr.id', $mark->student_id)
            ->first();

        $content = json_decode($mark->content, true);

        /// Get the attendance type set for the school
        $config = AttendanceConfiguration::where(['name' => 'attendance_type', 'status' => 'active', 'sub_school_id' => $this->subschool_id])->first();

        $status = "";
        if ($request->input('status') == '1') {
            $status = 'Present';
        }
        if ($request->input('status') == '0') {
            $status = 'Absent';
        }

        if ($config->value == 'simple') {
            if ($request->input('type') == 'morn') {
                // pass the new values into an array
                $value = ['is_present' => $request->input('status'), 'reason' => null, 'datetime' => date('Y-m-d h:i:s')];

                // replace the morning array with the values
                $replace = array_replace($content['morning'], $value);
                $content['morning'] = $replace;

                if (in_array($request->input('status'), [0, 1])) {
                    activity()->withProperties([
                        'Status' => $status,
                    ])
                        ->log('Marked morning attendance of' . ' ' . '(' . $student->user_id . ')' . ' ' . $student->fname . ' ' . $student->lname . ' ' . $student->mname);
                } else {
                    activity()
                        ->log('Unmarked morning attendance of' . ' ' . '(' . $student->user_id . ')' . ' ' . $student->fname . ' ' . $student->lname . ' ' . $student->mname);
                }
            }

            if ($request->input('type') == 'aft') {
                $value = ['is_present' => $request->input('status'), 'reason' => null, 'datetime' => date('Y-m-d h:i:s')];
                $replace = array_replace($content['afternoon'], $value);
                $content['afternoon'] = $replace;
                if (in_array($request->input('status'), [0, 1])) {
                    activity()->withProperties([
                        'Status' => $status,
                    ])
                        ->log('Marked afternoon attendance of' . ' ' . '(' . $student->user_id . ')' . ' ' . $student->fname . ' ' . $student->lname . ' ' . $student->mname);
                } else {
                    activity()
                        ->log('Unmarked afternoon attendance of' . ' ' . '(' . $student->user_id . ')' . ' ' . $student->fname . ' ' . $student->lname . ' ' . $student->mname);
                }
            }
        }

        if ($config->value == 'extended') {
            if ($request->input('type') == 'morn') {
                // pass the new values into an array
                $value = ['is_present' => $request->input('status'), 'reason' => $request->input('reason'), 'datetime' => date('Y-m-d h:i:s')];

                // replace the morning array with the values
                $replace = array_replace($content['morning'], $value);
                $content['morning'] = $replace;

                if (in_array($request->input('status'), [0, 1])) {
                    activity()->withProperties([
                        'Status' => $status,
                        'Remark' => $request->input('reason'),
                    ])
                        ->log('Marked morning attendance of' . ' ' . '(' . $student->user_id . ')' . ' ' . $student->fname . ' ' . $student->lname . ' ' . $student->mname);
                } else {
                    activity()
                        ->log('Unmarked morning attendance of' . ' ' . '(' . $student->user_id . ')' . ' ' . $student->fname . ' ' . $student->lname . ' ' . $student->mname);
                }
            } elseif ($request->input('type') == 'aft') {

                $value = ['is_present' => $request->input('status'), 'reason' => $request->input('reason'), 'datetime' => date('Y-m-d h:i:s')];
                $replace = array_replace($content['afternoon'], $value);
                $content['afternoon'] = $replace;

                if (in_array($request->input('status'), [0, 1])) {
                    activity()->withProperties([
                        'Status' => $status,
                        'Remark' => $request->input('reason'),
                    ])
                        ->log('Marked afternoon attendance of' . ' ' . '(' . $student->user_id . ')' . ' ' . $student->fname . ' ' . $student->lname . ' ' . $student->mname);
                } else {
                    activity()
                        ->log('Unmarked morning attendance of' . ' ' . '(' . $student->user_id . ')' . ' ' . $student->fname . ' ' . $student->lname . ' ' . $student->mname);
                }
            }
        }

        $mark->update([
            'content' => json_encode($content)
        ]);

        $morning_present = Attendance::where('student_id', $mark->student_id)->whereJsonContains('content->morning->is_present', 1)->count();
        $afternoon_present = Attendance::where('student_id', $mark->student_id)->whereJsonContains('content->afternoon->is_present', 1)->count();
        $days_present = $morning_present + $afternoon_present;

        StudentRegistration::where('id', $mark->student_id)->update([
            'total_attendance' => $days_present
        ]);

        return true;
    }

    public function combinedClassMarkedAttendance(Request $request)
    {
        $subschool_id = Cookie::get('current_sub_school');

        $sess = getActiveTerm($this->subschool_id);

        $sess_term = $sess->id;


        $students = DB::table('student_registrations as sr')
            ->join('users as u', 'u.id', '=', 'sr.user_id')
            ->join('class_descriptions as cd', 'cd.id', '=', 'sr.class_description_id')
            ->select('sr.id', 'u.fname', 'u.mname', 'u.lname', 'u.user_id')
            ->where(['sr.class_description_id' => $request->classDescId, 'sr.session_term_id' => $sess_term])
            // ->distinct('sr.id', 'u.fname', 'u.mname', 'u.lname', 'u.user_id')
            ->get();


        // Get an array of all "id" values
        $ids = $students->pluck('id')->toArray();

        $mark3 = Attendance::whereIn('student_id', $ids)
            ->where('date', $request->date)
            ->where('week_term_id', $request->weekId)
            ->get();


        $contents = [];

        foreach ($mark3 as $mk) {
            $content = json_decode(
                $mk->content,
                true
            );
            // Do something with $content
            $contents[] = $content;
        }

        // Perform the attendance logic for each student
        foreach ($students as $student) {
            // Get the attendance type set for the school

            $config = AttendanceConfiguration::where(['name' => 'attendance_type', 'status' => 'active', 'sub_school_id' => $this->subschool_id])->first();

            $status = "";
            if ($request->input('status') == '1') {
                $status = 'Present';
            }
            if ($request->input('status') == '0') {
                $status = 'Absent';
            }

            if ($config->value == 'simple') {
                if ($request->input('type') == 'morn') {
                    // Pass the new values into an array
                    $value = ['is_present' => $request->input('status'), 'reason' => null, 'datetime' => date('Y-m-d h:i:s')];


                    $replace = array_replace($content['morning'], $value);
                    $content['morning'] = $replace;

                    if (in_array($request->input('status'), [0, 1])) {
                        activity()->withProperties([
                            'Status' => $status,
                        ])->log('Marked morning attendance of' . ' ' . '(' . $student->user_id . ')' . ' ' . $student->fname . ' ' . $student->lname . ' ' . $student->mname);
                    } else {
                        activity()
                            ->log('Unmarked morning attendance of' . ' ' . '(' . $student->user_id . ')' . ' ' . $student->fname . ' ' . $student->lname . ' ' . $student->mname);
                    }
                }

                if ($request->input('type') == 'aft') {
                    $value = ['is_present' => $request->input('status'), 'reason' => null, 'datetime' => date('Y-m-d h:i:s')];
                    $replace = array_replace($content['afternoon'], $value);
                    $content['afternoon'] = $replace;
                    if (in_array($request->input('status'), [0, 1])) {
                        activity()->withProperties([
                            'Status' => $status,
                        ])->log('Marked afternoon attendance of' . ' ' . '(' . $student->user_id . ')' . ' ' . $student->fname . ' ' . $student->lname . ' ' . $student->mname);
                    } else {
                        activity()
                            ->log('Unmarked afternoon attendance of' . ' ' . '(' . $student->user_id . ')' . ' ' . $student->fname . ' ' . $student->lname . ' ' . $student->mname);
                    }
                }
            }

            if ($config->value == 'extended') {
                if ($request->input('type') == 'morn') {
                    // pass the new values into an array
                    $value = ['is_present' => $request->input('status'), 'reason' => $request->input('reason'), 'datetime' => date('Y-m-d h:i:s')];
                    // dd($value);
                    // replace the morning array with the values
                    $replace = array_replace($content['morning'], $value);
                    // dd($request->input('status'));
                    $content['morning'] = $replace;

                    if (in_array($request->input('status'), [0, 1])) {
                        activity()->withProperties([
                            'Status' => $status,
                            'Remark' => $request->input('reason'),
                        ])
                            ->log('Marked morning attendance of' . ' ' . '(' . $student->user_id . ')' . ' ' . $student->fname . ' ' . $student->lname . ' ' . $student->mname);
                    } else {
                        activity()
                            ->log('Unmarked morning attendance of' . ' ' . '(' . $student->user_id . ')' . ' ' . $student->fname . ' ' . $student->lname . ' ' . $student->mname);
                    }
                } elseif ($request->input('type') == 'aft') {

                    $value = ['is_present' => $request->input('status'), 'reason' => $request->input('reason'), 'datetime' => date('Y-m-d h:i:s')];
                    $replace = array_replace($content['afternoon'], $value);
                    $content['afternoon'] = $replace;

                    if (in_array($request->input('status'), [0, 1])) {
                        activity()->withProperties([
                            'Status' => $status,
                            'Remark' => $request->input('reason'),
                        ])
                            ->log('Marked afternoon attendance of' . ' ' . '(' . $student->user_id . ')' . ' ' . $student->fname . ' ' . $student->lname . ' ' . $student->mname);
                    } else {
                        activity()
                            ->log('Unmarked morning attendance of' . ' ' . '(' . $student->user_id . ')' . ' ' . $student->fname . ' ' . $student->lname . ' ' . $student->mname);
                    }
                }
            }
            Attendance::where('student_id', $student->id)
                ->where('date', $request->date)
                ->where('week_term_id', $request->weekId)
                ->update([
                    'content' => json_encode($content),
                ]);

            foreach ($mark3 as $mark) {
                $morning_present = Attendance::where('student_id', $mark->student_id)->whereJsonContains('content->morning->is_present', 1)->count();
                $afternoon_present = Attendance::where('student_id', $mark->student_id)->whereJsonContains('content->afternoon->is_present', 1)->count();
                $days_present = $morning_present + $afternoon_present;

                StudentRegistration::where('id', $mark->student_id)->update([
                    'total_attendance' => $days_present
                ]);
            }
        }
        return true;
    }
}
