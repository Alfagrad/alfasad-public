<?php

namespace App\Http\Controllers;

use App\Actions\UpdateCartItemPrices;
use App\Enums\Agreements;
use App\Http\Requests\CartBulkCopyRequest;
use App\Http\Requests\CartBulkRequest;
use App\Http\Requests\CartSelectRequest;
use App\Http\Requests\OrderRequest;
use App\Http\Requests\SearchItemRequest;
use App\Jobs\BitrixJobCartManagers;
use App\Models\Cart;
use App\Models\Item;
use App\Models\Order;
use App\Objects\OrderManager;
use Illuminate\Http\Request;
use Illuminate\View\View;

use Illuminate\Http\RedirectResponse;

class CartController extends Controller
{

    public function index(): View
    {
        $cart = cartManager()->cart();
        UpdateCartItemPrices::handler($cart->id);
        $items = cartManager()->items();
        $itemOrders = cartManager()->itemOrders();
        $sumToPay = collect($itemOrders)->sum('item_sum_price');
        $sum = $itemOrders->sum('item_sum_price_d');
        $user = auth()->user(); // Получаем текущего пользователя (если авторизован)
        $cartDetails = $this->generateCartMessage($user, $itemOrders, $sumToPay, $sum, $cart);

        // Отправка сообщения в Bitrix с помощью Job
        BitrixJobCartManagers::dispatch($user->id, $cartDetails);

        $view = profile()->role->isClient() || profile()->agreement->uuid == Agreements::ClientService->value
            ? 'cart.dealer'
            : 'cart.service';

        return view($view, array_merge(compact('cart', 'items', 'itemOrders', 'sum', 'sumToPay'), ['cartId' => $cart->id]));
    }

    public function copySelected(CartBulkCopyRequest $request): RedirectResponse
    {
        cartManager()->copyItems($request->validated()['cart'], $request->validated()['items']);
        return redirect()->route('cart.index');
    }

    private function generateCartMessage($user, $itemOrders, $sumToPay, $sum, $cart): string
    {
        $partnerName = $user->profile?->partner?->name ?? 'Неизвестный партнер';
        $groupClient = $user->profile->segment_partners->first()->name ?? 'C-клиенты';
        $message = "Группа:[B] {$groupClient}[/B] | Партнёр: [B] {$partnerName} [/B] | Клиент: {$user->name} | Корзина: {$cart->name}" . PHP_EOL;

        $message .= PHP_EOL .  "[B] Товары в корзине: [/B]" . PHP_EOL;

        foreach ($itemOrders as $item) {
            $message .= "- {$item->item_name}" . PHP_EOL;
            $message .= "    Кол-во: [B]{$item->item_count}[/B]" . PHP_EOL;
            $message .= "    Цена за шт.: [B]{$item->item_price}[/B]" . PHP_EOL;
            $message .= "    Сумма: [B]{$item->item_sum_price}[/B]" . PHP_EOL;
            $message .= PHP_EOL;
        }

        $message .= "[B]Общая сумма к оплате:[/B] [B]{$sumToPay}[/B]" . PHP_EOL;

        return $message;
    }

    public function deleteSelected(CartBulkRequest $request): RedirectResponse
    {
        cartManager()->deleteItems($request->validated()['items']);
        return redirect()->route('cart.index');
    }

    public function moveSelected(CartBulkCopyRequest $request): RedirectResponse
    {
        cartManager()->moveItems($request->validated()['cart'], $request->validated()['items']);
        return redirect()->route('cart.index');
    }

    public function select(CartSelectRequest $request): RedirectResponse
    {
        $cart = $request->validated()['cart'];
        cartManager()->select($cart);
        return redirect()->route('cart.index');
    }

    public function swap(): RedirectResponse
    {
        cartManager()->swap();
        return redirect()->route('cart.index');
    }

    public function addCart(Request $request)
    {
        $name = trim($request->cart_name);

        // проверяем, есть ли такая корзина
        $cart_db = Cart::where([['profile_id', $request->profile_id], ['name', $name]])->first();
        if ($cart_db || $name == ('Основная')) {
            $note = "Такая корзина у Вас есть! Введите другое имя.";
            return redirect()->back()->with(['note' => $note]);
        }

        $this->authorize('create', Cart::class);

        Cart::create(['name' => $name, 'profile_id' => $request->profile_id]);

        $note = "Корзина &laquo;{$name}&raquo; создана";
        return redirect()->back()->with(['note' => $note]);
    }

    public function deleteCart(CartSelectRequest $request)
    {
        $cart = Cart::findOrFail($request->validated()['cart']);
        $this->authorize('delete', $cart);

        $cart->delete();

        $note = "Корзина &laquo;{$cart->name}&raquo; удалена";
        return redirect()->back()->with(['note' => $note]);
    }

    public function order(OrderRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        /** Права */
        $this->authorize('create', Order::class);
        $cart = cartManager()->policy($validated['cart']);

        /** Заказ */
        $role = profile()->role;

        try {
            $order = match (true) {
                $role->isClient() || profile()->agreement->uuid == Agreements::ClientService->value => OrderManager::client($cart, $validated),
                $role->isService() => OrderManager::service($validated),
            };
        } catch (\Exception $e) {
            logger(sprintf('%d - %s', $e->getCode(), $e->getMessage()));
            return redirect()->back()->with(['note' => $e->getMessage()]);
        }

        /** Очистка корзины */
        if ($order->exists && !isMe()) {
            $cart->items()->detach();
        }

        $note = $order->exists ? "Заказ оформлен" : "Произошла ошибка во время создания заказа";
        return redirect()->back()->with(['note' => $note, 'success' => true]);
    }

    public function itemSearch(SearchItemRequest $request): View
    {
        $validated = $request->validated();
        $search_word = substr(htmlspecialchars(trim($validated['name']), ENT_QUOTES, 'utf-8'), 0, 300);

        $items = Item::select('name', 'uuid')
            ->product()
            ->notCheap()
            ->where('name', 'like', '%' . $search_word . '%')
            ->take(20)
            ->orderByRaw("name LIKE ? DESC", [$search_word . '%'])
            ->orderBy('name')
            ->get();

        return view('cart.cart_item_search_result', compact('items'));
    }
}
