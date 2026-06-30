<?php

namespace App\Listeners;

use App\Events\SubscribesChanged;
use App\Jobs\SendSubscriptionEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendSubscriptionEmailListener implements ShouldQueue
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
    public function handle(SubscribesChanged $event): void
    {
//        dd($event->profile);
        SendSubscriptionEmail::dispatch($event->profile);
    }
}
