<?php

namespace App\Listeners;

use App\Events\PasswordRestoredEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class PasswordRestoredEmailListener extends MailListener
{

    /**
     * Handle the event.
     */
    public function handle(PasswordRestoredEvent $event): void
    {
        $this->mail->__invoke('emails.restore_password', $event->email, 'Восстановление пароля', ['password' => $event->password]);
    }
}
