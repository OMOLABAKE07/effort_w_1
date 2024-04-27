<?php

use App\Module;
use App\Package;
use App\Permission;
use App\Plan;
use Illuminate\Database\Seeder;

class NewBursaryModuleSeeder extends Seeder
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
                'mod_name' => 'Payment Schedule',
                'permissions' => [
                    ['name' => 'bursary.payschedule.view.new', 'description' => 'view payment schedule', 'roles' => ['admin', 'bursar']],  
                    ['name' => 'bursary.payschedule.set', 'description' => 'set payment schedule', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.payschedule.edit.new', 'description' => 'edit payment schedule', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.payschedule.invoice.generate', 'description' => 'generate student invoices', 'roles' => ['admin', 'bursar']],
                ],
                'mod_links' => NULL,
                'mod_description' => 'Manage school payment schedules',
                'is_sidebar' => 'YES', 
                'mod_icon' => 'pe-7s-ribbon', 
                'children' => [
                    [
                        'mod_name' => 'Set Schedule',
                        'mod_links' => json_encode(['link' => 'bursary.payment.schedule', 'permission' => 'bursary.payschedule.set']),
                        'mod_description' => 'Set payment schedules for students per class',
                        'is_sidebar' => 'YES',  
                        'mod_icon' => 'pe-7s-settings',      
                    ],
                    [
                        'mod_name' => 'Generate Invoice',
                        'mod_links' => json_encode(['link' => 'bursary.view_pay_schedule', 'permission' => 'bursary.payschedule.invoice.generate']),
                        'mod_description' => 'View set schedules for a class and generate invoice for the class',
                        'is_sidebar' => 'YES',  
                        'mod_icon' => 'pe-7s-voicemail',       
                    ],
                ],                           
            ],

            [
                'mod_name' => 'Student Account',
                'permissions' => [
                    ['name' => 'bursary.payschedule.invoice.send', 'description' => 'send student invoices to parents', 'roles' => ['admin', 'bursar']], 
                    ['name' => 'bursary.class_ledger.view', 'description' => 'view class ledger', 'roles' => ['admin', 'bursar']],  
                    ['name' => 'bursary.student_ledger.view', 'description' => 'view student ledger', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.invoice', 'description' => 'view student invoice', 'roles' => ['admin', 'bursar', 'student', 'parent']], 
                    ['name' => 'bursary.payfees.client.new', 'description' => 'this allows a client to pay fees', 'roles' => ['bursar', 'admin', 'student']],
                    ['name' => 'bursary.paycash.admin.new', 'description' => 'this allows an admin to pay cash', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.report.view.new', 'description' => 'view bursary report page', 'roles' => ['admin', 'bursar']],
                ],
                'mod_links' => NULL,
                'mod_description' => 'Student Account',
                'is_sidebar' => 'YES', 
                'mod_icon' => 'pe-7s-note2', 
                'children' => [
                    [
                        'mod_name' => 'Class Ledger',
                        'mod_links' => json_encode(['link' => 'bursary.class_ledger', 'permission' => 'bursary.class_ledger.view']),
                        'mod_description' => 'View class ledger and individual student ledger',
                        'is_sidebar' => 'YES', 
                        'mod_icon' => 'pe-7s-notebook',                           
                    ],
                    [
                        'mod_name' => 'Send Invoice',
                        'mod_links' => json_encode(['link' => 'bursary.invoice.admin.messaging', 'permission' => 'bursary.payschedule.invoice.send']),
                        'mod_description' => 'Send student invoice via different messaging channels',
                        'is_sidebar' => 'YES',  
                        'mod_icon' => 'pe-7s-mail-open',       
                    ],
                    [
                        'mod_name' => 'Pay Fees',
                        'mod_links' => json_encode(['link' => 'bursary.payment.info', 'permission' => 'bursary.payfees.client.new']),
                        'mod_description' => 'pay fees for client module',
                        'is_sidebar' => 'YES', 
                        'children' => [],
                        'mod_icon' => 'pe-7s-cash',
                    ],
                    [
                        'mod_name' => 'Pay Cash',
                        'mod_links' => json_encode(['link' => 'bursary.payment.cash', 'permission' => 'bursary.paycash.admin.new']),
                        'mod_description' => 'pay cash for admin module',
                        'is_sidebar' => 'NO', 
                        'children' => [],
                        'mod_icon' => 'pe-7s-cash',
                    ],
                    [
                        'mod_name' => ' Report',
                        'mod_links' => json_encode(['link' => 'bursary.payment.overview', 'permission' => 'bursary.report.view.new']),
                        'mod_description' => 'bursary report module',
                        'is_sidebar' => 'YES', 
                        'mod_icon' => 'pe-7s-graph3', 
                        'children' => []
                    ], 
                ],                           
            ],

            [
                'mod_name' => 'Online Transactions',
                'permissions' => [
                    ['name' => 'bursary.transaction.view', 'description' => 'view and manage online transactions', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.transaction.revenue.view', 'description' => 'view and manage revenues from online transactions', 'roles' => ['admin', 'bursar']],  
                    ['name' => 'bursary.transaction.settlement.view', 'description' => 'view and manage settlements from online transactions', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.transaction.reconciliation.view', 'description' => 'view and manage reconciliations from online transactions', 'roles' => ['admin', 'bursar']],
                ],
                'mod_links' => NULL,
                'mod_description' => 'view and manage online transactions',
                'is_sidebar' => 'YES', 
                'mod_icon' => 'pe-7s-note2',
                'children' => [
                    [
                        'mod_name' => 'Transaction',
                        'mod_links' => json_encode(['link' => 'bursary.online_transaction.new', 'permission' => 'bursary.transaction.view']),
                        'mod_description' => 'View and manage online transactions for students',
                        'is_sidebar' => 'YES',  
                        'mod_icon' => 'pe-7s-note2',      
                    ],
                    [
                        'mod_name' => 'Revenue',
                        'mod_links' => json_encode(['link' => 'bursary.online_transaction.revenue', 'permission' => 'bursary.transaction.revenue.view']),
                        'mod_description' => 'View revenue from transactions',
                        'is_sidebar' => 'YES',  
                        'mod_icon' => 'pe-7s-map',       
                    ],
                    [
                        'mod_name' => 'Settlement',
                        'mod_links' => json_encode(['link' => 'bursary.online_transaction.settlement', 'permission' => 'bursary.transaction.settlement.view']),
                        'mod_description' => 'Manage settlements from transactions',
                        'is_sidebar' => 'YES',  
                        'mod_icon' => 'pe-7s-drawer',       
                    ],
                    [
                        'mod_name' => 'Reconciliation',
                        'mod_links' => json_encode(['link' => 'bursary.online_transaction.reconciliation', 'permission' => 'bursary.transaction.reconciliation.view']),
                        'mod_description' => 'Manage reconciliations from transactions',
                        'is_sidebar' => 'YES',  
                        'mod_icon' => 'pe-7s-box1',       
                    ],
                ],                           
            ],

            [
                'mod_name' => 'Wallet',
                'permissions' => [
                    ['name' => 'bursary.wallet.student.view', 'description' => 'view student wallet', 'roles' => ['admin', 'bursar']],
                    ['name' => 'bursary.wallet.school.view', 'description' => 'view school wallet', 'roles' => ['admin', 'bursar']],
                ],
                'mod_links' => NULL,
                'mod_description' => 'view and manage student and school wallets',
                'is_sidebar' => 'YES', 
                'mod_icon' => 'pe-7s-wallet',
                'children' => [
                    [
                        'mod_name' => 'Student',
                        'mod_links' => json_encode(['link' => 'bursary.student.wallet', 'permission' => 'bursary.wallet.student.view']),
                        'mod_description' => 'View and manage student wallet',
                        'is_sidebar' => 'YES',  
                        'mod_icon' => 'pe-7s-wallet',      
                    ],
                    [
                        'mod_name' => 'School',
                        'mod_links' => json_encode(['link' => 'bursary.school.wallet', 'permission' => 'bursary.wallet.school.view']),
                        'mod_description' => 'View school wallet',
                        'is_sidebar' => 'YES',  
                        'mod_icon' => 'pe-7s-wallet',       
                    ]
                ],                           
            ],

            [
                'mod_name' => 'Payment History',
                'permissions' => [
                    ['name' => 'bursary.payhistory.view.new', 'description' => 'view pay history page', 'roles' => ['admin', 'bursar', 'student']],
                    ['name' => 'bursary.payhistory.details.new', 'description' => 'view a single payment transaction', 'roles' => ['admin', 'bursar', 'student']],  
                    ['name' => 'bursary.payhistory.status.new', 'description' => 'change the status of a single payment transaction', 'roles' => ['admin', 'bursar', 'student']],  
                ],
                'mod_links' => json_encode(['link' => 'bursary.payment.history', 'permission' => 'bursary.payhistory.view.new']),
                'mod_description' => 'payment history module',
                'is_sidebar' => 'YES', 
                'children' => [],
                'mod_icon' => 'lnr-history',
            ],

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
