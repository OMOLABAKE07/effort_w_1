<?php

namespace App\Listeners;

use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\Tenant\Bursary\BursarySchedule;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cookie;

class StudentPayCategoryChanged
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
        $subschid = Cookie::get('current_sub_school');
        $trans = BursaryPaymentTransaction::where([['session_term_id', $event->student->session_term_id], ['user_id', $event->student->user_id]])->get();

            foreach ($trans as $key => $t) {
                $sche = BursarySchedule::where('id', $t->bursary_schedule_id)->first();
                $scheId = BursarySchedule::where([['bursary_payment_name_id', $sche->bursary_payment_name_id], ['session_term_id', $event->student->session_term_id], ['class_id', $sche->class_id], ['sub_school_id', $subschid], ['bursary_payment_category_id', $event->student->bursary_payment_category_id]])->first();

                if($scheId){
                    BursaryPaymentTransaction::where('id', $t->id)->update([
                        'bursary_schedule_id' => $scheId->id
                    ]);
                }                
            }
    }
}
