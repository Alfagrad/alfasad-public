<?php

namespace App\View\Components\Catalogue\Actions;

use App\Models\Item;
use App\Models\ItemOrder;
use Closure;
use Illuminate\Contracts\View\View;

class Cart extends Base
{

    public Item $item;

    public function __construct(public ItemOrder $itemOrder, public ?int $cartId = null)
    {
        $this->item = $itemOrder->item;
        parent::__construct();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.catalogue.actions.cart');
    }

    /** Суммарная Выгода */
    public function benefitRubSum(?int $count = 1): float
    {
        return $this->benefitRub() * $count;
    }
}
