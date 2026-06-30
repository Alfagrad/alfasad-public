<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class SendWishedNotFoundEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public array $data;

    /**
     * Создаем новый экземпляр задачи.
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $additionalEmails = ['alfagrad@alfagrad.com', 'yuriy.frantsuzov@alfagrad.com', 'dmitry.semchenko@alfagrad.com'];

        try {
            // Отправка письма
            Mail::send('emails.wished-not-found-created', ['data' => $this->data], function ($message) use ($additionalEmails) {
                $message->from('admin@alfastok.by', 'Alfasad');
                $message->to($additionalEmails)->subject('Обратная связь (не нашел товар)');
            });
        } catch (\Exception $exception) {
            \Log::error('Mail sending failed: ' . $exception->getMessage());
        }
    }
}


