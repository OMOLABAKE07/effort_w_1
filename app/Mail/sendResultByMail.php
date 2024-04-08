<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class sendResultByMail extends Mailable
{
    use Queueable, SerializesModels;
    public $parentMail;
    public $schoolInfo;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($parentMail, $schoolData)
    {
        $this->parentMail = $parentMail;
        $this->schoolInfo = $schoolData;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // $this->schoolInfo['sch_title']
        // dd($this->schoolInfo['sch_title']);
        return $this->from($this->schoolInfo['sub_sch_email'], $this->schoolInfo['sch_title'])->subject('New Result Notification')->markdown('emails.result-messaging');
    }
}
