<?php

declare(strict_types=1);

use App\Http\Controllers\App\BursaryController;
use App\Http\Controllers\App\SchemeOfWorkController;
use App\Http\Controllers\App\SessionTermController;
use App\Http\Controllers\CurruptDatabaseController;
use App\Http\Controllers\LessonNoteController;
use App\Http\Controllers\StudentLessonNoteController;
use App\Http\Controllers\TeacherLessonNoteController;
use Carbon\Carbon;
use App\Tenant\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Result\NewBankCommentController;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;
use App\Result\Setup\ResultBroadsheetController;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::get('minipay/admin', 'MiniPayController@minipay_admin_index')->name('minipay.admin');

//  learnerID request webhook process url
Route::post('/ogsera/learners/process-webhook', 'OgmoestController@processWebhook')->name('ogsera.lin.processwebhook');

Route::get('/tenant-not-identified', function () {
    return view('tenant.unidentified');
})->name('tenant-not-identified');

//////preview setup controller
Route::get('/sub-school/preview', 'previewSetupController@getSubSchoolBk')->name('sub-school.preview');
Route::get('/school/preview', 'previewSetupController@getInstitution')->name('school.preview');
Route::get('/activeterm/preview', 'previewSetupController@activeST')->name('activeterm.preview');
Route::get('/user/stats/preview', 'previewSetupController@getUserStat')->name('user.stats');
Route::get('/curriculum/details/preview', 'previewSetupController@getCurriculumStat')->name('curriculum.details');
Route::get('/subschool/setup/stage', 'previewSetupController@getStage')->name('subschool.setup.stage');
Route::get('/active/subscription', 'previewSetupController@get_active_subscription')->name('active.subscription');
Route::get('/user/allocation/preview', 'previewSetupController@userAlot')->name('user.allocation.preview');

/*
|--------------------------------------------------------------------------
| States, Lga and plan route
|--------------------------------------------------------------------------
*/

Route::get('/states', 'StateLgaController@states')->name('app.fetch.states');
Route::get('/lgas/state/{id}', 'StateLgaController@lgas')->name('app.fetch.lgas');

Route::get('/update_bursary_payment/{bulk_order_id}', [CurruptDatabaseController::class, 'updateBursaryPayment'])->name('update_bursary_schedule_payment');

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {
    // Data update api
    Route::group(['prefix' => '/data_update'], function () {
        Route::post('/auto_update', 'App\DataUpdateController@auto_update_from_ogsera')->name('data_update.auto_update');
    });



    //////  minipay route
    Route::get('/minipay', 'MiniPayController@minipay_index')->name('minipay');
    Route::get('minipay/bursary/search-student', 'MiniPay\BursarySettingsController@searchStudent')->name('search-student');
    Route::get('/minipay/admin', 'MiniPayController@minipay_admin_index')->name('minipay.admin');
    Route::get('/get_admin', 'App\ProfileController@log_in_as_admin')->name('get_admin');


    Route::group(['prefix' => '/minipay'], function () {
        // Route::post('/login', 'MiniPayController@minipay_admin_login')->name('minipay.login');
        Route::get('/minipayschool', 'App\SchoolController@getInstitution')->name('minipay.app.school');
        Route::get('/app/tenant', 'App\ProfileController@tenant')->name('minipay.app.tenant');
        Route::get('/app/activeterm', 'App\SessionTermController@activeST')->name('minipay.app.activeterm');
        Route::get('/class-manager/{id}', 'MiniPayController@class_manager')->name('minipay.academics.class_manager');
        Route::get('/app/color/{id?}', 'MiniPayController@get_color')->name('minipay.app.app.color');
        Route::get('/app/profile/{id}', 'MiniPayController@index')->name('minipay.app.profile');
        Route::get('/user/menu', 'MiniPayController@userMenu')->name('minipay.user.menu');

        // bursary routes
        Route::group(['prefix' => '/bursary', 'name' => 'minipay.bursary'], function () {
            Route::get('/sync-settings', 'MiniPay\BursarySettingsController@syncSettings')->name('sync-settings');
        });

        Route::middleware(['auth'])->group(function () {
            Route::post('/logout', 'MiniPayController@minipay_admin_logout')->name('minipay.logout');
            Route::get('/school', 'MiniPayController@school_subschool')->name('minipay.academics.school');
            Route::get('/session-term-week', 'MiniPayController@session_week_term_index')->name('minipay.academics.session-week-term');
            Route::get('/class', 'MiniPayController@class_arm')->name('minipay.academics.class');
            Route::get('/staff', 'MiniPayController@staff')->name('minipay.user_management.staff');
            Route::get('/subscription', 'MiniPayController@subscription_index')->name('minipay.app.subscription');
            Route::get('/subscription_transaction', 'MiniPayController@view_transaction')->name('minipay.app.subscription_transaction.view');
            Route::get('/setup', 'MiniPayController@showSetup')->name('minipay.bursary.setup');
            Route::get('/payment/schedule', 'MiniPayController@pay_schedule')->name('minipay.bursary.payment.schedule');
            Route::get('/payment/history/{id?}', 'MiniPayController@payment_history')->name('minipay.bursary.payment.history');
            Route::get('/overview', 'MiniPayController@payment_overview')->name('minipay.bursary.payment.overview');
            Route::get('/registration/student_registration', 'MiniPayController@register_student')->name('minipay.registration.student_registration');
        });
    });


    //Get tenant details
    Route::get('/get_sub_school_info/{sub_school_id}', 'App\ProfileController@get_sub_school_info')->name('get_sub_school_info');
    Route::get('/get_jss3_student/{sub_school_id}', 'App\ProfileController@get_jss3_student')->name('get_jss3_student');
    Route::post('/add_sub_school_state_code/{sub_school_id}', 'App\ProfileController@add_sub_school_state_code')->name('add_sub_school_state_code');
    Route::get('/app/tenant/details', 'App\ProfileController@tenant_details')->name('app.tenant.details');

    //Agent account not activated Route
    Route::get('/not-active', 'Auth\LoginController@not_activated')->name('not-active');
    Route::get('/validate', 'Auth\LoginController@validate2FA');
    Route::post('/2fa/authenticate', 'App\Google2FAController@validate2FA');


    Route::middleware(['mini_pay', 'tenant.active'])->group(function () {
        Auth::routes(['verify' => true]);

        Route::get('/fix_invoice', 'App\MenuController@fixInvoice');
        Route::get('/checkTransactionStatus', 'App\MenuController@checkTransactionStatus');
        // Route::get('/reset_admin_password', function () {
        //     $user = User::where('is_admin', 2)->first();

        //     $user->update([
        //         'password' => '$2y$10$PeTXM6Fou9YorbTjhCM2suGe45PMQTq3sTfRXOhUHjeIbek7R8Ydq'
        //     ]);

        //     return 'Password reset to 12345 successfully. Email is '.$user->email;
        // });

        /*
        |--------------------------------------------------------------------------
        | Admission Routes
        |--------------------------------------------------------------------------
        |
        */
        Route::get('/admission/open-admission', 'App\Admission\AdmissionController@open_admission')->name('admission.open_admission');
        Route::post('/admission/setup/student-info', 'App\Admission\Setup\AdmissionSetupController@studentInfo')->name('app.admission.student-info');
        Route::get('/admission/open-admissions', 'App\Admission\Application\ApplicationController@open_admissions')->name('admission.open_admissions');
        Route::get('/admission/application/parent_details', 'App\Admission\Application\ApplicationController@parent_details')->name('admission.application.parent_details')->middleware(['application_form.stage']);
        Route::post('/admission/application/verify_parent', 'App\Admission\Application\ApplicationController@fetch_parent_details_by_phone')->name('admission.application.verify_parent')->middleware(['application_form.stage']);
        Route::get('/admission/application/form/{id}', 'App\Admission\Application\ApplicationController@application_form')->name('admission.application.form')->middleware(['application_form.stage']);
        Route::post('/admission/application/form/{id}', 'App\Admission\Application\ApplicationController@process_parent')->name('admission.application.process_parent')->middleware(['application_form.stage']);
        Route::get('/admission/print-receipt', 'App\Admission\Application\ApplicationController@printpaymentReceipt')->name('admission.application.print-receipt');
        Route::post('/admin/login_as/{id}', 'App\MyWard\MyWardController@loginAs')->name('admin.login.as');
        Route::post('/admission/activeSessionTerm', 'App\Admission\Application\ApplicationController@activeSessionTerm')->name('active.SessionTerm');
        Route::post('/admission/getNextTerm', 'App\Admission\Application\ApplicationController@getNextTerm')->name('active.getNextSession');


        /*
        |--------------------------------------------------------------------------
        | Quiz Routes
        |--------------------------------------------------------------------------
        |
        */
        // Route::get('/quiz/client/attempt/{id}', 'App\Quiz\QuizController@attempt')->name('quiz.student.attempt');
        // Route::get('/quiz/client/started/{id}', 'App\Quiz\QuizController@started')->name('quiz.student.started');

        Route::middleware(['auth', '2fa'])->group(function () {


            /*
            |--------------------------------------------------------------------------
            | Menu Generator Routes
            |--------------------------------------------------------------------------
            |
            */
            Route::get('/user/menu', 'App\MenuController@userMenu')->name('user.menu');
            Route::get('/get/packages', 'App\MenuController@getTilesPackage')->name('get.packages');
            Route::post('/get/modules', 'App\MenuController@getTilesModule')->name('get.module');
            // End of Menu Generator Routes


            /*
            |--------------------------------------------------------------------------
            | Plan Routes
            |--------------------------------------------------------------------------
            */
            Route::post('/plans', 'PlanController@index')->name('app.plans');
            Route::get('/plan/{id}', 'PlanController@plan')->name('app.plan_details');
            Route::get('/package_plan/{id}', 'PlanController@package_plan')->name('app.plan_package');
            Route::post('/agent/plans', 'AgentsPlanController@get_agent_plans')->name('app.agent_plans');
            Route::post('/agent/plans/per_user', 'AgentsPlanController@get_agent_plans_per_user')->name('app.agent_plans.per_user');
            Route::post('/agent/get_higher_plans', 'AgentsPlanController@get_higher_plans')->name('app.higher_plans');
            Route::get('/agent/plan/{id}', 'AgentsPlanController@plan_details')->name('app.agent.plan_details');
            // End of Plan Route


            /*
            |--------------------------------------------------------------------------
            | Setup Installation Routes
            |--------------------------------------------------------------------------
            |
            */
            Route::middleware(['setup.stage', 'tenantSubscribed'])->group(function () {

                Route::get('/', 'App\HomeController@index')->name('home');
                Route::get('/app/profile/{id}', 'App\ProfileController@index')->name('app.profile');
                Route::get('/alc', 'App\ALCController@index')->name('alc.index')->middleware('is_school_subscribed');

                /**
                 *================================================================
                 *DO NOT REMOVE

                 *fix deleted classes, division and setupstages for school
                 *================================================================
                 */
                Route::get('/deleted/fix', 'ResultPublishController@fixDeletedRecords');


                /// Result Publish Route
                Route::post('/publish', 'ResultPublishController@index');
                Route::post('/republish', 'ResultPublishController@republish');
                Route::post('/count/student', 'ResultPublishController@countStudent');


                // Allocation Route
                Route::get('/allocation/class_teacher', 'App\ClassTeacherController@ClassTeacher')->name('allocation.class_teacher')->middleware('is_school_subscribed');
                Route::get('/allocation/position_allocation', 'App\PositionController@PositionAllocation')->name('allocation.position_allocation')->middleware(['can:setup.allocation.position_allocation', 'is_school_subscribed']);
                Route::get('/allocation/subject_teacher', 'App\SubjectTeacherController@SubjectTeacher')->name('allocation.subject_teacher')->middleware('is_school_subscribed');
                //Session Routes
                Route::get('/session', 'App\SessionController@index')->name('app.sessions');
                Route::get('/sessionterm/index', 'App\SessionTermController@index')->name('app.sessionterm.index');
                Route::post('/sessionterm/set_resumption_and_closing_date', 'App\SessionTermController@set_resumption_closing_date')->name('app.sessionterm.set_resumption_closing_date');
                Route::get('/sessionterm/get_resumption_and_closing_date', 'App\SessionTermController@get_resumption_closing_date')->name('app.sessionterm.get_resumption_closing_date');



                /*
                |--------------------------------------------------------------------------
                | User Routes
                |--------------------------------------------------------------------------
                |
                */
                Route::group(['prefix' => '/user_management'], function () {
                    Route::get('/staff', 'App\StaffController@staff')->name('user_management.staff');
                    Route::get('/students', 'App\StudentController@students')->name('users_management.students');
                    Route::get('/parents', 'App\GuardianController@parents')->name('user_management.parents');
                });


                //user route
                Route::get('/user_management/staff', 'App\StaffController@staff')->name('user_management.staff')->middleware('is_school_subscribed');
                Route::get('/user_management/students', 'App\StudentController@students')->name('users_management.students')->middleware('is_school_subscribed');
                Route::get('/user_management/parents', 'App\GuardianController@parents')->name('user_management.parents')->middleware('is_school_subscribed');



                ///registration route
                Route::get('/registration/student_registration', 'App\StudentRegistrationController@register_student')->name('registration.student_registration')->middleware('is_school_subscribed');
                //Subscription Routes
                Route::get('/subscription', 'SubscriptionController@index')->name('app.subscription');
                Route::get('/pay_cash_subscription', 'SubscriptionController@pay_cash_index')->name('app.pay_cash_subscription');
                Route::get('/subscription_transaction', 'SubscriptionController@view_transaction')->name('app.subscription_transaction.view');
                ///setup route
                Route::get('/setup', 'App\SetupController@setup')->name('setup');

                //e-resources route
                Route::get('/e-resources', 'App\EResources\EResourcesController@EResources')->name('e.resources')->middleware('is_school_subscribed');

                //my ward route
                Route::get('/myward', 'App\MyWard\MyWardController@MyWard')->name('myward')->middleware('is_school_subscribed');
                //get previous logged in user
                Route::get('/previous-logged-in-user', 'App\MyWard\MyWardController@previousLoggedUser')->name('previous.user');
                //return to previous logged in user account
                Route::post('/return-previous-log-in', 'App\MyWard\MyWardController@dologinback')->name('dologinback');
                Route::get('/fixBursaryInvoice', 'App\MyWard\MyWardController@fixBursaryInvoice')->name('dologinback');

                //vendor route
                Route::get('/vendor', 'App\Vendor\VendorController@index')->name('vendor')->middleware('is_school_subscribed');

                //  finance Route
                Route::get('/finance', 'App\Finance\FinanceController@index')->name('finance')->middleware('is_school_subscribed');
                Route::get('/finance/chart-of-account', 'App\Finance\ChartOfAccountController@index')->name('finance.chart-of-account')->middleware('is_school_subscribed');
                Route::get('/finance/transactions', 'App\Finance\VoucherController@index')->name('finance.transactions')->middleware('is_school_subscribed');
                Route::get('finance/transactions/approval', 'App\Finance\VoucherController@transaction_index')->name('finance.transactions.approval')->middleware('is_school_subscribed');
                Route::get('/finance/bills', 'App\Finance\VoucherBillController@index')->name('finance.bills')->middleware('is_school_subscribed');
                Route::get('/finance/account_statement', 'App\Finance\AccountStatementController@index')->name('finance.account_statement')->middleware('is_school_subscribed');

                /*
                |------------------------------------------------------
                |   Messaging Routes
                |------------------------------------------------------
                */
                Route::get('/messaging', 'App\MessagingController@message_view')->name('messaging')->middleware('is_school_subscribed');
            });

            /*
            |--------------------------------------------------------------------------
            | Elearning Routes
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/learning'], function () {
                Route::get('/', 'App\ELearningController@index')->name('learning.index')->middleware('is_school_subscribed');
                Route::get('/classroom', 'App\ELearningController@classroom')->name('learning.classroom')->middleware('is_school_subscribed');
                Route::get('/content', 'App\ELearningController@viewContent')->name('learning.content')->middleware('is_school_subscribed');
                Route::post('/get/all/subjects', 'App\ELearningController@allSubject')->name('get.all-subjects');
                Route::post('/get/lesson', 'App\ELearningController@lessonNotes')->name('get.lesson-note');
                Route::get('/all/classes/{id}', 'App\ELearningController@getAllClasses')->name('elearning.all.classes');
                Route::post('/add/content', 'App\ELearningController@addContent')->name('elearning.add.content');
                Route::post('/content/delete', 'App\ELearningController@deleteContent')->name('learning.content.delete');
                Route::get('/rating/get', 'App\ELearningController@GetRatingCat')->name('learning.rating.get');
                Route::post('/save/rate', 'App\ELearningController@saveRating')->name('learning.save.rate');
                Route::get('/activate', 'App\ELearningController@activate')->name('learning.activate');
                Route::post('/student/joined', 'App\ELearningController@studentJoined')->name('learning.student.joined');
                Route::get('/settings', 'App\ELearningController@getSettings')->name('learning.settings')->middleware('is_school_subscribed');
                Route::post('/settings/update', 'App\ELearningController@updateSettings')->name('learning.settings.update');
                Route::get('/get/programme', 'App\ELearningController@get_programme')->name('learning.get.programme');
                Route::post('/get/classes', 'App\ELearningController@get_classes')->name('learning.get.classes');
                Route::get('/subject/{id}', 'App\ELearningController@GetSubjects')->name('learning.get.subjects');
                Route::post('/content/import', 'App\ELearningController@importLessonNotes')->name('content.import');
            });


            // End of Elearning Route


            /*
            |--------------------------------------------------------------------------
            | Stand-Alone Scheme Of Work Routes
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/scheme_of_work'], function () {
                Route::get(
                    '/',
                    [SchemeOfWorkController::class, 'Index']
                )->name('scheme_of_work.index');
            });
            /*

            /*
            |--------------------------------------------------------------------------
            | Stand-Alone Lesson Note Routes
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/digital_class'], function () {

                Route::group(['prefix' => '/student_lesson_note'], function () {
                    Route::get('/', [LessonNoteController::class, 'Index'])->name('lesson_note.index');
                    Route::get('/subject_assessment/{subject_id}', [LessonNoteController::class, 'subjectAssessment'])->name('subject_assessment');
                    Route::post('/api/subject_assessment', [LessonNoteController::class, 'api_subject_assessment'])->name('api_subject_assessment');
                    Route::get('/subject_assessment/lesson/{subject_id}', [LessonNoteController::class, 'getSubjectLesson'])->name('digital_class.subject_assessment');
                    Route::get('/lesson_note_content/{scheme_of_work_id}', [LessonNoteController::class, 'Lesson_note_content'])->name('lesson_note_content');
                    Route::get('/student_lesson_note/{next_lesson_scheme_of_work_id}', [LessonNoteController::class, 'student_assessment'])->name('student_assessment');
                    Route::get('/student_assessment/{scheme_of_work_id}/{week_id}', [LessonNoteController::class, 'student_assessment'])->name('student_assessment');
                    // Route::get('/end_exam', [LessonNoteController::class, 'end_exam'])->name('end_exam');
                    // Route::get('/student_lesson_note/lesson_note', [LessonNoteController::class, 'LessonNote'])->name('student_lesson_note.lesson_note');
                    // Route::get('/student_lesson_note/weeks', [LessonNoteController::class, 'fetchWeek'])->name('student_lesson_note.weeks');
                    Route::get('/attempt/{id}', [LessonNoteController::class, 'attemptQuiz'])->name('student_lesson_note.attempt');

                    Route::group(['prefix' => '/api'], function () {
                        Route::post('/fetchSubjectTopic', [StudentLessonNoteController::class, 'fetchSubjectTopic'])->name('student_lesson_note.fetchSubjectTopic');
                        Route::post('/save_reading_mode', [StudentLessonNoteController::class, 'save_reading_mode'])->name('student_lesson_note.save_reading_mode');
                        Route::post('/save_answer', [StudentLessonNoteController::class, 'save_answer'])->name('student_lesson_note.save_answer');
                        Route::post('/save_time', [StudentLessonNoteController::class, 'save_time'])->name('student_lesson_note.save_time');
                    });
                });

                Route::group(['prefix' => '/teacher_lesson_note'], function () {
                    Route::get('/', [TeacherLessonNoteController::class, 'teacher_index'])->name('lesson_note.index');
                    Route::match(['get', 'post'], '/term/', [TeacherLessonNoteController::class, 'getTerm'])->name('app.terms.teachers');
                    Route::match(['get', 'post'], '/program/{id}', [TeacherLessonNoteController::class, 'getProgram'])->name('academics.subschool.programs.teachers');
                    Route::get('/program/classes/{id}', [TeacherLessonNoteController::class, 'getClassesWithProg'])->name('academics.subschool.program.classes.teachers');
                    Route::post('/prog/class', [TeacherLessonNoteController::class, 'getApiProgWithClasses'])->name('api.digital_lesson_note.for.teacher');
                    Route::get('/get_topic', [TeacherLessonNoteController::class, 'getTopic'])->name('api.digital_lesson_note.get_topic');
                    Route::get('/view_content/{scheme_of_work}', [TeacherLessonNoteController::class, 'viewContent'])->name('api.digital_lesson_note.view_content');
                    Route::get('/assessment', [LessonNoteController::class, 'assessment'])->name('lesson_note.assessment');
                });
            });

            Route::group(['prefix' => '/lesson_note'], function () {
                Route::get('/student_lesson_note/weeks', [StudentLessonNoteController::class, 'fetchWeek'])->name('student_lesson_note.weeks');
            });


            /*
            |--------------------------------------------------------------------------
            | Academics Routes
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/academics'], function () {

                Route::get('/school', 'App\AcademicController@school_subschool')->name('academics.school')->middleware(['setup.stage', 'is_school_subscribed']);
                Route::get('/division', 'App\AcademicController@division_programme')->name('academics.division')->middleware(['setup.stage', 'is_school_subscribed']);
                Route::get('/class', 'App\AcademicController@class_arm')->name('academics.class')->middleware(['setup.stage', 'is_school_subscribed']);
                Route::get('/fix_program_class', 'App\AcademicController@fix_program_class')->name('academics.fix_program_class');
                Route::get('/session-term-week', 'App\AcademicController@session_term_week')->name('academics.session')->middleware(['setup.stage']);
                Route::get('/class-subject-manager', 'App\AcademicController@class_subject_manager')->name('academics.class-subject-manager')->middleware(['setup.stage', 'is_school_subscribed']);
                Route::get('/scheme-of-work', 'App\AcademicController@scheme_of_work')->name('academics.scheme-of-work')->middleware(['setup.stage', 'is_school_subscribed']);
                Route::match(['get', 'post'], '/get-scheme-of-work', 'App\SchemeOfWorkController@getSchemeofWork')->name('academics.get-scheme-of-work');
                Route::post('/scheme-of-work/update_scheme', 'App\SchemeOfWorkController@updateSchemeofWork')->name('academics.scheme-of-work.update');
                Route::post('/scheme-of-work/load_scheme', 'App\SchemeOfWorkController@loadSchemeofWork')->name('academics.scheme-of-work.load');

                //subject group routes
                Route::post('/subject-group/get', 'App\SubjectGroupController@getSubjectGroup')->name('academics.subject.group.get');
                Route::post('/subject-group/create', 'App\SubjectGroupController@createSubjectGroup')->name('academics.subject.group.create');
                Route::post('/subject-group/edit', 'App\SubjectGroupController@editSubjectGroup')->name('academics.subject.group.edit');
                Route::get('/subject-group/delete', 'App\SubjectGroupController@deleteSubject')->name('academics.subject.group.delete');

                //course registration routes
                Route::get('/manage-courses', 'App\CoursesController@index')->name('academics.manage.courses')->middleware('is_school_subscribed');
                Route::post('/registered-courses', 'App\CoursesController@getCourses')->name('academics.get.registered-courses');
                Route::post('/register-course', 'App\CoursesController@saveCourse')->name('academics.register-course');
                Route::post('/register-course-for-class-students', 'App\CoursesController@registerSubjectForStudent')->name('academics.register-course-for-class-students');
                Route::post('/de-register-course-for-class-students', 'App\CoursesController@deRegisterSubjectForStudent')->name('academics.de-register-course-for-class-students');
                Route::post('/register-all-course-for-class-students', 'App\CoursesController@registerAllSubject')->name('academics.register-all-course-for-class-students');
                Route::post('/clear-unregistered-subjects', 'App\CoursesController@clearUnregisteredSubjects')->name('academics.clear-unregistered-subjects');

                //manage student registration routes
                Route::get('/manage-registration', 'App\ManageRegistrationController@index')->name('academics.manage.registration')->middleware('is_school_subscribed');
                Route::post('/registered-students', 'App\ManageRegistrationController@getStudents')->name('academics.get.registered-students');
                Route::post('/get-classes', 'App\ManageRegistrationController@getClasses')->name('academics.get-classes');
                Route::post('/change-classes', 'App\ManageRegistrationController@changeClasses')->name('academics.register.change-classes');


                Route::group(['prefix' => '/subschool'], function () {
                    // classes route
                    Route::get('/classes/{id}', 'App\ClassesController@getClasses')->name('academics.subschool.classes');
                    Route::get('/class/{id}/{prog_id}', 'App\ClassesController@getClass')->name('academics.subschool.class');
                    Route::post('/class/create/{id}', 'App\ClassesController@addClass')->name('academics.subschool.class.create')->middleware(['can:setup.academics.class.create']);
                    Route::post('/classes/update/{id}', 'App\ClassesController@updateClass')->name('academics.subschool.classes.update')->middleware(['can:setup.academics.class.edit']);
                    Route::post('/class/delete/{id}', 'App\ClassesController@deleteClass')->name('academics.subschool.class.delete')->middleware(['can:setup.academics.class.delete']);
                    Route::post('/classname/update', 'App\ClassesController@updateClassName')->name('academics.subschool.classname.update')->middleware(['can:setup.academics.class.edit']);

                    // classArm
                    Route::post('/classarm/create/{id}', 'App\ClassesController@addClassArm')->name('academics.subschool.classarm.create')->middleware(['can:setup.academics.class.create']);
                    Route::post('/classarm/update/', 'App\ClassesController@updateClassArm')->name('academics.subschool.classarm.update')->middleware(['can:setup.academics.class.edit']);
                    Route::post('/classarm/delete/{id}', 'App\ClassesController@deleteClassArm')->name('academics.subschool.classarm.delete')->middleware(['can:setup.academics.class.delete']);
                    Route::post('/classarm/editClassOrder/{id}', 'App\ClassesController@editClassOrder')->name('academics.subschool.editClassOrder')->middleware(['can:setup.academics.class.editOrder']);


                    // Divisions route
                    Route::get('/divisions/{id}', 'App\DivisionController@getDivision')->name('academics.subschool.divisions')->middleware('is_school_subscribed');
                    Route::get('/divisions', 'App\DivisionController@getAllDivision')->name('academics.subschool.divisions.get_all');
                    Route::post('/division/edit/{id}', 'App\DivisionController@editDivision')->name('academics.subschool.division.edit')->middleware(['can:setup.academics.division.edit']);
                    Route::get('/division/manage_status', 'App\DivisionController@manage_status')->name('academics.subschool.division.manage_status')->middleware(['can:setup.academics.division.status']);
                    Route::post('/division/delete/{id}', 'App\DivisionController@deleteDivision')->name('academics.subschool.division.delete')->middleware(['can:setup.academics.division.delete']);

                    // Programs route
                    Route::match(['get', 'post'], '/program/{id}', 'App\ProgramController@getProgram')->name('academics.subschool.programs');
                    Route::post('/program/add', 'App\ProgramController@addProgram')->name('academics.subschool.program.add')->middleware(['can:setup.academics.programme.create']);
                    Route::post('/program/edit/{id}', 'App\ProgramController@editProgram')->name('academics.subschool.program.edit')->middleware(['can:setup.academics.programme.edit']);
                    Route::get('/program/manage_status', 'App\ProgramController@manage_status')->name('academics.subschool.program.manage_status')->middleware(['can:setup.academics.programme.status']);
                    Route::post('/program/delete/{id}', 'App\ProgramController@deleteProgram')->name('academics.subschool.program.delete')->middleware(['can:setup.academics.programme.delete']);
                    Route::get('/program/classes/{id}', 'App\ProgramController@getClassesWithProg')->name('academics.subschool.program.classes');
                    Route::post('/program/class/update/{id}', 'App\ProgramController@updateClasses')->name('academics.subschool.program.class.update')->middleware(['can:setup.academics.programme.manage']);
                    Route::post('/program/class/remove/{id}', 'App\ProgramController@removeClasses')->name('academics.subschool.program.classremove')->middleware(['can:setup.academics.programme.manage']);

                    Route::get('/classes/program/without/{id}', 'App\ProgramController@getClassesWithoutProg')->name('academics.subschool.classes.without.program');
                    Route::post('/create/setup', 'App\SubSchoolController@setupCreate')->name('academics.sub-school.create.setup')->middleware(['can:setup.academics.school']); /////for setup
                    Route::get('/return_to_live', 'App\SubSchoolController@return_school_back_to_live')->name('app.return_to_live');
                });

                // Session Week and Term
                Route::get('/session-term-week', 'App\SessionWeekTermController@index')->name('academics.session-week-term')->middleware(['setup.stage']);
                Route::get('/session', 'App\SessionController@index')->name('academics.session')->middleware(['setup.stage']);
            });
            // End Of Academics Routes


            /*
            |--------------------------------------------------------------------------
            | Recorded Class Routes
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/recorded'], function () {
                Route::get('/class', 'App\RecordedClassController@index')->name('recorded.index')->middleware(['setup.stage', 'is_school_subscribed']);
                Route::get('/classroom', 'App\RecordedClassController@classroom')->name('recorded.classroom')->middleware(['setup.stage']);
                Route::get('/content', 'App\RecordedClassController@viewContent')->name('recorded.content')->middleware(['setup.stage']);
                Route::post('/get/lesson', 'App\RecordedClassController@RecordedVideos')->name('recorded.get.lesson');
                Route::get('/all/classes/{id}', 'App\RecordedClassController@getAllClasses')->name('recorded.all.classes');
                Route::post('/add/content', 'App\RecordedClassController@addContent')->name('recorded.add.content');
                Route::post('/content/delete', 'App\RecordedClassController@deleteContent')->name('recorded.content.delete');
                Route::get('/rating/get', 'App\RecordedClassController@GetRatingCat')->name('recorded.rating.get');
                Route::post('/save/rate', 'App\RecordedClassController@saveRating')->name('recorded.save.rate');
                Route::get('/activate', 'App\RecordedClassController@activate')->name('recorded.activate');
                Route::post('/student/joined', 'App\RecordedClassController@studentJoined')->name('recorded.student.joined');
                Route::get('/settings', 'App\RecordedClassController@getSettings')->name('recorded.settings');
                Route::post('/settings/update', 'App\RecordedClassController@updateSettings')->name('recorded.settings.update');
            });
            // End of recorded class


            /*
            |--------------------------------------------------------------------------
            | Bece Class Routes
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/bece'], function () {
                Route::get('/', 'BeceController@index')->name('bece.index');
            });
            // End of Bece

            /*
            |--------------------------------------------------------------------------
            |  Forum Chat Routes
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/forum'], function () {
                Route::post('/chat/file', 'App\ForumChatController@sendFile')->name('forum.chat.file');
                Route::post('/chat/message', 'App\ForumChatController@sendMessage')->name('forum.chat.message');
                Route::post('/get/messages', 'App\ForumChatController@getMessages')->name('get.all-forum-chat');
                Route::post('/delete/message', 'App\ForumChatController@deleteMessage')->name('forum.message.delete');
            });
            // End of Forum Chat


            /*
            |--------------------------------------------------------------------------
            |  Bursary Routes
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/bursary'], function () {

                Route::get('/', 'App\BursaryController@bursary')->name('bursary')->middleware(['setup.stage']);
                Route::get('/payment/info', 'App\BursaryController@payment_info')->name('bursary.payment.info')->middleware(['setup.stage', 'is_school_subscribed']);
                Route::get('/setup', 'App\BursaryController@showSetup')->name('bursary.setup')->middleware(['can:bursary.setup', 'setup.stage', 'is_school_subscribed']);
                Route::get('/setup/config', 'App\BursaryController@config')->name('bursary.setup.config')->middleware(['can:bursary.setup', 'setup.stage']);
                Route::get('/payment/history/{id?}', 'App\BursaryController@payment_history')->name('bursary.payment.history')->middleware('is_school_subscribed')->middleware(['can:bursary.payhistory.view.new', 'setup.stage']);
                Route::get('/overview', 'App\BursaryController@payment_overview')->name('bursary.payment.overview')->middleware(['can:bursary.report.view.new', 'setup.stage', 'is_school_subscribed']);
                Route::get('/class_ledger', 'App\BursaryController@class_ledger')->name('bursary.class_ledger');
                Route::post('/class_ledger/pay_online', 'App\BursaryController@bursarPayforStudentOnline')->name('bursary.class_ledger.pay_online');
                Route::get('/payment/list', 'App\BursaryController@payment_list')->name('bursary.payment.list')->middleware(['can:bursary.paylist.view', 'setup.stage']);
                Route::get('/debtor/list', 'App\BursaryController@debtor_list')->name('bursary.debtor.list')->middleware(['can:bursary.debtorlist.view', 'setup.stage']);
                Route::get('/payment/schedule/{sessTerm?}/{payCatId?}', 'App\BursaryController@pay_schedule')->name('bursary.payment.schedule')->middleware(['can:bursary.payschedule.view.new', 'setup.stage', 'is_school_subscribed']);
                Route::get('/payment/cash/{studentId?}', 'App\BursaryController@pay_cash')->name('bursary.payment.cash')->middleware(['can:bursary.paycash.admin.new', 'setup.stage', 'is_school_subscribed']);
                Route::get('/print/receipt', 'App\BursaryController@printReceipt')->name('bursary.print.receipt')->middleware(['can:bursary.payhistory.view.new', 'setup.stage']);
                Route::get('/print/bulk/receipt', 'App\BursaryController@printBulkReceipt')->name('bursary.print.bulk.receipt')->middleware(['can:bursary.payhistory.view.new', 'setup.stage']);
                Route::get('/registration/payCategory', 'App\BursaryController@bursary_pay_category')->name('bursary.registration.payCategory');
                Route::post('/registration/students', 'App\Bursary\PayCategoryController@show_students')->name('bursary.registration.students');
                Route::post('/registration/classes', 'App\Bursary\PayCategoryController@get_classes')->name('bursary.registration.classes');
                Route::get('/registration/programme', 'App\Bursary\PayCategoryController@get_programme')->name('bursary.registration.programme');
                Route::post('/registration/statistics', 'App\Bursary\PayCategoryController@get_registered_students_stats')->name('bursary.registration.statistics');
                Route::post('/registration/update_pay_category', 'App\Bursary\PayCategoryController@updatePaymentCategory')->name('bursary.registration.update_pay_category');
                Route::post('/import/pay_schedule', 'App\Bursary\PayCategoryController@importSchedule')->name('bursary.import.pay_schedule');
                Route::get('/onlineTransaction', 'App\BursaryController@onlineTransaction')->name('bursary.onlineTransaction');
                Route::get('/getAllTransaction', 'App\BursaryController@getAllOnlineTransactions')->name('bursary.get_all_online_transactions');
                Route::get('/settlements', 'App\BursaryController@settlements')->name('bursary.settlements');

                Route::get('/getAllSettlements', 'App\BursaryController@getAllSettlements')->name('bursary.get_all_settlements');

                // Route::get('/class/payment/list', 'App\BursaryController@class_payment_list')->name('bursary.class.payment.list');

                Route::get('/newPaymentList', 'App\BursaryController@newPaymentList')->name('bursary.new_payment_list');
                Route::get('/newStudentPay', 'App\BursaryController@studentPay')->name('bursary.student_pay');
                Route::post('/fetchAnalytics', 'App\BursaryController@fetchAnalytics')->name('bursary.fetch_analytics');
                Route::post('/fetch_modal_data', 'App\BursaryController@fetchModalData')->name('bursary.fetch_modal_data');
                Route::get('/getProgrammesForClassLedger', 'App\BursaryController@getProgrammesForClassLedger')->name('bursary.get_programmes_for_class_ledger');
                Route::post('/generate_excel', 'App\BursaryController@generateExcel')->name('bursary.generate_excel');
                Route::get('/getClassesForClassLedger', 'App\BursaryController@getClassesForClassLedger')->name('bursary.getClassesForClassLedger');
                Route::post('/delete-invoice', 'App\BursaryController@deleteInvoice')->name('bursary.delete_invoice');
                Route::post('/outstanding-analytics', 'App\BursaryController@outstandingAnalytics')->name('bursary.outstanding_analytics');
                Route::post('/outstanding-breakdown/{session}', 'App\BursaryController@outstandingBreakdown')->name('bursary.outstanding_breakdown')->where('session', '.*');
                Route::post('/compulsory-analytics', 'App\BursaryController@compulsoryAnalytics')->name('bursary.compulsory_analytics');
                Route::post('/fetch-optional-analytics', 'App\BursaryController@fetchOptionalAnalytics')->name('bursary.fetch_optional_analytics');
                Route::post('/generate-optional-analytics-excel', 'App\BursaryController@generateOptionalAnalyticsExcel')->name('bursary.generate_optional_analytics_excel');
                Route::post('/generate-optional-breakdown-excel', 'App\BursaryController@generateOptionalBreakdownExcel')->name('bursary.generate_optional_breakdown_excel');
                Route::post('/generate-outstanding-analytics-excel', 'App\BursaryController@generateOutstandingAnalyticsExcel')->name('bursary.generate_outstanding_analytics_excel');
                Route::post('/outstanding-breakdown-excel/{session}', 'App\BursaryController@generateOutstandingBreakdownExcel')->name('bursary.generate_outstanding_breakdown_excel')->where('session', '.*');



                Route::post('/newClassPayment', 'App\BursaryController@newClassPayment')->name('bursary.new_class_payment');
                Route::get('/payment-type', 'App\BursaryController@paymentType')->name('bursary.payment_type');
                Route::post('/studentPay', 'App\BursaryReportController@studentPay')->name('bursary.student_pay');
            });
            // end Busary Routes




            /*
            |--------------------------------------------------------------------------
            |  Invoice Routes
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/invoice'], function () {
                Route::post('/generateInvoice', 'App\InvoiceController@generateInvoice')->name('generateInvoice');
                Route::post('/getInvoiceRecord', 'App\InvoiceController@getInvoiceRecord')->name('getInvoiceRecord');
                Route::post('/getInvoiceChart', 'App\InvoiceController@getInvoiceChart')->name('getInvoiceChart');
            });
            // end invoice Routes


            /*
            |--------------------------------------------------------------------------
            |  Admission
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/admission'], function () {
                //middleware for application form
                Route::middleware(['application_form.stage'])->group(function () {
                    Route::post('/application/create_prospective', 'App\Admission\Application\ApplicationController@create_prospective')->name('app.admission.application.create_prospective');
                    Route::post('/application/update_prospective', 'App\Admission\Application\ApplicationController@update_prospective')->name('app.admission.application.update_prospective');
                    Route::post('/application/submit_form', 'App\Admission\Application\ApplicationController@submit_form')->name('app.admission.application.submit_form');
                    Route::post('/application/submit_appform', 'App\Admission\Application\ApplicationController@submit_appform')->name('app.admission.application.submit_appform');
                    Route::get('/application/prospective_details/{id}', 'App\Admission\Application\ApplicationController@uncompletedProspectiveDetails')->name('app.admission.application.prospective_details');
                    Route::get('/application/prospective/{id}', 'App\Admission\Application\ApplicationController@completedProspectiveDetails')->name('app.admission.application.prospective');
                    Route::get('/applications', 'App\Admission\Application\ApplicationController@my_application')->name('app.admission.my_application')->middleware('is_school_subscribed');
                    Route::get('/application/appform/{id}', 'App\Admission\Application\ApplicationController@app_form')->name('app.admission.application.appform');
                    Route::get('/application/edit/{id}', 'App\Admission\Application\ApplicationController@edit_app_form')->name('app.admission.application.edit');
                    Route::get('/application/view_status/{id}', 'App\Admission\Application\ApplicationController@show_adm_status')->name('app.admission.application.view_status');
                    Route::get('/application/print_letter/{id}', 'App\Admission\Application\ApplicationController@print_letter')->name('app.admission.application.print_letter');
                    Route::post('/application/accept_offer', 'App\Admission\Application\ApplicationController@accept_adm_offer')->name('app.admission.application.accept_offer');
                    Route::get('/application/payment_details/{id}', 'App\Admission\Application\ApplicationController@getPaymentDetails')->name('app.admission.application.payment_details');
                    Route::get('/application/payment/check_status/{userid}/{batchid}', 'App\Admission\Application\ApplicationController@check_application_payment_status')->name('app.admission.application.payment.check_status');


                    Route::post('/setup/fetch_admissions', 'App\Admission\Setup\AdmissionSetupController@get_all_admissions')->name('app.admission.setup.fetch_admissions');
                    Route::post('/setup/create_admission', 'App\Admission\Setup\AdmissionSetupController@create_admission')->name('app.admission.setup.create_admission');
                    Route::post('/setup/update_admission', 'App\Admission\Setup\AdmissionSetupController@update_admission')->name('app.admission.setup.update_admission');
                    Route::get('/setup/manage_admission_status', 'App\Admission\Setup\AdmissionSetupController@change_admission_status')->name('app.admission.setup.manage_admission_status');
                    Route::post('/setup/create_admission_batch', 'App\Admission\Setup\AdmissionSetupController@create_adm_batch')->name('app.admission.setup.create_admission_batch');
                    Route::post('/setup/fetch_admission_batches', 'App\Admission\Setup\AdmissionSetupController@get_adm_batches')->name('app.admission.setup.fetch_admission_batches');
                    Route::get('/setup/get_admission/{id}', 'App\Admission\Setup\AdmissionSetupController@get_adm_by_session')->name('app.admission.setup.get_admission');
                    Route::post('/setup/fetch_all_admission_batches', 'App\Admission\Setup\AdmissionSetupController@get_all_adm_batches')->name('app.admission.setup.fetch_all_admission_batches');
                    Route::post('/setup/update_admission_batch', 'App\Admission\Setup\AdmissionSetupController@edit_adm_batch')->name('app.admission.setup.update_admission_batch');
                    Route::get('/setup/manage_admission_batch_status', 'App\Admission\Setup\AdmissionSetupController@change_adm_batch_status')->name('app.admission.setup.manage_admission_batch_status');
                    Route::post('/setup/create_admission_docs', 'App\Admission\Setup\AdmissionSetupController@save_adm_docs')->name('app.admission.setup.create_admission_docs');

                    ////////    Admission Processing Routes
                    Route::post('/process/fetch_applications', 'App\Admission\AdmissionProcessing\AdmissionProcessingController@get_all_applications')->name('app.admission.process.fetch_applications');
                    Route::post('/process/fetch_application_stat', 'App\Admission\AdmissionProcessing\AdmissionProcessingController@get_app_stat')->name('app.admission.process.fetch_application_stat');
                    Route::post('/process/auto_admission', 'App\Admission\AdmissionProcessing\AdmissionProcessingController@auto_admit_applicants')->name('app.admission.process.auto_admission');
                    Route::post('/process/reset_admission_offer', 'App\Admission\AdmissionProcessing\AdmissionProcessingController@reset_admission_offer')->name('app.admission.process.reset_admission_offer');
                    Route::post('/process/manage_status', 'App\Admission\AdmissionProcessing\AdmissionProcessingController@change_applicant_status')->name('app.admission.process.manage_status');
                    Route::post('/edit_application_details', 'App\Admission\AdmissionProcessing\AdmissionProcessingController@update_app_form')->name('app.admission.edit_application_details');
                    Route::match(['get', 'post'], '/report/admission_list', 'App\Admission\Report\AdmissionReportController@admission_list')->name('app.admission.admission_report');
                    Route::match(['get', 'post'], '/report/admission_list_all', 'App\Admission\Report\AdmissionReportController@admission_list_all')->name('app.admission.admission_report_all');
                    Route::post('/report/overview/show', 'App\Admission\Report\AdmissionReportController@show_count')->name('app.admission.report.overview.show')->middleware(['can:admission.report']);
                    Route::post('/report/overview/class_count', 'App\Admission\Report\AdmissionReportController@show_class_count')->name('app.admission.report.overview.class_count');
                    Route::post('/report/overview/class_count_all', 'App\Admission\Report\AdmissionReportController@show_count_all')->name('app.admission.report.overview.class_count_all');
                    Route::post('/report/overview/dashboard', 'App\Admission\Report\AdmissionReportController@dashboard')->name('app.admission.report.overview.dashboard');
                    Route::post('/report/overview/studentPerformance', 'App\Admission\Report\AdmissionReportController@studentPerformance')->name('app.admission.report.overview.studentPerformance');
                });

                //// Admission Routes
                Route::get('/open_admission', 'App\Admission\Application\ApplicationController@open_adm')->name('app.admission.open');
                Route::get('/get_open_admissions', 'App\Admission\Application\ApplicationController@get_open_admissions_by_subschool');
                Route::get('/overview', 'App\AdmissionController@index')->name('app.admission.overview');
                Route::get('/view_list', 'App\AdmissionController@admision_list_index')->name('app.admission.view_list');
                Route::get('/', 'App\Admission\AdmissionController@dashboard')->name('app.admission');
                Route::get('/report', 'App\Admission\Report\AdmissionReportController@index')->name('app.admission.report')->middleware('is_school_subscribed');

                Route::get('/setup', 'App\Admission\Setup\AdmissionSetupController@setup_index')->name('app.admission.setup')->middleware('is_school_subscribed');


                Route::get('/process_admission', 'App\Admission\AdmissionProcessing\AdmissionProcessingController@adm_process_index')->name('app.admission.process_admission')->middleware('is_school_subscribed');
                Route::match(['get', 'post'], '/setup/admission_editor/{name}/{id}', 'App\Admission\Setup\AdmissionSetupController@admision_editor')->name('app.admission.setup.admission_editor');
                Route::match(['get', 'post'], '/setup/admission_docs_view/{name}/{id}', 'App\Admission\Setup\AdmissionSetupController@view_docs')->name('app.admission.setup.admission_docs_view');
                Route::match(['get', 'post'], '/process_application/{name}/{id}', 'App\Admission\AdmissionProcessing\AdmissionProcessingController@process_form')->name('app.admission.process_application');
                Route::get('/print_application/{id}', 'App\Admission\AdmissionProcessing\AdmissionProcessingController@print_form')->name('app.admission.print_application');
            });
            // end Admission Route


            /*
            |--------------------------------------------------------------------------
            |  Result routes
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/result'], function () {
                Route::get('/', 'App\Result\ResultController@index')->name('result');
                Route::get('/template-one', 'App\Result\Template\ResultTemplateController@student_template_one')->name('result.student_template_one');
                Route::get('/template-two', 'App\Result\Template\ResultTemplateController@student_template_two')->name('result.student_template_two');
                Route::get('/template-six', 'App\Result\Template\ResultTemplateController@student_template_six')->name('result.student_template_six');
                Route::get('/staff/broadsheet', 'App\Result\ResultController@viewStaffBroadSheet')->name('result.staff.broadsheet');
                Route::post('/get/grades/', 'App\Result\Setup\ResultSettingsController@getGrade')->name('result.get.grade');
                //consider result routes
                Route::get('/admin/consider-result', 'App\Result\ConsiderResult\ConsiderResultController@view')->name('result.admin.consideration')->middleware('is_school_subscribed');
                Route::post('/admin/consider-result/result/get', 'App\Result\ConsiderResult\ConsiderResultController@getResult')->name('result.admin.consideration.get');
                Route::post('/admin/consider-result/result/status', 'App\Result\ConsiderResult\ConsiderResultController@changeStatus')->name('result.admin.consideration.status');
                Route::post('/admin/consider-result/get/ca-type', 'App\Result\ConsiderResult\ConsiderResultController@getCAType')->name('result.admin.get_ca_type');
                Route::get('/subject/{id}/{ses_id}', 'App\Result\ConsiderResult\ConsiderResultController@GetSubjects')->name('result.consider.get.subjects');

                //Result setup routes
                Route::get('/admin/setup', 'App\Result\Setup\ResultSettingsController@index')->name('result.admin.setup')->middleware('is_school_subscribed');
                Route::get('/admin/setup/marks_configuration/{id}', 'App\Result\Setup\MarksConfigurationController@index')->name('result.admin.setup.marks_configuration');
                Route::get('/delete/grade/{id}', 'App\Result\Setup\ResultSettingsController@deleteMark')->name('result.admin.setup.delete.mark');
                Route::post('/admin/setup/get_marks_configuration', 'App\Result\Setup\MarksConfigurationController@get_configuration')->name('result.admin.setup.get_marks_configuration');
                Route::post('/admin/setup/set_marks_configuration', 'App\Result\Setup\MarksConfigurationController@set_configuration')->name('result.admin.setup.set_marks_configuration');
                Route::post('/admin/setup/set_template', 'App\Result\Template\ResultTemplateController@set_template')->name('result.admin.setup.set_template');
                Route::post('/admin/setup/get_template', 'App\Result\Template\ResultTemplateController@get_template')->name('result.admin.setup.get_template');
                Route::post('/admin/setup/enable_ca_report', 'App\Result\Template\ResultTemplateController@enable_ca_report')->name('result.admin.setup.enable_ca_report');
                Route::get('/admin/setup/check_setup', 'App\Result\Setup\ResultSettingsController@check_setup')->name('result.admin.setup.check_setup');
                Route::get('/admin/setup/sync_setup', 'App\Result\Setup\ResultSettingsController@sync_setup')->name('result.admin.setup.sync_setup');
                Route::get('/admin/setup/sync_marks_config', 'App\Result\Setup\MarksConfigurationController@sync_config')->name('result.admin.setup.sync_marks_config');
                Route::get('/admin/setup/reset_config', 'App\Result\Setup\MarksConfigurationController@reset_config')->name('result.admin.setup.reset_config');
                Route::get('/admin/mark_affective_and_psychomotor', 'App\Result\Setup\ResultSettingsController@affective_index')->name('result.admin.mark_affective_and_psychomotor')->middleware('is_school_subscribed');
                Route::get('/admin/get_psychomotor', 'App\Result\Setup\AffectivePsychomotorController@get_psychomotor')->name('result.admin.get_psychomotor');
                Route::get('/admin/get_affective', 'App\Result\Setup\AffectivePsychomotorController@get_affective')->name('result.admin.get_affective');
                Route::post('/admin/get_affective_psychomotor_record', 'App\Result\Setup\AffectivePsychomotorController@getRatingRecord')->name('result.admin.get_affective_psychomotor_record');
                Route::post('/admin/rate_student', 'App\Result\Setup\AffectivePsychomotorController@rateStudent')->name('result.admin.rate-student');
                Route::post('/admin/update_affective', 'App\Result\Setup\AffectivePsychomotorController@updateAffective')->name('result.admin.update-affective');
                Route::post('/admin/update_psychomotor', 'App\Result\Setup\AffectivePsychomotorController@updatePsychomotor')->name('result.admin.update-psychomotor');

                //promotion routes
                Route::get('/admin/get/sessions', 'App\Result\Setup\PromotionController@getSessions')->name('result.get.sessions');
                Route::post('/subject/searchSubject', 'App\Result\Setup\PromotionController@searchsubject')->name('result.subject.searchsubject');
                Route::post('/get/edit-promotion', 'App\Result\Setup\PromotionController@getEditPromotion')->name('result.subject.getpromotion');
                Route::post('/edit-promotion', 'App\Result\Setup\PromotionController@EditPromotion')->name('result.promotion.edit');
                Route::post('/promotion/get-config', 'App\Result\Setup\PromotionController@getPromotionConfig')->name('result.get.promotion.config');
                Route::post('/save-cummulative', 'App\Result\Setup\PromotionController@saveCummulative')->name('result.save.cummulative');
                Route::post('/admin/broadsheet/promotion/recommend', 'App\Result\Setup\PromotionController@get_promotion_list')->name('result.admin.broadsheet.promotion.list');
                Route::post('/admin/broadsheet/promotion/edit', 'App\Result\Setup\PromotionController@edit_promotion')->name('result.admin.broadsheet.promotion.edit');
                Route::post('/admin/broadsheet/promotion/use-recommendation', 'App\Result\Setup\PromotionController@use_recommendation')->name('result.admin.broadsheet.promotion.use_recommendation');
                Route::post('/admin/broadsheet/promotion/next-class', 'App\Result\Setup\PromotionController@next_class')->name('result.admin.broadsheet.promotion.next_class');

                //  Result upload routes
                Route::post('/admin/result/manual_uploads', 'App\Result\Upload\ResultUploadController@result_manual_uploads')->name('result.admin.manual.upload');
                Route::post('/get-student-scores', 'App\Result\Upload\ResultUploadController@getStudentScores')->name('get.student.scores');
                Route::get('/admin/uploads', 'App\Result\Upload\ResultUploadController@uploaded_result_view')->name('result.admin.upload')->middleware('is_school_subscribed');
                Route::post('/admin/uploads/subject_allocation', 'App\Result\Upload\ResultUploadController@get_subject_teacher_allocation')->name('result.admin.upload.subject_allocation');
                Route::get('/admin/uploads/programme', 'App\Result\Upload\ResultUploadController@get_programme')->name('result.admin.upload.programme');
                Route::get('/admin/uploads/myClasses', 'App\Result\Upload\ResultUploadController@get_all_classes')->name('result.admin.upload.myClass');
                Route::post('/admin/uploads/classes', 'App\Result\Upload\ResultUploadController@get_classes')->name('result.admin.upload.classes');
                Route::post('/admin/uploads/subjects', 'App\Result\Upload\ResultUploadController@get_class_subjects')->name('result.admin.upload.subjects');
                Route::post('/admin/uploads/sample', 'App\Result\Upload\ResultUploadController@download_result_sample')->name('result.admin.upload.sample');
                Route::post('/admin/uploads/combined', 'App\Result\Upload\ResultUploadController@download_combined_subject_result_sample')->name('result.admin.upload.combined');
                Route::post('/admin/uploads/combined_ca_exam', 'App\Result\Upload\ResultUploadController@download_combined_ca_and_exam_result_sample')->name('result.admin.upload.combined_ca_exam');
                Route::post('/admin/uploads/upload_result', 'App\Result\Upload\ResultUploadController@upload_result_file')->name('result.admin.upload.upload_result');
                Route::post('/admin/uploads/upload_combined', 'App\Result\Upload\ResultUploadController@upload_combined_subject_file')->name('result.admin.upload.upload_combined');
                Route::post('/admin/uploads/upload_ca_exam', 'App\Result\Upload\ResultUploadController@upload_ca_and_exam_file')->name('result.admin.upload.upload_ca_exam');
                Route::post('/admin/uploads/marks_configuration', 'App\Result\Upload\ResultUploadController@get_result_marks_config')->name('result.admin.upload.marks_configuration');
                Route::post('/admin/grade/create', 'App\Result\Setup\ResultSettingsController@createGrade')->name('result.admin.grade.create');
                Route::post('/admin/grade/update', 'App\Result\Setup\ResultSettingsController@updateGrade')->name('result.admin.grade.update');
                Route::get('/admin/grade/manage_status', 'App\Result\Setup\ResultSettingsController@manage_status')->name('result.admin.grade.manage_status');
                Route::post('/admin/get/classes', 'App\Result\Upload\ResultUploadController@get_classes_alone')->name('result.admin.get.classes');
                Route::post('/admin/get/subjects', 'App\Result\Upload\ResultUploadController@get_class_subjects_with_grade')->name('result.admin.get.subjects');
                Route::post('/admin/uploads/clear_scores', 'App\Result\Upload\ResultUploadController@clear_uploaded_scores')->name('result.admin.upload.clear_scores');
                Route::post('/admin/uploads/registered_students', 'App\Result\Upload\ResultUploadController@get_registered_students')->name('result.admin.upload.registered_students');
                Route::post('/admin/uploads/scoresheet/submit', 'App\Result\Upload\ResultUploadController@subject_teacher_submit_scores')->name('result.admin.upload.scoresheet.submit');
                Route::post('/admin/uploads/submit-all-subject-scores', 'App\Result\Upload\ResultUploadController@subject_teacher_submit_all_scores')->name('result.admin.upload.submit-all-subject-scores');
                Route::post('/admin/uploads/scoresheet/reverse_submit', 'App\Result\Upload\ResultUploadController@subject_teacher_reverse_submitted_scores')->name('result.admin.upload.scoresheet.reverse_submit');

                Route::group(['prefix' => '/messaging'], function () {
                    Route::get('/', 'App\Result\Upload\ResultMessagingController@result_message_index')->name('result.admin.messaging');
                    Route::get('get_programme_result_message', 'App\Result\Upload\ResultMessagingController@get_programme_result_message')->name('result.messaging.get_programme_result_message');
                    Route::post('get_all_classes_result_message', 'App\Result\Upload\ResultMessagingController@get_all_classes_result_message')->name('result.messaging.get_all_classes_result_message');


                    Route::group(['prefix' => '/sms'], function () {
                        Route::post('/', 'App\Result\Upload\ResultMessagingController@fetch_sms_populate')->name('result.messaging.sms.all');
                        Route::post('/fetch_sms', 'App\Result\Upload\ResultMessagingController@fetch_sms')->name('result.messaging.sms.fetch_sms');
                        Route::post('/update_phone', 'App\Result\Upload\ResultMessagingController@editPhone')->name('result.messaging.sms.editPhone');
                        Route::post('/send_sms', 'App\Result\Upload\ResultMessagingController@send_sms')->name('result.messaging.sms.send_sms');
                        Route::post('/delete', 'App\Result\Upload\ResultMessagingController@removeStudent')->name('result.messaging.sms.delete');
                        Route::get('/analytic', 'App\Result\Upload\ResultMessagingController@fetch_sms_analytic')->name('result.messaging.sms.analytic');
                    });
                    Route::group(['prefix' => '/whatsapp'], function () {

                        Route::post('/fetch_whatsapp_populate', 'App\Result\Upload\ResultMessagingController@fetch_whatsapp_populate')->name('result.messaging.whatsapp.populate');
                        Route::post('/fetch_whatsapp', 'App\Result\Upload\ResultMessagingController@fetch_whatsapp')->name('result.messaging.whatsapp.fetch');
                        Route::post('/update_phone', 'App\Result\Upload\ResultMessagingController@editPhone_whatsapp')->name('result.messaging.whatsapp.editPhone');
                        Route::post('/fetch_whatsapp_analytic', 'App\Result\Upload\ResultMessagingController@fetch_whatsapp_analytic')->name('result.messaging.whatsapp.fetch_whatsapp_analytic');
                        Route::post('/delete_whatsapp', 'App\Result\Upload\ResultMessagingController@delete_whatsapp')->name('result.messaging.whatsapp.delete_whatsapp');
                        Route::post('/send_result_by_whatsapp', 'App\Result\Upload\ResultMessagingController@send_result_by_whatsapp')->name('result.messaging.whatsapp.send_result_by_whatsapp');
                    });
                    Route::group(['prefix' => '/mail'], function () {
                        Route::post('/email_message', 'App\Result\Upload\ResultMessagingController@email_message')->name('result.messaging.email_message');
                        Route::post('/fetch_email', 'App\Result\Upload\ResultMessagingController@fetch_email')->name('result.messaging.fetch_email');
                        Route::post('/edit_email', 'App\Result\Upload\ResultMessagingController@edit_email')->name('result.messaging.edit_email');
                        Route::post('/delete_email', 'App\Result\Upload\ResultMessagingController@delete_email')->name('result.messaging.delete_email');
                        Route::post('/fetch_email_analytics', 'App\Result\Upload\ResultMessagingController@fetch_email_analytics')->name('result.messaging.fetch_email_analytics');
                        Route::post('/send_result_by_email', 'App\Result\Upload\ResultMessagingController@send_result_by_email')->name('result.messaging.send_result_by_email');
                    });
                });

                //edit result routes
                Route::get('/result-edit', 'App\Result\EditResultController@Tiles')->name('result.edit.tiles')->middleware('is_school_subscribed');
                Route::get('/edit-result/view', 'App\Result\EditResultController@ViewEditResult')->name('result.edit.view');
                Route::post('/admin/edit-score', 'App\Result\EditResultController@editResult')->name('result.edit.score');
                Route::post('/admin/scoresheet/edit-score', 'App\Result\EditResultController@edit_uploaded_scores')->name('result.scoresheet.edit.score');
                Route::get('/admin/view/edited-result', 'App\Result\EditResultController@viewVetResult')->name('result.edited.view');
                Route::post('/admin/get/edited-result', 'App\Result\EditResultController@getResults')->name('result.admin.get.edited-result');
                Route::post('/admin/consider/edited-result', 'App\Result\EditResultController@considerResults')->name('result.admin.consider.edited-result');
                Route::post('/edit/subjects/get', 'App\Result\EditResultController@GetSubjects')->name('result.edit.get.subjects');
                Route::post('/edit/get/student/result', 'App\Result\EditResultController@getStudentResult')->name('result.get.student.result');
                Route::post('/edit/get/student/ca-type', 'App\Result\EditResultController@getCAType')->name('result.get.student.catype');
                Route::post('/admin/create-score', 'App\Result\EditResultController@createResult')->name('result.create.score');
                Route::post('/search_user', 'App\Result\EditResultController@search_user')->name('result.search_user');
                Route::get('/admin/view/treated-result', 'App\Result\EditResultController@viewTreated')->name('result.treated.view');
                Route::post('/admin/get/treated-result', 'App\Result\EditResultController@getTreatedResults')->name('result.admin.get.treated-result');
                Route::post('/admin/get/statistics', 'App\Result\EditResultController@Stats')->name('result.edit.stat');

                ///Student report sheet routes
                Route::get('/admin/mySubjects', 'App\Result\Upload\ResultUploadController@all_subjects')->name('result.admin.mySubjects');
                Route::get('/admin/reportsheet/landingPage', 'App\Result\ReportSheet\ReportSheetController@reportsheet_landing_page')->name('result.admin.reportsheet.landingPage')->middleware('is_school_subscribed');
                Route::get('/client/reportsheet/{id?}/{ses_term?}', 'App\Result\ReportSheet\ReportSheetController@student_index')->name('result.client.reportsheet')->middleware('is_school_subscribed');
                Route::get('/getHighestScore/{type}/{id}/{user_id}', 'App\Result\CaBreakdownController@getHighestScore')->name('result.getHighestScore');
                Route::post('/reportsheet/next-class', 'App\Result\ReportSheet\ReportSheetController@next_class')->name('result.reportsheet.next_class');
                Route::get('/calculateallca', 'App\Result\ReportSheet\ReportSheetController@calculate_existing_ca_total');
                Route::post('/client/reportsheet/registration', 'App\Result\ReportSheet\ReportSheetController@getStudentEntireRegistration')->name('result.client.reportsheet.student_reg');
                Route::get('/admin/dossier/view_all_class_dossier/{class_description_id}/{session_term_id}', 'App\Result\ReportSheet\ReportSheetController@all_class_student_dossier')->name('result.admin.dossier.view_all_class_dossier');
                Route::post('/client/dossier/student_result', 'App\Result\ReportSheet\ReportSheetController@getStudentResultData')->name('result.client.dossier.student_result');
                Route::post('/admin/dossier/all_class_student_reg', 'App\Result\ReportSheet\ReportSheetController@getAllClassStudentRegistration')->name('result.admin.dossier.all_class_student_reg');

                //summary sheet routes
                Route::get('/summarysheet', 'App\Result\ReportSheet\SummarySheetController@summarysheet')->name('result.summarysheet')->middleware('is_school_subscribed');
                Route::get('/summarysheet/classes', 'App\Result\ReportSheet\SummarySheetController@getClasses')->name('result.summarysheet.get.class');
                Route::post('/summarysheet/subjects', 'App\Result\ReportSheet\SummarySheetController@getSubjects')->name('result.summarysheet.get.subject');
                Route::post('/summarysheet/summary/get', 'App\Result\ReportSheet\SummarySheetController@getSummary')->name('result.summarysheet.get.summary');
                Route::post('/summarysheet/grades/get', 'App\Result\ReportSheet\SummarySheetController@getGrades')->name('result.summarysheet.get.grades');
                Route::post('/summarysheet/breakdown/get', 'App\Result\ReportSheet\SummarySheetController@getBreakdown')->name('result.admin.summary.get.breakdown');

                //cabreakdown route
                Route::get('/client/cabreakdown/{id?}/{sessterm?}', 'App\Result\CaBreakdownController@CaBreakdown')->name('result.client.cabreakdown')->middleware('is_school_subscribed');
                Route::get('/client/cabreakdown/get/courses/{id}/{catyp}', 'App\Result\CaBreakdownController@regCourses')->name('result.client.cabreakdown.get.course');

                Route::get('/view', 'App\Result\ViewResult@index')->name('result.view');
                Route::get('/subject/{id}', 'App\Result\ViewResult@GetSubjects')->name('result.get.subjects');
                Route::get('/view/scoresheet', 'App\Result\ViewResult@scoreSheet')->name('result.admin.view.scoresheet')->middleware('is_school_subscribed');
                Route::get('/admin/report/analytics/{name}/{id}/{sess_term}', 'App\Result\ViewResult@analytics_index')->name('result.admin.report.analytics');
                Route::post('/admin/report/analytics/report_data', 'App\Result\ViewResult@get_result_analytics')->name('result.admin.report.analytics.report_data');
                Route::post('/admin/report/analytics/participants', 'App\Result\ViewResult@get_result_analytics_participants')->name('result.admin.report.analytics.participants');
                Route::get('/admin/view/{id}/{sess_term}', 'App\Result\ViewResult@view_result')->name('result.admin.view');
                Route::get('/admin/view/get/{subject_teacher_id}/{sess_term}', 'App\Result\ViewResult@getResult')->name('result.admin.view.get');

                //result comment
                Route::post('/teacher/comment', 'App\Result\ResultCommentController@TeacherComment')->name('result.teacher.comment');
                Route::post('/admin/comment', 'App\Result\ResultCommentController@AdminComment')->name('result.admin.comment');
                Route::post('/comment-bank/get/comments', 'App\Result\ResultCommentController@getTeacherComment')->name('result.get.comment.bank.for.teacher');
                Route::post('/admin/bmiparams', 'App\Result\BmiController@bmiComment')->name('result.bmi.comment');
                Route::post('/admin/getbmiparams', 'App\Result\BmiController@showBmiComments')->name('result.bmi.show');
                Route::post('/admin/getStudentResult', 'App\Result\StudentSubjectController@getStudentSubjects')->name('student.subject.show');
                Route::post('/admin/saveSubjectRemarks', 'App\Result\StudentSubjectController@saveRemarks')->name('resultNaNpxarks.save');
                Route::delete('/admin/deleteSubjectRemarks/{id}', 'App\Result\StudentSubjectController@deleteRemarks')->name('resultNaNpxarks.delete');
                Route::post('/admin/getStudentClassAverage', 'App\Result\StudentSubjectController@getclassAverage')->name('student.class.average');



                //comment bank
                Route::get('/comment-bank', 'App\Result\ResultCommentController@ComBankIndex')->name('result.comment.bank');
                Route::post('/comment-bank/get', 'App\Result\ResultCommentController@getComment')->name('result.get.comment.bank');
                Route::post('/comment/create', 'App\Result\ResultCommentController@createComment')->name('result.add.comment.bank');
                Route::post('/comment/edit', 'App\Result\ResultCommentController@editComment')->name('result.edit.comment.bank');

                // New Comment
                Route::get('/index_comment', 'App\Result\NewBankCommentController@Index')->name('result.comment_bank.index');
                Route::get('/bank_comment', 'App\Result\NewBankCommentController@CommentBank')->name('bank_comment');
                Route::post('/save_bank_comment', 'App\Result\NewBankCommentController@saveCommentBank')->name('save_bank_comment');

                //Result Broadsheet Auto-comment
                Route::post('/admin/broadsheet/generate_comment', 'App\Result\ResultBroadsheetController@generateResultComment')->name('result.admin.broadsheet.generate_comment');


                //result nomenclature
                Route::post('/nomenclature/get', 'App\Result\ResultCommentController@getNomenclature')->name('result.get.nomenclature');
                Route::post('/nomenclature/sync', 'App\Result\ResultCommentController@syncNomenclature')->name('result.sync.nomenclature');
                Route::post('/nomenclature/edit', 'App\Result\ResultCommentController@editNomenclature')->name('result.edit.nomenclature');
                Route::post('/nomenclature/signature', 'App\Result\ResultCommentController@upload_principal_signature')->name('result.nomenclature.signature');

                // broadsheet routes
                Route::post('/broadsheet/programme', 'App\Result\ResultBroadsheetController@getProgramme')->name('result.admin.broadsheet.programme');
                Route::post('/broadsheet/classes', 'App\Result\ResultBroadsheetController@getClasses')->name('result.admin.broadsheet.classes');
                Route::post('/admin/broadsheet/download', 'App\Result\ResultBroadsheetController@download_broadsheet')->name('result.admin.broadsheet.download');
                Route::get('/broadsheet', 'App\Result\ResultBroadsheetController@broadsheet')->name('result.broadsheet')->middleware('is_school_subscribed');
                Route::post('/broadsheet/fetch', 'App\Result\ResultBroadsheetController@fetch_broad_sheet_data')->name('result.admin.broadsheet.fetch');
                Route::post('/broadsheet/class/arm/fetch', 'App\Result\ResultBroadsheetController@fetch_class_arm')->name('result.admin.broadsheet.class.arm.fetch');
                Route::post('/broadsheet/hos/approve', 'App\Result\ResultBroadsheetController@hos_broadsheet_approve')->name('result.admin.broadsheet.hos.approve');
                Route::post('/broadsheet/hos/disapprove', 'App\Result\ResultBroadsheetController@hos_broadsheet_disapprove')->name('result.admin.broadsheet.hos.disapprove');
                Route::post('/broadsheet/spa/approve', 'App\Result\ResultBroadsheetController@spa_broadsheet_approve')->name('result.admin.broadsheet.spa.approve');
                Route::post('/broadsheet/spa/calculate_cummulative', 'App\Result\ResultBroadsheetController@spa_calculate_all_term_cummulative')->name('result.admin.broadsheet.spa.calculate_cummulative');

                Route::post('/broadsheet/spa/disapprove_all', 'App\Result\ResultBroadsheetController@spa_broadsheet_disapprove_all')->name('result.admin.broadsheet.spa.disapprove_all');
                Route::post('/broadsheet/spa/disapprove_selected', 'App\Result\ResultBroadsheetController@spa_broadsheet_disapprove_selected')->name('result.admin.broadsheet.spa.disapprove_selected');
            });
            // end Result Route

            /*
            |--------------------------------------------------------------------------
            |  Hostel routes
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/hostel'], function () {
                // Route::get('/pswd', function() {
                //     return bcrypt(12345);
                // });
                Route::get('/', 'App\Hostel\HostelController@index')->name('hostel');
                Route::get('/setup', 'App\Hostel\SetupController@index')->name('hostel.setup');
                Route::get('/room-category-schedule', 'App\Hostel\RoomCategoryController@index')->name('hostel.room-category-schedule');
                Route::get('/overview', 'App\Hostel\OverviewCOntroller@index')->name('hostel.overview');
            });
            // End Hostel Route


            /*
            |--------------------------------------------------------------------------
            | activity log routes
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/activitylog'], function () {
                Route::get('/', 'App\ActivityLogController@activitylog')->name('activitylog')->middleware(['can:setup.activitylog'])->middleware(['setup.stage', 'is_school_subscribed']);
                Route::get('/singleuser/{id}', 'App\ActivityLogController@activitylogUser')->name('activitylog.user')->middleware(['setup.stage']);
                Route::get('/get', 'App\ActivityLogController@get_activity')->name('activitylog.get')->middleware(['can:setup.activitylog']);
                Route::get('/get/{id}', 'App\ActivityLogController@get_activity_User')->name('activitylog.getSingleUser')->middleware(['can:setup.activitylog']);
                Route::post('/search_user', 'App\ActivityLogController@search_user')->name('activity.search_user');
                Route::get('/get_user/{id}', 'App\ActivityLogController@get_User_activity')->name('activitylog.single.get');
            });
            // end activity logs

            /*
            |--------------------------------------------------------------------------
            | 2fa Routes
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/2fa'], function () {
                Route::get('/settings/{id}', 'App\Google2FAController@index');
                Route::post('/enable', 'App\Google2FAController@enableTwoFactor');
                Route::post('/disable', 'App\Google2FAController@disableTwoFactor');
                Route::get('/generate-key', 'App\Google2FAController@generateKey');
                Route::post('/validate', ['middleware' => 'throttle:5', 'uses' => 'Auth\AuthController@postValidateToken']);
            });

            // End of 2FA Routes



            /*
            |----------------------------------------------------
            |   Result Upload Routes
            |----------------------------------------------------
            */
            Route::group(['prefix' => '/live_class'], function () {
                //live class route
                Route::get('/', 'App\LiveClass\LiveClassController@liveClass')->name('liveclass')->middleware(['setup.stage', 'is_school_subscribed']);
                Route::post('/create', 'App\LiveClass\LiveClassController@CreateMeetingLink')->name('liveclass.meetlink.create');
                Route::get('/classes/get', 'App\LiveClass\LiveClassController@GetClasses')->name('liveclass.get.classes');
                Route::get('/subject/{id}', 'App\LiveClass\LiveClassController@GetSubjects')->name('liveclass.get.subjects');
                Route::match(['get', 'post'], '/get', 'App\LiveClass\LiveClassController@GetLiveClasses')->name('liveclass.get.liveclasses');
                Route::get('/weeks/get', 'App\LiveClass\LiveClassController@GetWeeks')->name('liveclass.get.weeks');
                Route::get('/status/update', 'App\LiveClass\LiveClassController@UpdateStatus')->name('liveclass.update.status');
                Route::post('/schedule', 'App\LiveClass\LiveClassController@createLiveClass')->name('liveclass.schedule');
                Route::post('/schedule/edit', 'App\LiveClass\LiveClassController@editLiveClass')->name('liveclass.schedule.edit');
                Route::match(['get', 'post'], '/get/student', 'App\LiveClass\LiveClassController@GetStudentLiveClasses')->name('liveclass.get.student.liveclasses');
                Route::get('/student/subject', 'App\LiveClass\LiveClassController@getStudentSubjects')->name('liveclass.get.student.subjects');
                Route::post('/scheme/topic', 'App\LiveClass\LiveClassController@SchemeTopic')->name('liveclass.get.scheme.topic');
                Route::match(['get', 'post'], '/get/class/count', 'App\LiveClass\LiveClassController@GetClassesCount')->name('liveclass.get.liveclasses.count');
                Route::match(['get', 'post'], '/get/student/class/count', 'App\LiveClass\LiveClassController@GetStudentClassesCount')->name('liveclass.get.student.liveclasses.count');
                Route::get('/rating/category/get', 'App\LiveClass\LiveClassController@GetRatingCat')->name('liveclass.get.rating.category');
                Route::match(['get', 'post'], '/save/student/rating', 'App\LiveClass\LiveClassController@SaveStudentRating')->name('liveclass.save.student.rating');
                Route::match(['get', 'post'], '/get/student/class/rating', 'App\LiveClass\LiveClassController@GetStudentClassesRating')->name('liveclass.get.liveclasses.rating');
                Route::match(['get', 'post'], '/student/join/count', 'App\LiveClass\LiveClassController@StudentJoinsClass')->name('liveclass.student.join.class');
                Route::match(['get', 'post'], '/sync/settings', 'App\LiveClass\LiveClassController@SyncSettings')->name('liveclass.sync.settings');
            });
            // end Live Class Route

            /*
                |----------------------------------------------------
                |   PHET ROUTE
                |----------------------------------------------------
            */
            Route::group(['prefix' => '/phet'], function () {
                Route::post('/sujects/all', 'App\Phet\ClientController@all_subjects')->name("phet.subjects.all");
                Route::post('/topics/all', 'App\Phet\ClientController@all_topic')->name("phet.topics.all");

                // Client
                Route::group(['prefix' => '/client'], function () {
                    Route::group(['prefix' => '/simulations'], function () {
                        Route::get('/', 'App\Phet\ClientController@index')->name("phet.client.simulation.index");
                        Route::get('/view', 'App\Phet\ClientController@showSimulation')->name("phet.client.simulation.view");
                        Route::post('/all', 'App\Phet\ClientController@show')->name("phet.client.simulations.all");
                        Route::post('/streaming', 'App\Phet\ClientController@streamPhetSim')->name("phet.client.simulations.stream");
                        Route::post('/streamed/{user_id}', 'App\Phet\ClientController@streamedPhetSim')->name("phet.client.simulations.streamed");
                    });
                });
            });




            /*
            |--------------------------------------------------------------------------
            |  Attendance routes
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/attendance'], function () {
                Route::get('/', 'App\Attendance\AttendanceController@index')->name('app.attendance')->middleware(['setup.stage']);
                Route::get('/attendance_config', 'App\Attendance\Setup\AttendanceSetupController@get_config')->name('app.attendance.setup.config');
                Route::get('/all_config', 'App\Attendance\Setup\AttendanceSetupController@get_all_config')->name('app.attendance.setup.config.all');
                Route::get('/set_configuration', 'App\Attendance\Setup\AttendanceSetupController@manage_status')->name('app.attendance.set_configuration')->middleware(['can:attendance.config']);
                Route::get('/sync_configuration', 'App\Attendance\Setup\AttendanceSetupController@sync_config')->name('app.attendance.sync_configuration')->middleware(['can:attendance.config']);
                Route::get('/take_attendance', 'App\Attendance\TakeAttendance\TakeAttendanceController@index')->name('app.attendance.take-attendance')->middleware(['can:attendance.takeattendance', 'is_school_subscribed']);
                Route::get('/attendance_get_classes', 'App\Attendance\TakeAttendance\TakeAttendanceController@get_classes')->name('app.attendance.take-attendance.get-classes');
                Route::post('/get_students', 'App\Attendance\TakeAttendance\TakeAttendanceController@getAttendanceRecord')->name('app.attendance.take-attendance.get-students');
                Route::post('/mark_attendance', 'App\Attendance\TakeAttendance\TakeAttendanceController@markAttendance')->name('app.attendance.take-attendance.mark-attendance');
                Route::post('/get-date-range', 'App\Attendance\TakeAttendance\TakeAttendanceController@getDateRangeByWeekId')->name('app.attendance.get-date-range');
                Route::post('/punctuality_rate', 'App\Attendance\Report\AttendanceReportController@calculatePunctuality')->name('app.attendance.punctuality-rate');
                Route::get('/attendance_report', 'App\Attendance\Report\AttendanceReportController@index')->name('app.attendance.attendance-report')->middleware(['can:attendance.report.view', 'is_school_subscribed']);
                Route::post('/attendance_weekly_report', 'App\Attendance\Report\AttendanceReportController@getWeeklyReport')->name('app.attendance.weekly-report');
                Route::post('/attendance_analytics_report', 'App\Attendance\Report\AttendanceReportController@analyticsReport')->name('app.attendance.analytics-report');
                Route::post('/attendance_broad_report', 'App\Attendance\Report\AttendanceReportController@broadReport')->name('app.attendance.broad-report');
                Route::post('/days_school_is_active', 'App\Attendance\Report\AttendanceReportController@days_school_is_active')->name('app.attendance.setup.days_school_is_active');
                Route::get('/get_days_school', 'App\Attendance\Report\AttendanceReportController@get_days_school')->name('app.attendance.setup.get_days_school');
                Route::post('/attendance_report_overview', 'App\Attendance\Report\AttendanceReportController@attendance_report_overview')->name('app.attendance.attendance_report.overview');
                Route::get('/attendance_report_download', 'App\Attendance\Report\AttendanceReportController@attendance_report_download')->name('app.attendance.attendance_report.attendance_report_download');
                // Route::get('/attendance_report_download', [AttendanceController::class, 'attendance_report_download'])->name('attendance_report_download');
                Route::post('/mark_attendance_for_class', 'App\Attendance\TakeAttendance\TakeAttendanceController@combinedClassMarkedAttendance')->name('app.attendance.take-attendance.mark-attendance-for-class');
            });
            // end attendance route

            /*
            |--------------------------------------------------------------------------
            |  Student Registration Routes
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/registration'], function () {
                Route::post('/students', 'App\StudentRegistrationController@show_students')->name('registration.students');
                Route::post('/migrate_students', 'App\StudentRegistrationController@migrate_students')->name('registration.migrate_students');
                Route::post('/classes', 'App\StudentRegistrationController@get_classes')->name('registration.classes');
                Route::get('/programme', 'App\StudentRegistrationController@get_programme')->name('registration.programme');
                Route::get('/all/classes', 'App\StudentRegistrationController@getAllClasses')->name('registration.all.classes');
                Route::get('/all/classteacher/classes/{id}', 'App\StudentRegistrationController@getAllClassTeacherClasses')->name('registration.classteacher.all.classes');
                Route::post('/search_student', 'App\StudentRegistrationController@search_student')->name('registration.search_student');
                Route::post('/searched_student', 'App\StudentRegistrationController@searched_student')->name('registration.searched_student');
                Route::post('/search_parent', 'App\StudentRegistrationController@search_parent')->name('registration.search_parent');
                Route::post('/searched_parent', 'App\StudentRegistrationController@searched_parent')->name('registration.searched_parent');
                Route::get('/studymode', 'App\StudentRegistrationController@get_studymode')->name('registration.studymode.get');
                Route::get('/curriculum', 'App\StudentRegistrationController@get_curriculum')->name('registration.curriculum.get');
                Route::post('/class/programs', 'App\StudentRegistrationController@get_class_programs')->name('registration.class.programs');
                Route::post('/class/save', 'App\StudentRegistrationController@save_class_students')->name('registration.class.save');
                Route::post('/attach_parent', 'App\StudentRegistrationController@save_parent')->name('registration.attach_parent');
                Route::post('/remove_parent', 'App\StudentRegistrationController@delete_parent')->name('registration.remove_parent');
                Route::get('/delete_student', 'App\StudentRegistrationController@delete_student')->name('registration.delete_student');
                Route::post('/edit_class', 'App\StudentRegistrationController@change_class')->name('registration.edit_class');
                Route::get('/registerAllCourse', 'App\StudentRegistrationController@registerAllCourse')->name('registration.registerAllCourse');
                Route::post('/registerAllCourse', 'App\StudentRegistrationController@registerSingleCourse')->name('registration.registerSingleCourse');
                Route::post('/viewregisteredCourses', 'App\StudentRegistrationController@viewregisteredCourses')->name('registration.registeredCourses');
                Route::post('/update_registered_courses', 'App\StudentRegistrationController@updateReisteredCourses')->name('registration.update_registered_courses');
                Route::post('/update_pay_category', 'App\StudentRegistrationController@updatePaymentCategory')->name('registration.update_pay_category');
                Route::post('/statistics', 'App\StudentRegistrationController@get_registered_students_stats')->name('registration.statistics');
                Route::post('/class_distribution', 'App\StudentRegistrationController@get_class_distribution')->name('registration.class_distribution');
                Route::post('/enrolAllStudents', 'App\StudentRegistrationController@enrolStudentForActiveTerm')->name('registration.enrolAllStudents');
                Route::get('/category/get', 'App\StudentRegistrationController@getCategory')->name('registration.paycategory.get');
                Route::post('/ogsera/fetch', 'App\StudentRegistrationController@fetchStudentsFromOgsera')->name('registration.ogsera.get');
                Route::post('/ogsera/student/fetch', 'App\StudentRegistrationController@fetchAllStudentsFromOgsera')->name('registration.ogsera.students.get');
                Route::match(['get', 'post'], '/students/all', 'App\StudentRegistrationController@show_students_all')->name('registration.students.all');
            });
            // End Student Registration Routes


            /*
            |--------------------------------------------------------------------------
            |  Curriculum Routes
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/curriculum'], function () {
                Route::match(['get', 'post'], '/subject', 'App\CurriculumController@getSubSchoolSubject')->name('app.subschool.subject.get');
                Route::post('/subject/addSubject', 'App\CurriculumController@addSubject')->name('app.subschool.subject.add');
                Route::post('/subject/searchSubject', 'App\CurriculumController@searchsubject')->name('app.subschool.subject.searchsubject');
                Route::post('/subject/getRegSubj', 'App\CurriculumController@getRegSubj')->name('app.subschool.subject.getRegSubj');
                Route::get('/subschool/subject/{id}', 'App\CurriculumController@getSubjects')->name('app.subschool.subject');
                Route::post('/subject/generateSchemeOfWork', 'App\CurriculumController@generateSchemeOfWork')->name('app.subschool.generateSchemeOfWork');
                Route::post('/subject/searchedsubject', 'App\CurriculumController@searchedsubject')->name('app.subschool.subject.searchedsubject');
                Route::post('/subject/savesubject', 'App\CurriculumController@savesubject')->name('app.subschool.subject.savesubject');
                Route::post('/subject/editSubject', 'App\CurriculumController@editSubject')->name('app.subschool.subject.edit');
                Route::get('/program/get', 'App\CurriculumController@getProgram')->name('app.subschool.program.get');
                Route::get('/class/get', 'App\CurriculumController@getClasses')->name('app.subschool.class.get');
            });
            // end Curriculum routes

            /*
            |----------------------------------------------------
            |   Bursary Routes
            |----------------------------------------------------
            */
            Route::group([
                'prefix' => '/bursary'
            ], function () {
                //pay instalment route
                Route::post('/instalment/create', 'App\Bursary\Setup\InstalmentController@createInstalment')->name('bursary.instalment.create')->middleware(['can:bursary.instalment.create']);
                Route::get('/instalment/get', 'App\Bursary\Setup\InstalmentController@getInstalment')->name('bursary.instalment.get');
                Route::post('/instalment/edit', 'App\Bursary\Setup\InstalmentController@editInstalment')->name('bursary.instalment.edit')->middleware(['can:bursary.instalment.edit']);
                //pay category route
                Route::post('/category/create', 'App\Bursary\Setup\CategoryController@createCategory')->name('bursary.paycategory.create')->middleware(['can:bursary.paycategory.create']);
                Route::get('/category/get', 'App\Bursary\Setup\CategoryController@getCategory')->name('bursary.paycategory.get')->middleware(['can:bursary.paycategory.view']);
                Route::post('/category/edit', 'App\Bursary\Setup\CategoryController@editCategory')->name('bursary.paycategory.edit')->middleware(['can:bursary.paycategory.edit']);
                Route::get('/category/manage_status', 'App\Bursary\Setup\CategoryController@manage_status')->name('paycategory.manage_status')->middleware(['can:bursary.paycategory.status']);
                Route::get('/category/view_pay_category', 'App\Bursary\Setup\CategoryController@view_pay_category')->name('bursary.view_pay_categories');
                Route::post('/category/fetch_categories', 'App\Bursary\Setup\CategoryController@fetch_categories')->name('bursary.fetch_categories');

                //busary settings route
                Route::post('/payment/term', 'App\Bursary\Setup\BusarySettingsController@setActiveTerm')->name('bursary.payment.term')->middleware(['can:bursary.settings.active-term']);
                Route::get('/settings', 'App\Bursary\Setup\BusarySettingsController@getBursarySettings')->name('bursary.settings');
                Route::get('/sessionterm', 'App\Bursary\Setup\BusarySettingsController@getSessionTerm')->name('bursary.session.term');
                Route::post('/settings/change', 'App\Bursary\Setup\BusarySettingsController@changeSettings')->name('bursary.settings.change')->middleware(['can:bursary.settings.change']);
                Route::post('/settings/payment_result', 'App\Bursary\Setup\BusarySettingsController@save_bursary_result_payment_settings')->name('bursary.settings.payment_result')->middleware(['can:bursary.settings.change']);
                Route::get('/settings/payment_result/fetch', 'App\Bursary\Setup\BusarySettingsController@fetch_bursary_result_payment_settings')->name('bursary.settings.payment_result.fetch');
                ///PaymentName
                Route::post('/payment-name/create', 'App\Bursary\Setup\PaymentNameController@createPaymentName')->name('bursary.payment-name.create')->middleware(['can:bursary.paymentname.create']);
                Route::match(['get', 'post'], '/payment-name/get', 'App\Bursary\Setup\PaymentNameController@getPaymentNames')->name('bursary.payment-name.get')->middleware(['can:bursary.paymentname.view']);
                Route::get('/payname/manage_status', 'App\Bursary\Setup\PaymentNameController@manage_status')->name('app.payname.manage_status')->middleware(['can:bursary.paymentname.status']);
                Route::post('/payment-name/edit/bank-details', 'App\Bursary\Setup\PaymentNameController@editBankDetails')->name('bursary.payment-name.edit.bank-details')->middleware(['can:bursary.paymentname.bankedit']);
                Route::post('/payment-name/save/bank-details', 'App\Bursary\Setup\PaymentNameController@saveBankDetails')->name('bursary.payment-name.save.bank-details')->middleware(['can:bursary.paymentname.bankedit']);
                Route::post('/payment-name/update', 'App\Bursary\Setup\PaymentNameController@updatePaymentName')->name('bursary.payment-name.update')->middleware(['can:bursary.paymentname.edit']);
                Route::post('/payment/term', 'App\Bursary\Setup\BusarySettingsController@setActivePayTerm')->name('bursary.payment.term');
                Route::get('/payment/term/get', 'App\Bursary\Setup\BusarySettingsController@getActivePayTerm')->name('bursary.payment.term.get');
                Route::post('/payname/updateRevenueCode', 'App\Bursary\Setup\PaymentNameController@updateRevenueCode')->name('app.payname.update_revenue_code')->middleware(['can:bursary.paymentname.status']);

                ///////////payment schedule
                Route::get('/get/all-ses-term', 'App\Bursary\PaySchedule@getAllSesTerm')->name('bursary.get.all-ses-term');
                Route::get('/get/all-pay-category', 'App\Bursary\PaySchedule@getAllPayCategory')->name('bursary.get.all-pay-category');
                Route::post('/get/pay-schedules', 'App\Bursary\PaySchedule@getAllPaySchedules')->name('bursary.get.pay-schedules')->middleware(['can:bursary.payschedule.view.new']);
                Route::get('/get/attach-schedule-data', 'App\Bursary\PaySchedule@getAttachScheduleData')->name('bursary.get.attach-schedule-data')->middleware(['can:bursary.payschedule.view.new']);
                Route::post('/attach/amount', 'App\Bursary\PaySchedule@attachAmount')->name('bursary.attach.amount')->middleware(['can:bursary.payschedule.edit.new']);
                Route::get('/get/inst-setting', 'App\Bursary\PaySchedule@getBursaryInstSetting')->name('bursary.get.inst-setting');
                Route::get('/get/feecollect-setting', 'App\Bursary\PaySchedule@getBursaryFeeCollectSetting')->name('bursary.get.feecollect-setting');
                Route::get('/payschedule/delete', 'App\Bursary\PaySchedule@deleteSchedule')->name('bursary.payschedule.delete');
                Route::post('/payschedule/deactivate', 'App\Bursary\PaySchedule@deactivateSchedule')->name('bursary.payschedule.deactivate');
                //payment history route
                Route::match(['get', 'post'], '/payment/transaction/{id}', 'App\Bursary\PayHistoryController@getPayTransaction')->name('bursary.get.paytransaction');
                Route::get('/payment/name/get', 'App\Bursary\PayHistoryController@getPayName')->name('bursary.get.payname');
                Route::get('/check/status', 'App\Bursary\PayHistoryController@updateStatus')->name('bursary.check.status');
                Route::post('/search-student', 'App\Bursary\PayHistoryController@searchStudent')->name('bursary.filter');
                Route::post('/transaction/edit', 'App\Bursary\PayHistoryController@editTransaction')->name('bursary.edit.paytransaction')->middleware(['can:bursary.payhistory.details.new']);
                Route::post('/payment/resolve', 'App\Bursary\PayHistoryController@resolveDispute')->name('bursary.payment.resolve')->middleware(['can:bursary.payhistory.status.new']);
                Route::get('/transaction/delete', 'App\Bursary\PayHistoryController@deleteTransaction')->name('bursary.payment.delete')->middleware(['can:bursary.payhistory.status.new']);

                //////Payment Info
                Route::post('/get/student-schedule', 'App\Bursary\PayInfo@getStudentSchedule')->name('bursary.get.student-schedule');
                Route::post('/register/cashpay', 'App\Bursary\PayInfo@registerCashpay')->name('bursary.register.cashpay')->middleware(['can:bursary.paycash.admin.new']);
                Route::post('/register/cashpay-gross', 'App\Bursary\PayInfo@registerCashpayBulk')->name('bursary.register.cashpay-gross')->middleware(['can:bursary.paycash.admin.new']);
                Route::post('/pending/payment', 'App\Bursary\PayInfo@pendingPayment')->name('bursary.pending.payment');
                Route::post('/remove-invoice', 'App\Bursary\PayInfo@removeInvoice')->name('bursary.remove-invoice');
                Route::post('/optional-invoice-payment', 'App\Bursary\PayInfo@BursaryInvoicePaymentForOptional')->name('bursary.optional-invoice-payment');
                Route::get('/confirm/cardpay', 'App\Bursary\PayInfo@confirmCardPayment')->name('confirm.cardpay');

                //Debtors List
                Route::post('/get/debtor-list', 'App\Bursary\BursaryReportController@debtorList')->name('bursary.get.debtor-list')->middleware(['can:bursary.debtorlist.view']);
                Route::post('/get/debtor-list/excel', 'App\Bursary\BursaryReportController@debtorListExcel')->name('bursary.get.debtor-list.excel');
                Route::post('/get/class-debtor-list', 'App\Bursary\BursaryReportController@classDebtorList')->name('bursary.get.class-debtor-list')->middleware(['can:bursary.debtorlist.view']);

                //payment list
                Route::post('/get/payment-list', 'App\Bursary\BursaryReportController@paymentList')->name('bursary.get.payment-list');
                Route::post('/get/payment-list/excel', 'App\Bursary\BursaryReportController@paymentListExcel')->name('bursary.get.payment-list.excel');
                Route::post('/get/class-payment-list', 'App\Bursary\BursaryReportController@classPaymentList')->name('bursary.get.class-pay-list');

                //Bursary Report
                Route::post('/get/debtor-list', 'App\Bursary\BursaryReportController@debtorList')->name('bursary.get.debtor-list')->middleware(['can:bursary.debtorlist.view']);
                Route::get('/get/paymentnamereport', 'App\Bursary\BursaryReportController@getReportPayName')->name('bursary.get.payname.report')->middleware(['can:bursary.report.view.new']);
                Route::get('/summary/fees/all', 'App\Bursary\BursaryReportController@summaryOFAllFees')->name('bursary.summary.fees.all')->middleware(['can:bursary.report.view.new']);
                Route::get('/summary/fee/{id}', 'App\Bursary\BursaryReportController@summaryOFFee')->name('bursary.summary.fee')->middleware(['can:bursary.report.view.new']);
                Route::post('/report/filter-details', 'App\Bursary\BursaryReportController@filterDetails')->name('bursary.report.filter-details')->middleware(['can:bursary.report.view.new']);
                Route::post('/report/table', 'App\Bursary\BursaryReportController@getDivisionTableRecord')->name('bursary.report.table')->middleware(['can:bursary.report.view.new']);
                Route::get('/overview/term/{id}', 'App\Bursary\BursaryReportController@getTermOveriew')->name('bursary.overview.term')->middleware(['can:bursary.report.view.new']);
                Route::get('/overview/year/{id}', 'App\Bursary\BursaryReportController@getYearOveriew')->name('bursary.overview.year')->middleware(['can:bursary.report.view.new']);
                Route::get('/overview/all_report/{id}/{payname}', 'App\Bursary\BursaryReportController@getAllOverview')->name('bursary.overview.all')->middleware(['can:bursary.report.view.new']);
                Route::get('/dashboard/overview/year/{id}', 'App\Bursary\BursaryReportController@getYearDashboardOveriew')->name('bursary.dashboard.overview.year')->middleware(['can:bursary.report.view.new']);
                Route::post('/class/overview', 'App\Bursary\BursaryReportController@classOverview')->name('bursary.class.overview')->middleware(['can:bursary.report.view.new']);
                Route::get('student/registrationCategory', 'App\Bursary\BursaryReportController@studentRegistrationCategory')->name('bursary.summary.registrationCategory')->middleware(['can:bursary.report.view.new']);
                Route::get('student/settlements', 'App\Bursary\BursaryReportController@settlements')->name('bursary.summary.settlements')->middleware(['can:bursary.report.view.new']);

                ///get all students
                Route::post('/students', 'App\Bursary\Setup\BusarySettingsController@showStudents')->name('bursary.students');
                Route::get('/student/details/{id}', 'App\Bursary\Setup\BusarySettingsController@showStudentDetails')->name('bursary.student.details');

                //Invoice  messaging routes

                Route::group(['prefix' => '/messaging'], function () {
                    Route::get('/', 'App\Bursary\InvoiceMessagingController@invoice_message_index')->name('bursary.invoice.admin.messaging');
                    Route::get('get_programme_invoice_message', 'App\Bursary\InvoiceMessagingController@get_programme_invoice_message')->name('invoice.messaging.get_programme_invoice_message');
                    Route::post('get_all_classes_invoice_message', 'App\Bursary\InvoiceMessagingController@get_all_classes_invoice_message')->name('invoice.messaging.get_all_classes_invoice_message');

                    Route::group(['prefix' => '/sms'], function () {
                        Route::post('/', 'App\Bursary\InvoiceMessagingController@fetch_sms_populate')->name('invoice.messaging.sms.all');
                        Route::post('/fetch_sms', 'App\Bursary\InvoiceMessagingController@fetch_sms')->name('invoice.messaging.sms.fetch_sms');
                        Route::post('/update_phone', 'App\Bursary\InvoiceMessagingController@editPhone')->name('invoice.messaging.sms.update_phone');
                        Route::post('/send_sms', 'App\Bursary\InvoiceMessagingController@send_sms')->name('invoice.messaging.sms.send_sms');
                        Route::post('/delete', 'App\Bursary\InvoiceMessagingController@removeStudent')->name('invoice.messaging.sms.delete');
                        Route::get('/analytic', 'App\Bursary\InvoiceMessagingController@fetch_sms_analytic')->name('invoice.messaging.sms.analytic');
                    });

                    Route::group(['prefix' => '/whatsapp'], function () {
                        Route::post('/fetch_whatsapp_populate', 'App\Bursary\InvoiceMessagingController@fetch_whatsapp_populate')->name('invoice.messaging.whatsapp.populate');
                        Route::post('/fetch_whatsapp', 'App\Bursary\InvoiceMessagingController@fetch_whatsapp')->name('invoice.messaging.whatsapp.fetch');
                        Route::post('/update_phone', 'App\Bursary\InvoiceMessagingController@editPhone_whatsapp')->name('invoice.messaging.whatsapp.update_phone');
                        Route::post('/fetch_whatsapp_analytic', 'App\Bursary\InvoiceMessagingController@fetch_whatsapp_analytic')->name('invoice.messaging.whatsapp.fetch_whatsapp_analytic');
                        Route::post('/delete_whatsapp', 'App\Bursary\InvoiceMessagingController@delete_whatsapp')->name('invoice.messaging.whatsapp.delete_whatsapp');
                        Route::post('/send_result_by_whatsapp', 'App\Bursary\InvoiceMessagingController@send_result_by_whatsapp')->name('invoice.messaging.whatsapp.send_result_by_whatsapp');
                    });

                    Route::group(['prefix' => '/email'], function () {
                        Route::post('/email_message', 'App\Bursary\InvoiceMessagingController@email_message')->name('invoice.messaging.email_message');
                        Route::post('/fetch_email', 'App\Bursary\InvoiceMessagingController@fetch_email')->name('invoice.messaging.fetch_email');
                        Route::post('/edit_email', 'App\Bursary\InvoiceMessagingController@edit_email')->name('invoice.messaging.edit_email');
                        Route::post('/delete_email', 'App\Bursary\InvoiceMessagingController@delete_email')->name('invoice.messaging.delete_email');
                        Route::post('/fetch_email_analytics', 'App\Bursary\InvoiceMessagingController@fetch_email_analytics')->name('invoice.messaging.fetch_email_analytics');
                        Route::post('/send_invoice_by_email', 'App\Bursary\InvoiceMessagingController@send_invoice_by_email')->name('invoice.messaging.send_invoice_by_email');
                    });
                });


                ///get all applicants
                Route::post('/admission/applicants', 'App\Bursary\Setup\BusarySettingsController@showApplicants')->name('bursary.admission.applicants');

                //check user type
                Route::get('/user-type', 'App\Bursary\Setup\BusarySettingsController@UserType')->name('bursary.user.type');

                //get student pay statistics for admin
                Route::post('/student/pay-statistics', 'App\Bursary\PayHistoryController@getPayStats')->name('bursary.get.student.pay.stats');
                Route::post('/student/fee-breakdown', 'App\Bursary\PayHistoryController@feeBreakdown')->name('bursary.fee.breakdown');
                Route::post('/search_student', 'App\Bursary\PayHistoryController@search_student')->name('bursary.fee.search_student');


                //get student pay statistics for student dashboard
                Route::post('/student/dashboard/pay-statistics', 'App\StudentDashboardController@getPayStats')->name('bursary.get.single.student.pay.stats');

                //get change schedule
                Route::post('/change-schedule', 'App\Bursary\BursaryReportController@changeSchedule')->name('bursary.change.schedule');

                //save changed schedule
                Route::post('/save-changed-schedule', 'App\Bursary\BursaryReportController@saveChangedSchedule')->name('bursary.save.changed.schedule');

                //wallet route
                Route::get('/wallet/{studentId?}', 'App\Bursary\WalletController@index')->name('bursary.student.wallet');
                Route::get('/school/wallet', 'App\Bursary\WalletController@school_index')->name('bursary.school.wallet');
                Route::post('/myward/login_as/{id}', 'App\Bursary\WalletController@loginAs')->name('bursary.wallet.login-as');
                Route::post('/fetchWallet', 'App\Bursary\WalletController@fetchWallet')->name('bursary.fetch_wallet');


                Route::group(['prefix' => '/generate_invoice'], function () {
                    Route::post('/generate', 'App\Bursary\BursaryInvoiceController@generateInvoice')->name('bursary.set_schedule');
                    Route::post('/analytics', 'App\Bursary\BursaryInvoiceController@analytics')->name('bursary.analytics');
                    Route::get('/class_invoice/{classId}/{sessTermId}', 'App\Bursary\BursaryInvoiceController@viewClassInvoice')->name('bursary.class_invoice');
                    Route::post('/class_invoice/fetch', 'App\Bursary\BursaryInvoiceController@generateClassInvoice')->name('bursary.class_invoice');


                    Route::group(['prefix' => '/revenue'], function () {

                        Route::post('/revenue-amount-details', 'App\Bursary\BursaryInvoiceController@bursaryTransDetails')->name('bursary.revenue.revenue.revenue-amount-details');
                        Route::post('/fetch_settlement_excel', 'App\Bursary\BursaryInvoiceController@fetch_settlement_excel')->name('fetch.settlement.excel');
                        Route::post('/revenue-amount', 'App\Bursary\BursaryInvoiceController@revenue_amount')->name('bursary.revenue.revenue-amount');
                        Route::get('/revenue_summary', 'App\Bursary\BursaryInvoiceController@revenue_summary')->name('bursary.generate.revenue_summary');
                        Route::post('/chart_data', 'App\Bursary\BursaryInvoiceController@RevenueChartData')->name('bursary.generate.renevue.chart_data');
                        Route::post('/outstanding_transaction_details', 'App\Bursary\BursaryInvoiceController@outstanding_transaction_details')->name('bursary.revenue.revenue.outstanding_transaction_details');
                        Route::post('/generate_reveneue_csv', 'App\Bursary\BursaryInvoiceController@generate_reveneue_csv')->name('bursarygenerate_reveneue_csv');
                    });

                    Route::group(['prefix' => '/schedule'], function () {
                        Route::get('/view', 'App\Bursary\BursaryInvoiceController@view_pay_schedule')->name('bursary.view_pay_schedule');
                        Route::post('/fetch', 'App\Bursary\BursaryInvoiceController@fetch_schedule')->name('bursary.fetch_schedule');
                        Route::post('/set_schedule', 'App\Bursary\BursaryInvoiceController@get_users')->name('bursary.set_schedule');
                        Route::get('/invoice', 'App\Bursary\BursaryInvoiceController@school_invoice')->name('bursary.invoice');
                        // Route::get('/fetch_invoice/{user_id}/{sessTermId}', 'App\Bursary\BursaryInvoiceController@fetch_invoice')->name('bursary.invoice');
                        // Route::get('/invoice', 'App\Bursary\BursaryInvoiceController@school_invoice')->name('bursary.invoice');
                    });
                    Route::get('/revenue_amount', 'App\BursaryController@RevenueAmount')->name('bursary.online_transaction.revenue');
                    Route::get('/settlements2', 'App\BursaryController@settlements2')->name('bursary.online_transaction.settlement');
                    Route::get('/onlineTransaction2/{user_id?}', 'App\BursaryController@onlineTransaction2')->name('bursary.online_transaction.new');
                    Route::get('/settlementReconciliation', 'App\BursaryController@SettlementReconciliation')->name('bursary.online_transaction.reconciliation');
                    Route::post('/fetch', 'App\BursaryController@fetchSettlements')->name('bursary.online_transaction.settlements.fetch');
                    Route::get('/settlementsValues', 'App\BursaryController@bursarySettlementValues')->name('bursary.settlement.settlements_values.fetch');
                    Route::post('/settlementData/chart', 'App\BursaryController@settlementChartData')->name('bursary.settlement.settlementChartData.fetch');
                    Route::post('/settlement_details', 'App\BursaryController@settlementTransactions')->name('bursary.settlement.settlement_details.fetch');
                    Route::post('/settlement_revenue', 'App\BursaryController@settlementRevenueTransactions')->name('bursary.settlement.settlement_revenue.fetch');
                    Route::post('/get-single-transaction', 'App\BursaryController@getRevenueTransaction')->name('bursary.settlement.single_transaction.fetch');




                    //Routes for online transactions
                    Route::post('/onlineTransactionAnalytics', 'App\BursaryController@onlineTransactionAnalytics')->name('bursary.online_transactions2.analytics.fetch');
                    Route::get('/transactionValues', 'App\BursaryController@onlineTransactionValues')->name('bursary.online_transactions2.transaction_values.fetch');
                    Route::post('/onlinetransactions/chart', 'App\BursaryController@onlineTransactionsChartData')->name('bursary.online_transactions2.transaction_transactions.fetch');

                    //Routes for Settlement Reconcilliation
                    Route::post('/settlementReconciliation_fetch', 'App\BursaryController@settlementReconciliationData')->name('bursary.settlement_reconciliation.fetch');
                    Route::get('/settlementReconciliationValues', 'App\BursaryController@settlementReconciliationValues')->name('bursary.settlement_reconciliation.values');
                    Route::post('/settlementReconciliation/chart', 'App\BursaryController@settlementReconciliationChartData')->name('bursary.settlement_reconciliation_transactions_chart.fetch');
                    Route::post('/fetch_settlement_data_from_gateway', 'App\BursaryController@fetch_settlement_data_from_gateway')->name('fetch_settlement_data_from_gateway');
                });
            });
            //bursary module
            Route::get('/instalment/manage_status', 'App\Bursary\Setup\InstalmentController@manage_status')->name('instal.manage_status')->middleware(['can:bursary.instalment.status']);
            // end Bursary roure

            /*
            |----------------------------------------------------
            |   Messaging Routes
            |----------------------------------------------------
            */
            Route::group(['prefix' => '/messaging'], function () {
                Route::post('/chats/users', 'App\Messaging\ChatController@get_users')->name('messaging.chats.users');
                Route::get('/chats/get_messages', 'App\Messaging\ChatController@get_messages')->name('messaging.chats.get_messages');
                Route::post('/chats/create', 'App\Messaging\ChatController@create_chat')->name('messaging.chats.create')->middleware(['can:messaging.view_chat']);
                Route::post('/chats/file', 'App\Messaging\ChatController@save_file')->name('messaging.chats.file')->middleware(['can:messaging.view_chat']);
                Route::post('/chats/delete', 'App\Messaging\ChatController@delete_file')->name('messaging.chats.delete')->middleware(['can:messaging.view_chat']);

                /*
                |----------------------------------------------------
                |   Mail Routes
                |----------------------------------------------------
                */
                Route::group(['prefix' => '/mail'], function () {
                    Route::post('/users', 'App\Messaging\MailController@get_users')->name('messaging.mail.users');
                    Route::post('/searched_users', 'App\Messaging\MailController@get_users_searched')->name('messaging.mail.searched_users');
                    Route::post('/save', 'App\Messaging\MailController@save_msg')->name('messaging.mail.save')->middleware(['can:messaging.create_mail']);
                    Route::post('/inbox', 'App\Messaging\MailController@get_inbox')->name('messaging.mail.inbox');
                    Route::post('/sent', 'App\Messaging\MailController@get_sent')->name('messaging.mail.sent');
                    Route::post('/archive', 'App\Messaging\MailController@get_archive')->name('messaging.mail.archive')->middleware(['can:messaging.archive_mail']);
                    Route::post('/view_inbox', 'App\Messaging\MailController@view_inbox_msgs')->name('messaging.mail.view_inbox');
                    Route::get('/unread_count', 'App\Messaging\MailController@count_unread')->name('messaging.mail.unread_count');
                    Route::post('/view_sent', 'App\Messaging\MailController@view_sent_msgs')->name('messaging.mail.view_sent');
                    Route::post('/view_archive', 'App\Messaging\MailController@view_archive_msgs')->name('messaging.mail.view_archive');
                    Route::get('/packages', 'App\Messaging\MailController@get_packages')->name('messaging.mail.packages');
                    Route::get('/statistics', 'App\Messaging\MailController@get_mail_statistics')->name('messaging.mail.statistics');
                    Route::post('/archive_inbox', 'App\Messaging\MailController@archve_inbox')->name('messaging.mail.archive_inbox');
                    Route::post('/delete_inbox', 'App\Messaging\MailController@delete_inbox')->name('messaging.mail.delete_inbox')->middleware(['can:messaging.delete_mail']);
                    Route::post('/archive_sent', 'App\Messaging\MailController@archve_sent')->name('messaging.mail.archive_sent');
                    Route::post('/delete_sent', 'App\Messaging\MailController@delete_sent')->name('messaging.mail.delete_sent')->middleware(['can:messaging.delete_mail']);
                    Route::post('/delete_archive', 'App\Messaging\MailController@delete_archive')->name('messaging.mail.delete_archive')->middleware(['can:messaging.delete_mail']);
                    Route::post('/restore_archive', 'App\Messaging\MailController@restore_archive')->name('messaging.mail.restore_archive')->middleware(['can:messaging.delete_mail']);
                });



                /*
                |----------------------------------------------------
                |   SMS Routes
                |----------------------------------------------------
                */
                Route::group(['prefix' => '/sms'], function () {
                    Route::post('/users', 'App\Messaging\SmsController@get_users')->name('messaging.sms.users');
                    Route::post('/user_search', 'App\Messaging\SmsController@search_users')->name('messaging.sms.user_search');
                    Route::post('/more_users', 'App\Messaging\SmsController@search_more_users')->name('messaging.sms.more_users');
                    Route::get('/classes', 'App\Messaging\SmsController@get_classes')->name('messaging.sms.classes');
                    Route::post('/save', 'App\Messaging\SmsController@save_sms_messages')->name('messaging.sms.save')->middleware(['can:messaging.create_sms']);
                    Route::get('/statistics', 'App\Messaging\SmsController@get_sms_statistics')->name('messaging.sms.statistics');
                    Route::get('/pricing', 'App\Messaging\SmsController@get_pricing')->name('messaging.sms.pricing');
                    Route::get('/subscription', 'App\Messaging\SmsController@get_sms_subscription')->name('messaging.sms.subscription');
                    Route::post('/subscription_transaction/create', 'App\Messaging\SmsController@create_transaction')->name('messaging.sms.subscription_transaction.create')->middleware(['can:messaging.create_sms']);
                    Route::get('/subscription_transaction/response', 'App\Messaging\SmsController@transaction_response')->name('messaging.sms.subscription_transaction.response');
                    Route::get('/get_whatapp_pricing', 'App\Messaging\SmsController@get_whatapp_pricing')->name('messaging.whatsapp.pricing');
                    Route::post('/transactions_history', 'App\Messaging\SmsController@transactionHistory')->name('sms.transactions.history');
                    Route::post('/transactions_history_response', 'App\Messaging\SmsController@create_sms_transaction_history_response')->name('sms.transactions.history.response');
                });
            });
            // Messaging Route



            Route::get('/app/tenant', 'App\ProfileController@tenant')->name('app.tenant');
            Route::get('/app/activeterm', 'App\SessionTermController@activeST')->name('app.activeterm');

            Route::get('/app/color/{id}', 'App\HomeController@get_color')->name('app.app.color');
            Route::get('/downloadSample', 'DownloadCsvSampleController@export')->name('app.downloadSample');

            //School Route
            Route::get('/school', 'App\SchoolController@getInstitution')->name('app.school');
            Route::post('/school/update', 'App\SchoolController@update')->name('app.school.update')->middleware(['can:setup.academics.school.edit']);
            Route::post('/school/changeimage', 'App\SchoolController@change_image')->name('app.school.change_image')->middleware(['can:setup.academics.school.edit']);
            Route::post('/school/color/update/{id}', 'App\SchoolController@updateColorScheme')->name('app.school.updatecolor')->middleware(['can:setup.academics.school.edit']);

            /*
            |--------------------------------------------------------------------------
            |  Subschool routes
            |--------------------------------------------------------------------------
            |
            */
            Route::match(['get', 'post'], '/sub-schools', 'App\SubSchoolController@getSubSchools')->name('app.sub-schools');
            Route::post('/sub-school/create', 'App\SubSchoolController@create')->name('app.sub-school.create')->middleware(['can:setup.academics.school.create']);
            Route::post('/sub-school/update', 'App\SubSchoolController@update')->name('app.sub-school.update')->middleware(['can:setup.academics.school.edit']);
            Route::post('/sub-school/delete/{id}', 'App\SubSchoolController@delete')->name('app.sub-school.delete')->middleware(['can:setup.academics.school.delete']);
            Route::get('/sub-schools/all', 'App\SubSchoolController@getAllSubSchools')->name('app.sub-schools.all');
            Route::get('/sub-school/{id}', 'App\SubSchoolController@getSubSchool')->name('app.sub-school');
            Route::get('/sub-school', 'App\SubSchoolController@getSubSchoolbyId')->name('app.current.sub-school');
            Route::get('/sub-school/manage_status', 'App\SubSchoolController@manage_status')->name('app.sub-school.manage_status')->middleware(['can:setup.academics.school.status']);
            Route::post('/sub-school/changeimage', 'App\SubSchoolController@change_image')->name('app.sub-school.change_image')->middleware(['can:setup.academics.school.edit']);
            Route::get('/app/user/subschools', 'App\SubSchoolController@mySubschool')->name('app.user.subschools');
            Route::post('/app/user/set/subschool', 'App\SubSchoolController@SetSubschool')->name('app.user.set.subschool');




            // position allocation Route
            Route::match(['get', 'post'], 'allocation/position_allocation/{id}', 'App\PositionController@fetchAllPosition')->name('allocation.positions')->middleware(['can:setup.allocation.position_allocation']);
            Route::match(['get', 'post'], 'allocation/delete_position/{id}', 'App\PositionController@deletePosition')->name('allocation.position.delete')->middleware(['can:setup.allocation.position.delete']);
            Route::match(['get', 'post'], '/users/position/staff', 'App\StaffController@get_all_staff')->name('users.position.staff');
            Route::post('/app/positions/create', 'App\PositionController@create')->name('app.positions.create')->middleware(['can:setup.allocation.position.add']);
            Route::post('/app/positions/update', 'App\PositionController@update_position')->name('app.positions.update')->middleware(['can:setup.allocation.position.edit']);
            Route::post('/app/positions/staff/save', 'App\PositionController@updateStaffPosition')->name('app.positions.staff.save')->middleware(['can:setup.allocation.position_allocation']);




            /////setup route
            Route::get('/academics/subschool/setup', 'App\SubSchoolController@getSetupSubSchool')->name('academics.subschool.setup')->middleware(['can:setup.academics.school']);
            Route::get('/academics/subschool/setup/stage/{id}', 'App\SetupController@getStage')->name('academics.subschool.setup.stage');
            Route::post('/setup/stage', 'App\SetupController@nextStage')->name('setup.stage');
            Route::post('/setup/back', 'App\SetupController@goBack')->name('setup.back');
            Route::post('/setup/finish', 'App\SetupController@Finish')->name('setup.finish');
            Route::post('/setup/pending', 'App\SetupController@Pending')->name('setup.pending');
            // Route::get('/setup/approval', 'App\SetupController@approval')->name('setup.approval');
            Route::post('/app/setup/school-license', 'App\SchoolController@updateSchoolLicense')->name('app.setup.school-license');
            Route::get('/tenant/{id}', 'Agent\TenantController@get_tenant_details')->name('tenant.details');




            //School Users Route
            Route::get('/users/password_reset', 'App\UserController@reset_password')->name('users.password_reset')->middleware(['can:setup.user_management.password_reset']);

            //disable 2fa
            Route::get('/users/disable_2fa', 'App\UserController@disable_2fa')->name('users.disable_2fa')->middleware(['can:setup.user_management.password_reset']);

            Route::match(['get', 'post'], '/users/staff', 'App\StaffController@get_staffs')->name('users.staff');
            Route::post('/users/staff/create_staff', 'App\StaffController@create_staff')->name('users.create_staff')->middleware(['can:setup.user_management.staff.create']);
            Route::get('/get-employment-status', 'App\StaffController@employement')->name('users.employement');
            Route::get('/get-teacher-grade', 'App\StaffController@teachers_grades')->name('users.teachers_grades');
            Route::get('/get-specializations', 'App\StaffController@specializations')->name('users.specializations');
            Route::get('/get-qualification', 'App\StaffController@qualification')->name('users.qualifications');
            Route::get('/get-teacher-subjects', 'App\StaffController@teachers_subjects')->name('users.teachers_subjects');


            Route::post('/users/staff/update', 'App\StaffController@update_staff')->name('users.staff.update')->middleware(['can:setup.user_management.staff.edit']);
            Route::post('/users/staff/make_parent', 'App\StaffController@make_staff_parent')->name('users.staff.make_parent');
            Route::post('/users/staff/remove_parent', 'App\StaffController@remove_staff_as_parent')->name('users.staffremove_parent');

            Route::post('/users/parent/create_parent', 'App\GuardianController@create_parent')->name('users.create_parent')->middleware(['can:setup.user_management.parents.create']);
            Route::match(['get', 'post'], '/users/parent', 'App\GuardianController@get_parents')->name('users.parent');
            Route::post('/users/parent/update', 'App\GuardianController@update_parent')->name('users.parent.update')->middleware(['can:setup.user_management.parents.edit']);
            Route::post('/users/parent/delete', 'App\GuardianController@delete_parent')->name('users.parent.delete')->middleware(['can:setup.user_management.parents.create']);

            Route::match(['get', 'post'], '/users/student', 'App\StudentController@get_students')->name('users.student');
            Route::post('/users/student/create_student', 'App\StudentController@create_student')->name('users.create_student')->middleware(['can:setup.users_management.students.create']);
            Route::post('/users/student/update', 'App\StudentController@update_student')->name('users.student.update')->middleware(['can:setup.users_management.students.edit']);
            Route::get('/users/student/physical_challenges', 'App\StudentController@fetch_physical_challenge_data')->name('users.student.physical_challenges')->middleware(['can:setup.users_management.students.edit']);

            Route::match(['get', 'post'], '/users/statistics', 'App\UserController@get_stat')->name('users.statistics');


            //Session Routes
            Route::get('/session/manage_status', 'App\SessionController@manage_status')->name('session.manage_status');
            Route::get('/session/get_agent_session', 'App\SessionController@get_agent_sessions')->name('session.get_agent_sessions');
            Route::post('/session/create', 'App\SessionController@create')->name('session.create');

            //Session and Term Routes
            Route::match(['get', 'post'], '/session/', 'App\SessionTermController@getSession')->name('app.sessions');
            Route::get('/session/active', 'App\SessionTermController@getActiveSession')->name('app.sessions.active');
            Route::match(['get', 'post'], '/term/', 'App\SessionTermController@getTerm')->name('app.terms');
            Route::match(['get', 'post'], '/sessionterm/', 'App\SessionTermController@getSessionTerm')->name('app.sessionterm');
            Route::post('/sessionterm/create', 'App\SessionTermController@create')->name('sessionterm.add')->middleware(['can:setup.academics.session-week-term.add-session-term']);
            Route::get('/sessionterm/manage_status', 'App\SessionTermController@manage_status')->name('sessionterm.manage_status')->middleware(['can:setup.academics.session-week-term.edit-session-term']);
            Route::match(['get', 'post'], '/sessionterm/subschool/', 'App\SessionTermController@getSubSchSesTerm')->name('sessionterm.subschool');
            Route::get('/sessionterm/active', 'App\SessionTermController@activeST')->name('sessionterm.active');
            Route::get('/sessionterm/get/all-ses-term', 'App\SessionTermController@getAllSesTerm')->name('sessionterm.get.all-ses-term');
            Route::get('/session/get/', 'App\SessionTermController@get_session')->name('sessionterm.get_session');
            Route::get('/term/get/{id}', 'App\SessionTermController@get_term')->name('sessionterm.get_term');
            Route::get('/session_for_combined_subscription/get/', 'App\SessionTermController@get_session_for_combined_subscription')->name('sessionterm.get_session_for_combined_subscription');
            Route::get('/getNextTerm', 'App\SessionTermController@getNextTerm')->name('session.getNextTerm');
            Route::match(['get', 'post'], '/getNewTerm/', 'App\SessionTermController@getNewTerm')->name('app.get.new.term');
            Route::post('/import_subscription/import_previous_subscription', 'SubscriptionController@import_previous_subscription')->name('app.subscription.import_previous_subscription');
            // Route::post('/holiday/create', 'App\SessionTermController@create_holiday')->name('holiday.create')->middleware(['can:setup.academics.session-week-term.add-session-term']);

            Route::post('/holiday/create', [SessionTermController::class, 'create_holiday'])->name('holiday.create')->middleware(['can:setup.academics.session-week-term.add-session-term']);
            Route::get('/holiday/get', [SessionTermController::class, 'get_holiday'])->name('holiday.get')->middleware(['can:setup.academics.session-week-term.add-session-term']);
            Route::get('/holiday/delete', [SessionTermController::class, 'delete_holiday'])->name('holiday.delete')->middleware(['can:setup.academics.session-week-term.add-session-term']);

            // Route::get('/sessionterm/get/all-ses-term', 'App\SessionTermController@getStaffClass')->name('sessionterm.get.all-classes');




            // Week Term Routes
            Route::get('/app/activeweek', 'App\WeekTermController@activeWeek')->name('app.activeweek');
            Route::get('/weekterm', 'App\WeekTermController@getTermWeek')->name('app.weekterm');
            Route::post('/weekterm/save/{id}', 'App\WeekTermController@saveWeek')->name('weekterm.update');
            Route::post('/weekterm/autosave/{id}', 'App\WeekTermController@autoSaveWeek')->name('weekterm.autosave')->middleware(['can:setup.academics.session-week-term.generate-weeks']);

            //profile route
            Route::get('/app/getuser/{id}', 'App\ProfileController@getUser')->name('app.getUser');
            Route::post('/app/UpdateUser', 'App\ProfileController@updateUser')->name('app.user.update');
            Route::post('/app/change_password', 'App\ProfileController@change_password')->name('app.change_password');
            Route::post('/user/changeimage', 'App\ProfileController@change_image')->name('app.profile.change_image');




            //  Allocation Routes
            Route::match(['get', 'post'], 'allocation/get_subject_teacher', 'App\SubjectTeacherController@subj_tch')->name('allocation.get_subject_teacher');
            Route::match(['get', 'post'], 'allocation/class_description/{id}', 'App\SubjectTeacherController@getClassDesc')->name('allocation.class_description');
            Route::post('/allocation/subjectteacher/saveSubjAllocation', 'App\SubjectTeacherController@saveSubAllocation')->name('allocation.subjectteacher.saveSubjAllocation')->middleware(['can:setup.allocation.subject_teacher.create']);
            Route::post('/allocation/subjectteacher/deleteSubjAllocation', 'App\SubjectTeacherController@delete_Subject_allocation')->name('allocation.subjectteacher.deleteSubjAllocation')->middleware(['can:setup.allocation.subject_teacher.create']);
            Route::match(['get', 'post'], 'allocation/get_class_teacher/{id}', 'App\ClassTeacherController@get_class_teacher')->name('allocation.get_class_teacher');
            Route::post('/allocation/classteacher/saveClassTeacherAllocation', 'App\ClassTeacherController@saveClassTchAllocation')->name('allocation.classteacher.saveClassTeacherAllocation')->middleware(['can:setup.allocation.class_teacher.create']);
            Route::post('/allocation/classteacher/deleteClassTeacherAllocation', 'App\ClassTeacherController@deleteClassTchAllocation')->name('allocation.classteacher.deleteClassTeacherAllocation')->middleware(['can:setup.allocation.class_teacher.create']);


            /*
            |--------------------------------------------------------------------------
            |  Subscription routes
            |--------------------------------------------------------------------------
            |
            */
            Route::post('/subscription/create', 'SubscriptionController@create')->name('app.subscription.create');
            Route::post('/subscription/delete_subscription/{id}', 'SubscriptionController@deleteSubscription')->name('app.subscription.delete_subscription');
            Route::post('/subscription/createMultipleSubscription', 'SubscriptionController@createMultipleSubscription')->name('app.subscription.createMultipleSubscription');
            Route::post('/subscription/changeplan', 'SubscriptionController@change_plan')->name('app.subscription.changeplan');
            Route::post('/subscription/upgradeplan', 'SubscriptionController@upgrade_plan')->name('app.subscription.upgradeplan');
            Route::post('/subscription/revertplan', 'SubscriptionController@revert_plan')->name('app.subscription.revertplan');
            Route::get('/subscription/subschool/get/', 'SubscriptionController@get_subscription')->name('app.subscription.get');
            Route::get('/subscription/subschool/get/registered_students', 'SubscriptionController@get_registered_students')->name('app.subscription.get.registered_students');
            Route::get('/subscription/subschool/active', 'SubscriptionController@get_active_subscription')->name('app.subscription.active');
            Route::get('/subscription/selectedsubschool/active/{id}', 'SubscriptionController@get_subschool_active_sub')->name('app.selectedsubscription.active');
            Route::post('/subscription_transaction/create/', 'SubscriptionController@create_transaction')->name('app.subscription_transaction.create');
            Route::post('/subscription_transaction/process_discount', 'SubscriptionController@process_100_percent_discount')->name('subscription_transaction.process_discount');
            Route::get('/subscription_transaction/response', 'SubscriptionController@transaction_response')->name('app.subscription_transaction.response');
            Route::get('/subscription_transaction/subschool/get/', 'SubscriptionController@get_transaction')->name('app.subscription_transaction.get');
            Route::get('/subscription_transaction/subscription/get/{id}', 'SubscriptionController@get_subscription_transaction')->name('app.transaction.get');
            Route::get('/subscription_transaction/check/status', 'SubscriptionController@check_status')->name('app.transaction.check.status');
            Route::post('/subscription/getSessTerm', 'SubscriptionController@get_session_term')->name('app.subscription.getSessTerm');
            Route::post('/subscription_transaction/subscription/receipt', 'SubscriptionController@get_subscription_transaction_receipt')->name('app.transaction.subscription.receipt');
            Route::get('/subscription/check/{session_term?}', 'SubscriptionController@check_school_subscription')->name('app.subscription.check');
            Route::get('/subscriptionAccountDetails', 'SubscriptionController@subscription_account_details')->name('subscriptionAccountDetails');



            Route::post('/excel/students', 'DownloadCsvSampleController@export_students')->name('get_excel.students');
            Route::post('/upload/students', 'DownloadCsvSampleController@upload_students')->name('upload_excel.students')->middleware(['can:setup.users_management.students.create']);
            Route::post('/excel/staff', 'DownloadCsvSampleController@export_staff')->name('get_excel.staff');
            Route::post('/upload/staff', 'DownloadCsvSampleController@upload_staff')->name('upload_excel.staff')->middleware(['can:setup.user_management.staff.create']);
            Route::post('/excel/parents', 'DownloadCsvSampleController@export_parents')->name('get_excel.parents');
            Route::post('/upload/parents', 'DownloadCsvSampleController@upload_parents')->name('upload_excel.parents')->middleware(['can:setup.user_management.parents.create']);

            // Download Norminal Role
            Route::match(['get', 'post'], '/excel/staffs_print', 'DownloadCsvSampleController@get_staffs_print')->name('excel.get_staffs_print');




            //////list of client modules
            Route::match(['get', 'post'], '/app/client/modules', 'App\SchoolController@clientModules')->name('app.client.modules');



            /**************
             * ALC route begin
             */
            Route::get('/app/all/roles', 'App\ALC\RoleController@getRoles')->name('app.all.roles');
            Route::get('/app/default-role-perm', 'App\ALC\RoleController@defaultRolePerm')->name('app.default-role-perm');
            Route::get('/app/role/permissions/{id}', 'App\ALC\RoleController@getRolePermissions')->name('app.role.permissions');
            Route::get('/app/role/get/perm/{id}', 'App\ALC\RoleController@getAttachedRole')->name('app.role.get.attach');
            Route::post('/app/attach/perm/torole/{id}', 'App\ALC\RoleController@saveAttachedRole')->name('app.attach.perm.torole');
            Route::post('/app/create/role', 'App\ALC\RoleController@createRole')->name('app.create.role');
            Route::post('/app/search/user', 'App\ALC\RoleController@searchUser')->name('app.search.user');
            Route::get('/app/user/permissions/{id}', 'App\ALC\RoleController@getUserPermissions')->name('app.user.permissions');
            Route::get('/app/user/get/perm/{id}', 'App\ALC\RoleController@getAttachedUser')->name('app.user.get.attach');
            Route::post('/app/attach/perm/touser/{id}', 'App\ALC\RoleController@saveAttachedUser')->name('app.attach.perm.touser');
            Route::get('/app/all/user/roles/{id}', 'App\ALC\RoleController@getUserRoles')->name('app.all.user.roles');
            Route::post('/app/attach/role/touser/{id}', 'App\ALC\RoleController@saveRoleAttachedUser')->name('app.attach.role.touser');
            /*
          *End of route
          ***************/


            //get active subscription
            Route::get('/subscription/active/get', 'SubscriptionController@activeSubscription')->name('app.get.active.subscription');


            /*******
              my ward route
             */
            Route::get('/myward/get', 'App\MyWard\MyWardController@getMyWard')->name('myward.get');
            Route::post('/myward/login_as/{id}', 'App\MyWard\MyWardController@loginAs')->name('myward.login.as');

            /*
          *End of my ward route
          *****/

            Route::match(['get', 'post'], '/e-resources/get-e-resources', 'App\EResources\EResourcesController@getEResources')->name('app.get-e-resource');
            Route::get('/e-resources/student/subject', 'App\EResources\EResourcesController@getStudentSubjects')->name('e-resource.get.student.subjects');
            Route::match(['get', 'post'], '/e-resources/get-student-e-resources', 'App\EResources\EResourcesController@getStudentEResources')->name('app.get-student-e-resource');


            /***
             * Dashboard Route
             */
            Route::get('/dashboard/admin/data', 'App\DashboardController@adminData')->name('dashboard.admin.data');
            Route::get('/dashboard/staff/data', 'App\DashboardController@staffData')->name('dashboard.staff.data');
            Route::post('/dashboard/admin/search-student', 'App\DashboardController@adminSearchStudent')->name('dashboard.admin.search-student');
            Route::get('/dashboard/student/data', 'App\DashboardController@studentData')->name('dashboard.student.data');
            Route::get('/dashboard/parent/data', 'App\DashboardController@parentData')->name('dashboard.parent.data');
            Route::post('/logged_in_user', "App\LoginCountController@loggedInUser")->name('app.logged_in_user');
            Route::post('/dashboard/staff/class_data', 'App\DashboardController@staffClassData')->name('dashboard.staff.class_data');
            Route::get('/dashboard/staff/subject_allocation', 'App\DashboardController@subjectAllocation')->name('dashboard.staff.subject_allocation');
            Route::get('/dashboard/staff/subject_data/{id}', 'App\DashboardController@ClassSubjectAllocation')->name('dashboard.staff.class_subject_allocation');
            Route::post('/report/overview/classSubjectAllocation', 'App\DashboardController@ClassSubjectAllocation')->name('app.admission.report.overview.classSubjectAllocation');
            Route::post('/dashboard/staff/studentPerformanceChart', 'App\DashboardController@studentPerformanceChart')->name('dashboard.staff.studentPerformanceChart');
            Route::post('/dashboard/staff/classTeacher', 'App\DashboardController@classTeacherRole')->name('dashboard.staff.classTeacherRole');
            Route::post('/dashboard/staff/subjectTeacher', 'App\DashboardController@subjectTeacherRole')->name('dashboard.staff.subjectTeacherRole');
            Route::post('/dashboard/parent/activeTerm', 'App\DashboardController@ActiveTerm')->name('dashboard.parent.ActiveTerm');
            Route::get('/dashboard/admin/subSchool', 'App\DashboardController@subSchool')->name('dashboard.admin.subSchool');


            /*
            |----------------------------------------------------
            |   Quiz Routes
            |----------------------------------------------------
            */
            Route::group(['prefix' => '/quiz'], function () {

                Route::get('/', 'App\Quiz\QuizController@quiz')->name('quiz')->middleware(['setup.stage']);
                Route::get('/check_expired_quiz_date', 'App\Quiz\QuizController@check_expired_quiz_date')->name('quiz.check_expired_quiz_date')->middleware(['setup.stage']);

                ////library route
                Route::get('/admin/library', 'App\Quiz\QuizController@library')->name('quiz.admin.library')->middleware('is_school_subscribed');
                Route::post('/admin/submit_pending', 'App\Quiz\QuizController@submit_faulty_quiz_scores')->name('quiz.admin.submit_pending');
                Route::post('/admin/all/quizzes', 'App\Quiz\QuizController@allQuiz')->name('quiz.admin.quizzes');
                Route::get('admin/get/quiz/{id}', 'App\Quiz\QuizController@getQuiz')->name('quiz.admin.quiz');
                Route::get('admin/get/quiz/question/{id}', 'App\Quiz\QuizController@getQuestions')->name('quiz.admin.quiz.question');
                Route::get('admin/quiz/question/delete', 'App\Quiz\QuizController@deleteQuestion')->name('quiz.admin.quiz.question.delete');
                Route::post('admin/quiz/unchecked_question/delete', 'App\Quiz\QuizController@deleteUncheckedQuestion')->name('quiz.admin.quiz.unchecked.question.delete');
                Route::get('/admin/quiz/manage_status', 'App\Quiz\QuizController@manage_status')->name('quiz.admin.quiz.manage_status');
                Route::post('/admin/quiz/scores/delete', 'App\Quiz\QuizController@clear_student_quiz_score')->name('quiz.admin.score.delete');
                Route::post('/admin/quiz/all_scores/delete', 'App\Quiz\QuizController@clear_all_quiz_score')->name('quiz.admin.all_scores.delete');
                Route::post('/admin/get/stats', 'App\Quiz\QuizController@Stats')->name('quiz.admin.quizzes.stats');

                //create quiz route
                Route::get('/admin/create', 'App\Quiz\CreateQuizController@QuizIndex')->name('quiz.admin.create');
                Route::post('/admin/createQuiz', 'App\Quiz\CreateQuizController@createQuiz')->name('quiz.admin.create.post');
                Route::post('/admin/updateQuiz', 'App\Quiz\CreateQuizController@updateQuiz')->name('quiz.admin.update.post');
                Route::post('/admin/createQuizQuestion', 'App\Quiz\CreateQuizController@createQuizQuestion')->name('quiz.admin.createquizquestion.post');
                Route::post('/admin/updateQuizQuestion', 'App\Quiz\CreateQuizController@updateQuizQuestion')->name('quiz.admin.updatequizquestion.post');
                Route::get('/admin/all/classes', 'App\Quiz\CreateQuizController@getAllClassTeacherClasses')->name('quiz.admin.get.classes');
                Route::get('/admin/all/admissions', 'App\Quiz\CreateQuizController@getAllAdmissions')->name('quiz.admin.get.admissions');
                Route::get('/admin/all/categories', 'App\Quiz\CreateQuizController@getAllCategories')->name('quiz.admin.get.categories');
                Route::post('/admin/all/getSubject', 'App\Quiz\CreateQuizController@getSubject')->name('quiz.admin.get.subject');
                Route::get('/admin/all/roles', 'App\Quiz\CreateQuizController@getRoles')->name('quiz.admin.get.roles');
                Route::get('admin/get/import_quiz/quiz_id/appl_to', 'App\Quiz\CreateQuizController@importQuiz')->name('quiz.admin.import.quiz');
                Route::get('admin/get/import_questions/quiz_id/appl_to', 'App\Quiz\CreateQuizController@getQuestions')->name('quiz.admin.import.questions');
                Route::get('admin/get/import_all_questions/quiz_id/appl_to', 'App\Quiz\CreateQuizController@getAllQuestions')->name('quiz.admin.import.all.questions');
                Route::get('admin/get/get_imported_questions/quiz_id/appl_to', 'App\Quiz\CreateQuizController@getImportedQuestions')->name('quiz.admin.get.import.questions');
                Route::post('/admin/importQuizQuestion', 'App\Quiz\CreateQuizController@importQuizQuestion')->name('quiz.admin.importQuizQuestion.post');

                Route::get('/admin/quiz-styles', 'App\Quiz\CreateQuizController@getQuizStyles')->name('quiz.admin.quiz_styles');
                Route::get('/admin/download-template', 'App\Quiz\CreateQuizController@downloadQuizQuestionsInExcelFormat')->name('quiz.admin.download_template');
                Route::post('/admin/upload-questions', 'App\Quiz\CreateQuizController@uploadQuizQuestionsInExcelFormat')->name('quiz.admin.upload_questions');


                //quiz settings route
                Route::get('/admin/settings', 'App\Quiz\QuizSettingsController@QuizSettingsIndex')->name('quiz.admin.settings')->middleware('is_school_subscribed');
                Route::post('/admin/settings/add-category', 'App\Quiz\QuizSettingsController@AddCategory')->name('quiz.admin.settings.add.category');
                Route::post('/admin/settings/edit-category', 'App\Quiz\QuizSettingsController@EditCategory')->name('quiz.admin.settings.edit.category');
                Route::get('/admin/settings/get-category', 'App\Quiz\QuizSettingsController@GetCategory')->name('quiz.admin.settings.get.category');
                Route::get('/admin/settings/seed-settings', 'App\Quiz\QuizSettingsController@seedQuizSetup')->name('quiz.admin.settings.seed.settings');
                Route::get('/admin/settings/seed-ratings', 'App\Quiz\QuizSettingsController@seedQuizRating')->name('quiz.admin.settings.seed.ratings');
                Route::get('/admin/category/manage_status', 'App\Quiz\QuizSettingsController@manage_cat_status')->name('quiz.admin.settings.category.manage_status');
                Route::get('/admin/category/delete', 'App\Quiz\QuizSettingsController@deleteCat')->name('quiz.admin.settings.category.delete');

                Route::get('/admin/settings/get-style', 'App\Quiz\QuizSettingsController@GetStyle')->name('quiz.admin.settings.get.style');
                Route::get('/admin/style/manage_status', 'App\Quiz\QuizSettingsController@manage_style_status')->name('quiz.admin.settings.style.manage_status');



                Route::get('/admin/manage/{id}', 'App\Quiz\QuizController@manageQuiz')->name('quiz.admin.manage');
                Route::get('/admin/report/{id}/{sess_term}', 'App\Quiz\QuizController@report')->name('quiz.admin.report')->middleware('is_school_subscribed');
                Route::post('/admin/report/export', 'App\Quiz\QuizController@exportReport')->name('quiz.admin.export');
                Route::get('/admin/report/score-breakdown/{quiz}/{id}', 'App\Quiz\QuizController@score_breakdown')->name('quiz.admin.report.score-breakdown');
                Route::post('/admin/report/score-breakdown/print', 'App\Quiz\QuizController@print_breakdown')->name('quiz.admin.report.score-breakdown.print');
                Route::post('/admin/report/export_score/subjects', 'App\Quiz\QuizController@fetch_subjects')->name('quiz.admin.report.export_score.subjects');
                Route::post('/admin/report/export_score', 'App\Quiz\QuizController@export_quiz_score')->name('quiz.admin.report.export_score');


                Route::get('/client/attempt/{id}', 'App\Quiz\QuizController@attempt')->name('quiz.student.attempt');
                Route::get('/client/started/{id}', 'App\Quiz\QuizController@started')->name('quiz.student.started');
                Route::post('/client/saveAnswer', 'App\Quiz\QuizController@saveAnswer')->name('quiz.student.saveAnswer');
                Route::post('/client/saveTIme', 'App\Quiz\QuizController@saveTIme')->name('quiz.student.saveTIme');
                Route::post('/client/endExam', 'App\Quiz\QuizController@endExam')->name('quiz.student.endExam');
                Route::get('/client/show-report/{quiz_id}/{user_id}', 'App\Quiz\QuizController@show_report')->name('quiz.student.show-report');
                Route::get('/client/started/getquiz/{id}', 'App\Quiz\QuizController@quizForQuizStarted')->name('quiz.student.started.getquiz');

                //quiz list route
                Route::get('/quiz-list', 'App\Quiz\QuizListController@QuizListIndex')->name('quiz.admin.quiz-list')->middleware('is_school_subscribed');
                Route::get('/get-new-quiz', 'App\Quiz\QuizListController@getNewQuiz')->name('quiz.admin.get-new-quiz');
                Route::post('/get-new-quizzes', 'App\Quiz\QuizListController@getNewQuizzes')->name('quiz.admin.get-new-quizzes');
                Route::post('/get-quiz-history', 'App\Quiz\QuizListController@getQuizHistory')->name('quiz.admin.get-quiz-history');

                //quiz rating route
                Route::get('/rating/category/get', 'App\Quiz\RateQuizController@GetRatingCat')->name('quiz.get.rating.category');
                Route::match(['get', 'post'], '/save/quiz/rating', 'App\Quiz\RateQuizController@SaveStudentRating')->name('quiz.save.rating');

                //quiz report analytics
                Route::get('/report/analytics/{id}', 'App\Quiz\QuizReportController@Analytics')->name('quiz.analytics');
                Route::post('/report/analytics/get_score', 'App\Quiz\QuizReportController@get_score_analytics')->name('quiz.analytics.get_score');
            });


            /*
            |------------------------------------------
            |   Homework Routes
            |------------------------------------------
            */
            Route::group(['prefix' => '/homework'], function () {

                Route::get('/', 'App\HomeWork\HomeWorkController@HomeWork')->name('homework');

                //homework settings
                Route::get('/admin/settings', 'App\HomeWork\HomeworkSettingsController@HomeworkSettingsIndex')->name('homework.admin.settings')->middleware('is_school_subscribed');
                Route::get('/admin/settings/get-category', 'App\HomeWork\HomeworkSettingsController@GetCategory')->name('homework.admin.settings.get.category');
                Route::get('/admin/settings/seed-settings', 'App\HomeWork\HomeworkSettingsController@seedHomeworkCategories')->name('homework.admin.seed.settings');
                Route::post('/admin/settings/add-category', 'App\HomeWork\HomeworkSettingsController@AddCategory')->name('homework.admin.settings.add.category');
                Route::post('/admin/settings/edit-category', 'App\HomeWork\HomeworkSettingsController@EditCategory')->name('homework.admin.settings.edit.category');
                Route::get('/admin/category/manage_status', 'App\HomeWork\HomeworkSettingsController@manage_cat_status')->name('homework.admin.settings.category.manage_status');
                Route::get('/admin/category/delete', 'App\HomeWork\HomeworkSettingsController@deleteCat')->name('homework.admin.settings.category.delete');

                //homework bank
                Route::get('/admin/bank', 'App\HomeWork\HomeWorkController@bank')->name('homework.admin.bank')->middleware('is_school_subscribed');
                Route::post('/admin/all/homework', 'App\HomeWork\HomeWorkController@allHomework')->name('homework.admin.get.homeworks');

                //create homework
                Route::get('/admin/all/admissions', 'App\HomeWork\HomeWorkController@getAllAdmissions')->name('homework.admin.get.admissions');
                Route::get('/admin/all/classes', 'App\HomeWork\HomeWorkController@getAllClassTeacherClasses')->name('homework.admin.get.classes');
                Route::get('/admin/all/roles', 'App\HomeWork\HomeWorkController@getRoles')->name('homework.admin.get.roles');
                Route::post('/admin/create-homework', 'App\HomeWork\HomeWorkController@createHomework')->name('homework.admin.create.homework');

                //update homework
                Route::post('/admin/update-homework', 'App\HomeWork\HomeWorkController@updateHomework')->name('homework.admin.update.homework');

                //manage homework
                Route::get('/admin/manage/{id}', 'App\HomeWork\ManageHomeworkController@manageHomework')->name('homework.admin.manage');
                Route::get('admin/get/homework/{id}', 'App\HomeWork\ManageHomeworkController@getHomework')->name('homework.admin.homework');
                Route::get('admin/get/homework/question/{id}', 'App\HomeWork\ManageHomeworkController@getQuestions')->name('homework.admin.homework.question');
                Route::get('/admin/homework/manage_status', 'App\HomeWork\ManageHomeworkController@manage_status')->name('homework.admin.manage_status');

                //manage questions
                Route::post('/admin/create-question', 'App\HomeWork\ManageHomeworkController@createHomeworkQuestion')->name('homework.admin.create.question');
                Route::post('/admin/update-question', 'App\HomeWork\ManageHomeworkController@updateHomeworkQuestion')->name('homework.admin.update.question');
                Route::get('admin/question/delete', 'App\HomeWork\ManageHomeworkController@deleteQuestion')->name('homework.admin.question.delete');

                //homework list route
                Route::get('/homework-list', 'App\HomeWork\HomeworkListController@HomeworkListIndex')->name('homework.homework-list')->middleware('is_school_subscribed');
                Route::post('/get-new-homeworks', 'App\HomeWork\HomeworkListController@getNewHomeworks')->name('homework.admin.get-new-homeworks');
                Route::post('/get-homework-history', 'App\HomeWork\HomeworkListController@getHomeworkHistory')->name('homework.admin.get-homework-history');

                //attempt homework
                Route::get('/client/attempt/{id}', 'App\HomeWork\AttemptHomeworkController@attempt')->name('homework.client.attempt');
                Route::get('/client/started/{id}', 'App\HomeWork\AttemptHomeworkController@started')->name('homework.student.started');
                Route::get('/client/get-answer/{id}', 'App\HomeWork\AttemptHomeworkController@getAnswer')->name('homework.student.get.answer');

                //save answer
                Route::post('/client/saveAnswer', 'App\HomeWork\AttemptHomeworkController@saveAnswer')->name('homework.student.saveAnswer');
                Route::get('/client/started/get-homework/{id}', 'App\HomeWork\AttemptHomeworkController@HomeworkForHomeworkStarted')->name('homework.student.started.gethomework');


                //assess homework
                Route::get('/admin/assess/{id}', 'App\HomeWork\AssessHomeworkController@assessHomeworkIndex')->name('homework.admin.assess');
                Route::get('/admin/assess/user/{id}/{h_id}', 'App\HomeWork\AssessHomeworkController@assessHomework')->name('homework.assess.user');
                Route::post('/admin/assess/user/save-score', 'App\HomeWork\AssessHomeworkController@saveScore')->name('homework.assess.save.score');

                //homework rating route
                Route::get('/rating/category/get', 'App\HomeWork\HomeworkReportController@GetRatingCat')->name('homework.get.rating.category');
                Route::match(['get', 'post'], '/save/homework/rating', 'App\HomeWork\HomeworkReportController@SaveStudentRating')->name('homework.save.rating');

                //homework report
                Route::get('/client/show-report/{user_id}/{h_id}', 'App\HomeWork\HomeworkReportController@show_report')->name('homework.show-report');
                Route::get('/admin/report/score-breakdown/{homework}/{id}', 'App\HomeWork\HomeworkReportController@score_breakdown')->name('homework.admin.report.score-breakdown');
                Route::get('/admin/report/{id}', 'App\HomeWork\HomeworkReportController@HomeworkReportIndex')->name('homework.admin.report.index');

                //homework stats
                Route::post('/admin/get/stats', 'App\HomeWork\HomeworkController@Stats')->name('homework.admin.stats');

                //homework notification
                Route::get('/get-new-homework', 'App\HomeWork\HomeworkListController@getNewHomework')->name('homework.admin.get-new-homework');

                //export to result
                Route::get('/admin/export/report/{id}', 'App\HomeWork\HomeworkReportController@HomeworkExportReport')->name('homework.admin.export.report.index');
                Route::post('/admin/report/export_score', 'App\HomeWork\HomeworkReportController@export_homework_score')->name('homework.admin.report.export_score');
            });

            /*
            |----------------------------------------------------
            |    Transfer Routes
            |----------------------------------------------------
            */
            Route::group(['prefix' => '/transfer'], function () {
                //for student transfers
                Route::get('/admin/student/transfer-to-list', 'App\Transfer\StudentTransferController@AdminTransferToIndex')->name('transfer.admin.index');
                Route::get('/admin/student/transfer-from-list', 'App\Transfer\StudentTransferController@AdminTransferFromIndex')->name('transfer.admin.from.index');

                Route::get('/student/transfer-list', 'App\Transfer\StudentTransferController@TransferIndex')->name('transfer.student.index');
                Route::get('/student/transfer-instruction', 'App\Transfer\StudentTransferController@TransferInstruction')->name('transfer.student.instruction');
                Route::get('/student/transfer-application', 'App\Transfer\StudentTransferController@TransferApplication')->name('transfer.student.application');
                Route::get('/student/student-information', 'App\Transfer\StudentTransferController@StudentInformation')->name('transfer.student.info');
                Route::get('/student/student-approved-form', 'App\Transfer\StudentTransferController@ApprovedTransfer')->name('transfer.student.approved.form');

                //for staff transfers
                Route::get('/admin/staff/transfer-to-list', 'App\Transfer\StaffTransferController@AdminTransferToIndex')->name('transfer.admin.staff.index');
                Route::get('/admin/staff/transfer-from-list', 'App\Transfer\StaffTransferController@AdminTransferFromIndex')->name('transfer.admin.staff.from.index');

                Route::get('/staff/transfer-list', 'App\Transfer\StaffTransferController@TransferIndex')->name('transfer.staff.index');
                Route::get('/staff/transfer-instruction', 'App\Transfer\StaffTransferController@TransferInstruction')->name('transfer.staff.instruction');
                Route::get('/staff/transfer-application', 'App\Transfer\StaffTransferController@TransferApplication')->name('transfer.staff.application');
                Route::get('/staff/staff-information', 'App\Transfer\StaffTransferController@StaffInformation')->name('transfer.staff.info');
                Route::get('/staff/staff-approved-form', 'App\Transfer\StaffTransferController@ApprovedTransfer')->name('transfer.staff.approved.form');
            });

            /*
            |----------------------------------------------------
            |    Transfer Routes
            |----------------------------------------------------
            */
            Route::group(['prefix' => '/transport'], function () {
                //for student transfers
                Route::get('/admin/setup', 'App\Transport\SetupController@showPage')->name('transport.admin.setup.index');
                Route::get('/admin/setup/trip', 'App\Transport\SetupController@showTripPage')->name('transport.admin.setup.trip');
                Route::get('/admin/schedule', 'App\Transport\ScheduleController@showSchedulePage')->name('transport.admin.schedule');
                Route::get('/admin/overview', 'App\Transport\OverviewController@showOverviewePage')->name('transport.admin.overview');
            });

            /*
            |--------------------------------------------------------------------------
            | Vendor Routes
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/vendor'], function () {
                Route::post('/create', 'App\Vendor\VendorController@create_vendor')->name('vendor.create');
                Route::post('/fetch', 'App\Vendor\VendorController@fetch_vendors')->name('vendor.fetch');
                Route::post('/update', 'App\Vendor\VendorController@update_vendor')->name('vendor.update');
                Route::post('/delete', 'App\Vendor\VendorController@delete_vendor')->name('vendor.delete');
                Route::get('/transactions/index/{id}', 'App\Vendor\VendorController@vendor_transaction_index')->name('vendor.transactions.index');
                Route::post('/transactions/fetch', 'App\Vendor\VendorController@fetch_vendor_transaction')->name('vendor.transactions.fetch');
                Route::post('/transactions/statistics', 'App\Vendor\VendorController@fetch_vendor_transaction_stats')->name('vendor.transactions.statistics');
            });
            // End of Vendor Route

            /*
            |--------------------------------------------------------------------------
            | Finance Routes
            |--------------------------------------------------------------------------
            |
            */
            Route::group(['prefix' => '/finance'], function () {
                Route::post('/chart-of-account/fetch', 'App\Finance\ChartOfAccountController@fetch_chart')->name('finance.chart-of-account.fetch');
                Route::post('/chart-of-account/create', 'App\Finance\ChartOfAccountController@create_chart')->name('finance.chart-of-account.create');
                Route::post('/chart-of-account/edit', 'App\Finance\ChartOfAccountController@update_chart')->name('finance.chart-of-account.edit');
                Route::post('/chart-of-account/delete', 'App\Finance\ChartOfAccountController@delete_chart')->name('finance.chart-of-account.delete');

                Route::post('/transactions/vendors', 'App\Finance\VoucherController@fetch_vendors')->name('finance.transactions.vendors');
                Route::post('/transactions/chart-of-account', 'App\Finance\VoucherController@fetch_chart_of_account')->name('finance.transactions.chart-of-account');
                Route::post('/transactions/create_voucher', 'App\Finance\VoucherController@create_voucher')->name('finance.transactions.create_voucher');
                Route::post('/transactions/fetch', 'App\Finance\VoucherController@fetch_vouchers')->name('finance.transactions.fetch');
                Route::post('/transactions/edit_voucher', 'App\Finance\VoucherController@update_voucher')->name('finance.transactions.edit_voucher');
                Route::post('/transactions/delete_voucher', 'App\Finance\VoucherController@delete_voucher')->name('finance.transactions.delete_voucher');
                Route::post('/transactions/pay', 'App\Finance\VoucherController@make_payment')->name('finance.transactions.pay');
                Route::post('/transactions/history', 'App\Finance\VoucherController@view_payment_history')->name('finance.transactions.history');
                Route::post('/transactions/history/delete', 'App\Finance\VoucherController@delete_payment_history')->name('finance.transactions.history.delete');
                Route::post('/transactions/approval/fetch', 'App\Finance\VoucherController@fetch_vouchers_for_approval')->name('finance.transactions.approval.fetch');
                Route::get('/transactions/approval/change_status', 'App\Finance\VoucherController@change_voucher_status')->name('finance.transactions.change_status');
                Route::post('/transactions/statistics', 'App\Finance\VoucherController@get_voucher_statistics')->name('finance.transactions.statistics');

                Route::post('/bills/create', 'App\Finance\VoucherBillController@create_bill')->name('finance.bills.create');
                Route::post('/bills/fetch', 'App\Finance\VoucherBillController@fetch_bill')->name('finance.bills.fetch');
                Route::post('/bills/edit', 'App\Finance\VoucherBillController@update_bill')->name('finance.bills.edit');
                Route::post('/bills/delete', 'App\Finance\VoucherBillController@delete_bill')->name('finance.bills.delete');

                Route::post('/account_statement/fetch', 'App\Finance\AccountStatementController@fetch_account_statement')->name('finance.account_statement.fetch');
            });
            // End of Finance Route

            /*
                |----------------------------------------------------
                |   WEMA LOANAPPLICATION ROUTE
                |----------------------------------------------------
            */
            Route::group(['prefix' => '/wema/loans'], function () {
                Route::get('/', 'App\LoanApplicationController@index')->name('wema.loanapp.index');
                Route::get('/apply', 'App\LoanApplicationController@application_index')->name('wema.loanapp.apply');
                Route::get('/success', 'App\LoanApplicationController@success_index')->name('wema.loanapp.success');
                Route::post('/submit_application', 'App\LoanApplicationController@submit_application')->name('wema.loanapp.submit_application');
            });
            // end WEMA LOANAPPLICATION route

            /*
            |----------------------------------------------------
            |   OGSERA Routes
            |----------------------------------------------------
            */
            Route::group(['prefix' => '/ogsera'], function () {
                // Route::get('/learners', 'OgmoestController@learners_index')->name('ogsera.learners.index');
                Route::get('/learners/lin', 'OgmoestController@lin_generation_index')->name('ogsera.learners.index');
                Route::post('/learners/get_lin_student', 'OgmoestController@get_lin_student')->name('ogsera.lin.get_student');
                Route::post('/learners/request_lin', 'OgmoestController@request_lin')->name('ogsera.lin.request_lin');
                Route::post('/learners/setwebhook/{school_code}', 'OgmoestController@setWebhook')->name('ogsera.lin.setwebhook');
                Route::get('/learners/generate_id', 'OgmoestController@generate_learner_id')->name('ogsera.learners.generate_id');
                Route::get('/registration/sync', 'OgmoestController@registration_index')->name('ogsera.registration.sync');
                Route::get('/certificate/create_entry/{code}/{sess_term}', 'OgmoestController@create_entry')->name('ogsera.create_entry');
                Route::get('/certificate/download', 'OgmoestController@certificate_download')->name('ogsera.certificate_download');
                Route::post('/learners/fetch', 'OgmoestController@get_ogsera_learners')->name('ogsera.learners.fetch');
                Route::get('/subject_mapping', 'OgmoestController@ogmoest_subjects')->name('ogsera.subject_mapping');
                Route::post('/fetch_subjects', 'OgmoestController@fetch_subjects')->name('ogsera.subjects.fetch');
                Route::post('/fetch_subjects_two', 'OgmoestController@subject_to_map')->name('ogsera.subjects.fetch.two');
                Route::post('/fetch_programme', 'OgmoestController@fetch_programme')->name('ogsera.programme.fetch');
                Route::post('/save_subject_mapping', 'OgmoestController@save_subj_mapping')->name('ogsera.save.mapping');

                Route::post('/registration/fetch', 'OgmoestController@show_reg_students')->name('ogsera.registration.fetch');
                Route::get('/registration/subscription/{session_term?}', 'OgmoestController@check_school_subscription')->name('ogsera.registration.subscription');
                Route::post('/registration/synchronize', 'OgmoestController@sync_registration_to_ogsera')->name('ogsera.registration.synchronize');



                Route::get('/staff', 'OgmoestController@teachers_index')->name('ogsera.staff.index');
                Route::post('/staff/fetch', 'OgmoestController@fetch_staff')->name('ogsera.staff.fetch');
                Route::post('/staff/synchronize', 'OgmoestController@sync_staff_to_ogsera')->name('ogsera.staff.synchronize');
                Route::post('/staff/synchronize/schoolhead', 'OgmoestController@sync_principal_to_ogsera')->name('ogsera.staff.synchronize.schoolhead');
                Route::get('/student_transfer', 'OgmoestController@Index')->name('ogsera.student_transfer');
                Route::get('/change_status', 'OgmoestController@change_status')->name('change_status');
                Route::get('/analytic_admin', 'OgmoestController@analytic_admin')->name('analytic_admin');
                Route::post('/get_class', 'OgmoestController@get_class')->name('get_class');
                Route::post('/get_student_details', 'OgmoestController@get_student_details')->name('get_student_details');
                Route::post('/create_transfer', 'OgmoestController@create_transfer')->name('create_transfer');
                Route::post('/get_inward_transfer_history', 'OgmoestController@get_inward_transfer_history')->name('get_inward_transfer_history');
                Route::post('/get_outward_transfer_history', 'OgmoestController@get_outward_transfer_history')->name('get_outward_transfer_history');
                Route::get('/get_all_session', 'OgmoestController@get_all_session')->name('get_all_session');
                Route::post('/get_transfer_analytics', 'OgmoestController@get_transfer_analytics')->name('get_transfer_analytics');
                Route::post('/release_student', 'OgmoestController@release_student')->name('ogsera.release_student');
                Route::post('/decline_student', 'OgmoestController@decline_student')->name('ogsera.decline_student');
                Route::post('/add_to_class', 'OgmoestController@add_to_class')->name('ogsera.add_to_class');
                Route::post('/edit_transfer', 'OgmoestController@edit_transfer')->name('ogsera.edit_transfer');


                /*
                |----------------------------------------------------
                |   BECE Routes
                |----------------------------------------------------
                */
                Route::group(['prefix' => '/bece'], function () {
                    Route::group(['prefix' => '/result'], function () {
                        Route::get('/', 'BeceController@result_index')->name('ogsera.bece.result.index');
                        Route::post('/broadsheet/export', 'BeceController@download_broadsheet')->name('ogsera.bece.result.broadsheet.export');
                        Route::post('/applicants/unpaid', 'BeceController@check_unpaid_applicants')->name('ogsera.bece.result.applicants.unpaid');
                        Route::get('check_transactions', 'BeceController@check_tenant_transactions')->name('ogsera.bece.result.check_transactions');
                        Route::get('/bece_dossier_data/{sessId}/{applicant_no}', 'BeceDossierController@bece_dossier_data')->name('ogsera.bece.result.bece_dossier_data');
                        // Route::get('/bece_dossier_data/{sessId}/{school_code}', 'BeceDossierController@bece_dossier_data')->name('ogsera.bece.result.bece_dossier_data');
                        Route::get('/subscription/{session}', 'BeceController@check_school_subscription')->name('ogsera.bece.result.subscription');

                        Route::group(['prefix' => '/transaction'], function () {
                            Route::post('/create', 'BeceController@create_transaction');
                            Route::post('/create/response', 'BeceController@create_transaction_response');
                            Route::post('/not-successful', 'BeceController@pending_transactions');
                        });
                    });
                });


                /*
                |----------------------------------------------------
                |   PLACEMENT ROUTE
                |----------------------------------------------------
            */
                Route::group(['prefix' => '/placement'], function () {
                    Route::get('/', 'App\PlacementController@index')->name('ogsera.placement.index');
                    Route::post('/all-students', 'App\PlacementController@all_students');
                    Route::post('/create', 'App\PlacementController@create');
                    Route::post('/remove', 'App\PlacementController@remove_student_placement');
                    Route::post('/log_activity', 'App\PlacementController@log_activity');

                    Route::group(['prefix' => '/transaction'], function () {
                        Route::post('/create', 'App\PlacementController@create_transaction');
                        Route::post('/create/response', 'App\PlacementController@create_transaction_response');
                        Route::post('/not-successful', 'App\PlacementController@pending_transactions');
                    });
                });

                Route::group(['prefix' => '/data_update'], function () {
                    Route::get('/', 'App\DataUpdateController@index')->name('ogsera.data_update.index');
                    Route::post('/save_data', 'App\DataUpdateController@save_record')->name('ogsera.data_update.save_data');
                    Route::post('/update_data', 'App\DataUpdateController@update_data')->name('ogsera.data_update.update_data');
                    Route::post('/paginated', 'App\DataUpdateController@paginated')->name('ogsera.data_update.paginated');
                    Route::post('/change_status_to_synced/{id}', 'App\DataUpdateController@change_status_to_sync')->name('ogsera.data_update.change_status_to_sync');
                    Route::put('/update_local_record/{id}', 'App\DataUpdateController@update_local_record')->name('ogsera.data_update.update_local_record');


                    Route::group(['prefix' => '/transaction'], function () {
                        Route::post('/create', 'App\DataUpdateController@create_transaction');
                        Route::post('/create/response', 'App\DataUpdateController@create_transaction_response');
                        Route::post('/not-successful', 'App\DataUpdateController@pending_transactions');
                    });
                });
            });



            Route::group(['prefix' => '/wema_loan'], function () {
                Route::get('/index', 'App\StaffController@staff')->name('user_management.staff');
                // Route::get('/students', 'App\StudentController@students')->name('users_management.students');
                // Route::get('/parents', 'App\GuardianController@parents')->name('user_management.parents');
            });
        });
    });

    Route::group(['prefix' => '/awards'], function () {
        Route::group(['prefix' => '/best_teachers'], function () {
            Route::get('/', 'App\Awards\BestTeacherController@index')->name('awards.best_teachers.index');
        });
        Route::group(['prefix' => '/best_admin'], function () {
            Route::get('/', 'App\Awards\BestAdminController@index')->name('awards.best_admin.index');
        });
        Route::group(['prefix' => '/best_school'], function () {
            Route::get('/', 'App\Awards\BestSchoolController@index')->name('awards.best_school.index');
        });
    });

    Route::get('/email_content', function () {
        return view('emails/result-messaging');
    });

    // Data update api
    // Route::group(['prefix' =>'/data_update'],function() {
    //     Route::post('/auto_update', 'App\DataUpdateController@auto_update_from_ogsera')->name('data_update.auto_update');
    // })
});
