<?php

use App\Module;
use App\ModuleChild;
use App\Package;
use App\Permission;
use App\Plan;
use Illuminate\Database\Seeder;

class DashboardModuleSeeder extends Seeder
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
         * create list of dashboard modules and its permission
         */
       
        $modules = [          
           
            [
            'mod_name' => 'Chart',
            'mod_links' => json_encode(['link' => 'home', 'permission' => 'dashboard.view']),           
            'mod_description' => 'school portal dashboard chart',
            'permissions' => [['name' => 'dashboard.view', 'description' => 'view school dashboard', 'roles' => ['user']]],
            'is_sidebar' => 'YES',
            'mod_icon' => 'pe-7s-news-paper',  
            'children' => [],      
            ], 
                   
        ];

        /*********************
         * Insert into package and module database
         */

        $package = Package::updateOrCreate([
            'pac_name' => 'Dashboard',
            'pac_code' => 'dashboard',
            'pac_icon' => 'pe-7s-display2',
            'pac_description' => 'school portal dashboard',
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
