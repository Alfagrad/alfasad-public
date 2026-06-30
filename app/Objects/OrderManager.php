<?php

namespace App\Objects;

use App\Mail\OrderCreatedMail;
use App\Models\Cart;
use App\Models\Order;
use App\Repositories\AgreementRepository;
use App\Repositories\ItemRepository;
use App\Support\Order\AttachItems;
use App\Support\Order\CreateOrder;
use App\Support\Order\HandlePhotos;
use Illuminate\Support\Facades\Mail;

class OrderManager
{
    public static function client(Cart $cart, array $validated): Order
    {
        /** Соглашение */
        $agreement = app(AgreementRepository::class)->find($validated['agreement_uuid']);

        /** Добавлние в комментарий данных о клиенет и вдресе доставки */
        $validated['comment'] = sprintf('%s (%s, %s, %s)', $validated['comment'], $validated['partner_text'], $validated['address_text'], $agreement->name);
        unset($validated['address_text']);
        unset($validated['partner_text']);

        try {
            $items = $cart->items()->select('*')->withCataloguePrices()->get();
            $items = ItemRepository::clarificationPriceGroups($items);
            $order = app(\App\Actions\Cart\Order::class)(new Order, $validated, cartManager()->itemOrders($items)->toArray(), $agreement);
        } catch (\Exception $e) {
            throw ($e);
        }

        return $order;
    }

    public static function service(array $validated): Order
    {
        if (!array_key_exists('photos', $validated)) {
            $validated['photos'] = [];
        }

        try {
            $createOrder = new CreateOrder($validated);
            $order = $createOrder->commit();
        } catch (\Exception $e) {
            $createOrder->rollback();
            throw ($e);
        }

        if (!empty($validated['photos'])) {
            $handlePhotos = new HandlePhotos($validated, $order);
            try {
                $handlePhotos->commit();
            } catch (\Exception $e) {
                $createOrder->rollback();
                $handlePhotos->rollback();
                throw ($e);
            }
        }

        $attachItems = new AttachItems($order, $validated['cart'] ?? 0);

        try {
            $order = $attachItems->commit();
        } catch (\Exception $e) {
            $createOrder->rollback();
            $attachItems->rollback();
            throw ($e);
        }

        try {
            Mail::to(env('MAIL_SERVICE'))->send(new OrderCreatedMail($order));
        } catch (\Exception $e) {
            logger()->error('Ошибка отправки email для заказа: ' . $e->getMessage());
        }

        return $order;
    }
}
