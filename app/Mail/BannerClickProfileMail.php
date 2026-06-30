<?php

namespace App\Mail;

use App\Models\Profile;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class BannerClickProfileMail extends Mailable
{
    protected Profile $profile;
    
    public function __construct(profile $profile) 
    {
        $this->profile = $profile;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.mailers.subscription.from.address'), config('mail.mailers.subscription.from.name')),
            subject: "Клиент, кликнувший по баннеру 'Запчасти со скидкой 85%'",
        );
    }

    public function content(): Content
    {
        $content = new Content(
            view: 'emails.banner-click',
            with: [
                'profile' => $this->profile,
            ]
        );

        return $content;
    }

    public function attachments(): array
    {
        return [];
    }
}
