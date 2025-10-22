<?php

namespace App\Providers;

use App\Observers\StudentRegistrationObserver;
use App\Tenant;
use App\Tenant\Permission;
use App\Tenant\Role;
use App\Tenant\StudentRegistration;
use App\TenantGateway;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\UrlWindow;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use Stancl\Tenancy\Events\TenancyBootstrapped;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->registerLengthAwarePaginator();
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

        StudentRegistration::observe(StudentRegistrationObserver::class);

        Event::listen(TenancyBootstrapped::class, function (TenancyBootstrapped $event) {
            if (!is_null(tenant())) {
                Artisan::call("cache:forget spatie.permission.cache.tenant." . $event->tenancy->tenant->id);
            }
            \Spatie\Permission\PermissionRegistrar::$cacheKey = 'spatie.permission.cache.tenant.' . $event->tenancy->tenant->id;
        });



        // Multiple values
        Inertia::share([
            // Synchronously
            'app' => [
                'name' => Config::get('app.name'),
                'url' => request()->getHost(),
                'web_url' => env('APP_URL', 'mysaas.test'),
                'auto_credit_pub_key' => env('AUTO_CREDIT_PUB_KEY'),
                'skoolpay_pub_key' => config('skoolpay.public_key'),
                'skoolpay_merchant_code' => config('skoolpay.merchant_id'),
                'xpress_pay_pub_key' => env('XPRESS_PAY_PUB_KEY'),
                'cb_email' => env('CROWNBIRTH_AUTOCREDIT_EMAIL'),
                'cb_revhead' => env('SKOOLPAY_SUBSCRIPTION_REVENUE_ID'),
                'bece_result_pay' => env('BECE_RESULT_PAY_AMOUNT'),
                'subscription_charge' => config('subscriptioncharges.amount'),
                'lang' => 'eng',
                'WHATSAPP_UNIT_PRICE' => env('WHATSAPP_UNIT_PRICE'),
                'SMS_UNIT_PRICE' => env('SMS_UNIT_PRICE'),
            ],

            // Lazily
            'auth' => function () {
                if (Auth::user() && !is_null(tenant())) {
                    $user = Auth::user();
                    if (in_array($user->is_admin, ['1', '2'])) {
                        $permissions = Permission::get();
                        $roles = ['admin'];
                    } else {
                        $permissions = Auth::user()->getAllPermissions();
                        $roles = Auth::user()->getRoleNames();
                    }
                }
                return [
                    'user' => Auth::user() ? Auth::user() : null,
                    'sub_school' => [
                        'all' => session('all_sub_school', []),
                        'current' => session('current_sub_school', []),
                    ],
                    'permissions' =>  $permissions ?? [],
                    'roles' =>  $roles ?? [],
                ];
            },

            'session_terms' => [
                'current' => session('active_ses_term', []),
            ],

            'tenant' => function () {
                // return tenant();
                return Tenant::where('id', tenant('id'))
                    ->with('domains')
                    ->with(['agent' => function ($q) {
                        $q->without('tenants');
                    }])->first();
            },
            'gateway' => function () {
                return TenantGateway::where('tenant_id', tenant('id'))->with('gateway')->first();
            },
            'errors' => function () {

                return Session::get('errors')
                    ? Session::get('errors')->getBag('default')->getMessages()
                    : (object) [];
            },
            'flash' => function () {
                return [
                    'message' => Session::get('message'),
                    'success' => Session::get('success'),
                    'error' => Session::get('error'),
                ];
            }
        ]);
    }

    private function registerLengthAwarePaginator()
    {

        $this->app->bind(LengthAwarePaginator::class, function ($app, $values) {
            return new class(...array_values($values)) extends LengthAwarePaginator
            {
                public function only(...$attributes)
                {
                    return $this->transform(function ($item) use ($attributes) {
                        return $item->only($attributes);
                    });
                }
                public function transform($callback)
                {
                    $this->items->transform($callback);
                    return $this;
                }
                public function toArray()
                {
                    return [
                        'data' => $this->items->toArray(),
                        'links' => $this->links(),
                    ];
                }
                public function links($view = null, $data = [])
                {
                    $this->appends(Request::all());
                    $window = UrlWindow::make($this);
                    $elements = array_filter([
                        $window['first'],
                        is_array($window['slider']) ? '...' : null,
                        $window['slider'],
                        is_array($window['last']) ? '...' : null,
                        $window['last'],
                    ]);
                    return Collection::make($elements)->flatMap(function ($item) {
                        if (is_array($item)) {
                            return Collection::make($item)->map(function ($url, $page) {
                                return [
                                    'url' => $url,
                                    'label' => $page,
                                    'active' => $this->currentPage() === $page,
                                ];
                            });
                        } else {
                            return [
                                [
                                    'url' => null,
                                    'label' => '...',
                                    'active' => false,
                                ],
                            ];
                        }
                    })->prepend([
                        'url' => $this->previousPageUrl(),
                        'label' => 'Previous',
                        'active' => false,
                    ])->push([
                        'url' => $this->nextPageUrl(),
                        'label' => 'Next',
                        'active' => false,
                    ]);
                }
            };
        });
    }
}
