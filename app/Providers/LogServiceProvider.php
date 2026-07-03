<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Monolog\Handler\RotatingFileHandler;
use Monolog\Formatter\LineFormatter;
use Illuminate\Support\Facades\Log;

class LogServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (function_exists('posix_getpwuid')) {
            $user = posix_getpwuid(posix_geteuid())['name'];
        } else {
            $user = getenv('USERNAME') ?: 'unknown';
        }

        $logFile = storage_path('/logs/laravel-' . $user . '.log');

        $handler = new RotatingFileHandler($logFile, 14);

        // Создаём форматтер
        $formatter = new LineFormatter(
            "[%datetime%] %channel%.%level_name%: %message% %context% %extra%\n",
            "Y-m-d H:i:s",
            true,
            true
        );

        $handler->setFormatter($formatter);

        Log::getLogger()->pushHandler($handler);
    }
}
