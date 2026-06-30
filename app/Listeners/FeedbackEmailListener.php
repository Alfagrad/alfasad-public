<?php

namespace App\Listeners;

use App\Events\FeedbackEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class FeedbackEmailListener extends MailListener
{


    /**
     * Handle the event.
     */
    public function handle(FeedbackEvent $event)
    {
        $feedback = $event->feedback;

        $attaches = $feedback->attach ? [public_path('app/attach/' . $feedback->attach)] : [];

        $this->mail->__invoke(
            'emails.feedback',
            $feedback->type->email(),
            $feedback->type->subject(),
            compact('feedback'),
            $attaches
        );
    }
}
