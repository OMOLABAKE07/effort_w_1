<?php

namespace App\Listeners;

use App\Events\ProgramClassCreate;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class ProgrammeCreatedListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  ProgramClassCreate  $event
     * @return void
     */
    public function handle(ProgramClassCreate $event)
    {
        //
    }
}
