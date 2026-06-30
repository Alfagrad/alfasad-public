<?php

namespace App\Listeners;

use App\Events\GetBestSellingRequest;
use App\Jobs\SendGetBestSellingEmail;

class GetBestSellingListener extends MailListener
{
    public function handle(GetBestSellingRequest $event): void
    {
        $data = $event->data;

        SendGetBestSellingEmail::dispatch($data);
    }
}

