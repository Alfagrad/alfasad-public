<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OrderCreatedMail extends Mailable
{
    protected Order $order;
    
    public function __construct(order $order)
    {
        $this->order = $order;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.mailers.subscription.from.address'), config('mail.mailers.subscription.from.name')),
            subject: "Заказ " . $this->order->id . " для Сервисного центра",
        );
    }

    public function content(): Content
    {
        $content = new Content(
            view: 'emails.order',
            with: [
                'order' => $this->order
            ]
        );

        return $content;
    }

    public function attachments(): array
    {
        return [];
    }
}
