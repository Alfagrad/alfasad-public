<?php

namespace App\Listeners;

use App\Events\GetUniqueOfferRequest;
use Illuminate\Support\Facades\Mail;

class GetUniqueOfferRequestListener extends MailListener
{

    /**
     * Handle the event.
     */
    public function handle(GetUniqueOfferRequest $event): void
    {
        $request = $event->request;

        // получатели запроса
        $additionalEmails = env('APP_PROD', false)
            ? [
                'yuriy.frantsuzov@alfagrad.com',
                'alfagrad@alfagrad.com',
                'dmitry.semchenko@alfagrad.com'
            ]
            : ['dmitry.semchenko@alfagrad.com'];

        try {
            // Отправка письма для дополнительных получателей
            Mail::send('emails.request-unique-offer', ['request' => $request], function ($message) use ($additionalEmails) {
                $message->from('admin@alfastok.by', 'Alfasad');
                $message->to($additionalEmails)->subject('Звапрос уникального предложения для дилера');
            });

            session()->put([
                'dealer_offer_sent_at' => now(),
                'dealer_offer_message' => 'Ваш запрос принят'
            ]);

            if(session()->has('dealer_offer_message_error')) {
                session()->forget('dealer_offer_message_error');
            }
        } catch (\Exception $exception) {
            session()->put([
                'dealer_offer_message_error' => 'Во время отправки произошла ошибка'
            ]);

            \Log::error('Mail sending failed: ' . $exception->getMessage());
        }
    }
}
