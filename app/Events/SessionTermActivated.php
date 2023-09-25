<?php

// namespace App\Providers;
namespace App\Events;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

use App\Tenant\SessionTerm;

class SessionTermActivated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $sessionterm;
    /**
     * Create a new event instance.
     *
     * @return void
     */

    

    public function __construct(SessionTerm $sessionterm)
    {
        $this->sessionterm = $sessionterm;                                                                                                                                                                                                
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
