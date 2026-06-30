<?php

namespace App\Console\Commands;

use App\Models\Profile;
use Illuminate\Console\Command;

class UnisenderSubscribe extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'unisender:subscribe';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Выгрузка контактов по одному в Unisender';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $users = Profile::whereEmail('alexeev.sergey@alfagrad.com')->first();
        dd($users->toArray());
    }
}
