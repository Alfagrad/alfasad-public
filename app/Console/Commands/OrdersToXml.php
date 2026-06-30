<?php

namespace App\Console\Commands;

use App\Actions\Cart\Xml;
use App\Models\Order;
use Illuminate\Console\Command;

class OrdersToXml extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:xml';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Получить xml заказов';

    /**
     * Execute the console command.
     */
    public function handle(Order $order)
    {
        $orders = Order::whereIsSend(0)->get();
        foreach ($orders as $order) {
            file_put_contents(storage_path('//xml//' . $order->id . '.xml'), app(Xml::class)($order));
        }

        dd("Заказ отпрален");
    }
}
