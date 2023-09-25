<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SubSchoolMessage extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $message;
    public $collection;
    public $sender;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($message, $user, $collection, $sender, $sender_mail)
    {
        $this->user = $user;
        $this->message = $message;
        $this->collection = $collection;
        $this->sender = $sender;
        $this->sender_mail = $sender_mail;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.subschool-messaging')
                    ->from($this->sender_mail, $this->sender)
                    ->subject(ucwords($this->message['subject']));
    }
}
