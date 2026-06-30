<?php

namespace App\Listeners;

use App\Events\ProviderCreated;

class ProviderCreatedListener extends MailListener
{

    /**
     * Handle the event.
     */
    public function handle(ProviderCreated $event): void
    {
        $this->mail->__invoke('emails.provider-created', setting('email_to_secretary'), '!!! ЗАЯВКА ПОСТАВЩИКА !!!', ['request' => $event->request]);
    }
}
