<?php

namespace Database\Seeders;

use App\Module;
use App\Package;
use App\Permission as AppPermission;
use App\Plan;
use Illuminate\Database\Seeder;

class ResultModuleSeeder extends Seeder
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

    private function seedData()
    {

        /***************************
         * create list of modules and its permission
         */
        $modules = [

            [
                'mod_name' => 'Setup',
                'permissions' => [
                    ['name' => 'result.admin.setup', 'description' => 'does all result setup', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'result.admin.setup', 'permission' => 'result.admin.setup']),
                'mod_description' => 'Manage all result setup',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-tools',
                'children' => [],
            ],
            [
                'mod_name' => 'Upload Scores',
                'permissions' => [
                    ['name' => 'result.admin.score.download', 'description' => 'Download score template for upload', 'roles' => ['admin', 'subject_teacher']],
                    ['name' => 'result.admin.upload.score', 'description' => 'Upload score for downloaded template', 'roles' => ['admin', 'subject_teacher']],
                    ['name' => 'result.admin.view.score', 'description' => 'View uploaded score', 'roles' => ['admin', 'subject_teacher']],
                    ['name' => 'result.view.admin.features', 'description' => 'View Admin related features such as all classes, all programmes and all subjects for result upload', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'result.admin.upload', 'permission' => 'result.admin.upload.score']),
                'mod_description' => 'Manage Result Uploads',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-cloud-upload',
                'children' => [],
            ],
            [
                'mod_name' => 'Result Consideration',
                'permissions' => [
                    ['name' => 'result.admin.consideration', 'description' => 'View result consideration page', 'roles' => ['admin']],
                    ['name' => 'consider-result.view.admin.features', 'description' => 'View Admin related features such as all classes, all programmes and all subjects for result consideration', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'result.admin.consideration', 'permission' => 'result.admin.consideration']),
                'mod_description' => 'Manage Result Consideration',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-shuffle',
                'children' => [],
            ],
            [
                'mod_name' => ' Result Edit',
                'permissions' => [
                    ['name' => 'result.edit', 'description' => 'result edit page', 'roles' => ['admin', 'subject_teacher']],
                    ['name' => 'result.edit.vet', 'description' => 'vet result page', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'result.edit.tiles', 'permission' => 'result.edit']),
                'mod_description' => 'Manage Result Edit',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-news-paper',
                'children' => [],
            ],
            [
                'mod_name' => 'Score Sheet',
                'permissions' => [
                    ['name' => 'result.admin.view.scoresheet', 'description' => 'view scoresheet for assigned classes', 'roles' => ['admin', 'classteacher']],
                ],
                'mod_links' => json_encode(['link' => 'result.admin.view.scoresheet', 'permission' => 'result.admin.view.scoresheet']),
                'mod_description' => 'Manage student scoresheet',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-news-paper',
                'children' => [],
            ],
            [
                'mod_name' => 'Broadsheet',
                'permissions' => [
                    ['name' => 'result.admin.view.broadsheet', 'description' => 'view broadsheet for assigned classes', 'roles' => ['admin', 'classteacher']],
                    ['name' => 'broadsheet.view.admin.features', 'description' => 'View Admin related features such as all classes, all programmes and all subjects for result broadsheet', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'result.broadsheet', 'permission' => 'result.admin.view.broadsheet']),
                'mod_description' => 'View class Broadsheet',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-note2',
                'children' => [],
            ],
            [
                'mod_name' => 'Summary Sheet',
                'permissions' => [
                    ['name' => 'result.admin.view.summarysheet', 'description' => 'view summary sheet on grade distribution', 'roles' => ['admin', 'classteacher']],
                ],
                'mod_links' => json_encode(['link' => 'result.summarysheet', 'permission' => 'result.admin.view.summarysheet']),
                'mod_description' => 'View Summary Sheet',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-map',
                'children' => [],
            ],
            [
                'mod_name' => 'Continuous Assessment',
                'permissions' => [
                    ['name' => 'result.client.cabreakdown', 'description' => 'view continuous assessment', 'roles' => ['student']],
                ],
                'mod_links' => json_encode(['link' => 'result.client.cabreakdown', 'permission' => 'result.client.cabreakdown']),
                'mod_description' => 'Manage Continuous Assessment',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-id',
                'children' => [],
            ],
            [
                'mod_name' => 'Report Card',
                'permissions' => [
                    ['name' => 'result.client.reportsheet', 'description' => 'view report card', 'roles' => ['student']],
                ],
                'mod_links' => json_encode(['link' => 'result.client.reportsheet', 'permission' => 'result.client.reportsheet']),
                'mod_description' => 'Manage Classroom',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-id',
                'children' => [],
            ],
            [
                'mod_name' => 'Report Sheet',
                'permissions' => [
                    ['name' => 'result.admin.reportsheet.classlist.view', 'description' => 'view assigned class students and their results', 'roles' => ['admin', 'classteacher']],
                    ['name' => 'report-sheet.view.admin.features', 'description' => 'View Admin related features such as all classes, all programmes and all subjects for reportsheet', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'result.admin.reportsheet.landingPage', 'permission' => 'result.admin.reportsheet.classlist.view']),
                'mod_description' => 'View Class List and Result',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-id',
                'children' => [],
            ],
            [
                'mod_name' => 'Comment Bank',
                'permissions' => [
                    ['name' => 'result.comment.bank', 'description' => 'view comment bank page', 'roles' => ['admin', 'classteacher']],
                ],
                'mod_links' => json_encode(['link' => 'result.comment_bank.index', 'permission' => 'result.view.commentbank']),
                'mod_description' => 'Manage comment bank',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-culture',
                'children' => [],
            ],
            [
                'mod_name' => 'Messaging',
                'permissions' => [
                    ['name' => 'result.admin.messaging', 'description' => 'Send results to students via Email, whatsapp, sms', 'roles' => ['admin', 'classteacher']],
                    ['name' => 'result.admin.messaging.sms.send', 'description' => 'Send results to students by sms', 'roles' => ['admin', 'classteacher']],
                    ['name' => 'result.admin.messaging.whatsapp.send', 'description' => 'Send results to students by whatsapp', 'roles' => ['admin', 'classteacher']],
                    ['name' => 'result.admin.messaging.email.send', 'description' => 'Send results to students by email', 'roles' => ['admin', 'classteacher']],
                    ['name' => 'result-messaging.view.admin.features', 'description' => 'View Admin related features such as all classes, all programmes and all subjects for result messaging', 'roles' => ['admin']],
                ],
                'mod_links' => json_encode(['link' => 'result.admin.messaging', 'permission' => 'result.admin.messaging']),
                'mod_description' => 'Manage Result Messages',
                'is_sidebar' => 'YES',
                'mod_icon' => 'pe-7s-mail',
                'children' => [],
            ],


        ];
        /*********************
         * Insert into package and module database
         */

        $package = Package::updateOrCreate([
            'pac_name' => 'Result',
            'pac_code' => 'result',
            'pac_icon' => 'pe-7s-note2',
            'pac_description' => 'my result package',
            'pac_status' => 'active',
        ]);

        foreach ($modules as $modkey => $module) {
            $moduleCreated = Module::firstOrNew([
                'mod_name' => $module['mod_name']
            ]);

            $moduleCreated->mod_links = $module['mod_links'];
            $moduleCreated->mod_description = $module['mod_description'];
            $moduleCreated->is_sidebar = $module['is_sidebar'];
            $moduleCreated->mod_icon = $module['mod_icon'];


            $moduleCreated->save();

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
                $permission = AppPermission::firstOrNew([
                    'name' => $perm['name'],
                    'module_id' => $moduleCreated->id,
                ]);
                $permission->description = $perm['description'];
                $permission->roles = json_encode($perm['roles']);
                $permission->save();
                // AppPermission::updateOrCreate([
                //     'name' => $perm['name'],
                //     'description' => $perm['description'],
                //     'roles' => json_encode($perm['roles']),
                //     'module_id' => $moduleCreated->id,
                // ]);
            }
        }
    }
}
