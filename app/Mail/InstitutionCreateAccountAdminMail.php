<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InstitutionCreateAccountAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public $institution;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($instData)
    {
        $this->institution = $instData;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.institutio_account_admin');
    }
}
