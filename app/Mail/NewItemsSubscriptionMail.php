<?php

namespace App\Mail;


use App\Models\Profile;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NewItemsSubscriptionMail extends Mailable
{

    public function __construct(public Profile $profile, public $news) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Подписка на новости',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.subscriptions.news',
            with: [
                'profile' => $this->profile,
                'news' => $this->news,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
