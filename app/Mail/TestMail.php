<?php

namespace App\Mail;

use App\Models\Profile;
use Illuminate\Mail\Mailable;
use Symfony\Component\Mime\Email;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class TestMail extends Mailable
{
    public function __construct() {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.mailers.subscription.from.address'), config('mail.mailers.subscription.from.name')),
            subject: 'Подписка на рассылку прайса',
        );
    }

    public function content(): Content
    {
        $content = new Content(
            view: 'emails.test',

        );

        // Добавляем заголовок Return-Path
        // $this->withSymfonyMessage(function (Email $message) {
        //     $message->getHeaders()->addPathHeader('Return-Path', 'alexeev.sergey2@alfagrad.com');
        // });

        return $content;
    }


    public function attachments(): array
    {
        return [];
    }
}
