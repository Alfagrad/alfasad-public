<?php

namespace App\Livewire\Forms;

use App\Models\Cart;
use App\Models\Order;
use App\Repositories\AgreementRepository;
use App\Rules\Column;
use App\Rules\NotHidden;
use Livewire\Attributes\Validate;

class DealerOrderForm extends OrderForm
{

    #[Validate('required|integer|exists:deliveries,id')]
    public ?int $deliveryId = null;

    // #[Validate('required_if:delivery,Доставка|nullable|string')]
    #[Validate('nullable|string')]
    public string $address = '';

    #[Validate(['required', 'uuid', 'exists:agreements,uuid', new NotHidden('agreements', 'uuid')])]
    public ?string $agreementUuid = null;

    #[Validate('nullable|string')]
    public string $comment = '';

    #[Validate('required|string')]
    public string $addressText = '';

    #[Validate('required|string')]
    public string $partnerText = '';

    public function delete(Cart $cart, array|string $itemUuid): int
    {
        return $cart->items()->detach($itemUuid);
    }

    public function store(Order $order, array $itemOrders): Order
    {
        $validated = $this->validate();

        $agreement = app(AgreementRepository::class)->find($this->agreementUuid);

        $validated['comment'] = sprintf('%s (%s, %s, %s)', $validated['comment'], $validated['partnerText'], $validated['addressText'], $agreement->name);
        unset($validated['addressText']);
        unset($validated['partnerText']);

        $order = app(\App\Actions\Cart\Order::class)($order, $validated, $itemOrders, $agreement);

        return $order;
    }
}
