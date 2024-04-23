<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class sendInvoiceByMail extends Mailable
{
    use Queueable, SerializesModels;
    public $parentEmail;
    public $schoolDetails;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($parentEmail, $schoolInfo)
    {
        $this->parentEmail = $parentEmail;
        $this->schoolDetails = $schoolInfo;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from($this->schoolDetails['sub_sch_email'], $this->schoolDetails['sch_title'])->subject('Invoice Notification')->markdown('emails.invoice-messaging');

    }
}
