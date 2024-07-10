<?php

namespace App\Services;

use Twilio\Rest\Client;

class TwilioService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client(
            config('services.twilio.account_sid'),
            config('services.twilio.auth_token')
        );
    }

    public function sendWhatsAppMessage($to, $htmlMessage)
    {
        // Encode the HTML message to prevent it from being interpreted as plain text

        $this->client->messages->create(
            "whatsapp:$to",
            [
                'from' => 'whatsapp:' . config('services.twilio.whatsapp_from'),
                'body' => $htmlMessage,
                'content_type' => 'text/html' // Specify content type as HTML
            ]
        );
    }
}
