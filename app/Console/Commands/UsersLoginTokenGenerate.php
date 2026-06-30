<?php

namespace App\Console\Commands;

use App\Actions\GenerateLoginToken;
use Illuminate\Console\Command;
use App\Models\User;

class UsersLoginTokenGenerate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:token';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Генерация логин токенов для пользователей';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle(GenerateLoginToken $generator)
    {
        $users = User::select('id', 'login_token')->get();
        foreach ($users as $user) {
            $token = $generator();
            if (!$user->login_token) {
                $user->login_token = $token;
                $user->save();
            }
        }

        dd('Токены сгенерированы');
    }
}
