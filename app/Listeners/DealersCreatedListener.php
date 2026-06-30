<?php

namespace App\Listeners;

use App\Events\DealersCreated;
use Illuminate\Support\Facades\Mail;

class DealersCreatedListener extends MailListener
{

    /**
     * Handle the event.
     */
    public function handle(DealersCreated $event): void
    {
        $request = $event->request;

        // Email, указанный пользователем
        $userEmail = $request->input('email');
        // Дополнительные получатели

        $additionalEmails = env('APP_PROD', false)
            ? [
                'yuriy.frantsuzov@alfagrad.com',
                'anastasia.lickevich@alfagrad.com',
                'alfagrad@alfagrad.com',
                'ekaterina.muchinskaya@alfagrad.com',
                'dmitry.semchenko@alfagrad.com'
            ]
            : ['dmitry.semchenko@alfagrad.com'];

        try {
            // Отправка письма пользователю
            Mail::send('emails.dealer-created-user', ['request' => $request], function ($message) use ($userEmail) {
                $message->from('admin@alfastok.by', 'Alfasad');
                $message->to($userEmail)->subject('Спасибо за вашу заявку!');
            });

            // Отправка письма для дополнительных получателей
            Mail::send('emails.dealer-created-admin', ['request' => $request], function ($message) use ($additionalEmails) {
                $message->from('admin@alfastok.by', 'Alfasad');
                $message->to($additionalEmails)->subject('Новая заявка дилера');
            });
        } catch (\Exception $exception) {
            \Log::error('Mail sending failed: ' . $exception->getMessage());
        }
    }
}
