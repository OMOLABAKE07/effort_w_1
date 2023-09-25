<?php

namespace App\Listeners;

use App\Events\SubSchoolCreated;
use App\Subject;
use App\Tenant\Curriculum as TenantCurriculum;
use App\Tenant\Subject as TenantSubject;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Storage;

class CreateSubjectCurriculumListener
{
    public $prog_type;
    /**
     * Handle the event.
     *
     * @param  SubSchoolCreated  $event
     * @return void
     */
    public function __construct()
    {
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        $subschid = $event->subschool->id;
        $subschidType = $event->subschool->sub_sch_type;

        // Insert record into the curriculum table
        $curriculum =  TenantCurriculum::create([
            'curname' => 'Curriculum 1',
            'sub_school_id' => $subschid,
            'status' => 'active',
        ]);

        $curid = $curriculum->id;


        // Insert Record into the subject table 
        // fetching all available subject from the app subject table
        switch ($subschidType) {
            case 1:
                $appSubjects = Subject::whereIn('sch_type', ['CRE', 'KG', 'NUR', 'PRY'])->get();
                break;
            case 2:
                $appSubjects = Subject::whereIn('sch_type', ['JSS'])->get();
                break;
            case 3:
                $appSubjects = Subject::whereIn('sch_type', ['SSS_SCIENCE', 'SSS_TECHNOLOGY', 'SSS_HUMANITIES', 'SSS_BUSINESS'])->get();
                break;
            case 4:
                $appSubjects = Subject::whereIn('sch_type', ['JSS','SSS_SCIENCE', 'SSS_TECHNOLOGY', 'SSS_HUMANITIES', 'SSS_BUSINESS'])->get();
                break;

            default;
        }



        foreach ($appSubjects as $subj) {
            $subject =  TenantSubject::firstOrNew([
                'subject_code' => $subj->subject_code,
                'curriculum_id' => $curid,
                'prog_code' => $subj->sch_type
            ]);
            $subject->subject_name = $subj->subject_name;
            $subject->status = 'active';

            $subject->save();
        }
    }
}
