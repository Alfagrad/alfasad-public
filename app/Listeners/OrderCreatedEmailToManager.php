<?php

namespace App\Listeners;

use App\Events\OrderCreated;

class OrderCreatedEmailToManager extends MailListener
{
    /**
     * Handle the event.
     */
    public function handle(OrderCreated $event): void
    {
        $to  = $event->order->profile?->partner?->manager;
        $subject = sprintf("Заказ %d от контрагента", $event->order->id);
        $this->mail->__invoke('emails.order', $to, $subject, ['order' => $event->order]);
    }
}
