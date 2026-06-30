<?php

namespace App\Listeners;


use App\Events\ReturnItemsProcessed;
use App\Jobs\ReturnItemsDataToServer;


class ReternItemsToUT
{

    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ReturnItemsProcessed $event): void
    {
        ReturnItemsDataToServer::dispatch($event->result, $event->profile);
    }

}
