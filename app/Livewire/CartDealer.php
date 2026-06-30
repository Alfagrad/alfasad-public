<?php

namespace App\Livewire;

use App\Models\Order;
use App\Actions\Cart\Relocate;
use App\Actions\Cart\Swap;
use App\Livewire\Forms\DealerOrderForm;
use App\Livewire\Traits\GetCart;
use App\Models\Delivery;
use App\Repositories\PartnerRepository;
use Illuminate\Support\Collection;
use Livewire\Attributes\{Computed, On};

class CartDealer extends Cart
{

    use GetCart;

    public DealerOrderForm $form;
    public ?int $cartId;

    public array $cartItemsSelected = [];
    public bool $isCartItemsSelectedFull = false;

    public function mount(): void
    {
        $this->authorize('viewAny', Cart::class);
        $this->form->agreementUuid = profile()?->agreement_uuid;
        $this->cartId = $this->cartMain()->id;
        $this->form->partnerText = $this->partners()->first()?->name ?? '';
    }

    #[Computed]
    public function addresses(): Collection
    {
        return app(PartnerRepository::class)->addresses($this->partners);
    }

    #[On('agreement-updated')]
    public function agreementUpdated(string $uuid): void
    {
        $this->form->agreementUuid = $uuid;
    }

    #[Computed]
    public function deliveries(): Collection
    {
        return Delivery::get();
    }

    #[Computed]
    public function partners(): Collection
    {
        return app(PartnerRepository::class)->partners();
    }

    #[On('cart-selected')]
    public function changeCart(int $cartId): void
    {
        $this->cartId = $this->cart($cartId)->id;
        $this->resetCartItemsSelected();
    }

    public function updatedIsCartItemsSelectedFull(): void
    {
        $this->cartItemsSelected = !$this->isCartItemsSelectedFull
            ? []
            : $this->items->pluck('uuid')->toArray();
    }

    public function updatedCartItemsSelected(): bool
    {
        return ($this->isCartItemsSelectedFull = count($this->cartItemsSelected) == $this->items->count());
    }

    public function delete(?string $itemUuid = null): void
    {
        $this->authorize('deleteItem', $cart = $this->cart);

        $deleted = $this->form->delete($cart, $itemUuid ?? $this->cartItemsSelected);

        if (!$deleted) {
            $this->dispatch('messages-error', 'Произошла ошибка во время удаления товара');
            return;
        }
        $this->dispatch('cart-updated');
        $this->dispatch('messages-success', 'Товар успешно удален');
        $this->resetCartItemsSelected();
    }

    public function store(): void
    {
        $order = new Order();

        $order = $this->form->store($order, $this->getItemOrders());

        $this->isStored($order);
    }

    public function copyTo(int $cartId): void
    {
        $this->authorize('createItem', $targetCart = $this->cart($cartId));

        $movedCount = app(Relocate::class)->copy($this->cartItemsSelected, $this->cart, $targetCart);

        if ($movedCount <= 0) {
            $this->dispatch('messages-error', 'Выберите хотя бы один товар для копирования.');
            return;
        }


        $this->dispatch('messages-success', 'Товары успешно скопированы');
        $this->dispatch('cart-updated');
        $this->resetCartItemsSelected();
    }

    public function moveTo(int $cartId): void
    {
        $this->authorize('deleteItem', $sourceCart = $this->cart);
        $this->authorize('createItem', $targetCart = $this->cart($cartId));

        $movedCount = app(Relocate::class)->move($this->cartItemsSelected, $sourceCart, $targetCart);

        if (!$movedCount) {
            $this->dispatch('messages-error', 'Выберите хотя бы один товар для перемещения.');
            return;
        }

        $this->dispatch('messages-success', 'Товары успешно перенесены');
        $this->dispatch('cart-updated');
        $this->resetCartItemsSelected();
    }

    public function swap()
    {
        $this->authorize('deleteItem', $sourceCart = $this->cart);
        $this->authorize('createItem', $sourceCart);
        $this->authorize('deleteItem', $targetCart = profile()->mainCart);
        $this->authorize('createItem', $targetCart);

        if (!app(Swap::class)($sourceCart, $targetCart)) {
            $this->dispatch('messages-error', 'Произошла ошибка при обмене товаров местами');
            return;
        }

        $this->dispatch('messages-success', 'Товары успешно обменяны местами');
        $this->dispatch('cart-updated');
        $this->resetCartItemsSelected();
    }

    private function resetCartItemsSelected(): void
    {
        $this->reset('cartItemsSelected');
        $this->reset('isCartItemsSelectedFull');
    }
    public function updateAddressText($value): void
    {
        $this->form->addressText = $value;
    }

    #[On('count-updated')]
    public function render()
    {
        $itemOrders = $this->getItemOrders;
        return view('livewire.cart-dealer', compact('itemOrders'));
    }
}
