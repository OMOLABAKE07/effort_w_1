<?php

use App\Module;
use App\ModuleChild;
use App\Package;
use App\Plan;
use App\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BursaryModuleSeeder extends Seeder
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
         * create list of modules and its permission
         */
        $modules = [                      
            
            [
                'mod_name' => 'Setup',
                'permissions' => [
                    ['name' => 'bursary.setup', 'description' => 'view bursary setup page', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.instalment.view', 'description' => 'view list of payment installment', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.instalment.create', 'description' => 'create payment installment', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.instalment.edit', 'description' => 'edit payment installment', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.instalment.status', 'description' => 'change payment installment status', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.paymentname.view', 'description' => 'view list of payment name', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.paymentname.create', 'description' => 'create payment name', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.paymentname.edit', 'description' => 'edit payment name', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.paymentname.status', 'description' => 'change payment name status', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.paymentname.bankedit', 'description' => 'change payment name settlement account', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.paymentname.modules', 'description' => 'change list of modules dependent on name', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.settings.change', 'description' => 'Edit bursary settings', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.settings.active-term', 'description' => 'Change active payment term', 'roles' => ['admin', 'bursar']], 
                    ['name' => 'bursary.paycategory.view', 'description' => 'view list of student payment category', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.paycategory.create', 'description' => 'create student payment category', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.paycategory.edit', 'description' => 'edit student  payment category', 'roles' => ['admin', 'bursar']],   
                    ['name' => 'bursary.paycategory.status', 'description' => 'change student  payment category status', 'roles' => ['admin', 'bursar']],   
                ],
                'mod_links' => json_encode(['link' => 'bursary.setup', 'permission' => 'bursary.setup']),
                'mod_description' => 'setup bursary module',
                'is_sidebar' => 'YES', 
                'mod_icon' => 'pe-7s-tools', 
                'children' => [
                    [
                        'mod_name' => 'Payment Instalment',
                        'mod_links' => json_encode(['link' => 'bursary.setup', 'permission' => 'bursary.setup']),
                        'mod_description' => 'payment instalment percentages',
                        'is_sidebar' => 'NO',  
                        'mod_icon' => 'pe-7s-timer',      
                    ],
                    [
                        'mod_name' => 'Payment Name',
                        'mod_links' => json_encode(['link' => 'bursary.setup', 'permission' => 'bursary.setup']),
                        'mod_description' => 'payment name and properties',
                        'is_sidebar' => 'NO',  
                        'mod_icon' => 'pe-7s-ribbon',       
                    ],
                    [
                        'mod_name' => 'Bursary Settings',                     
                        'mod_links' => json_encode(['link' => 'bursary.setup', 'permission' => 'bursary.setup']),
                        'mod_description' => 'Bursary settings',
                        'is_sidebar' => 'NO', 
                        'mod_icon' => 'pe-7s-tools',             
                    ],
                    [
                        'mod_name' => 'Student Payment Category',
                        'mod_links' => json_encode(['link' => 'bursary.setup', 'permission' => 'bursary.setup']),
                        'mod_description' => 'Student Payment Category',
                        'is_sidebar' => 'NO',  
                        'mod_icon' => 'pe-7s-keypad',            
                    ],                    
                ]
            ], 

            [
                'mod_name' => ' Schedule Fees',
                'permissions' => [
                    ['name' => 'bursary.payschedule.view', 'description' => 'view payment schedule', 'roles' => ['admin', 'bursar']],  
                    ['name' => 'bursary.payschedule.edit', 'description' => 'edit or set payment schedule', 'roles' => ['admin', 'bursar']],  
                ],
                'mod_links' => json_encode(['link' => 'bursary.payment.schedule', 'permission' => 'bursary.payschedule.view']),
                'mod_description' => 'Payment Schedule',
                'is_sidebar' => 'YES', 
                'mod_icon' => 'lnr-calendar-full', 
                'children' => [],                           
            ],
            
            [
                'mod_name' => 'Pay Fees',
                'permissions' => [
                    ['name' => 'bursary.payfees.client', 'description' => 'this allows a client to pay fees', 'roles' => ['student']],  
                ],
                'mod_links' => json_encode(['link' => 'bursary.payment.info', 'permission' => 'bursary.payfees.client']),
                'mod_description' => 'pay fees for client module',
                'is_sidebar' => 'YES', 
                'children' => [],
                'mod_icon' => 'pe-7s-cash',
            ],
            
            [
                'mod_name' => 'Pay Cash',
                'permissions' => [
                    ['name' => 'bursary.paycash.admin', 'description' => 'this allows an admin to pay cash', 'roles' => ['admin', 'bursar']],  
                ],
                'mod_links' => json_encode(['link' => 'bursary.payment.cash', 'permission' => 'bursary.paycash.admin']),
                'mod_description' => 'pay cash for admin module',
                'is_sidebar' => 'YES', 
                'children' => [],
                'mod_icon' => 'pe-7s-cash',
            ],

            [
                'mod_name' => ' History',
                'permissions' => [
                    ['name' => 'bursary.payhistory.view', 'description' => 'view pay history page', 'roles' => ['admin', 'bursar', 'student']],
                    ['name' => 'bursary.payhistory.details', 'description' => 'view a single payment transaction', 'roles' => ['admin', 'bursar', 'student']],  
                    ['name' => 'bursary.payhistory.status', 'description' => 'change the status of a single payment transaction', 'roles' => ['admin', 'bursar', 'student']],  
                ],
                'mod_links' => json_encode(['link' => 'bursary.payment.history', 'permission' => 'bursary.payhistory.view']),
                'mod_description' => 'payment history module',
                'is_sidebar' => 'YES', 
                'children' => [],
                'mod_icon' => 'lnr-history',
            ],

            [
                'mod_name' => ' Report',
                'permissions' => [
                    ['name' => 'bursary.report.view', 'description' => 'view bursary report page', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.paylist.view', 'description' => 'view payment list', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.debtorlist.view', 'description' => 'view debtor list', 'roles' => ['admin', 'bursar']], 
                ],
                'mod_links' => json_encode(['link' => 'bursary.payment.overview', 'permission' => 'bursary.report.view']),
                'mod_description' => 'bursary report module',
                'is_sidebar' => 'YES', 
                'mod_icon' => 'pe-7s-graph3', 
                'children' => [
                    [
                        'mod_name' => 'Payment List',
                        'mod_links' => json_encode(['link' => 'bursary.payment.overview', 'permission' => 'bursary.report.view']),
                        'mod_description' => 'view payment list ',
                        'is_sidebar' => 'NO',  
                        'mod_icon' => 'pe-7s-note2',     
                    ],
                    [
                        'mod_name' => 'Debtors List',
                        'mod_links' => json_encode(['link' => 'bursary.payment.overview', 'permission' => 'bursary.report.view']),
                        'mod_description' => 'view debtors list',
                        'is_sidebar' => 'NO', 
                        'mod_icon' => 'pe-7s-news-paper',      
                    ],
                ]
            ], 

            // [
            //     'mod_name' => 'Manage Student Pay Category',
            //     'permissions' => [
            //         ['name' => 'bursary.student.paycategory.edit', 'description' => 'this allows an admin to edit pay category for registered students', 'roles' => ['admin', 'bursar']],  
            //     ],
            //     'mod_links' => json_encode(['link' => 'bursary.registration.payCategory', 'permission' => 'bursary.student.paycategory.edit']),
            //     'mod_description' => 'manage pay category for registered students',
            //     'is_sidebar' => 'YES', 
            //     'children' => [],
            //     'mod_icon' => 'pe-7s-note',
            // ],

        ];

            /*********************
         * Insert into package and module database
         */

        $package = Package::firstOrCreate([
            'pac_name' => 'Bursary',
            'pac_code' => 'bursary',
            'pac_icon' => 'pe-7s-cash',
            'pac_description' => 'bursary package',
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
                Permission::updateOrCreate([
                    'name' => $perm['name'],
                    'description' => $perm['description'],
                    'roles' => json_encode($perm['roles']),
                    'module_id' => $moduleCreated->id,
                ]);              
            }

        } 


    }




}
