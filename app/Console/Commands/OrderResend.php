<?php

namespace App\Console\Commands;

use App\Events\OrderCreated;
use App\Listeners\OrderCreatedToUT;
use App\Models\Order;
use Illuminate\Console\Command;

class OrderResend extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'order:resend {id?}';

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
        $id = $this->argument('id');

        $orders = Order::whereId(22259)->get();
        // $orders = Order::where('id', '=', $id)->get();
        foreach ($orders as $order) {
            listener(new OrderCreatedToUT, new OrderCreated($order));
        }

        dd("Заказ отпрален");
    }
}
