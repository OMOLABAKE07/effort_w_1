<?php

namespace App\Events;

use App\Tenant\Guardian;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class GuardianCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $guardian;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Guardian $guardian)
    {
        return $this->guardian = $guardian;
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
