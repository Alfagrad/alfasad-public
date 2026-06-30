<?php

namespace App\Console\Commands;

use App\Mail\TestMail;
use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class EmailCheck extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Тестова отправка email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        dd(!filter_var('shen75.@mail.ru', FILTER_VALIDATE_EMAIL));
        $email = config('settings.mail_developer');
        dd($email, Mail::to($email)->send(new TestMail()));
    }
}
