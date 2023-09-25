<?php

namespace App\Events;

use App\Tenant\SessionTerm;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StudentAnalyticsEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $sess_term;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(SessionTerm $sess_term)
    {
        $this->sess_term = $sess_term;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
