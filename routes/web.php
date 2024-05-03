<?php

use App\BackUpSchoolsController;
use App\Http\Controllers\Agent\HomeController;
use App\Http\Controllers\App\Messaging\SmsController;
use App\Http\Controllers\FrequentlyAskedQuestionsController;
use App\Http\Controllers\PayCashSubscriptionController;
use App\Http\Controllers\SchemeOfWorkForLessonNoteController;
use App\Http\Controllers\Web\WebController;
use App\Permission;
use App\State;
use App\Tenant;
use App\Tenant\Permission as TenantPermission;
use App\Tenant\Role;
use App\Tenant\SubSchool;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role as ModelsRole;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//Verify Result
Route::get('/verifyresult/{tenant_id}/{reg_id}', 'App\Result\ReportSheet\VerifyResultController@verify_result')->name('result.verifyresult');
Route::post('/result/client/dossier/verify/student_result/{school_id}/{subschool_id}', 'App\Result\ReportSheet\VerifyResultController@getVerifyStudentResult')->name('result.client.dossier.student_result');
Route::get('/verify/sub-school/{school_id}/{sub_school_id}', 'App\Result\ReportSheet\VerifyResultController@getVerifySubSchoolbyId')->name('app.current.verify.sub-school');
Route::post('/reportsheet/verify/next-class/{school_id}/{sub_school_id}', 'App\Result\ReportSheet\VerifyResultController@verify_next_class')->name('result.reportsheet.verify.next_class');

//View student invoice
Route::get('/bursary/invoice/{tenant_id}/{user_id}/{session_term_id}', 'App\Bursary\BursaryInvoiceController@index')->name('bursary.student_invoice');
Route::post('/bursary/invoice/{tenant_id}/{sub_school_id}', 'App\Bursary\BursaryInvoiceController@fetch_invoice')->name('bursary.student_invoice.fetch');

//  fill grade settings for schools with already created terms
Route::get('/result/grade/import/{url?}', 'CurruptDatabaseController@import_grade_from_previous_terms');

//  populate invoices for students
Route::get('/invoice/populate/{tenant_id}', 'CurruptDatabaseController@populate_student_invoice');


Route::get('/perm_clear', 'App\ALC\RoleController@clearPermissionCache');

// Route::get('/fix_program_class', 'App\AcademicController@fix_program_class')->name('academics.fix_program_class');

Route::get('/login_details/{url}', 'CurruptDatabaseController@get_tenant_login_email');
Route::get('/school_structure/resolve/{url}/{type?}', 'CurruptDatabaseController@resolve_school_structure');
Route::get('/reset_admin_password/{url}', 'CurruptDatabaseController@reset_tenant_login_password');
Route::post('/populate_analytics_report', 'CurruptDatabaseController@uploadAnalytics')->name('upload-analytics');

//  EduTAMS Chatbot implememtation (webhook url)
Route::get('/webhook/callback/set', 'ChatBotController@setWebhook')->name('webhook.callback.set');

// Route::group(['prefix' => ''], function () {
// Route::get('/', 'Web\WebController@index2')->name('web2');
Route::get('/about-us', function () {
    return view('web.about');
});
Route::get('/our-story', function () {
    return view('web.story');
});
Route::get('/ogsera', function () {
    return view('web.impact');
});
Route::get('/career', function () {
    return view('web.career');
});
Route::get('/career-list', function () {
    return view('web.careerlist');
});
Route::get('/our-events', function () {
    return view('web.event');
});
Route::get('/our-team', function () {
    return view('web.team');
});
Route::get('/developer-community', function () {
    return view('web.dev_community');
});
Route::get('/contact-us', function () {
    return view('web.contact');
});
Route::post('/contact-us/send-message', [WebController::class, 'sendContactMessage']);
Route::get('/get-onboard', function () {
    $states = State::where('id', '!=', 27)->get();
    return view('web.registration', compact('states'));
});
Route::get('/agentaccount', function () {
    return view('web.agentaccount');
});


Route::group(['prefix' => '/partners'], function () {
    Route::get('/phet', function () {
        return view('web.PHET_partner');
    });
    Route::get('/ttihub', function () {
        return view('web.TTIHUB_partner');
    });
    Route::get('/wema', function () {
        return view('web.wema_bank_partner');
    });
});
Route::group(['prefix' => '/products'], function () {
    Route::get('/basic', function () {
        return view('web.Products.basic');
    });
    Route::get('/essential', function () {
        return view('web.Products.essential');
    });
    Route::get('/pro', function () {
        return view('web.Products.pro');
    });
});
// });

Route::get('/', 'Web\WebController@index')->name('web');

Route::get('/tenant_with_corrupt_db', 'Web\WebController@tenant_with_corrupt_db');

Route::get('/table_fix', 'CurruptDatabaseController@doAction');

Route::get('check_status', 'Web\WebController@check_enable_button')->name('check_status');


Route::prefix('/napps')->name('napps.')->namespace('Napps')->group(function () {
    Route::get('/', 'ApplicationController@index')->name('form');
    Route::post('/', 'ApplicationController@createSchool')->name('create');
    Route::get('/created', 'ApplicationController@created')->name('created');
    Route::post('/pay', 'ApplicationController@makePayment')->name('pay');
    Route::post('/search', 'ApplicationController@search')->name('search');
    Route::match(['get', 'post'], 'callback/{trans_id}', 'ApplicationController@callback')->name('callback');
});




Route::post('/tenant/store', 'Web\WebController@store_tenant')->name('web.tenant.store');
Route::post('/tenant/agent_request', 'Web\WebController@send_agent_requistion')->name('web.agent.request');
Route::post('/tenant/search/', 'Web\WebController@search_school')->name('web.tenant.search');
Route::post('/sub-school/live', 'previewSetupController@goLive')->name('sub-school.live');

//Subscription Routes
Route::post('/subscription/create', 'SubscriptionController@create')->name('subscription.create');
Route::post('/subscription/changeplan', 'SubscriptionController@change_plan')->name('subscription.changeplan');
Route::get('/subscription/subschool/get/{tenant?}/{subSchool?}', 'SubscriptionController@get_subscription')->name('subscription.get');
Route::get('/subscription/subschool/active', 'SubscriptionController@get_active_subscription')->name('subscription.active');
Route::get('/subscription/selectedsubschool/active/{id}', 'SubscriptionController@get_subschool_active_sub')->name('selectedsubscription.active');
Route::post('/subscription_transaction/create/', 'SubscriptionController@create_transaction')->name('subscription_transaction.create');
Route::get('/subscription_transaction/response', 'SubscriptionController@transaction_response')->name('subscription_transaction.response');
Route::get('/subscription_transaction/subschool/get/', 'SubscriptionController@get_transaction')->name('subscription_transaction.get');
Route::get('/subscription_transaction/subscription/get/{id}', 'SubscriptionController@get_subscription_transaction')->name('transaction.get');
Route::post('/agent/discount', 'SubscriptionController@update_discount')->name('agent.subscription.discount');



/*
|--------------------------------------------------------------------------
| States, Lga and plan route
|--------------------------------------------------------------------------
*/
Route::get('/states', 'StateLgaController@states')->name('app.states')->middleware(['cors']);
Route::get('/lgas/state/{id}', 'StateLgaController@lgas')->name('app.lgas')->middleware(['cors']);

/*
|--------------------------------------------------------------------------
| this route is used for download csv samples
|--------------------------------------------------------------------------
*/

Route::get('/wema', 'WemaController@showWemaRegistrationForm')->name('wema.school.registration');

Route::post('/wema/verify_account', 'WemaController@validate_acct')->name('wema.verify_account');

Route::get('/phet_analytics', 'OgmoestController@fetch_phet_analytics');

// Agent The Tenant Manager route
Route::prefix('/agent')->name('agent.')->namespace('Agent')->group(function () {
    Auth::routes(['verify' => true]);

    Route::namespace('Auth')->group(function () {

        //Login Routes
        Route::get('/login', 'LoginController@showLoginForm')->name('login');
        Route::post('/login', 'LoginController@login');
        Route::post('/logout', 'LoginController@logout')->name('logout');

        //Wema School Registration Form




        //Forgot Password Routes
        Route::get('/password/reset', 'ForgotPasswordController@showLinkRequestForm')->name('password.request');
        Route::post('/password/email', 'ForgotPasswordController@sendResetLinkEmail')->name('password.email');

        //Reset Password Routes
        Route::get('/password/reset/{token}', 'ResetPasswordController@showResetForm')->name('password.reset');
        Route::post('/password/reset', 'ResetPasswordController@reset')->name('password.update');
    });

    //Agent account not activated Route
    Route::get('/not-active', 'HomeController@not_activated')->name('not-active');

    //Agent Bank
    Route::get('/banks', 'BankController@banks')->name('banks');

    //Agent Main Route
    Route::middleware(['auth:agent', 'agent.active'])->group(function () {
        Route::get('/getUniqueState/{division?}', 'HomeController@uniqueState');

        /*
                |----------------------------------------------------
                |   PHET ROUTE
                |----------------------------------------------------
            */
        Route::group(['prefix' => '/phet'], function () {
            // Admin Route
            Route::group(['prefix' => '/admin'], function () {
                Route::group(['prefix' => '/manage_subjects_topics'], function () {
                    Route::get('/', 'Phet\AdminController@index');
                    Route::post('/all', 'Phet\AdminController@all_subjects')->name("phet.admin.subjects.all");
                    Route::post('/create_subject', 'Phet\AdminController@create_subject')->name("phet.admin.subjects.create");
                    Route::post('/edit_subject', 'Phet\AdminController@edit_subject')->name("phet.admin.subjects.edit");
                    Route::post('/delete_subject', 'Phet\AdminController@delete_subject')->name("phet.admin.subjects.delete");
                });
                Route::group(['prefix' => '/manage_topics'], function () {
                    Route::get('/', 'Phet\AdminController@topic_index');
                    Route::post('/all', 'Phet\AdminController@all_topic')->name("phet.admin.topics.all");
                    Route::post('/create_topic', 'Phet\AdminController@create_topic')->name("phet.admin.topics.create");
                    Route::post('/edit_topic', 'Phet\AdminController@edit_topic')->name("phet.admin.topics.edit");
                    Route::post('/delete_topic', 'Phet\AdminController@delete_topic')->name("phet.admin.topics.delete");
                });
                Route::group(['prefix' => '/manage_simulation_link'], function () {
                    Route::get('/', 'Phet\AdminController@simulation_link_index');
                    Route::post('/all', 'Phet\AdminController@all_simulation_links')->name("phet.admin.simulation-link.all");
                    Route::post('/create_simulation_link', 'Phet\AdminController@create_simulation_link')->name("phet.admin.simulation-link.create");
                    Route::post('/edit_simulation_link', 'Phet\AdminController@edit_simulation_link')->name("phet.admin.simulation-link.edit");
                    Route::post('/delete_simulation_link', 'Phet\AdminController@delete_simulation_link')->name("phet.admin.simulation-link.delete");
                });
            });
        });

        //get::route for agent dashboard
        Route::get('/', 'HomeController@index')->name('home');
        Route::get('/dashboard2', 'HomeController@dashboard2')->name('dashboard2');
        Route::post('/school-information', 'HomeController@schools_record')->name('school-information');
        Route::post('/monthly_analysis', 'HomeController@getMonthlyAnalysis')->name('monthly_analysis');

        Route::post('/staff-information', 'HomeController@get_staff_records')->name('staff-information');
        Route::post('/get_staff-information_by_school', 'HomeController@get_staff_records_by_school')->name('get_staff-information_by_school');
        Route::post('/get_staff-information_by_name', 'HomeController@get_staff_records_by_user_type')->name('get_staff-information_by_name');
        Route::post('/staff-information', 'HomeController@get_staff_records')->name('staff-information');

        Route::post('/student-information', 'HomeController@get_student_records')->name('student-information');
        Route::post('/get_student-information_by_school', 'HomeController@get_staff_records_by_school')->name('get_student-information_by_school');
        Route::post('/get_student-information_by_name', 'HomeController@get_staff_records_by_user_type')->name('get_student-information_by_name');

        Route::get('/lgas/state/student_per_state/{id}/{user_type?}', 'HomeController@student_per_state')->name('app.lgas.student_per_state');
        Route::get('/lgas/state/school_per_state/{id}/{division_type?}', 'HomeController@school_per_state')->name('app.lgas.school_per_state');

        Route::post('/parent-information', 'HomeController@get_parent_records')->name('parent-information');
        Route::post('/logged-information', 'HomeController@get_logged_in_users')->name('logged-information');
        Route::post('/subscription-limit-record', 'HomeController@get_subscription_record')->name('subscription-limit-record');
        Route::get('/subscription-transactions', 'HomeController@subscriptiondetails_index')->name('subscription-transaction-details');
        Route::post('/get-subscription-transactions', 'HomeController@get_subscription_transactions_details')->name('get-subscription-transaction-details');
        Route::post('/get-subscription-transactions-sum', 'HomeController@get_subscription_transactions_sum')->name('get-subscription-transaction-sum');
        Route::post('/get-bece-transactions', 'HomeController@get_bece_transactions_details')->name('get_bece_transactions_details');
        Route::post('/get-bece-transactions-sum', 'HomeController@get_bece_transactions_details_sum')->name('get_bece_transactions_details_sum');
        Route::post('/get-bece-transactions-breakdown', 'HomeController@get_bece_transactions_breakdown')->name('get_bece_transactions_breakdown');
        Route::post('/get-change-of-data-transactions', 'HomeController@get_change_of_data_transactions_details')->name('get_change_of_data_transactions_details');
        Route::post('/get-change-of-data-transactions-sum', 'HomeController@get_change_of_data_transactions_details_sum')->name('get_change_of_data_transactions_details_sum');
        Route::post('/get-cod-transactions-breakdown', 'HomeController@get_change_of_data_transactions_breakdown')->name('get_change_of_data_transactions_breakdown');


        Route::match(['get', 'post'], '/logged-in-users', 'HomeController@logged_in_index')->name('logged-in-users');
        Route::post('/get_logged_in_users_by_school', 'HomeController@get_logged_in_users_by_school')->name('get-logged-in-users-by-school');
        Route::post('/get_logged_in_users_by_user_type', 'HomeController@get_logged_in_users_by_user_type')->name('get-logged-in-users-by-user_type');

        // Route::match(['get', 'post'] , '/agent-active-schools', 'HomeController@logged_in_index')->name('active.schools');
        Route::post('/get_active_schools_by_school_type', 'HomeController@get_active_schools_by_school_type')->name('get-active-schools-by-school-type');
        Route::post('/get_logged_in_users_by_user_type', 'HomeController@get_logged_in_users_by_user_type')->name('get-agent.active.schools-by-user_type');
        Route::post('/get_logged_in_users_by_days', 'HomeController@get_logged_in_users_by_days')->name('get-agent.active.schools-by-days');

        // School Route


        // Tenant Route (Schools)
        Route::get('/tenant', 'TenantController@index')->name('tenant');
        Route::get('/menu', 'MenuController@index')->name('menu');
        Route::get('/tenant/getstat', 'TenantController@getStat')->name('tenant.getstat');
        Route::match(['get', 'post'], '/tenants', 'TenantController@get_tenants')->name('tenants');
        Route::get('/tenant/domain', 'TenantController@get_domain')->name('tenant.domain');
        Route::get('/tenant/gateway/{id}', 'GatewayController@getGateway')->name('tenant.gateway');
        Route::post('/tenant/save/gateway', 'GatewayController@manageGateway')->name('tenant.save.gateway');
        Route::get('/tenant/get_plans', 'PlanController@get_all_plans')->name('tenant.get_plans');
        Route::post('/tenant/create', 'TenantController@create_tenant')->name('tenant.create');
        Route::post('/tenant/update', 'TenantController@update_tenant')->name('tenant.update');
        Route::get('/tenant/activate', 'TenantController@activate_tenant')->name('tenant.activate');
        Route::post('/tenant/change_agent', 'TenantController@change_agent')->name('tenant.change_agent');
        Route::get('/tenant/manage_status', 'TenantController@manage_status')->name('tenant.manage_status');
        Route::get('/tenant/clear2fa', 'TenantController@clear_2fa_settings')->name('tenant.clear2fa');
        Route::get('/tenant/delete', 'TenantController@delete')->name('tenant.delete');
        Route::get('/tenant/{id}', 'TenantController@get_tenant_details')->name('tenant.details');
        Route::get('/tenant/sub-schools/{id}', 'TenantController@tenantSubschools')->name('tenant.sub-schools');
        Route::match(['get', 'post'], '/tenant/all/sub-schools/{id}', 'TenantController@getTenantSubschools')->name('tenant.sub-schools.all');
        Route::match(['get', 'post'], '/tenant/sub-schools/subscription-method', 'TenantController@updateSubscriptionMethod')->name('tenant.sub-schools.subscription-method');
        Route::match(['get', 'post'], '/agent/all/schools/{id}', 'AgentController@getAgentSchools')->name('agent.schools.all');
        Route::get('/tenant/user/fix-image', 'TenantController@fixUserImages')->name('tenant.user.fix-images');


        //Agents
        Route::get('/agent', 'AgentController@index')->name('agent')->middleware('superadmin');
        Route::match(['get', 'post'], '/agents', 'AgentController@get_agents')->name('agents');
        Route::match(['get', 'post'], '/agents/all', 'AgentController@get_all_agents')->name('agents.all');
        Route::match(['get', 'post'], '/tenant-agents', 'AgentController@get_tenant_agents')->name('tenant-agents');
        Route::post('/agent/create', 'AgentController@create_agent')->name('agent.create');
        Route::post('/agent/update', 'AgentController@update_agent')->name('agent.update');
        Route::post('/agent/updatereferer', 'AgentController@update_referer')->name('agent.updatereferer');
        Route::get('/agent/manage_status', 'AgentController@manage_status')->name('agent.manage_status');
        Route::get('/agent/delete', 'AgentController@delete')->name('agent.delete');
        Route::get('/agent/referer/{id}', 'AgentController@get_referer')->name('agent.referer');
        Route::post('/agent/commission', 'AgentController@update_commission')->name('agent.commission');
        Route::get('/agent/color/{id}', 'AgentController@color')->name('agent.color');
        Route::post('/agent/savecolor/{id}', 'AgentController@savecolor')->name('agent.savecolor');

        Route::post('/agent/update_profile', 'Auth\ProfileController@update_profile')->name('agent.update_profile');
        Route::post('/agent/change_password', 'Auth\ProfileController@change_password')->name('agent.change_password');
        Route::post('/agent/change_image', 'Auth\ProfileController@change_image')->name('agent.change_image');
        Route::post('/agent/resolve_account', 'BankController@resolve_account')->name('agent.resolve_account');
        Route::post('/agent/save_account', 'BankController@save_account')->name('agent.save_account');
        Route::match(['get', 'post'], '/agent/showuser', 'Auth\ProfileController@showUser')->name('agent.getuser');
        Route::get('/agent/profile/{id}', 'Auth\ProfileController@index')->name('agent.profile');

        //modules route
        Route::get('/module', 'ModuleController@index')->name('module');
        Route::match(['get', 'post'], '/modules', 'ModuleController@get_modules')->name('modules');
        Route::post('/module/create', 'ModuleController@create_module')->name('module.create');
        Route::post('/module/update', 'ModuleController@update_module')->name('module.update');
        Route::post('/module/delete/{id}', 'ModuleController@delete_module')->name('module.delete');
        Route::get('/module/manage_status', 'ModuleController@manage_status')->name('module.manage_status');

        //Gateway route
        Route::get('/gateway', 'GatewayController@index')->name('gateway');
        Route::match(['get', 'post'], '/gateways', 'GatewayController@get_gateways')->name('gateways');
        Route::post('/gateway/create', 'GatewayController@create_gateway')->name('gateway.create');
        Route::post('/gateway/update', 'GatewayController@update_gateway')->name('gateway.update');
        Route::post('/gateway/delete/{id}', 'GatewayController@delete_gateway')->name('gateway.delete');
        Route::get('/gateway/manage_status', 'GatewayController@manage_status')->name('gateway.manage_status');

        //packages route
        Route::get('/package', 'PackageController@index')->name('package');
        Route::match(['get', 'post'], '/packages', 'PackageController@get_packages')->name('packages');
        Route::post('/package/create', 'PackageController@create_package')->name('package.create');
        Route::post('/package/update', 'PackageController@update_package')->name('package.update');
        Route::get('/package/manage_status', 'PackageController@manage_status')->name('package.manage_status');
        Route::get('/package/module_package/{id}', 'PackageController@module_package')->name('package.module_package');
        Route::post('/package/save_module_package/{id}', 'PackageController@save_module_package')->name('package.save_module_package');
        Route::match(['get', 'post'], '/package/module_package_show/{id}', 'PackageController@module_package_show')->name('package.module_package_show');

        ////Plans route
        Route::get('/plan', 'PlanController@index')->name('plan');
        Route::get('/plan/{id}', 'PlanController@get_plan')->name('get_plan');
        Route::post('/plan', 'PlanController@create')->name('plan.create');
        Route::post('/plan/update', 'PlanController@update')->name('plan.update');
        Route::get('/plan/manage_status', 'PlanController@manage_status')->name('plan.manage_status');
        Route::get('/plan/package_plan/{id}', 'PlanController@package_plan')->name('plan.package_plan');
        Route::post('/plan/plan_module/{id}', 'PlanController@plan_module')->name('plan.plan_module');
        Route::get('/my_plan', 'MyPlanController@index')->name('my_plan');
        Route::post('/my_plan/update', 'MyPlanController@update')->name('my_plan.update');
        Route::get('/my_plan/seed', 'MyPlanController@seed_agent_plans')->name('my_plan.seed');
        Route::get('/my_plan/manage_status', 'MyPlanController@manage_status')->name('my_plan.manage_status');
        Route::post('/plan/lock_subscription', 'PlanController@lock_subscription')->name('plan.lock_subscription');
        Route::post('/plan/toggle_lock_subscription', 'PlanController@toggle_lock_subscription')->name('plan.get_lock_subscription');
        // Route::post('/plan/get_lock_subscription_status', 'PlanController@get_lock_subscription')->name('plan.get_lock_subscription');
        // Route::get('/plan/getlock', 'PlanController@get_the_lock')->name('plan.get_the_lock');




        //Chat route
        Route::get('/chat', 'ChatController@index')->name('chat');
        Route::match(['get', 'post'], '/chat_agents', 'ChatController@get_chat_agents')->name('chat_agents');
        Route::get('/chat/get_messages', 'ChatController@get_messages')->name('chat.get_messages');
        Route::post('/chat/create', 'ChatController@create_chat')->name('chat.create');
        Route::post('/chat/file', 'ChatController@send_file')->name('chat.file');
        Route::post('/chat/delete', 'ChatController@delete_chat')->name('chat.delete');

        //Mail route
        Route::get('/mail', 'MailController@index')->name('mail');
        Route::post('/mail/users', 'MailController@get_users')->name('mail.users');
        Route::post('/mail/searched_users', 'MailController@get_users_searched')->name('mail.searched_users');
        Route::post('/mail/all_agents', 'MailController@get_all_agents')->name('mail.all_agents');
        Route::post('/mail/all_category', 'MailController@get_all_category')->name('mail.all_category');
        Route::post('/mail/save', 'MailController@save_message')->name('mail.save');
        Route::post('/mail/inbox', 'MailController@get_inbox')->name('mail.inbox');
        Route::post('/mail/sent', 'MailController@get_sent')->name('mail.sent');
        Route::post('/mail/archive', 'MailController@get_archive')->name('mail.archive');
        Route::post('/mail/view_inbox', 'MailController@view_inbox_msgs')->name('mail.view_inbox');
        //Route::get('/unread_count', 'App\Messaging\MailController@count_unread')->name('messaging.mail.unread_count');
        Route::post('/mail/view_sent', 'MailController@view_sent_msgs')->name('mail.view_sent');
        Route::post('/mail/view_archive', 'MailController@view_archive_msgs')->name('mail.view_archive');
        Route::get('/mail/statistics', 'MailController@get_mail_statistics')->name('mail.statistics');
        Route::post('/mail/archive_inbox', 'MailController@archve_inbox')->name('mail.archive_inbox');
        Route::post('/mail/delete_inbox', 'MailController@delete_inbox')->name('mail.delete_inbox');
        Route::post('/mail/archive_sent', 'MailController@archve_sent')->name('mail.archive_sent');
        Route::post('/mail/delete_sent', 'MailController@delete_sent')->name('mail.delete_sent');
        Route::post('/mail/delete_archive', 'MailController@delete_archive')->name('mail.delete_archive');
        Route::post('/mail/restore_archive', 'MailController@restore_archive')->name('mail.restore_archive');


        //Session Route
        Route::get('/session', 'SessionController@index')->name('session');
        Route::match(['get', 'post'], '/sessions', 'SessionController@get_sessions')->name('sessions');
        Route::get('/get_sessions', 'HomeController@get_sessions')->name('get_sessions');
        Route::post('/session/create', 'SessionController@create_session')->name('session.create');
        Route::get('/session/manage_status', 'SessionController@manage_status')->name('session.manage_status');
        Route::get('/session/switch_current', 'SessionController@switch_current')->name('session.switch_current');
        Route::post('session/update', 'SessionController@update_session')->name('session.update');

        /// Term Route
        Route::get('/term', 'TermController@index')->name('term');
        Route::match(['get', 'post'], '/terms', 'TermController@get_terms')->name('terms');
        Route::post('/term/create', 'TermController@create_term')->name('term.create');
        Route::get('/term/manage_status', 'TermController@manage_status')->name('term.manage_status');
        Route::post('term/update', 'TermController@update_term')->name('term.update');

        // Transfer
        Route::get('/transfer', 'TransferController@transfer')->name('transfer');


        //Backup Schools Route
        Route::get('/backup_schools', [BackUpSchoolsController::class, 'index'])->name('backup_schools');
        Route::post('/fetch_tenant', [BackUpSchoolsController::class, 'fetch_tenant'])->name('fetch_tenant');
        Route::post('/restore_backup', [BackUpSchoolsController::class, 'restore_backup'])->name('restore_backup');

        //Frequently Asked Questions
        Route::get('/frequently_asked_questions', [FrequentlyAskedQuestionsController::class, 'index'])->name('frequently_asked_questions');
        Route::post('/frequently_asked_questions/create', [FrequentlyAskedQuestionsController::class, 'create'])->name('frequently_asked_questions.create');

        Route::get('/frequently_asked_questions', [FrequentlyAskedQuestionsController::class, 'index'])->name('frequently_asked_questions');

        Route::get('/pay_cash_subscription', [PayCashSubscriptionController::class, 'pay_cash_index'])->name('pay_cash_subscription');
        Route::post('/pay_cash_subscription/create', [PayCashSubscriptionController::class, 'create_pay_cash_transaction'])->name('create_pay_cash_subscription');
        Route::post('/get_pay_cash_transaction', [PayCashSubscriptionController::class, 'get_pay_cash_transaction'])->name('get_pay_cash_transaction');
        Route::post('/pay_cash_subscription/edit', [PayCashSubscriptionController::class, 'edit_pay_cash_transaction'])->name('edit_pay_cash_subscription');
        Route::post('/pay_cash_subscription/delete', [PayCashSubscriptionController::class, 'delete_pay_cash_transaction'])->name('delete_pay_cash_subscription');


        // Scheme Of Work Route

        Route::group(['prefix' => '/scheme_of_work'], function () {
            Route::get('/', [SchemeOfWorkForLessonNoteController::class, 'index'])->name('scheme_of_work_for_lesson_note');
        });
    });


    Route::get('/sms_subscription', [SmsController::class, 'create_subschool_sms_entry'])->name('agent.sms_subscription');

    Route::get('/assign_perm_to_role', 'HomeController@perm_to_role');

    Route::get('/update_comment_on_registration', 'HomeController@update_comment_on_student_reg');
    Route::get('/remove_tenant_without_db', 'HomeController@delete_tenant_without_db');
});
//  Route::group(['prefix' =>'/data_update'],function() {
//     Route::post('/auto_update', 'App\DataUpdateController@auto_update_from_ogsera')->name('data_update.auto_update');
// });
