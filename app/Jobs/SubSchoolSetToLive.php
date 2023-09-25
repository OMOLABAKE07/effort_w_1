<?php

namespace App\Jobs;

use App\Mail\SubSchoolSetToLive as MailSubSchoolSetToLive;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SubSchoolSetToLive implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $subschool;
    protected $tenant;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($subschool, $tenant)
    {
        $this->subschool = $subschool;
        $this->tenant = $tenant;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Mail::to($this->subschool['sub_sch_email'], $this->subschool['sub_sch_name'])->bcc($this->tenant['admin_email'], $this->tenant['admin_fname'])
            ->send(new MailSubSchoolSetToLive($this->subschool));            
    }
}
