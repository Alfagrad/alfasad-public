<?php

namespace App\Livewire;

use App\Livewire\Traits\GetCart;
use App\Models\{Agreement as ModelsAgreement, Order, ItemOrder};
use App\Actions\GetMinDiscountValue;
use App\Actions\ItemOrderPriceCalculator;
use App\Objects\Price\SettingsDiscount;
use App\Objects\Price\SettingsPrice;
use App\Repositories\PartnerRepository;
use Illuminate\Support\Collection;
use Livewire\Attributes\{Computed,  Validate};
use Livewire\Component;

class Cart extends Component
{

    use GetCart;

    #[Validate('nullable|string')]
    public string $comment = '';

    #[Computed]
    public function getItemOrders(): array
    {
        // $agreement = $this->agreements->find($this->form->agreementUuid);
        $agreement = profile()->agreement ?? ModelsAgreement::find($this->form->agreementUuid);

        $itemOrders = [];

        foreach ($this->items as $item) {
            // dd($item);
            $calculator = new ItemOrderPriceCalculator($item);
            $calculator->agreement($agreement);

            if ($discountValue = app(GetMinDiscountValue::class)($item->discount_values, $item->pivot->count)) {
                $calculator->discountValue($discountValue);
            }

            $itemOrder = new ItemOrder();
            $itemOrder->item_uuid = $item->uuid;
            $itemOrder->item_name = $item->name;
            // $itemOrder->item_price = $calculator->calculate($item);
            // $itemOrder->item_price = ($item->price->agreemented($agreement))();
            $itemOrder->item_count = $item->pivot->count;

            // $itemOrder->item_price = $item->price->rub();
            // if ($agreement) {
            //     $isAdjustable = new Also(
            //         new Adjustable($item)
            //     );
            //     $itemOrder->item_price = new Agreement($item->price->rub(), new AgreementFormula($agreement, $item), $isAdjustable);
            // }
            // if (!$item->is_adjustable) {
            //      = $agreement?->decorator($item->price->rub()) ?? $item->price->rub();
            // } else {
            //     $itemOrder->item_price = $item->price->rub();
            // }

            $itemOrder->item_price = $item->price->opt(new SettingsPrice(new SettingsDiscount(volume: $itemOrder->item_count)));
            // $itemOrder->item_price = $item->price->compareWithMinRub($itemOrder->item_price);
            // $itemOrder->item_price = (new Max(
            //     $agreement
            //         ? $agreement->decorator($item->price->rub())
            //         // ? $agreement->decorator($item->price->rubDiscounted(null, $itemOrder->item_count))
            //         : $item->price->rubDiscounted(null, $itemOrder->item_count),
            //     $item->price->min()
            // ))();
            // $itemOrder->discount = $calculator->getDiscount();

            $itemPrice = $item->price->base();
            if ($itemPrice > 0) {
                $itemOrder->discount = roundToNear(round(
                    ($itemOrder->item_price - $itemPrice) / $itemPrice * 100,
                    2
                ));
            }
            $sumPrice = $itemOrder->item_price * $item->pivot->count;
            // $itemOrder->item_price = new Nds($itemOrder->item_price);
            $itemOrder->item_price = $itemOrder->item_price;
            $itemOrder->item_sum_price = $sumPrice;
            $itemOrder->item_sum_price = $itemOrder->item_sum_price;
            $itemOrder->setRelation('item', $item);

            $itemOrders[] = $itemOrder;
        }

        return $itemOrders;
    }


    #[Computed]
    public function items(): Collection
    {
        return $this->cart->items()->available()->withAllRelations()->get();
    }

    #[Computed]
    public function sum(): float
    {
        return $this->items->sum('cart_sum_price');
    }

    #[Computed]
    public function sumToPay(): float
    {
        return collect($this->getItemOrders)->sum('item_sum_price');
    }

    protected function isStored(Order $order): void
    {
        if (!$order->exists) {
            $this->dispatch('messages-error', 'Произошла ошибка при создании заказа');
            return;
        }
        $this->dispatch('messages-success', 'Заказ успешно создан. В ближайшее время с вами свяжется менеджер');
        if (!isMe()) {
            $this->cart->items()->detach();
            $this->dispatch('count-updated');
        }
    }

    #[Computed]
    public function addresses()
    {
        return app(PartnerRepository::class)->addresses($this->partners);
    }

    // public function setAgreement(string $uuid)
    // {
    //     $this->currentAgreement = app(AgreementRepository::class)->find($uuid);
    //     $this->prices();
    //     //        $this->dispatch('agreement-updated', $this->currentAgreement);
    // }
}
