<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class SendGetBestSellingEmail implements ShouldQueue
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
        $additionalEmails = ['dmitry.semchenko@alfagrad.com', 'pavel.bokach@alfagrad.com'];
        
        try {
            Mail::send('emails.get-best-selling-request', ['data' => $this->data], function ($message) use ($additionalEmails) {
                $message->from('admin@alfastok.by', 'Alfasad');
                $message->to($additionalEmails)->subject('Запрос пользователя (список самых продаваемых товаров)');
            });

            $filePath = Storage::disk('storage')->path('/app/топ-товары на 2026.pdf');
            
            if (file_exists($filePath)) {
                Mail::send('emails.best-selling-request-letter', ['data' => $this->data], function ($message) use ($filePath) {
                    $message->from('admin@alfastok.by', 'Alfasad');
                    $message->to($this->data['email'])
                        ->subject('Те самые товары, которые будут «разлетаться» в 2026-м')
                        ->attach($filePath);
                });
            } else {
                \Log::error('File not found: ' . $filePath);
            }
        } catch (\Exception $exception) {
            \Log::error('Mail sending failed: ' . $exception->getMessage());
        }
    }
}


