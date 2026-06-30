<?php

namespace App\Mail;

use App\Models\Profile;
use Illuminate\Mail\Mailable;
use Symfony\Component\Mime\Email;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PriceListSubscriptionMail extends Mailable
{
    public function __construct(public Profile $profile) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.mailers.subscription.from.address'), config('mail.mailers.subscription.from.name')),
            subject: 'Прайс лист Альфасад',
        );
    }

    public function content(): Content
    {
        $content = new Content(
            view: 'emails.subscriptions.price-list',
            with: [
                'profile' => $this->profile
            ],
        );

        // Добавляем заголовок Return-Path
        $this->withSymfonyMessage(function (Email $message) {
            $message->getHeaders()->addPathHeader('Return-Path', env('MAIL_DEVELOPER'));
        });

        return $content;
    }


    public function attachments(): array
    {
        return [];
    }
}
