<?php

namespace App\Console\Commands;

use App\Events\OrderCreated;
use App\Models\Order;
use Illuminate\Console\Command;

class OrdersResend extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:resend';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Отправить заказ в УТ';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $startTime = microtime(true);
        $startMem = memory_get_usage();

        $orders = Order::whereIsSend(0)->get();
        logger($orders->count());

        foreach ($orders as $order) {
            try {
                event(new OrderCreated($order));
            } catch (\Exception $e) {
                logger(sprintf('OrderCreatedEvent Error - #%d - %s', $e->getCode(), $e->getMessage()));
                return;
            }
        }

        $endTime = microtime(true);
        $endMem = memory_get_usage();
        $peakMem = memory_get_peak_usage(true);

        logger()->channel('schedule')->info('orders:resend Finished', [
            'orders' => $orders->count(),
            'time' => round($endTime - $startTime, 3) . ' sec',
            'memory_used' => round(($endMem - $startMem) / 1024) . ' kB',
            'memory_peak' => round($peakMem / 1024 / 1024, 2) . ' MB',
        ]);

        $this->info('Resended');
    }
}
