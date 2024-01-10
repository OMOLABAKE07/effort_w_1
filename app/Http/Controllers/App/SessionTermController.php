<?php

namespace App\Http\Controllers\App;

use App\Events\StudentGraduated;
use App\Holiday;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Tenant\Session;
use App\Tenant\Term;
use App\Tenant\SessionTerm;
use App\Tenant\WeekTerm;
use App\Tenant\ResumptionClosingDate;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;
use Inertia\Inertia;
use App\Subscription;
use App\Tenant\Classes;
use App\Tenant\Division;
use App\Tenant\Result\ResultAffective;
use App\Tenant\Result\ResultGrade;
use App\Tenant\Result\ResultMarksConfiguration;
use App\Tenant\Result\ResultPsychomotor;
use App\Tenant\Result\ResultTemplate;
use App\Tenant\StaffSubject;
use App\Tenant\Week;
use Carbon\Carbon;


class SessionTermController extends Controller
{

    private $subschool_id;

    public function __construct()
    {
        $this->subschool_id = Cookie::get('current_sub_school');
    }

    public function index()
    {
        return Inertia::render('App/Academic/Sessions/Index');
    }

    public function getSessionTerm()
    {
        //
        $sesterm = Session::has('terms')->with('terms')->get();

        return $sesterm;
    }

    /**
     *
     */
    public function getSubSchSesTerm(Request $request)
    {
        $sesterm = SessionTerm::with('session', 'term')->where('sub_school_id', $this->subschool_id);

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.session_id'))) {
                $sesterm->where('session_id', $request->input('filters.session_id'));
            }
        }

        return $sesterm->orderBy('status')->orderBy('id', 'DESC')->paginate(10);
    }




    /**
     *  Get all sessions
     */
    public function getSession()
    {
        //
        $session = Session::all();
        return $session;
    }

    /**
     *  Get active sessions
     */
    public function getActiveSession()
    {
        //
        $active_session = Session::where('status', 'active')->first();
        return $active_session;
    }
    public function getTerm()
    {
        //
        $term = Term::all();

        return response()->json(['terms' => $term]);
    }

    public function getNewTerm()
    {

        // $lastSession = DB::table('session_terms')->orderBy('session_id', 'desc')->first();


        $activeSession = DB::table('session_terms')
            ->where('status', 'active')
            ->orderBy('session_id', 'asc')
            ->first();

        // dd($activeSession);

        $nextSession = DB::table('session_terms')
            ->where('session_id', '>', $activeSession->session_id)
            ->orderBy('session_id', 'asc')
            ->first();

        if ($nextSession) {
            return response()->json(['data' => true]);
        } else {
            return response()->json(['data' => false]);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $validatedData = $request->validate([
            'session_id' => "required| unique_with: session_terms, term_id, sub_school_id",
            'term_id' => 'required',
            'status' => 'required'
        ]);


        if ($request->status == 'active') {
            $deactivate = SessionTerm::where('status', 'active')->where('sub_school_id', $this->subschool_id)->update(['status' => 'inactive']);
        }
        $create = SessionTerm::create([
            'session_id' => $request->input('session_id'),
            'term_id' => $request->input('term_id'),
            'status' => $request->input('status'),
            'sub_school_id' => $this->subschool_id,
        ]);

        if ($request->status == 'active') {
            allocateTeachers($create->id, 'subject_teacher');
            allocateTeachers($create->id, 'class_teacher');
            $this->migrate_result_settings($create->id, 'template');
            $this->migrate_result_settings($create->id, 'affectives');
            $this->migrate_result_settings($create->id, 'marks_config');
            $this->migrate_result_settings($create->id, 'grades');
            $this->migrate_result_settings($create->id, 'psychomotor');
            
            if ($create->term_id == 1) {
                $classIds = getClassIds($this->subschool_id);

                event(new StudentGraduated($create->id, $classIds));
            }
        }

        activity()->log('Set a new session-term');

        return response()->json();
    }

    public function manage_status(Request $request)
    {
        return $this->switch_status($request->get('id'), $request->get('status'));
    }

    private function switch_status($id, $status)
    {
        $sesterm = SessionTerm::where('id', $id)->first();

        if ($status == 'active') {
            SessionTerm::where('status', 'active')->where('sub_school_id', $this->subschool_id)->update(['status' => 'inactive']);
        }

        $update = SessionTerm::where('id', $id)->update(['status' => $status]);

        $all_ses = SessionTerm::where('status', 'active')->where('sub_school_id', $this->subschool_id)->get();

        if (count($all_ses) == 0) {
            SessionTerm::where('id', $id)->update(['status' => 'active']);
        }
        $sess_term = SessionTerm::where('id', $id)->first();


        if ($sess_term->status == 'active') {
            if ($sess_term->term_id == 1) {
                $classIds = getClassIds($this->subschool_id);

                event(new StudentGraduated($sess_term->id, $classIds));
            }
            // $this->migrate_result_settings($sess_term->id, 'grades');
            // allocateTeachers($sess_term->id, 'subject_teacher');
            // allocateTeachers($sess_term->id, 'class_teacher');
        }

        activity()
            ->withProperties(['Status' => $status])
            ->log('Changed session/term status from ' . $sesterm->status . ' to ' . $status);

        return $update;
    }

    public function getNextTerm()
    {
        $active_term = getActiveTerm($this->subschool_id);
        $next_session_id = $active_term->session_id;
        $next_term_id = $active_term->term_id;

        if ($active_term->term_id == 3) {
            $next_session_id += 1;
            $next_term_id = 1;
        } else {
            $next_term_id += 1;
        }

        $session = Session::where('id', $next_session_id)->first();
        $term = Term::where('id', $next_term_id)->first();

        return response()->json([
            'next_term' => $term,
            'next_session' => $session,
            'previous_term' => $active_term->term,
            'previous_session' => $active_term->session
        ], 200);
    }



    public function activeST()
    {
        if ($this->subschool_id != null) {
            $ses_term = getActiveTerm($this->subschool_id);
            $activeweek = getActiveWeek($this->subschool_id);
            $weekterm = WeekTerm::with('weeks')->where('session_term_id', $ses_term->id)->get()->toArray();
            $term_ends = ' ';
            $week_name = '';
            $term_ended = NULL;

            if (!is_null($activeweek)) {
                $week_name = $activeweek->weeks->week_name;
            } elseif (is_null($activeweek) && $weekterm != []) {

                //To get the last week of the term

                $last_week = end($weekterm);

                $start_date = Carbon::createFromFormat('Y-m-d', $last_week['start_date']);
                $end_date = Carbon::createFromFormat('Y-m-d', $last_week['end_date']);
                $check = Carbon::now()->between($start_date, $end_date);

                $nowDate = Carbon::now();

                //check if today date is greater than the end date
                $result = $nowDate->gt($end_date);



                if ($check == true) {
                    $term_ends = " (This term ends this week)";
                }

                if ($result == true) {
                    $term_ends = " (This term has ended)";
                    $term_ended = "ended";
                }

                $week_name = $last_week['weeks']['week_name'];
            }

            if (!empty($ses_term)) {
                if (!empty($week_name)) {
                    return response()->json([
                        'data' => $ses_term, 'session' => $ses_term->session->sesname, 'term' => $ses_term->term->term_name,
                        'week' => $week_name, 'end' => $term_ends, 'term_ended' => $term_ended
                    ]);
                }
                return response()->json([
                    'data' => $ses_term, 'session' => $ses_term->session->sesname, 'term' => $ses_term->term->term_name,
                    'end' => $term_ends, 'term_ended' => $term_ended
                ]);
            }
        }
    }

    public function getAllSesTerm()
    {
        // dd(12222);
        $subschid = Cookie::get('current_sub_school');
        $activeSesTerm = getActiveTerm($this->subschool_id);
        $sesterm = getAllSesTerm($subschid);

        return response()->json(['activeSesTerm' => $activeSesTerm, 'sesterm' => $sesterm]);
    }

    public function set_resumption_closing_date(Request $request)
    {

        $sestermId = getActiveTerm($this->subschool_id)->id;



        $set = ResumptionClosingDate::firstOrNew(['session_term_id' => $sestermId]);

        $set->resumption_date = $request->input('begin_date');
        $set->closing_date = $request->input('end_date');
        $set->boarding_resumption_date = $request->input('boarding_begin_date');
        $set->session_term_id = $sestermId;
        $set->save();

        return true;
    }

    public function get_resumption_closing_date()
    {

        $sestermId = getActiveTerm($this->subschool_id)->id;

        // $set = [];
        $set = ResumptionClosingDate::where('session_term_id', $sestermId)->first();

        if ($set == null) {
            $set = [
                'resumption_date' => '',
                'closing_date' => ''
            ];
            return $set;
        } else {
            // $set = ResumptionClosingDate::where('session_term_id', $sestermId)->first();

            return $set;
        }
    }

    public function get_session()
    {

        $session = Session::all();

        return $session;
    }

    public function get_session_for_combined_subscription()
    {
        $all_subscriptions = Subscription::where(['sub_school_id' => $this->subschool_id, 'tenant_id' => tenant('id')])
            ->pluck('session_id')->toArray();

        $all_sessions = Session::whereNotIn('id', $all_subscriptions)->get();

        return $all_sessions;
    }

    public function get_term($id)
    {


        $term = [];
        $sub = Subscription::where(['session_id' => $id, 'sub_school_id' => $this->subschool_id, 'tenant_id' => tenant('id')])->pluck('term_id')->toArray();

        $term = Term::whereNotIn('id', $sub)->get() ?? $term = Term::all();


        return $term;
    }


    // public function getStaffClass(){
    //     $getStaffClass = StaffSubject::join('class')
    // }

    private function migrate_result_settings($sess_term, $type)
    {
        $prev_ses_term = getPreviousSessionTerm($sess_term);
        if ($prev_ses_term != null) {
            if ($type == 'template') {
                DB::table('result_templates as rs')->where(['rs.session_term_id' => $prev_ses_term->id, 'rs.sub_school_id' => $this->subschool_id])
                    ->orderBy('rs.id')
                    ->chunk(100, function ($templates) use ($sess_term) {
                        foreach ($templates as $temp) {
                            $result_template = ResultTemplate::firstOrNew([
                                'session_term_id' => $sess_term,
                                'division_id' =>  $temp->division_id,
                                'sub_school_id' => $this->subschool_id
                            ]);
                            $result_template->result_sample = $temp->result_sample;
                            $result_template->enable_ca_report = $temp->enable_ca_report;
                            $result_template->save();
                        }
                    });
            }

            if ($type == 'affectives') {
                DB::table('result_affectives as rf')->where('rf.session_term_id', $prev_ses_term->id)
                    ->orderBy('rf.id')
                    ->chunk(100, function ($affectives) use ($sess_term) {
                        foreach ($affectives as $aff) {
                            $result_affectives = ResultAffective::firstOrNew([
                                'name' => $aff->name,
                                'status' =>  $aff->status,
                                'session_term_id' => $sess_term,
                            ]);
                            $result_affectives->save();
                        }
                    });
            }

            if ($type == 'marks_config') {
                DB::table('result_marks_configurations as rm')->join('divisions as div', 'div.id', 'rm.division_id')
                    ->where(['rm.session_term_id' => $prev_ses_term->id, 'div.sub_school_id' => $this->subschool_id])
                    ->orderBy('rm.id')
                    ->chunk(100, function ($marks_config) use ($sess_term) {
                        foreach ($marks_config as $mc) {
                            $marks_configuration = ResultMarksConfiguration::firstOrNew([
                                'session_term_id' => $sess_term,
                                'division_id' => $mc->division_id
                            ]);
                            $marks_configuration->exam_max_score = $mc->exam_max_score;
                            $marks_configuration->ca_max_score =  $mc->ca_max_score;
                            $marks_configuration->no_of_ca = $mc->no_of_ca;
                            $marks_configuration->ca_content = $mc->ca_content;
                            $marks_configuration->max_point = $mc->max_point;
                            $marks_configuration->term_percentage = $mc->term_percentage;
                            $marks_configuration->save();
                        }
                    });
            }

            if ($type == 'grades') {
                DB::table('result_grades as rg')->where('rg.session_term_id', $prev_ses_term->id)
                    ->orderBy('rg.id')
                    ->chunk(100, function ($grades) use ($sess_term) {
                        foreach ($grades as $grad) {
                            $result_grades = ResultGrade::firstOrNew(
                                [
                                    'session_term_id' => $sess_term,
                                    'division_id' => $grad->division_id,
                                    'grade' => $grad->grade,
                                    'min_score' => $grad->min_score,
                                    'max_score' => $grad->max_score,
                                    'remark' => $grad->remark,
                                    'status' => $grad->status,
                                    'point' => $grad->point
                                ]
                            );
                            $result_grades->save();
                        }
                    });
            }

            if ($type == 'psychomotor') {
                DB::table('result_psychomotors as rp')->where('rp.session_term_id', $prev_ses_term->id)
                    ->orderBy('rp.id')
                    ->chunk(100, function ($psychomotors) use ($sess_term) {
                        foreach ($psychomotors as $psy) {
                            $result_psychomotors = ResultPsychomotor::firstOrNew([
                                'name' => $psy->name,
                                'status' =>  $psy->status,
                                'session_term_id' => $sess_term,
                            ]);
                            $result_psychomotors->save();
                        }
                    });
            }
        }
    }


    // public function create_holiday(Request $request)
    // {


    //     $holidays = json_decode($request->holiday);

    //     foreach ($holidays as $holiday) {
    //         $holidayDate = $holiday->holiday_date;
    //         $matchingWeek = null;

    //         $sess = $holiday->sessTermId;



    //         $weeks = WeekTerm::join('weeks', 'weeks.id', 'week_terms.week_id')
    //             ->select('weeks.id as wk_id', 'week_terms.*')
    //             ->where('week_terms.session_term_id', $sess)
    //             ->whereRaw("'$holidayDate' >= week_terms.start_date AND '$holidayDate' <= week_terms.end_date")
    //             ->get();

    //         // dd($weeks);

    //         foreach ($weeks as $week) {
    //             if ($holidayDate >= $week->start_date && $holidayDate <= $week->end_date) {
    //                 $matchingWeek = $week;
    //             }
    //         }

    //         if ($matchingWeek) {

    //             $week_id = intval($matchingWeek->wk_id);
    //             $sess_term_id = intval($matchingWeek->session_term_id);
    //             Holiday::firstOrCreate([
    //                 'week_id' => $week_id,
    //                 'session_term_id' => $sess_term_id,
    //                 'holiday_description' => $holiday->holiday_desc,
    //                 'holiday_date' => $holiday->holiday_date,
    //             ]);
    //         } else {
    //             return response()->json(['message' => "Session-Term and Date Does Not Align"], 401);
    //         }
    //     }

    //     return response()->json(['message' => "Holiday Created Successfully"], 200);
    // }

    public function create_holiday(Request $request)
    {
        $holidays = json_decode($request->holiday);
        $validities = []; // Array to store holiday validity status

        foreach ($holidays as $holiday) {
            $holidayDate = $holiday->holiday_date;
            $sess = getActiveTerm($this->subschool_id)->id;

            // dd($sess);

            // Check if a holiday with the same date already exists
            $existingHoliday = Holiday::where('holiday_date', $holidayDate)
                ->where('session_term_id', $sess)
                ->first();

            if ($existingHoliday) {
                // Update the date of the existing holiday instead of creating a new one
                $existingHoliday->update([
                    'holiday_date' => $holiday->holiday_date,
                    'holiday_description' => $holiday->holiday_desc,

                ]);
                $validities[] = true; // Mark this holiday as valid
            } else {
                $weeks = WeekTerm::join('weeks', 'weeks.id', 'week_terms.week_id')
                    ->select('weeks.id as wk_id', 'week_terms.*')
                    ->where('week_terms.session_term_id', $sess)
                    ->whereRaw("'$holidayDate' >= week_terms.start_date AND '$holidayDate' <= week_terms.end_date")
                    ->get();

                if ($weeks->isEmpty()) {
                    $validities[] = false; // Mark this holiday as invalid
                } else {
                    $validities[] = true; // Mark this holiday as valid
                }
            }
        }

        if (in_array(false, $validities)) {
            return response()->json(['message' => "At least one Holiday Date Does Not Align"], 401);
        }

        // All holiday dates are valid, proceed to save
        foreach ($holidays as $key => $holiday) {
            if ($validities[$key]) { // Only save valid holidays
                $holidayDate = $holiday->holiday_date;
                $sess = $sess;

                $weeks = WeekTerm::join('weeks', 'weeks.id', 'week_terms.week_id')
                    ->select('weeks.id as wk_id', 'week_terms.*')
                    ->where('week_terms.session_term_id', $sess)
                    ->whereRaw("'$holidayDate' >= week_terms.start_date AND '$holidayDate' <= week_terms.end_date")
                    ->get();

                foreach ($weeks as $week) {
                    $week_id = intval($week->wk_id);
                    $sess_term_id = intval($week->session_term_id);
                    Holiday::firstOrCreate([
                        'week_id' => $week_id,
                        'session_term_id' => $sess_term_id,
                        'holiday_description' => $holiday->holiday_desc,
                        'holiday_date' => $holiday->holiday_date,
                    ]);
                }
            }
        }

        return response()->json(['message' => "Holidays Created/Updated Successfully"], 200);
    }



    public function get_holiday()
    {
        $holidays = Holiday::join('weeks', 'weeks.id', 'holidays.week_id')
            ->join('week_terms', 'week_terms.week_id', '=', 'weeks.id')
            ->join('session_terms', 'session_terms.id', 'holidays.session_term_id')
            ->join('sessions', 'sessions.id', 'session_terms.session_id')
            ->join('terms', 'terms.id', 'session_terms.term_id')
            ->select('weeks.*', 'holidays.*', 'holidays.id as holiday_id', 'sessions.sesname as session_name', 'terms.term_name')
            ->distinct()
            ->orderBy('holidays.holiday_date', 'asc')
            ->get();



        return $holidays;
    }

    public function delete_holiday(Request $request)
    {
        // dd($request->id);

        $delete_holiday = Holiday::where('id', $request->id)->delete();

        return response()->json(['message' => "Holiday Deleted Successfully"], 200);
    }
}
