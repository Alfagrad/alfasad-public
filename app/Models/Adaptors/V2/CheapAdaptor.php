<?php

namespace App\Models\Adaptors\V2;

use App\Models\Adaptors\Values\ClearDashes;
use App\Models\Adaptors\Values\Required;

class CheapAdaptor extends Adaptor implements Adaptorable
{

    public function __invoke(array $data): array
    {
        $cheaps = array_values($data['low_quality_products']['low_quality_product'] ?? []);

        foreach ($cheaps as &$cheap) {
            is_array($cheap)
                ? array_key_rename($cheap, 'product_uuid', 'cheap_uuid')
                : $cheap = ['cheap_uuid' => $cheap];
        }

        return $cheaps;
    }
}
