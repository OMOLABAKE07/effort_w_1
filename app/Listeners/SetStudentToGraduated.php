<?php

namespace App\Listeners;

use App\Tenant\Student;
use App\Tenant\StudentRegistration;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SetStudentToGraduated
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
    public function handle($event)
    {
        $prev_term = getPreviousSessionTerm($event->sessTerm);

        $classIds = $event->classIds;

        if ($prev_term) {
            $students = Student::join('student_registrations as sr', 'sr.user_id', 'students.user_id')
                                ->join('class_descriptions as cd', 'cd.id', 'sr.class_description_id')
                                ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
                                ->whereIn('pc.class_id', $classIds)
                                ->where(['sr.session_term_id' => $prev_term->id])
                                ->whereNull('sr.promotion_recommendation')
                                ->distinct();
            // $students = StudentRegistration::with(['users.student','class_description.myClass.myClass'])
            //                     ->whereHas("class_description.myClass.myClass", function ($q) use ($classIds) {
            //                     $q->whereIn('id', $classIds);
            //             })
            //             ->where(['session_term_id' => $prev_term->id])
            //             ->whereNull('promotion_recommendation')
            //             ->distinct();
            if (count($students->get()) > 0) {
                $students->update([
                    'students.status' => 'graduated'
                ]);
            }

        }
    }
}
