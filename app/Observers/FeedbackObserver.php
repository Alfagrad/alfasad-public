<?php

namespace App\Observers;

use App\Events\FeedbackEvent;
use App\Models\Feedback;

class FeedbackObserver
{

    public function creating(Feedback $feedback): void
    {
        user()->can('create', $feedback);
    }

    public function created(Feedback $feedback): void
    {
        event(new FeedbackEvent($feedback));
    }
}
