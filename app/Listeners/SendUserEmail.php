<?php

namespace App\Listeners;
use App\Jobs\SendUserEmailJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendUserEmail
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
    public function handle(object $event): void
    {
    Log::info("Listener triggered");

    SendUserEmailJob::dispatch($event->user);
       

    }
}
