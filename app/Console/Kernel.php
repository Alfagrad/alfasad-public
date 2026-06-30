<?php

namespace App\Console;

use App\Console\Commands\CreateTestPrices;
use App\Console\Commands\EmailCheck;
use App\Console\Commands\GenerateCartItemPrices;
use App\Console\Commands\NewsImagesResize;
use App\Console\Commands\RepairsGoogle;
use App\Console\Commands\RepairsSync;
use App\Console\Commands\ReviewsImagesResize;
use App\Console\Commands\SendNewsSubscriptions;
use App\Console\Commands\SendPriceListSubscriptions;
use App\Console\Commands\SendWeeklySubscriptions;
use App\Console\Commands\UsersLoginTokenGenerate;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        'App\Console\Commands\GoodleSheets',
        'App\Console\Commands\GoodleSheetsDealer',
        'App\Console\Commands\AnalogListMaker',
        'App\Console\Commands\DiscountRetype',
        'App\Console\Commands\GoodleSheetsEvroopt',
        'App\Console\Commands\YMLMaker',
        'App\Console\Commands\SyncCarts',
        'App\Console\Commands\OrderResend',
        'App\Console\Commands\OrdersResend',
        'App\Console\Commands\PasswordHash',
        'App\Console\Commands\EmailCheck',
        'App\Console\Commands\OrdersToXml',
        'App\Console\Commands\UsersResend',
        '\App\Console\Commands\CleanOldLogs',
        'App\Console\Commands\UnisenderSubscribe',
        UsersLoginTokenGenerate::class,
        NewsImagesResize::class,
        ReviewsImagesResize::class,
        SendNewsSubscriptions::class,
        SendPriceListSubscriptions::class,
        CreateTestPrices::class,
        GenerateCartItemPrices::class,
        EmailCheck::class,
        RepairsSync::class,
        RepairsGoogle::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('google:sheets')->hourlyAt(30); // для 21 век
        $schedule->command('google:dealer')->hourlyAt(40); // для дилеров
        $schedule->command('yml:make')->hourlyAt(10); // генерация файла yml
        $schedule->command('orders:resend')->everyTwoMinutes();
        $schedule->command('users:resend')->everyTwoMinutes();
        $schedule->command('clean:old-logs')->dailyAt('02:00');
        $schedule->command('send:price-subscriptions')->weeklyOn(1, '9:00');
        $schedule->command('send:news-subscriptions')->weeklyOn(3, '10:00');
        $schedule->command(RepairsSync::class)->hourlyAt(10);
        $schedule->command(RepairsGoogle::class)->hourlyAt(20);
    }

    /**
     * Register the Closure based commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        require base_path('routes/console.php');
    }
}
