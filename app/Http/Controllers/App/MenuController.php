<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Module;
use App\Package;
use App\MyPlan;
use App\Tenant;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\Tenant\Permission;
use App\Tenant\SessionTerm;
use App\Tenant\Stage;
use App\Tenant\SubSchool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use App\Tenant\BursaryInvoice;
use App\Tenant\StudentRegistration;


class MenuController extends Controller
{

    public function userMenu(Request $request)
    {
        //dd($request->user()->getAllPermissions());
        ////get user
        $user = Auth::user();

        //dd(Cookie::get('current_sub_school'));
        /*******************************************************************************
         *  // $prems = Permission::where('module_id', 2)->orWhere('module_id', 3)->get();

            // foreach ($prems as $key => $p) {
            //     Auth::user()->givePermissionTo(['name' => $p->name, 'sub_schoool_id' => 1]);
            // }
         */
        /********************
         * get list of package with modules and its childern in a nested format from the databse based on the school present sunscription
         */

        /////get plaID with active subscription
        $sub_school_id = Cookie::get('current_sub_school');

        $stage = (!is_null($sub_school_id)) ? Stage::where('sub_school_id', $sub_school_id)->first()->status : null;

        $st = SessionTerm::where(['status' => 'active', 'sub_school_id' => $sub_school_id])->first();

        $state_lga = SubSchool::join('state_lgas', 'state_lgas.id', 'sub_schools.lga_id')
            ->join('states', 'states.id', 'state_lgas.state_id')
            ->where('state_lgas.state_id', 27)
            ->first();

        $subscription = null;
        if (!is_null($sub_school_id) && !is_null($st)) {
            $subscription = getActiveSubscription($sub_school_id);
        }

        if (!is_null($subscription) && !is_null($sub_school_id) && $stage == 'live') {

            $agent_plan = MyPlan::where('id', $subscription->agent_plan_id)->first();
            $planID = $agent_plan->plan_id;

            $menus = Package::with(['modules' => function ($query) use ($planID) {

                $query->whereHas('plans', function ($query) use ($planID) {
                    $query->where('plan_id', $planID);
                    $query->where('mod_status', 'active');
                });
            }])->get();


            /********************
             * declare an empty array
             */
            $menuArray = [
                [
                    'header' => true,
                    'title' => "Module Navigation"
                ]
            ];

            /********
             * Loop through the package and store the name of each package
             */
            foreach ($menus as $key => $menu) {
                $array = [
                    'title' => $menu->pac_name,
                    'icon' => $menu->pac_icon,
                    'child' => []
                ];

                /********
                 * Loop through the modules in the present package
                 */
                foreach ($menu->modules as $key => $module) {

                    /*******************
                     * If the array link is null then it has a child, create a child array for it and push the value to the array else just push only the module data
                     */
                    if ($module->parent_id == null && $module->mod_links != null) {

                        /*******************
                         * Check if the user has permission to acesss module
                         */
                        if ($user->can(json_decode($module->mod_links, true)['permission']) && $module->is_sidebar == 'YES' && json_decode($module->mod_links, true)['permission'] != 'core.setup') {
                            $childArr = [
                                'title' => $module->mod_name,
                                'to' => json_decode($module->mod_links, true)['link'],
                            ];

                            array_push($array['child'], $childArr);
                        }
                    } else {

                        $modArr = [
                            'title' => $module->mod_name,
                            'child' => []
                        ];

                        /**************
                         * get all modules from the database with the parent ID of current module
                         */
                        $mod = Module::where('parent_id', $module->id)->whereHas('plans', function ($query) use ($planID) {
                            $query->where('plan_id', $planID);
                            $query->where('mod_status', 'active');
                        })->get();
                        foreach ($mod as $key => $m) {
                            /*******************
                             * Check if the user has permission to acesss child module and push the child module into its parent module
                             */
                            if ($user->can(json_decode($m->mod_links, true)['permission']) && $m->is_sidebar == 'YES') {
                                $childArr = [
                                    'title' => $m->mod_name,
                                    'to' => json_decode($m->mod_links, true)['link'],
                                ];
                                array_push($modArr['child'], $childArr);
                            }
                        }

                        /*******************
                         * Check if the if the module has any child, if no remove the module, if yes push it to the package
                         */
                        if (empty($modArr['child'])) {
                            unset($modArr);
                        } else {
                            array_push($array['child'], $modArr);
                        }
                    }
                }
                /*******************
                 * Push the package array with its modules into the empty declered (package) only if it has one or more child
                 */
                if (empty($array['child'])) {
                    unset($array);
                } else {
                    array_push($menuArray, $array);
                }
            }


            return response()->json(['menu' => $menuArray]);
        } else {

            if ($user->can('core.setup') || in_array($user->is_admin, ['1', '2'])) {
                if (blank($state_lga)) {
                    $menuArray = [
                        [
                            'header' => true,
                            'title' => "Main School Navigation"
                        ],
                        [
                            'title' => "Installation Process",
                            'icon' => "pe-7s-tools",
                            'to' => "setup",
                        ],
                        [
                            'title' => "Subscription",
                            'icon' => "pe-7s-tools",
                            'to' => "app.subscription",
                        ],
                        [
                            'title' => "Session/Weeks Manager",
                            'icon' => "pe-7s-tools",
                            'to' => "academics.session-week-term",
                        ],
                    ];
                } else {
                    $menuArray = [
                        [
                            'header' => true,
                            'title' => "Main School Navigation"
                        ],
                        [
                            'title' => "Installation Process",
                            'icon' => "pe-7s-tools",
                            'to' => "setup",
                        ],
                        [
                            'title' => "Subscription",
                            'icon' => "pe-7s-tools",
                            'to' => "app.subscription",
                        ],
                        [
                            'title' => "Session/Weeks Manager",
                            'icon' => "pe-7s-tools",
                            'to' => "academics.session-week-term",
                        ],
                        [
                            'title' => "OGSERA",
                            'icon' => "pe-7s-tools",
                            'child' => [
                                [
                                    'title' => "Generate LIN",
                                    'to' => "ogsera.learners.index",
                                ],

                                [
                                    'title' => "Sync Registration to OGSERA",
                                    'to' => "ogsera.registration.sync",
                                ],

                                [
                                    'title' => "Subject Mapping",
                                    'to' => "ogsera.subject_mapping",
                                ],

                            ],
                        ],

                    ];
                }
            } else {
                $menuArray = [
                    [
                        'header' => true,
                        'title' => "Main School Navigation"
                    ],
                ];
            }


            return response()->json(['menu' => $menuArray]);
        }
    }

    //get bursary modules
    public function getTilesModule(Request $request)
    {

        /////get plaID with active subscription
        $sub_school_id = Cookie::get('current_sub_school');
        $subscription = getActiveSubscription($sub_school_id);

        $agent_plan = MyPlan::where('id', $subscription->agent_plan_id)->first();
        $planID = $agent_plan->plan_id;
        // $planID = $subscription->plan_id;

        $menus = Package::with(['modules' => function ($query) use ($planID) {

            $query->whereHas('plans', function ($query) use ($planID) {
                $query->where('plan_id', $planID);
                $query->where('mod_status', 'active');
                $query->whereNull('parent_id');
                $query->where('is_sidebar', 'YES');
                $query->whereNotNull('mod_links');
            });
        }])->where('pac_code', $request->input('data'))->first();

        ////get user
        $user = Auth::user();
        $data = [];
        foreach ($menus->modules as $key => $menu) {
            if ($user->can(json_decode($menu->mod_links, true)['permission'])) {
                array_push($data, $menu);
            }
        }

        return $data;
    }

    //get bursary modules
    public function getTilesPackage(Request $request)
    {

        /////get plaID with active subscription
        $sub_school_id = Cookie::get('current_sub_school');
        $subscription = getActiveSubscription($sub_school_id);


        $agent_plan = MyPlan::where('id', $subscription->agent_plan_id)->first();
        $planID = $agent_plan->plan_id;
        // $planID = $subscription->plan_id;

        $menus = Package::with(['modules' => function ($query) use ($planID) {

            //  $query->whereHas('plans', function ($query) use ($planID) {
            //     $query->where('plan_id', $planID);
            //     $query->where('mod_status', 'active');
            //     $query->whereNull('parent_id');
            //     $query->where('is_sidebar', 'YES');
            //     $query->whereNotNull('mod_links');
            //  });

        }])->get();

        ////get user
        // $user = Auth::user();
        // $data = [];
        // foreach ($menus->modules as $key => $menu) {
        //     if($user->can(json_decode($menu->mod_links, true)['permission'])){
        //         array_push($data, $menu);
        //     }
        // }

        return $menus;
    }
    public function fixInvoice()
    {
        
        $subschid = Cookie::get('current_sub_school');
        $active_term = getActiveTerm($subschid);

        $invoice = StudentRegistration::where('session_term_id', $active_term->id)->get();

        foreach ($invoice as $inv) {
            $student_schedule = DB::table('bursary_schedules as bs')
                ->join('program_class as pc', 'pc.class_id', 'bs.class_id')
                ->join('class_descriptions as cd', 'cd.program_class_id', 'pc.id')
                ->join('student_registrations as sr', 'sr.class_description_id', 'cd.id')
                ->where(['sr.user_id' => $inv->user_id, 'sr.session_term_id' => $active_term->id])
                ->pluck('bs.id')->toArray();
            $inv_c = BursaryInvoice::where('user_id', $inv->user_id)->whereNotIn('bursary_schedule_id', $student_schedule)->delete();
        }

        return 'done';
    }

    public function checkTransactionStatus()
    {
        try {
            //code...
            $transactions = BursaryPaymentTransaction::where(['status' => 'APPROVED', 'is_updated' => 'no'])
                ->groupBy('bulk_orderid')
                ->get();

            foreach ($transactions as $key => $trans) {
                $gatewayResponse = verifyAutocreditPayment($trans->bulk_orderid, $trans->user_id);
                $update_trans = saveGatewayResponse($gatewayResponse);

                if ($update_trans) {
                    BursaryPaymentTransaction::where('id', $trans->id)->update([
                        'is_updated' => 'yes'
                    ]); # code...
                }
            }

            return 'doneeeee';
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }
}
