<?php

namespace App\Http\Controllers;

use App\Tenant;
use App\Tenant\ClassDescription;
use App\Tenant\Classes;
use App\Tenant\School;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use App\Tenant\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

use Redirect;

class MiniPayController extends Controller
{
    use AuthenticatesUsers;
    public function minipay_admin_login(Request $request) 
    {
        // dd(2345);
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
   
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            return Redirect::route('minipay.admin');
        }
  
        // return Redirect::route('minipay.login');
    }

    public function minipay_admin_logout(Request $request) 
    {
        Auth::logout();
        return Redirect::route('minipay.admin');
    }

    public function minipay_index()
    {
        return Inertia::render('MiniPay/Client/Dashboard/Index.vue');
    }

    public function minipay_admin_index()
    {
        return Inertia::render('MiniPay/Admin/Dashboard/Index.vue');
    }

    public function school_subschool(Request $request)
    {
        return Inertia::render('MiniPay/Admin/Academic/School');
    }

    public function session_week_term_index()
    {
        return Inertia::render('MiniPay/Admin/Academic/SessionWeekTerm');
    }

    public function class_arm(Request $request)
    {
        return Inertia::render('MiniPay/Admin/Academic/Class');
    }

    public function class_manager($id)
    {
       
        $classManager = Classes::join('divisions as d', 'd.id', 'classes.division_id')
                        ->select('classes.id')
                        ->where('d.sub_school_id', $id)->get();

        foreach ($classManager as $key => $class) {
            $classDesc = ClassDescription::firstOrNew([
                'class_id' => $class->id,
            ]);
            $classDesc->arm_name = ' ';
            $classDesc->status = 'active';
            $classDesc->save();
        }

        return response()->json(['message' => "Successfully Updated Class Description"]);
    }

    public function Staff(Request $request)
    {
        return Inertia::render('MiniPay/Admin/UsersManager/Staff');
    }

    public function subscription_index()
    {
        return Inertia::render('MiniPay/Admin/Subscription/Index');
    }

    public function view_transaction()
    {
        return Inertia::render('MiniPay/Admin/Subscription/TransactionIndex.vue');
    }

    //  bursary setup view
    public function showSetup()
    { 
        return Inertia::render('MiniPay/Admin/Bursary/BursarySetup/Index');
    }

    //function to render pay schedule page
    public function pay_schedule()
    {
        return Inertia::render('MiniPay/Admin/Bursary/PaySchedule/Index');
    }

    //function to render pay history page
    public function payment_history($id = null)
    {
        if($id == null){
            $id = Auth::user()->id;
        } else {
            $id = $id;
        }
        return Inertia::render('MiniPay/Admin/Bursary/PayHistory/Index', ['id'=>$id]);
    }

    //function to render pay overview page
    public function payment_overview()
    {
        return Inertia::render('MiniPay/Admin/Bursary/PayOverview/Index');
    }

    // function to render the student registration view
    public function register_student()
    {
        return Inertia::render('MiniPay/Admin/StudentsRegistration/Index');
    }

    public function admin_index()
    {
        return Inertia::render('App/Bursary/Index');
    }

    public function index($tenant_id)
    {
        return Inertia::render('MiniPay/Profile/Profile', ['id'=>$tenant_id]);
    }

    public function get_color($id)
    {
        $sch = School::first();        
        $color = Tenant::where('id', strtolower($sch->sch_title))->first('color');
        return $color->color;
        // return tenant('color');
    }

    public function userMenu(Request $request)
    {
        ////get user
        $user = Auth::user();
        
        if($user && ($user->can('core.setup') || in_array($user->is_admin, ['1', '2']))){
            $menuArray = [
                [
                    'header' => true,
                    'title' => "Module Navigation"
                ],
                [
                    'title' => "Setup",
                    'icon' => "pe-7s-target",
                    'to' => "",
                    'child' => [
                        [
                            'to' => "minipay.academics.school",
                            'title' => "School Manager",
                        ],
                        [
                            'to' => "minipay.academics.session-week-term",
                            'title' => "Session/Weeks Manager",
                        ],
                        [
                            'to' => "minipay.academics.class",
                            'title' => "Class Manager",
                        ],
                        [
                            'to' => "minipay.user_management.staff",
                            'title' => "Staff Manager",
                        ],
                        [
                            'to' => "minipay.registration.student_registration",
                            'title' => "Student Manager",
                        ],   
                    ]
                ],
                [
                    'title' => "Subscription",
                    'icon' => "pe-7s-credit",
                    'to' => "",
                    'child' => [
                        [
                            'to' => "minipay.app.subscription",
                            'title' => "Pay",
                        ],
                        [
                            'to' => "minipay.app.subscription_transaction.view",
                            'title' => "Pay History",
                        ],  
                    ]
                ],
                [
                    'title' => "Bursary",
                    'icon' => "pe-7s-cash",
                    'to' => "",
                    'child' => [
                        [
                            'to' => "minipay.bursary.setup",
                            'title' => "Setup",
                        ],
                        [
                            'to' => "minipay.bursary.payment.schedule",
                            'title' => "Schedule Fees",
                        ],
                        [
                            'to' => "minipay.bursary.payment.history",
                            'title' => "History",
                        ],
                        [
                            'to' => "minipay.bursary.payment.overview",
                            'title' => "Report",
                        ], 
                    ]
                ],
            ];

            return response()->json(['menu' => $menuArray]);
        } else {
            if ($user) {
                $menuArray = [
                    [
                        'header' => true,
                        'title' => "Payment"
                    ],
                    [
                        'title' => "History",
                        'icon' => "pe-7s-cash",
                        'to' => "minipay.bursary.payment.history",
                    ],
                ];
    
                return response()->json(['menu' => $menuArray]);

            }
        }
    }

}
