<?php

namespace App\Jobs;

use App\Mail\SubSchoolSetupFinish as MailSubSchoolSetupFinish;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SubSchoolSetupFinish implements ShouldQueue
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
        $fullname = $this->tenant->agent->lname. " ". $this->tenant->agent->fname;
        Mail::to($this->tenant->agent->email, $fullname )
            ->bcc($this->tenant->admin_email, $this->tenant->admin_fname)
            ->send(new MailSubSchoolSetupFinish($this->tenant));            
    }
}
