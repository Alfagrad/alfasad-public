<?php

namespace App\Console\Commands;

use App\Actions\RequestToUT;
use App\Actions\UserCreatedXml;
use App\Actions\UserCreateXml;
use App\Events\OrderCreated;
use App\Events\UserCreated;
use App\Models\Order;
use App\Models\Profile;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class UsersResend extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:resend';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Отправить пользлвателей в УТ';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $profiles = Profile::whereStatus(0)->get();

        foreach ($profiles as $profile) {
            event(new UserCreated($profile));
        }
    }
}
