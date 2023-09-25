<?php

use App\Module;
use App\ModuleChild;
use App\Package;
use App\Permission;
use App\Plan;
use Illuminate\Database\Seeder;

class CoreModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->seedData();
    }        

    private function seedData(){

        /***************************
         * create list of core modules and its permission
         */
       
        $modules = [                      
            
            [
                'mod_name' => 'Installation Process',
                'permissions' => [['name' => 'core.setup', 'description' => 'view installation page', 'roles' => ['admin']]],
                'mod_links' => json_encode(['link' => 'setup', 'permission' => 'core.setup']),
                'mod_description' => 'setup process to complete school installation',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-news-paper',
                'children' => [],
            ], 
            
            [
                'mod_name' => 'Academics',
                'mod_links' => NULL,           
                'mod_description' => 'academics',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-news-paper',   
                'permissions' => [
                                    ['name' => 'setup.academics.school', 'description' => 'view all schools', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.school.view', 'description' => 'view all schools', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.school.create', 'description' => 'create school', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.school.edit', 'description' => 'edit school', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.school.delete', 'description' => 'delete school', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.school.status', 'description' => 'change school status', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.class', 'description' => 'view all classes', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.class.view', 'description' => 'classes interface', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.class.create', 'description' => 'create class', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.class.edit', 'description' => 'edit class', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.class.delete', 'description' => 'delete class', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.class.manage', 'description' => 'manage class', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.division', 'description' => 'view all divisions', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.division.view', 'description' => 'view all divisions', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.division.edit', 'description' => 'edit division', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.division.status', 'description' => 'change division status', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.division.delete', 'description' => 'delete division', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.programme', 'description' => 'view all prorammes', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.programme.view', 'description' => 'view all prorammes', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.programme.create', 'description' => 'create programme', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.programme.edit', 'description' => 'edit programme', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.programme.manage', 'description' => 'manage programme', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.programme.status', 'description' => 'change programme status', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.programme.delete', 'description' => 'delete programme', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.session-week-term', 'description' => 'view all sessions, session-term and weeks', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.session-week-term.generate-weeks', 'description' => 'Auto generate all weeks for a specific term', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.session-week-term.add-session-term', 'description' => 'Set new session-term', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.session-week-term.edit-session-term', 'description' => 'Edit session-term', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.class-subject-manager', 'description' => 'view all subject', 'roles' => ['admin']],
                                    ['name' => 'setup.academics.scheme-of-work', 'description' => 'view scheme of work', 'roles' => ['admin']],
                                ],
                'children' => [
                    [
                        'mod_name' => 'School Manager',                        
                        'mod_description' => 'manage school and sub-school',
                        'mod_links' => json_encode(['link' => 'academics.school', 'permission' => 'setup.academics.school.view']),
                        'is_sidebar' => 'YES', 
                        'mod_icon' => 'pe-7s-news-paper',   
                    ],
                    [
                        'mod_name' => 'Class Manager',
                        'mod_description' => 'manage classes and class description',
                        'mod_links' => json_encode(['link' => 'academics.class', 'permission' => 'setup.academics.class.view']),
                        'is_sidebar' => 'YES', 
                        'mod_icon' => 'pe-7s-news-paper',   
                    ],
                    [
                        'mod_name' => 'Division/Programme Manager',
                        'mod_description' => 'manage programme and division',
                        'mod_links' => json_encode(['link' => 'academics.division', 'permission' => 'setup.academics.division.view']),
                        'is_sidebar' => 'YES', 
                        'mod_icon' => 'pe-7s-news-paper',   
                    ],
                    [
                        'mod_name' => 'Session/Weeks Manager',
                        'mod_description' => 'manage weeks and term/session',
                        'mod_links' => json_encode(['link' => 'academics.session-week-term', 'permission' => 'setup.academics.session-week-term']),
                        'is_sidebar' => 'YES', 
                        'mod_icon' => 'pe-7s-news-paper',   
                    ],
                    [
                        'mod_name' => 'Class Subject Manager',
                        'mod_description' => 'manage subjects',
                        'mod_links' => json_encode(['link' => 'academics.class-subject-manager', 'permission' => 'setup.academics.class-subject-manager']),
                        'is_sidebar' => 'YES', 
                        'mod_icon' => 'pe-7s-news-paper', 
                    ],
                    [
                        'mod_name' => 'Scheme Of Work',
                        'mod_description' => 'scheme of work management',
                        'mod_links' => json_encode(['link' => 'academics.scheme-of-work', 'permission' => 'setup.academics.scheme-of-work']),
                        'is_sidebar' => 'YES',
                        'mod_icon' => 'pe-7s-news-paper',    
                    ],
                ],
            ], 

            [
            'mod_name' => 'Subscriptions',
            'mod_links' => NULL,           
            'mod_description' => 'subscriptions',
            'permissions' => [
                        ['name' => 'setup.app.subscription', 'description' => 'view all subscriptions', 'roles' => ['admin']],
                        ['name' => 'setup.app.subscription_transaction.view', 'description' => 'view transaction history', 'roles' => ['admin']],
                        ['name' => 'setup.app.subscription.create', 'description' => 'Create new subscription', 'roles' => ['admin']],
                        ['name' => 'setup.app.subscription.change-plan', 'description' => 'Change subscription plan', 'roles' => ['admin']],
                        ['name' => 'setup.app.subscription.make-payment', 'description' => 'Make payment', 'roles' => ['admin']],
                        ['name' => 'setup.app.subscription_transaction.check-status', 'description' => 'Check transaction status', 'roles' => ['admin']],
                    ],
            'is_sidebar' => 'YES',
            'mod_icon' => 'pe-7s-news-paper',   
            'children' => [
                    [
                        'mod_name' => 'Manage Subscriptions',                        
                        'mod_description' => 'manage subscriptions',
                        'mod_links' => json_encode(['link' => 'app.subscription', 'permission' => 'setup.app.subscription']),
                        'is_sidebar' => 'YES', 
                        'mod_icon' => 'pe-7s-news-paper',   
                    ], 
                    [
                        'mod_name' => 'Transaction History',
                        'mod_description' => 'transaction history',
                        'mod_links' => json_encode(['link' => 'app.subscription_transaction.view', 'permission' => 'setup.app.subscription_transaction.view']),
                        'is_sidebar' => 'YES', 
                        'mod_icon' => 'pe-7s-news-paper',   
                    ],
                ],
            ],

            [
            'mod_name' => 'User Management',
            'mod_links' => NULL,           
            'mod_description' => 'user management',
            'permissions' => [
                        ['name' => 'setup.user_management.password_reset', 'description' => 'reset all users password', 'roles' => ['admin']],
                        ['name' => 'setup.user_management.staff.view', 'description' => 'view all staff list', 'roles' => ['admin']],
                        ['name' => 'setup.user_management.staff.create', 'description' => 'Add a new staff', 'roles' => ['admin']],
                        ['name' => 'setup.user_management.staff.edit', 'description' => 'Edit staff details', 'roles' => ['admin']],
                        ['name' => 'setup.user_management.staff.view_details', 'description' => 'view staff full profile', 'roles' => ['admin']],
                        ['name' => 'setup.user_management.parents.view', 'description' => 'view all parent list', 'roles' => ['admin']],
                        ['name' => 'setup.user_management.parents.create', 'description' => 'Add a new parent', 'roles' => ['admin']],
                        ['name' => 'setup.user_management.parents.edit', 'description' => 'Edit parent details', 'roles' => ['admin']],
                        ['name' => 'setup.user_management.parents.view_details', 'description' => 'view parent full profile', 'roles' => ['admin']],
                        ['name' => 'setup.users_management.students.view', 'description' => 'view all student list', 'roles' => ['admin']],
                        ['name' => 'setup.users_management.students.create', 'description' => 'Add a new student', 'roles' => ['admin']],
                        ['name' => 'setup.users_management.students.edit', 'description' => 'Edit student details', 'roles' => ['admin']],
                        ['name' => 'setup.users_management.students.view_details', 'description' => 'view student full profile', 'roles' => ['admin']],
                    ],
            'is_sidebar' => 'YES',
            'mod_icon' => 'pe-7s-news-paper',   
            'children' => [
                    [
                        'mod_name' => 'Staff Manager',                        
                        'mod_description' => 'manage staff',
                        'mod_links' => json_encode(['link' => 'user_management.staff', 'permission' => 'setup.user_management.staff.view']),
                        'is_sidebar' => 'YES', 
                        'mod_icon' => 'pe-7s-news-paper',   
                    ], 
                    [
                        'mod_name' => 'Parents Manager',
                        'mod_description' => 'manage parents',
                        'mod_links' => json_encode(['link' => 'user_management.parents', 'permission' => 'setup.user_management.parents.view']),
                        'is_sidebar' => 'YES', 
                        'mod_icon' => 'pe-7s-news-paper',   
                    ], 
                    [
                        'mod_name' => 'Student Manager',
                        'mod_description' => 'manage students',
                        'mod_links' => json_encode(['link' => 'users_management.students', 'permission' => 'setup.users_management.students.view']),
                        'is_sidebar' => 'YES', 
                        'mod_icon' => 'pe-7s-news-paper',   
                    ],
                ],
            ],


            [
                'mod_name' => 'Roles & Permission',
                'permissions' => [['name' => 'setup.alc.index', 'description' => 'view roles and permission', 'roles' => ['admin']],
                                  ['name' => 'setup.alc.role.create', 'description' => 'create new role', 'roles' => ['admin']],
                                  ['name' => 'setup.alc.permission.attach', 'description' => 'attach permission to role', 'roles' => ['admin']],
                                  ['name' => 'setup.alc.permission.view', 'description' => 'view permission attached to role', 'roles' => ['admin']],
                                  ['name' => 'setup.alc.permission.user.attach', 'description' => 'assign permission to user', 'roles' => ['admin']],
                                  ['name' => 'setup.alc.permission.user.view', 'description' => 'view permissions assigned to user', 'roles' => ['admin']],
                                  ['name' => 'setup.alc.role.user.attach', 'description' => 'assign role to user', 'roles' => ['admin']],
            
                                ],
                'mod_description' => 'manage roles and permissions',
                'mod_links' => json_encode(['link' => 'alc.index', 'permission' => 'setup.alc.index']),
                'is_sidebar' => 'YES', 
                'mod_icon' => 'pe-7s-news-paper',  
                'children' => [], 
            ],

            [
            'mod_name' => 'Allocations',
            'mod_links' => NULL,           
            'mod_description' => 'allocations',
            'permissions' => [
                        ['name' => 'setup.allocation.position_allocation', 'description' => 'view position allocation', 'roles' => ['admin']],
                        ['name' => 'setup.allocation.subject_teacher.create', 'description' => 'allocate teachers to subjects', 'roles' => ['admin']],
                        ['name' => 'setup.allocation.class_teacher.create', 'description' => 'allocate teachers to manage classes', 'roles' => ['admin']],
                        ['name' => 'setup.allocation.position.edit', 'description' => 'edit position', 'roles' => ['admin']],
                        ['name' => 'setup.allocation.position.add', 'description' => 'add position ', 'roles' => ['admin']],
                        ['name' => 'setup.allocation.position.delete', 'description' => 'delete position ', 'roles' => ['admin']],
                    ],
            'is_sidebar' => 'YES',
            'mod_icon' => 'pe-7s-news-paper',   
            'children' => [
                    [
                        'mod_name' => 'Position Allocation',                        
                        'mod_description' => 'manage positions',
                        'mod_links' => json_encode(['link' => 'allocation.position_allocation', 'permission' => 'setup.allocation.position_allocation']),
                        'is_sidebar' => 'YES', 
                        'mod_icon' => 'pe-7s-news-paper',   
                    ],
                    [
                        'mod_name' => 'Subject-Teacher Allocation',
                        'mod_description' => 'manage subject teacher',
                        'mod_links' => json_encode(['link' => 'allocation.subject_teacher', 'permission' => 'setup.allocation.subject_teacher.create']),
                        'is_sidebar' => 'YES', 
                        'mod_icon' => 'pe-7s-news-paper',   
                    ],
                    [
                        'mod_name' => 'Class-teacher Allocation',
                        'mod_description' => 'manage class teacher',
                        'mod_links' => json_encode(['link' => 'allocation.class_teacher', 'permission' => 'setup.allocation.class_teacher.create']),
                        'is_sidebar' => 'YES', 
                        'mod_icon' => 'pe-7s-news-paper',   
                    ],
                ],
            ],
            
            [
                'mod_name' => 'Activity Log',
                'permissions' => [['name' => 'setup.activitylog', 'description' => 'view activity log', 'roles' => ['admin']],
                                  ['name' => 'setup.activitylog.details', 'description' => 'view activity log details', 'roles' => ['admin']]
                                ],
                'mod_description' => 'activity log',
                'mod_links' => json_encode(['link' => 'activitylog', 'permission' => 'setup.activitylog']),
                'is_sidebar' => 'YES', 
                'mod_icon' => 'pe-7s-news-paper', 
                'children' => [],  
            ],
            [
                'mod_name' => 'Student Registration',
                'permissions' => [
                    ['name' => 'setup.registration.student_registration.view', 'description' => 'view student registration list', 'roles' => ['admin', 'classteacher', 'bursar']],
                    ['name' => 'setup.registration.student_registration.create', 'description' => 'add new student to class', 'roles' => ['admin']],
                    ['name' => 'setup.registration.student_registration.view_details', 'description' => 'view registered student profile', 'roles' => ['admin', 'classteacher', 'bursar']],
                    ['name' => 'setup.registration.student_registration.delete', 'description' => 'remove student from a class', 'roles' => ['admin', 'bursar']],
                    ['name' => 'setup.registration.student_registration.register_course', 'description' => 'register appropriate subjects for a student', 'roles' => ['admin', 'classteacher']],
                ],
                'mod_description' => 'student registration',
                'mod_links' => json_encode(['link' => 'registration.student_registration', 'permission' => 'setup.registration.student_registration.view']),
                'is_sidebar' => 'YES', 
                'mod_icon' => 'pe-7s-news-paper',  
                'children' => [], 
            ],
            
                                  
        ];

        /*********************
         * Insert into package and module database
         */

        $package = Package::updateOrCreate([
            'pac_name' => 'Setup',
            'pac_code' => 'setup',
            'pac_icon' => 'pe-7s-target',
            'pac_description' => 'package used to setup the school',
            'pac_status' => 'active',            
        ]);

        foreach ($modules as $modkey => $module) {
           $moduleCreated = Module::updateOrCreate([
                'mod_name' => $module['mod_name'],
                'mod_links' => $module['mod_links'],
                'mod_description' => $module['mod_description'],
                'is_sidebar' => $module['is_sidebar'],
                'mod_icon' => $module['mod_icon']
            ]);

            if (count($module['children']) > 0) {
                foreach ($module['children'] as $childkey => $modchild) {
                    $moduleChildCreated = Module::updateOrCreate([
                        'parent_id' => $moduleCreated->id,
                        'mod_name' => $modchild['mod_name'],
                        'mod_description' => $modchild['mod_description'],
                        'mod_links' => $modchild['mod_links'],
                        'is_sidebar' => $modchild['is_sidebar'],
                        'mod_icon' => $modchild['mod_icon']
                        ]);

                        ///////add data to package_module table
                        $package->modules()->syncWithoutDetaching([$moduleChildCreated->id]);

                        $plan = Plan::find(5);
                        $plan->modules()->syncWithoutDetaching([$moduleChildCreated->id]);
                }
            } 

            ///////add data to package_module table
            $package->modules()->syncWithoutDetaching([$moduleCreated->id]);

            $plan = Plan::find(5);
            $plan->modules()->syncWithoutDetaching([$moduleCreated->id]);

            /*********************
             * Insert into permission database
             */

            foreach ($module['permissions'] as $key => $perm) {
                // Permission::updateOrCreate([
                //     'name' => $perm['name'],
                //     'description' => $perm['description'],
                //     'roles' => json_encode($perm['roles']),
                //     'module_id' => $moduleCreated->id,
                // ]); 
                
                $permission = Permission::firstOrNew([
                    'name' => $perm['name'],
                    'module_id' => $moduleCreated->id,
                ]);
                $permission->description = $perm['description'];
                $permission->roles = json_encode($perm['roles']);
                $permission->save();             
            }

        }                 
                

    }

}
