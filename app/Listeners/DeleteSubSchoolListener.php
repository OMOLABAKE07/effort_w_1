<?php

namespace App\Listeners;

use App\Events\SubSchoolDeleted;
use App\Tenant\Appointment;
use App\Tenant\Attendance\AttendanceConfiguration;
use App\Tenant\Classes;
use App\Tenant\Curriculum as TenantCurriculum;
use App\Tenant\Division;
use App\Tenant\Position;
use App\Tenant\Programme;
use App\Tenant\ProgrammeSubject;
use App\Tenant\Quiz\QuizCategory;
use App\Tenant\Quiz\QuizStyle;
use App\Tenant\Result\ResultAffective;
use App\Tenant\Result\ResultGrade;
use App\Tenant\Result\ResultMarksConfiguration;
use App\Tenant\Result\ResultPsychomotor;
use App\Tenant\Result\ResultTemplate;
use App\Tenant\Role;
use App\Tenant\SessionTerm;
use App\Tenant\Stage;
use App\Tenant\StudentRegistration;
use App\Tenant\Subject as TenantSubject;
use App\Tenant\SubjectGroup;
use App\Tenant\SubSchool;
use App\Tenant\WeekTerm;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Queue\InteractsWithQueue;
use App\SubjectMapping;
use App\Tenant\Bursary\BursarySettings;

class DeleteSubSchoolListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  SubSchoolDeleted  $event
     * @return void
     */
    public function handle(SubSchoolDeleted $event)
    {
        $subschool = $event->subschool->id;

        // we need to start our deletion from the smallest entity unit

        ///////delete programme class
        $program = Programme::get();
        foreach ($program as $key => $prog) {
            $prog->classes()->detach();
        }

        // we need to delete classes
        Classes::whereHas('division.subSchool', function(Builder $query) use($subschool){
            $query->where('sub_school_id', $subschool);
        })->delete();
        
        SubjectMapping::join('programme_subject as ps', 'subject_mappings.moest_prog_subject_id', 'ps.id')
                        ->delete();

        ProgrammeSubject::join('programmes', 'programmes.id', 'programme_subject.programme_id')
                                ->join('divisions', 'divisions.id', 'programmes.division_id')
                                ->where('divisions.sub_school_id', $subschool)
                                ->delete();

        StudentRegistration::join('programmes', 'programmes.id', 'student_registrations.programme_id')
                                ->join('divisions', 'divisions.id', 'programmes.division_id')
                                ->where('divisions.sub_school_id', $subschool)
                                ->delete();

        SubjectGroup::join('programmes', 'programmes.id', 'subject_groups.programme_id')
                                ->join('divisions', 'divisions.id', 'programmes.division_id')
                                ->where('divisions.sub_school_id', $subschool)
                                ->delete();

        Programme::whereHas('division.subSchool', function(Builder $query) use($subschool){
            $query->where('sub_school_id', $subschool);
        })->delete();

        ResultMarksConfiguration::join('divisions', 'divisions.id', 'result_marks_configurations.division_id')
                                ->where('divisions.sub_school_id', $subschool)
                                ->delete();

        ResultGrade::join('divisions', 'divisions.id', 'result_grades.division_id')
                                ->where('divisions.sub_school_id', $subschool)
                                ->delete();

        ResultTemplate::join('session_terms', 'session_terms.id', 'result_templates.session_term_id')
                            ->where('session_terms.sub_school_id', $subschool)
                            ->delete();

        ResultAffective::join('session_terms', 'session_terms.id', 'result_affectives.session_term_id')
                        ->where('session_terms.sub_school_id', $subschool)
                        ->delete();

        ResultPsychomotor::join('session_terms', 'session_terms.id', 'result_psychomotors.session_term_id')
                        ->where('session_terms.sub_school_id', $subschool)
                        ->delete();

        WeekTerm::join('session_terms', 'session_terms.id', 'week_terms.session_term_id')
                        ->where('session_terms.sub_school_id', $subschool)
                        ->delete();
        
        Appointment::join('session_terms', 'session_terms.id', 'appointments.session_term_id')
                        ->where('session_terms.sub_school_id', $subschool)
                        ->delete();

        // deletion of division
        Division::where('sub_school_id', $subschool)->delete();

        // delete subject
        TenantSubject::whereHas('curriculum.subSchool', function(Builder $query) use($subschool){
            $query->where('sub_school_id', $subschool);
        })->delete();

        // deleteCurriculum
        TenantCurriculum::where('sub_school_id', $subschool)->delete();

        // deleteroles
        Role::where('sub_school_id', $subschool)->delete();

        //  delete bursary settings
        BursarySettings::where('sub_school_id', $subschool)->delete();

        // delete Session Term
        SessionTerm::where('sub_school_id', $subschool)->delete();

        //delete stage
        Stage::where('sub_school_id', $subschool)->delete();

        //delete position
        Position::where('sub_school_id', $subschool)->delete();

        // delete Attendance record
        AttendanceConfiguration::where('sub_school_id', $subschool)->delete();

        //delete role
        Role::where('sub_school_id', $subschool)->delete();


        QuizCategory::where('sub_school_id', $subschool)->delete();

        QuizStyle::where('sub_school_id', $subschool)->delete();

        //delete subschool
        SubSchool::where('id', $subschool)->delete();

        return response()->json(['message', 'School deleted Successfully']);
    }
}
