<?php

namespace App\Listeners;

use App\Actions\Mail;

class MailListener
{

    protected Mail $mail;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(Mail $mail)
    {
        $this->mail = $mail;
    }
}
