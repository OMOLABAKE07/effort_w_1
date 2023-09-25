<?php

namespace App\Listeners;


use App\Tenant\CourseRegistration;
use App\Events\CreateStudentRegistration;
use App\Tenant\ProgrammeSubject;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class StudentRegistrationCreated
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
     * @param  object  $event
     * @return void
     */
    public function handle(CreateStudentRegistration $event)
    {
        $programmeSubject = ProgrammeSubject::join('staff_subject as stf_subj', function ($join) {
                                            $join->on('stf_subj.programme_id', '=', 'programme_subject.programme_id');
                                            $join->on('stf_subj.subject_id', '=', 'programme_subject.subject_id');
                                    })
                                    ->select('programme_subject.*')
                                    ->groupBy('programme_subject.subject_id')
                                    ->where([
                                        'stf_subj.programme_id'=> $event->studentRegistration->programme_id,
                                        'stf_subj.class_description_id' => $event->studentRegistration->class_description_id,
                                        'stf_subj.session_term_id' => $event->studentRegistration->session_term_id
                                    ])->get();

        foreach ($programmeSubject as $key => $value) {
            CourseRegistration::updateOrCreate([
                'user_id' => $event->studentRegistration->user_id,
                'student_reg_id' => $event->studentRegistration->id,
                'subject_id' => $value->subject_id,
                'session_term_id' => $event->studentRegistration->session_term_id,
                'cleared' => "TRUE",
                'status' => "active"
            ]);

        }
    }
}
