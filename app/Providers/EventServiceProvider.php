<?php

namespace App\Providers;

use App\Events\AgentCreated;
use App\Events\ClassTeacherCreated;
use App\Events\CreateStudentRegistration;
use App\Events\GuardianCreated;
use App\Events\ParentAnalyticsEvent;
use App\Events\PasswordReset;
use App\Events\ProgramCreated;
use App\Events\ProspectiveCreated;
use App\Events\SessionTermActivated;
use App\Events\StaffCreated;
use App\Events\StudentAnalyticsEvent;
use App\Events\StudentCreated;
use App\Events\StudentGraduated;
use App\Events\StudentPayCategoryChanged;
use App\Events\SubjectCreated;
use App\Events\SubjectTeacherCreated;
use App\Events\SubscriptionSuccessful;
use App\Events\TeacherAnalyticsEvent;
use App\Events\UserCreated;
use App\Listeners\ParentAnalyticsListener;
use App\Listeners\SetStudentToGraduated;
use App\Listeners\StudentAnalyticsListener;
use App\Listeners\TeacherAnalyticsListener;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        StudentAnalyticsEvent::class => [
            StudentAnalyticsListener::class,
        ],

        ParentAnalyticsEvent::class => [
            ParentAnalyticsListener::class,
        ],

        TeacherAnalyticsEvent::class => [
            TeacherAnalyticsListener::class,
        ],

        Registered::class => [
            SendEmailVerificationNotification::class,
        ],

        StudentGraduated::class => [
            SetStudentToGraduated::class,
        ],

        // 'Illuminate\Auth\Events\Authenticated' => [
        //     'App\Listeners\ProcessAuthUserListener',
        // ],

        'Illuminate\Auth\Events\Login' => [
            'App\Listeners\ProcessAuthUserListener',
        ],

        // 'Illuminate\Auth\Events\Login' => [
        //     'App\Listeners\ProcessAuthUserListener',
        // ],

        'App\Events\SubSchoolCreated' => [
            'App\Listeners\CreateDivisionListener',
            'App\Listeners\CreateRoleListener',
            'App\Listeners\CreateSubjectCurriculumListener',
            'App\Listeners\ConfigureAttendanceListener',
            'App\Listeners\SubscriptionSuccess'
        ],

        'App\Events\DivisionCreated' => [
            'App\Listeners\CreateClassProgramListener',
        ],
        'App\Events\RoleCreated' => [
            'App\Listeners\CreateRoleListener',
        ],
        'App\Events\SubSchoolDeleted' => [
            'App\Listeners\DeleteSubSchoolListener',
        ],
        'App\Events\ProgramClassCreate' => [
            'App\Listeners\ProgrammeCreatedListener',
        ],
        UserCreated::class => [
            'App\Listeners\CreateStaffListener',
        ],
        StaffCreated::class => [
            'App\Listeners\CreateStaffListener',
        ],
        StudentCreated::class => [
            'App\Listeners\CreateStudentListener',
        ],
        ProspectiveCreated::class => [
            'App\Listeners\CreateProspectiveListener',
        ],
        
        GuardianCreated::class => [
            'App\Listeners\CreateGuardianListener',
        ],
        PasswordReset::class => [
            'App\Listeners\ResetPasswordListener'
        ],  
        
        ClassTeacherCreated::class => [
            'App\Listeners\CreateClassTeacher',
            'App\Listeners\ClassTeacherMail'
        ],

        SubjectTeacherCreated::class => [
            'App\Listeners\CreateSubjectTeacher',
            'App\Listeners\SubjectTeacherMail'
        ],
        SubjectCreated::class => [
            // 'App\Listeners\CreateSubjectSchemeOfWork'
            
        ],
        ProgramCreated::class => [
            'App\Listeners\CreateProgrammeSubject'
        ],
        CreateStudentRegistration::class=> [
            'App\Listeners\StudentRegistrationCreated'
        ],
        StudentPayCategoryChanged::class => [
            'App\Listeners\StudentPayCategoryChanged'
        ],
        SessionTermActivated::class => [
           'App\Listeners\ResultSetupListener'
        ],
        AgentCreated::class => [
            'App\Listeners\AgentPlanListener'
         ]
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        //
    }
}
