<?php

namespace App\Livewire;

use App\Livewire\Traits\CanView;
use App\Livewire\Traits\GetCart;
use App\Models\Cart;
use App\Models\Item;
use App\Support\ValueObjects\PriceValueObject;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\Attributes\Validate;

class Count extends Component
{

    use CanView, GetCart;

    #[Validate('required|integer')]
    public string $count;

    #[Locked]
    public ?int $cartId = null;

    #[Locked]
    public ?string $itemUuid = null;

    #[Locked]
    public ?float $price = null;

    #[Locked]
    public int $step = 1;

    public function mount(Item $item)
    {
        $this->cartId ??= $this->cartMain()->id;
        $this->count ??= $item->pivot?->count ?? 0;
        $this->itemUuid = $item->uuid;

        $this->step = $item->quantity_step;
    }


    // #[Computed]
    // public function cart(): Cart
    // {
    //     return $this->cart($this->cartId);
    // }


    public function plus(): void
    {
        $this->count = (int)$this->count + $this->step;
        $this->updatedCount($this->count);
    }

    public function minus(): void
    {
        $newCount = (int)$this->count - $this->step;
        $this->count = max(0, $newCount);
        $this->updatedCount($this->count);
    }



    public function updatedCount($value): void
    {
        // Округляем $value вверх к ближайшему кратному шагу
        $count = max(0, (int) $value);

        if ($count % $this->step !== 0) {
            $count = $count + $this->step - ($count % $this->step);
        }

        // Обновляем свойство, если изменилось
        if ($this->count !== $count) {
            $this->count = $count;
        }

        $this->validate();

        $cart = $this->cart($this->cartId);

        if ($this->count <= 0) {
            $this->authorize('deleteItem', $cart);
            if ($cart->items()->detach($this->itemUuid)) {
                $this->dispatch('cart-updated');
                $this->dispatch('messages-success', 'Товар успешно удален');
            }
        } else {
            $this->authorize('createItem', $cart);
            $cart->items()->syncWithoutDetaching([$this->itemUuid => ['count' => $this->count, 'price' =>  $this->price]]);
        }

        $this->dispatch('count-updated', ['count' => $this->count]);
    }


    public function render(): View
    {
        return $this->canView('livewire.count', $this->cart($this->cartId), 'createItem');
        return view('livewire.count');
    }
}
