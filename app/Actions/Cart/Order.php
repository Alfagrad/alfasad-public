<?php

namespace App\Actions\Cart;

use App\Models\Agreement;
use App\Models\Order as OrderModel;
use App\Models\ItemOrder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Order
{

    public function __invoke(OrderModel $order, array $validated, array $itemOrders, Agreement $agreementType): OrderModel
    {
        $itemOrders = collect($itemOrders);
        $sum = $itemOrders->sum('item_sum_price');

        DB::beginTransaction();

        $items = $this->getItemOrdersData($itemOrders);
        $order->fill($this->getOrderData($itemOrders, $validated, $agreementType, $sum));
        $order->setRelation('items', $items);
        $order->save();
        $order->items()->attach($items);

        DB::commit();

        return $order;
    }

    private function getOrderData(Collection $itemOrders, array $validated, Agreement $agreementType, float $sum): array
    {
        $data = [
            'profile_id' => profile()->id,
            'agreement_uuid' => $agreementType?->uuid,
            'calculation' => $agreementType?->name,
            'delivery_id' => $validated['delivery_id'],
            'delivery_partner_uuid' => profile()?->partner?->uuid,
            'address' => $validated['address'] ?? '',
            'savings' => $itemOrders->sum('cart.count'),
            'weight' => $itemOrders->sum('cart.sum_weight'),
            'price' => price($sum),
            'comment' => $validated['comment'],
            'client_name' => $validated['name'] ?? null,
            'client_phone' => $validated['phone'] ?? null,
            'item_name' => $validated['itemName'] ?? null,
            'item_sn' => $validated['serial'] ?? null,
            'item_sale_date' => $validated['buyDate'] ?? null,
            'item_defect' => $validated['fault'] ?? null,
            'item_diagnostic' => $validated['diagnostic'] ?? null,
        ];
        return $data;
    }

    private function getItemOrdersData(Collection $itemOrders): Collection
    {
        return $itemOrders->map(fn(array $itemOrder): ItemOrder => app(ItemOrder::class)->fill($itemOrder));
    }
}
