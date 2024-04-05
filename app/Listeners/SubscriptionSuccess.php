<?php

namespace App\Listeners;

use App\Module;
use App\SmsSubscription;
use App\Subscription;
use App\Tenant;
use App\Tenant\SubSchool;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Http;

class SubscriptionSuccess
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        $sub_school_id = $event->subschool->id;
        $DB_sender_id = SubSchool::where('id', $sub_school_id)->first()->sub_sch_title;
        $url= url()->current();
        $brk = explode('.', $url);
        $brk2 = explode('//', $brk[0]);
        $tenant = Tenant::where('id', $brk2[1])->first();

        if(!$tenant->modular) {
            if (strlen($DB_sender_id) > 11) {
                $new_sender_id = substr($DB_sender_id, 0, 11);
            }else{
                $new_sender_id = $DB_sender_id;
            }
            $sub_school = SmsSubscription::where(['sub_school_id' => $sub_school_id, 'tenant_id' => tenant('id')])->get();
            if(count($sub_school) > 0){
                
            }
            else {
                $new_sms_subscription = SmsSubscription::create([
                    'sub_school_id' => $sub_school_id,
                    'sms_units' => 100,
                    'sender_id'=>$new_sender_id,
                    'tenant_id' => tenant('id')
                ]);
                // $response = Http::withHeaders([
                //     "access-control-allow-credentials" => "false",
                //     "access-control-allow-headers" => "status,content-type,server,x-powered-by,access-control-allow-origin,date",
                //     "access-control-allow-methods" => "GET, HEAD, POST, PUT, DELETE, CONNECT, OPTIONS, TRACE, PATCH",
                //     "access-control-allow-origin" => "*",
                // ])
                // ->post(env('X_WIRELESS_SMS_URL','http://45.77.146.255:6005/api/v2').'/SenderId', [
                //     'SenderId' => $new_sender_id,
                //     'ApiKey' => env('X_WIRELESS_SMS_API_KEY', 'UtGeItOmL0SuPgN5zaa7x2nlROW44+1gkuGvum6jMyU='),
                //     'ClientId' => env('X_WIRELESS_SMS_API_CLIENT_ID', 'da16d008-505c-488c-b2dd-cadb5d00789e'),
                //     'Purpose' => 'To send SMS to School users',
                // ]);
            }
        }
    }
}
