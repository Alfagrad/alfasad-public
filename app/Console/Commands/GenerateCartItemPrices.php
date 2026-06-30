<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Item;
use Illuminate\Support\Facades\DB;

class GenerateCartItemPrices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cart:generate-prices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Генерация цен в таблицу cart_item';

    public function handle()
    {
        $cartItems = DB::table('cart_item')->select('item_uuid')->get();
        $items = Item::query()->select('uuid')->withPriceOpt()->whereIn('uuid', $cartItems->pluck('item_uuid'))->get();
        foreach ($items as $item) {
            DB::table('cart_item')->where('item_uuid', $item->uuid)->update(['price' => $item->price_opt]);
        }
        dd('Цены сгенерированы');
    }
}
