<?php

namespace App\Jobs;

use App\Mail\SubSchoolMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SubSchoolMessaging implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $save_message;
    protected $fullname;
    protected $value;
    protected $sender;
    protected $sender_mail;


    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($save_message, $fullname, $value, $sender, $sender_mail)
    {
        $this->fullname = $fullname;
        $this->save_message = $save_message;
        $this->value = $value;
        $this->sender = $sender;
        $this->sender_mail = $sender_mail;
    }
    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Mail::to($this->value['email'], $this->fullname)
        //->bcc($this->tenant['admin_email'], $this->tenant['admin_fname'])
            ->send(new SubSchoolMessage($this->save_message, $this->fullname, $this->value, $this->sender, $this->sender_mail));   
    }
}
