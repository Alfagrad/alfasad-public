<?php

namespace App\Models\Adaptors\V3;

class ItemAdaptor
{
    public static function priceTypes(array $data): array
    {
        $data = withTimestamps([
            'item_uuid' => $data['uuid'],
            'price_type_uuid' => $data['uuid_type_price'],
            'value' => $data['price'],
        ]);
        return $data;
    }
}
