<?php

namespace App\Listeners;

use App\Events\DealersCreated;
use App\Events\PopupExitCreated;
use App\Events\ProviderCreated;
use App\Events\WishedNotFoundCreated;
use App\Jobs\SendWishedNotFoundEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class WishedNotFoundListener extends MailListener
{
    public function handle(WishedNotFoundCreated $event): void
    {
        $data = $event->data;

        SendWishedNotFoundEmail::dispatch($data);

    }
}

