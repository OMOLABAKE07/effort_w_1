<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;


class AgentCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $agent;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($agentData)
    {
        $this->agent = $agentData;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.agent-create');
    }
}
