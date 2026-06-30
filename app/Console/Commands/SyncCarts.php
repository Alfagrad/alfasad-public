<?php

namespace App\Console\Commands;

use App\Models\Cart;
use App\Models\Item;
use App\Models\Profile;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncCarts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:carts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Синхронизация корзин сайтов ТИС в УТ';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $carts = DB::connection('mysql2')->table('carts')
            ->leftJoin('cart_order', function ($join) {
                $join->on('cart_order.id', '=', 'carts.cart_order_id')
                    ->on('cart_order.profile_id', '=', 'carts.profile_id');
            })->get()->groupBy('profile_id');

        // $cartOrdersTis = DB::connection('mysql2')->table('cart_order')
        //     ->join('carts', function ($join) {
        //         $join->on('cart_order.id', '=', 'carts.cart_order_id')
        //             ->on('cart_order.profile_id', '=', 'carts.profile_id');
        //     })->get();



        // $cartsOrders = DB::connection('mysql2')->table('cart_order')->join('carts', 'cart_order.id', '=', 'carts.cart_order_id')->get()->groupBy('profile_id');
        // dd($cartOrdersTis->get(907));
        $profilesTis = DB::connection('mysql2')->table('profiles')->select('id', 'email')->get()->pluck('id', 'email');
        $profilesUt = Profile::get()->keyBy('email');
        $items = Item::get()->keyBy('id_1c');

        Cart::query()->delete();

        foreach ($profilesUt as $email => $profile) {

            if (empty($profilesTis[$email]) || empty($profileTis = $carts->get($profilesTis[$email]))) {
                continue;
            }

            $cartOrdersByName = $profileTis->groupBy('name');
            // if ($email == 'benzoland@tut.by')
            //     dd($profileTis);


            foreach ($cartOrdersByName as $name => $cartOrders) {

                // if ($name == 'БЕНЗОЛЕНД')
                //     dd($cartOrders);

                $cart = $profile->carts()->create(['name' => !empty($name) ? $name : 'Основная']);

                foreach ($cartOrders as $cartOrder) {
                    $item = $items->get($cartOrder->item_1c_id);
                    if (!$item) {
                        continue;
                    }
                    try {
                        $cart->items()->attach([
                            $item->uuid => ['count' => $cartOrder->count],
                        ]);
                    } catch (\Throwable $th) {
                        //throw $th;
                    }
                }
            }
        }

        dd("Корзиный синхронизированы");
    }
}
