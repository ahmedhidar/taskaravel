<?php

namespace App\Listeners;

use App\Events\ApplicationSubmitted;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Jobs\SendApplicationEmailJob;
use Illuminate\Queue\InteractsWithQueue;

class SendApplicationToAdmins
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ApplicationSubmitted $event): void
    {
        SendApplicationEmailJob::dispatch($event->application);
    }
}
