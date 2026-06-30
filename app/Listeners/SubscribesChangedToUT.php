<?php

namespace App\Listeners;

use App\Actions\RequestToUT;
use App\Events\OrderCreated;
use App\Events\SubscribesChanged;
use App\Helpers\XMLHelper;
use App\Jobs\SendSubscriptionDataToServer;
use App\Jobs\SendSubscriptionEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SubscribesChangedToUT
{

    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(SubscribesChanged $event): bool
    {
        SendSubscriptionDataToServer::dispatch($event->profile);
        return true;
    }

}
