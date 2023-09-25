<?php

use App\Module;
use App\ModuleChild;
use App\Package;
use App\Permission;
use App\Plan;
use Illuminate\Database\Seeder;

class AdmissionModuleSeeder extends Seeder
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
                    ['name' => 'admission.setup', 'description' => 'view admission setup page', 'roles' => ['admin']],
                    ['name' => 'admission.manage_admission.view', 'description' => 'view list of created admissions', 'roles' => ['admin']],
                    ['name' => 'admission.manage_admission.create', 'description' => 'create new admission', 'roles' => ['admin']],
                    ['name' => 'admission.manage_admission.edit', 'description' => 'edit admission details', 'roles' => ['admin']],
                    ['name' => 'admission.manage_admission_batch.view', 'description' => 'view list of created admission batches', 'roles' => ['admin']],
                    ['name' => 'admission.manage_admission_batch.create', 'description' => 'create new admission batch', 'roles' => ['admin']],
                    ['name' => 'admission.manage_admission_batch.edit', 'description' => 'edit admission batch details', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'app.admission.setup', 'permission' => 'admission.setup']),
                'mod_description' => 'Manage admission and admission batches',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-tools',       
                'children' => [
                    [
                        'mod_name' => 'Manage Admission',
                        'mod_links' => json_encode(['link' => 'app.admission.setup', 'permission' => 'admission.setup']),
                        'mod_description' => 'Admission and application batches management',
                        'is_sidebar' => 'NO',
                        'mod_icon' => ''     
                    ],
                ],
            ],
            
            [
                'mod_name' => 'Application Processing',
                'permissions' => [
                    ['name' => 'admission.process_admission', 'description' => 'view admission processing page', 'roles' => ['admin']],
                    ['name' => 'admission.process_admission.autoadmit', 'description' => 'this permission covers auto-admission', 'roles' => ['admin']],
                    ['name' => 'admission.process_admission.form.process', 'description' => 'this permission allow user to process admission of a student', 'roles' => ['admin']],                  
                    ['name' => 'admission.process_admission.form.edit', 'description' => 'this permission allow user to edit application form of students', 'roles' => ['admin']],                  
                    ['name' => 'admission.process_admission.form.view', 'description' => 'this permission allow user to view application form', 'roles' => ['admin']],                  
                ],
                'mod_links' => json_encode(['link' => 'app.admission.process_admission', 'permission' => 'admission.process_admission']),
                'mod_description' => 'This module lists all applicants forms for processing',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-repeat',      
                'children' => [], 
            ],
            [
                'mod_name' => 'Admission Report',
                'permissions' => [
                    ['name' => 'admission.report', 'description' => 'This permission allows users to view details on admission', 'roles' => ['admin']],                 
                ],
                'mod_links' => json_encode(['link' => 'app.admission.report', 'permission' => 'admission.report']),
                'mod_description' => 'View Admission Report',
                'is_sidebar' => 'YES',
                'mod_icon' => 'lnr-chart-bars',
                'children' => [],      
            ],
            [
                'mod_name' => 'My Application',
                'permissions' => [
                    ['name' => 'app.admission.my_application.view', 'description' => 'Allows parent view the record of all applications made.', 'roles' => ['parent']],
                    ['name' => 'app.admission.my_application.edit', 'description' => 'Edit application details', 'roles' => ['parent']],
                    ['name' => 'app.admission.my_application.appform', 'description' => 'View application form', 'roles' => ['parent']],
                    ['name' => 'app.admission.my_application.openadmission', 'description' => 'View the list of open admissions', 'roles' => ['parent']],                    
                ],
                'mod_links' => json_encode(['link' => 'app.admission.my_application', 'permission' => 'app.admission.my_application.view']),
                'mod_description' => 'View all applications',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-users',
                'children' => [],      
            ],
        ];

            /*********************
         * Insert into package and module database
         */

        $package = Package::updateOrCreate([
            'pac_name' => 'Admission',
            'pac_code' => 'admission',
            'pac_icon' => 'pe-7s-user',
            'pac_description' => 'admission package',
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
