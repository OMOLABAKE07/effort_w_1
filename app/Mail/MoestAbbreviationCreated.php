<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MoestAbbreviationCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $school_short_name;
    public $tenant_name;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($abbreviation, $schoolname)
    {
        $this->school_short_name = $abbreviation;
        $this->tenant_name = $schoolname;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject("New Domain Activation Notification")->markdown('emails.shortcode_activation');
    }
}
