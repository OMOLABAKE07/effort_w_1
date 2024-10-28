<?php

namespace Database\Seeds;

use App\Module;
use App\Package;
use App\Permission;
use App\Plan;
use Illuminate\Database\Seeder;

class FinanceModuleSeeder extends Seeder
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
                'mod_name' => 'Vendors',
                'permissions' => [
                    ['name' => 'finance.vendor.create', 'description' => 'create a new vendor', 'roles' => ['admin']],
                    ['name' => 'finance.vendor.view', 'description' => 'view details of a created vendor', 'roles' => ['admin']],
                    ['name' => 'finance.vendor.edit', 'description' => 'update vendor details', 'roles' => ['admin']],
                    ['name' => 'finance.vendor.delete', 'description' => 'delete a created vendor', 'roles' => ['admin']]
                ],
                'mod_links' => json_encode(['link' => 'vendor', 'permission' => 'finance.vendor.view']),
                'mod_description' => 'Manage all Vendors',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-user-female',       
                'children' => [],
            ],
            [
                'mod_name' => 'Chart of Accounts',
                'permissions' => [
                    ['name' => 'finance.accountchart.view', 'description' => 'view all created Chart of Accounts', 'roles' => ['admin']],
                    ['name' => 'finance.accountchart.create', 'description' => 'create a new Chart of Account', 'roles' => ['admin']],
                    ['name' => 'finance.accountchart.edit', 'description' => 'update created Chart of Account details', 'roles' => ['admin']],
                    ['name' => 'finance.accountchart.delete', 'description' => 'delete a created CHart of Account', 'roles' => ['admin']]
                ],
                'mod_links' => json_encode(['link' => 'finance.chart-of-account', 'permission' => 'finance.accountchart.view']),
                'mod_description' => 'Manage all Account Heads',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-bookmarks',       
                'children' => [],
            ],      
            [
                'mod_name' => 'Payment Vouchers',
                'permissions' => [
                    ['name' => 'finance.voucher.view', 'description' => 'view all created Payment Vouchers', 'roles' => ['admin']],
                    ['name' => 'finance.voucher.create', 'description' => 'create a new Payment Voucher', 'roles' => ['admin']],
                    ['name' => 'finance.voucher.edit', 'description' => 'update created Payment Voucher details', 'roles' => ['admin']],
                    ['name' => 'finance.voucher.delete', 'description' => 'delete a created Payment Voucher', 'roles' => ['admin']],
                    ['name' => 'finance.voucher.pay', 'description' => 'post payments made for a Payment Voucher', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'finance.transactions', 'permission' => 'finance.voucher.view']),
                'mod_description' => 'Manage all Payment Vouchers',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-note2',       
                'children' => [],
            ],
            [
                'mod_name' => 'Voucher Transactions',
                'permissions' => [
                    ['name' => 'finance.voucher.transaction.view', 'description' => 'view all payments made for Payment Vouchers', 'roles' => ['admin']],
                    ['name' => 'finance.voucher.transaction.approve', 'description' => 'approve or decline a payment transaction for Payment Vouchers', 'roles' => ['admin']]
                ],
                'mod_links' => json_encode(['link' => 'finance.transactions.approval', 'permission' => 'finance.voucher.transaction.view']),
                'mod_description' => 'Manage Transactions for Payment Vouchers',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-albums',       
                'children' => [],
            ],
            [
                'mod_name' => 'Account Statement',
                'permissions' => [
                    ['name' => 'finance.accountstatement.view', 'description' => 'view Statement of Account', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'finance.account_statement', 'permission' => 'finance.accountstatement.view']),
                'mod_description' => 'Manage Statement of Account',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-news-paper',       
                'children' => [],
            ]
        ];
        /*********************
        * Insert into package and module database
        */

        $package = Package::updateOrCreate([
            'pac_name' => 'Finance',
            'pac_code' => 'finance',
            'pac_icon' => 'pe-7s-credit',
            'pac_description' => 'my school finances package',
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
