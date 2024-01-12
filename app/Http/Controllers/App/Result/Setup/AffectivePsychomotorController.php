<?php

namespace App\Http\Controllers\App\Result\Setup;

use App\Http\Controllers\Controller;
use App\Tenant\Result\ResultAffective;
use App\Tenant\Result\ResultPsychomotor;
use App\Tenant\Attendance\AttendanceAffectivePsychomotor;
use App\Tenant\WeekTerm;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Http\Request;

class AffectivePsychomotorController extends Controller
{
    //
    private $subschool_id;

    public function __construct()
    {
        $this->subschool_id = Cookie::get('current_sub_school');
    }

    public function get_affective()
    {

        $sesterm = getActiveTerm($this->subschool_id);
        $affective = ResultAffective::where('session_term_id', $sesterm->id)->get();

        return $affective;
    }

    public function get_psychomotor()
    {

        $sesterm = getActiveTerm($this->subschool_id);
        $psychomotor = ResultPsychomotor::where('session_term_id', $sesterm->id)->get();

        return $psychomotor;
    }
    /*
     function to process and generate list of student per class for rating student
  */
    public function getRatingRecord(Request $request)
    {

        $ses_term = getActiveTerm($this->subschool_id);

        // check if filters are being selected
        if ($request->has('filters')) {

            if (!is_null($request->input('filters.classDescId'))) {
                $classId = $request->input('filters.classDescId');
            } else {
                $classes = getAllclasses($this->subschool_id);
                $classId = $classes[0]->class_description_id;
            }

            if (!is_null($request->input('filters.weekId'))) {
                $weekid = $request->input('filters.weekId');
            } else {
                $activeweek = getActiveWeek($this->subschool_id);
                $weekid = $activeweek->id;
            }


            ///Get all students record for that class and session/term
            $students = DB::table('student_registrations as sr')
                ->join('users as u', 'u.id', '=', 'sr.user_id')
                ->select('u.fname', 'u.mname', 'u.lname', 'u.user_id', 'sr.id')
                ->where(['sr.session_term_id' => $ses_term->id, 'sr.class_description_id' => $classId])
                ->orderBy('u.lname', 'ASC')
                ->orderBy('u.fname', 'ASC')
                ->get();

            $af_arr = [];
            $affective = $this->get_affective();

            foreach ($affective as $key => $aff) {
                $af_arr[$aff->name] =  0;
            }

            $ps_arr = [];
            $psychomotor = $this->get_psychomotor();

            foreach ($psychomotor as $ps) {
                $ps_arr[$ps->name] =  0;
            }


            //loop through each student and check if the student exists for that student and week
            foreach ($students as $student) {
                $checkIfMarkedForCurrentSesTerm = AttendanceAffectivePsychomotor::join('student_registrations as sr', 'sr.id', 'attendance_affective_psychomotor.student_id')
                    ->where([
                        'sr.session_term_id' => $ses_term->id,
                        'student_id' => $student->id
                    ])->get();
                if (count($checkIfMarkedForCurrentSesTerm) < 1) {
                    $rate = AttendanceAffectivePsychomotor::firstOrNew(['student_id' => $student->id, 'week_term_id' => $weekid]);
                    $rate->student_id = $student->id;
                    $rate->week_term_id = $weekid;
                    if ($rate->affective == null) {
                        $rate->affective = json_encode($af_arr);
                    }
                    if ($rate->psychomotor == null) {
                        $rate->psychomotor = json_encode($ps_arr);
                    }
                    $rate->save();
                }
            }

            //get all the student record from the attendnace table
            $student_rate = DB::table('attendance_affective_psychomotor as at')
                ->join('student_registrations as sr', 'sr.id', '=', 'at.student_id')
                ->select('at.*')
                ->where(['sr.session_term_id' => $ses_term->id, 'sr.class_description_id' => $classId])
                ->orderBy('week_term_id', 'DESC')
                ->get();


            $stdRecord = [];

            //loop the student record to get the attendance of each student for each day of the week
            foreach ($students as $student) {

                foreach ($student_rate as $value) {

                    if ($student->id == $value->student_id) {
                        $stdRecord[$student->user_id . ' - ' . $student->lname . ' ' . $student->fname . ' ' . $student->mname][] = $value;
                    }
                }
            }
            return $stdRecord;
        }
    }

    public function rateStudent(Request $request)
    {

        $mark = AttendanceAffectivePsychomotor::where('id', $request->input('id'))->first();


        $student = DB::table('student_registrations as sr')
            ->join('users as u', 'u.id', '=', 'sr.user_id')
            ->join('class_descriptions as cd', 'cd.id', '=', 'sr.class_description_id')
            ->select('u.fname', 'u.mname', 'u.lname', 'u.user_id')
            ->where('sr.id', $mark->student_id)
            ->first();

        $val = $request->input('val');

        if ($request->input('type') == 'aff') {

            $affective = json_decode($mark->affective, true);

            if (array_key_exists($val, $affective)) {

                $affective[$val] =  $request->input('status');

                $mark->update([
                    'affective' => json_encode($affective)
                ]);
            }

            activity()->withProperties([
                'Score' => $request->input('status'),
                'Key' => $request->input('val'),
            ])
                ->log('Rated the Affective Domain' . ' ' . '(' . $student->user_id . ')' . ' ' . $student->fname . ' ' . $student->lname . ' ' . $student->mname);
        } elseif ($request->input('type') == 'psy') {

            $psychomotor = json_decode($mark->psychomotor, true);


            if (array_key_exists($val, $psychomotor)) {

                $psychomotor[$val] =  $request->input('status');

                $mark->update([
                    'psychomotor' => json_encode($psychomotor)
                ]);
            }

            activity()->withProperties([
                'Score' => $request->input('status'),
                'Key' => $request->input('val'),
            ])
                ->log('Rated the Psychomotor Domain' . ' ' . '(' . $student->user_id . ')' . ' ' . $student->fname . ' ' . $student->lname . ' ' . $student->mname);
        }

        $aff = json_decode($mark->affective, true);
        $psy = json_decode($mark->psychomotor, true);
        $aff_count = array_sum($aff);
        $psy_count = array_sum($psy);
        $total_count = count($aff) + count($psy);

        $average_domain = ($psy_count + $aff_count) / $total_count;

        $mark->average_domain = intVal(round($average_domain));
        $mark->save();
    }

    public function updateAffective(Request $request)
    {

        $affective = ResultAffective::where('id', $request->input('id'))->first();

        $affective->update([
            'name' => $request->input('name')
        ]);

        return true;
    }

    public function updatePsychomotor(Request $request)
    {

        $psy = ResultPsychomotor::where('id', $request->input('id'))->first();

        $psy->update([
            'name' => $request->input('name')
        ]);

        return true;
    }
}
