<?php

namespace App\Console\Commands;

use App\Events\OrderCreated;
use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class PasswordHash extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'password:hash {password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Хешировать пароль';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $password = $this->argument('password');

        $password = Hash::make($password);

        dd($password);
    }
}
