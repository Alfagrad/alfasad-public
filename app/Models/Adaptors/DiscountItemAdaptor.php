<?php

namespace App\Models\Adaptors;

use App\Models\Adaptors\Values\ArrayToString;

class DiscountItemAdaptor extends Adaptor
{

    public function __construct(array $data, private ?string $uuid = null)
    {
        parent::__construct($data);
    }

    protected function modify(array $item): array
    {
        $discountItem = [];
        // $discountItem['discount_uuid'] = $this->uuid;
        $discountItem['item_uuid'] = $item['uuid'];
        $discountItem['agreement_uuid'] = (new ArrayToString)($item['recipient']);
        $dateStart = (new ArrayToString)($item['date']);
        if ($dateStart) {
            $discountItem['date_start'] = $dateStart;
        }
        $discountItem['date_end'] =  (new ArrayToString)($item['date_end']);

        return $discountItem;
    }
}
