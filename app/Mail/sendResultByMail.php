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

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($parentMail)
    {
        $this->parentMail = $parentMail;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('New Result Notification')->markdown('emails.result-messaging');
    }
}
