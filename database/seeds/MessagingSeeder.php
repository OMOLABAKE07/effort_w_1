<?php

use App\Module;
use App\Package;
use App\Plan;
use App\Permission;
use Illuminate\Database\Seeder;

class MessagingSeeder extends Seeder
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
                'mod_name' => 'Manage Messages',
                'permissions' => [
                    ['name' => 'messaging.view', 'description' => 'view messaging page', 'roles' => ['admin','staff','parent']],
                    ['name' => 'messaging.create_mail', 'description' => 'create a mail', 'roles' => ['admin','staff','parent']],
                    ['name' => 'messaging.view_mail', 'description' => 'view mails', 'roles' => ['admin','staff','parent']],
                    ['name' => 'messaging.archive_mail', 'description' => 'archive mails', 'roles' => ['admin','staff','parent']],
                    ['name' => 'messaging.delete_mail', 'description' => 'delete mails', 'roles' => ['admin','staff','parent']],
                    ['name' => 'messaging.view_chat', 'description' => 'view chats', 'roles' => ['admin','staff','parent']],
                    ['name' => 'messaging.create_sms', 'description' => 'create an sms', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'messaging', 'permission' => 'messaging.view']),
                'mod_description' => 'Manage all messaging activities',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-mail',       
                'children' => [],
            ],
        ];

            /*********************
         * Insert into package and module database
         */

        $package = Package::updateOrCreate([
            'pac_name' => 'Messaging',
            'pac_code' => 'messaging',
            'pac_icon' => 'pe-7s-mail',
            'pac_description' => 'messaging package',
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
