<?php

namespace App\Listeners;

use App\Models\Task;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendStatusUpdateListener
{
    /**
     * Create the event listener.
     */
    public function __construct(protected Task $task)
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $status = $event->status;
    }
}
