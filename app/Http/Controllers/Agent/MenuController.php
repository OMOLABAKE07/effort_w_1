<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class MenuController extends Controller
{
    /**
     * This is the constructor path
     */
    public function __construct()
    {
        $this->middleware(['auth']);
    }


    /**
     * this is the index
     *
     */
    public function index(Request $request)
    {

        $auth_user_permissions = json_decode(Auth::user()->permissions, true);

        $generated_menu =  [
            [
                'header' => true,
                'title' => 'Main Navigation'
            ],
            [
                'title' => 'Dashboards',
                'icon' => 'pe-7s-rocket',
                'to' => "/agent",
                // 'child' => [
                //     [
                //         'to' => '/agent/',
                //         'title' => 'Analytics'
                //     ],
                //     [
                //         'to' => '/agent/dashboard2',
                //         'title' => 'Analytics1'
                //     ]
                // ]
            ],
            // [
            //     'title' => "Dashboard2",
            //     'icon' => "pe-7s-rocket",
            //     'to' => "/agent/dashboard2",

            // ],
            // [
            //     'title' => "Students Transfer",
            //     'icon' => "pe-7s-rocket",
            //     'to' => "/agent/transfer",

            // ],
            [
                'title' => "Schools",
                'icon' => "pe-7s-culture",
                'to' => "/agent/tenant",

            ],
            [
                'title' =>  "Agents",
                'icon' => "pe-7s-users",
                'to' => "/agent/agent",
                'permission' => 'add_agent'
            ],
            [
                'title' => "Modules",
                'icon' => "vsm-icon pe-7s-display2",
                'to' => "/agent/module",
                'permission' => 'add_module'
            ],
            [
                'title' =>  "Packages",
                'icon' => "pe-7s-safe",
                'to' => "/agent/package",
                'permission' => 'add_package'
            ],
            [
                'title' => "Plans",
                'icon' => "vsm-icon pe-7s-plugin",
                'to' => "/agent/plan",
                'permission' => 'add_plan'
            ],
            [
                'title' => "My Plans",
                'icon' => "vsm-icon pe-7s-plugin",
                'to' => "/agent/my_plan",

            ],
            [
                'title' => "Sessions",
                'icon' => "pe-7s-server",
                'to' => "/agent/session",
                'permission' => 'add_session'
            ],
            [
                'title' => "Terms",
                'icon' => "pe-7s-note2",
                'to' => "/agent/term",
                'permission' => 'add_terms'
            ],
            [
                'title' => "Gateway",
                'icon' => "pe-7s-note2",
                'to' => "/agent/gateway",
                'permission' => 'add_gateway'
            ],
            [
                'title' => "Subscription Cash Payments",
                'icon' => "pe-7s-cash",
                'to' => "/agent/pay_cash_subscription",
                'permission' => 'post_cash'
            ],
            [
                'title' => 'PHET Simulation',
                'icon' => 'pe-7s-keypad',
                // 'to' => "/agent",
                'child' => [
                    [
                        'to' => '/agent/phet/admin/manage_subjects_topics/',
                        'title' => 'Subject & Topics'
                    ],
                    [
                        'to' => '/agent/phet/admin/manage_simulation_link/',
                        'title' => 'Simulation Links'
                    ]
                ]
            ],
            [
                'title' => "Chats",
                'icon' => "pe-7s-comment",
                'to' => "/agent/chat",
            ],
            [
                'title' => "Mails",
                'icon' => "pe-7s-mail",
                'to' => "/agent/mail",
            ],
            // [
            //     'title' => "BackedUp Schools",
            //     'icon' => "pe-7s-home",
            //     'to' => "/agent/backup_schools",
            //     'permission' => 'restore_backup'
            // ],
        ];

        $menu = [];
        foreach ($generated_menu as $gen_menu) {
            if (!isset($gen_menu['permission']) || in_array($gen_menu['permission'], $auth_user_permissions)) {
                array_push($menu, $gen_menu);
            }
        }

        return $menu;
    }
    public function transfer()
    {
        return Inertia::render('Agent/Term/Transfer');
    }
}
