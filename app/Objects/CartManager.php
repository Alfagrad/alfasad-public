<?php

namespace App\Objects;

use App\Models\Cart;
use App\Models\Collections\ItemOrders;
use App\Models\ItemOrder;
use App\Repositories\ItemRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CartManager
{

    private Cart $cart;

    public function __construct()
    {
        $this->find();
    }

    /** Корзина */
    public function cart(): Cart
    {
        return $this->cart;
    }

    /** Копировать в другую корзину */
    public function copyItems(int $cart, array|string $items): bool
    {
        $targetCart = $this->policy($cart);
        $items = (array)$items;

        /** Товары целевой корзины [uuid => count] */
        $targetItems = $this->itemsFromCart($targetCart, $items)->map->pivot->pluck('count', 'item_uuid');

        /** Товары исходной корзины [uuid => ['count' => count + targetCount]] */
        $sourceItems = $this->itemsFromCart($this->cart, $items);
        $targetItemsToSync = $sourceItems->mapToCartPivot($targetItems->toArray());

        /** Синхронизировать целевую корзину */
        $targetCart->items()->syncWithoutDetaching($targetItemsToSync->toArray());

        return true;
    }

    /** Удалить из корзины */
    public function deleteItems(array|string $items): bool
    {
        $items = (array)$items;
        $deleted = $this->cart()->items()->detach($items);
        return $deleted == count($items);
    }

    /** Есть ли в сессии */
    private function has(): bool
    {
        return session()->has('cart');
    }

    /** Получить из сессии */
    private function get(): ?int
    {
        return session()->get('cart');
    }

    /** Найти корзину */
    public function find(): void
    {
        $this->cart = $this->has()
            ? profile()->cart->get($this->get())
            : profile()->cart->main();
    }

    /** Создать коллекцию товаров в корзине */
    public function itemOrders(?Collection $items = null): ItemOrders
    {
        $items ??= $this->items();

        $itemOrders = [];

        foreach ($items as $item) {
            $itemOrder = new ItemOrder();
            $itemOrder->item_uuid = $item->uuid;
            $itemOrder->item_name = $item->name;
            $itemOrder->item_count = $item->pivot->count;
            $itemOrder->item_price = $item->price_opt;
            // $itemOrder->item_price = $item->price->opt(new SettingsPrice(new SettingsDiscount(volume: $itemOrder->item_count)));

            $itemPriceD = $item->price_opt_d;
            // $itemPriceD = $item->price->base();
            if ($itemPriceD->price() > 0) {
                $itemOrder->discount = roundToNear(round(
                    ($itemOrder->item_price->price() - $itemPriceD->price()) / $itemPriceD->price() * 100,
                    2
                ));
            }
            // $sumPrice = $itemOrder->item_sum_price * $item->pivot->count;
            $itemOrder->item_sum_price = $itemOrder->item_price->price() * $item->pivot->count;
            $itemOrder->item_sum_price_d = $itemPriceD->price() * $item->pivot->count;
            // $itemOrder->item_price = $itemOrder->item_price;
            // $itemOrder->item_sum_price = $sumPrice;
            // $itemOrder->item_sum_price = $itemOrder->item_sum_price;
            $itemOrder->setRelation('item', $item);

            $itemOrders[] = $itemOrder;
        }

        return new ItemOrders($itemOrders);
    }

    /** Товары */
    public function items(): Collection
    {
        $items = $this->itemsBuilder()->get();
        $items = ItemRepository::clarificationPriceGroups($items);
        return $items;
    }

    /** Товары из определенной корзины */
    public function itemsFromCart(Cart $cart, ?array $uuids = null): Collection
    {
        $builder = $this->itemsBuilder($cart)->withPivot('id');
        if ($uuids) {
            $builder->whereIn('cart_item.item_uuid', $uuids);
        }
        return $builder->get();
    }

    /** Переместить в другую корзину */
    public function moveItems(int $cart, array|string $items): bool
    {
        DB::beginTransaction();
        $this->copyItems(...func_get_args());
        $this->deleteItems($items);
        DB::commit();

        return true;
    }

    /** Проверка авторизации */
    public function policy(int $cart): Cart
    {
        return tap(Cart::findOrFail($cart), fn(Cart $cart) => user()->can('view', $cart));
    }

    /** Установить корзину в сессию */
    public function select(int $cart): bool
    {
        $this->policy($cart);
        session()->put('cart', $cart);
        $this->find();
        return $this->get() == $cart;
    }

    /** Сумма корзины */
    public function sum(?Collection $itemOrders = null): float
    {
        return collect($itemOrders ?? $this->itemOrders())->sum('item_sum_price');
    }

    /** Поменять местами с основной корзиной */
    public function swap(): bool
    {
        /** Товары основной корзины */
        $mainItems = $this->itemsFromCart(profile()->cart->main())->mapToCartPivot();

        /** Товары текущей корзины */
        $currentItems = $this->itemsFromCart($this->cart)->mapToCartPivot();

        DB::beginTransaction();
        profile()->cart->main()->items()->sync($currentItems->toArray());
        $this->cart->items()->sync($mainItems->toArray());
        DB::commit();

        return true;
    }

    private function itemsBuilder(?Cart $cart = null): BelongsToMany|Builder
    {
        $cart ??= $this->cart;
        return app(ItemRepository::class)->cart($cart->items());
    }
}
