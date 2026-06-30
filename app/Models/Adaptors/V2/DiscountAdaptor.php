<?php

namespace App\Models\Adaptors\V2;

use App\Models\Adaptors\Values\ArrayToString;
use App\Models\Adaptors\Values\Override;

class DiscountAdaptor extends Adaptor implements Adaptorable
{

    public function __invoke(array $data): array
    {
        $data = app(Override::class)($data, 'date', 'date_start');
        // $data['date_start'] = (new ArrayToString)($data['date'] ?? null);
        $data['date_end'] = (new ArrayToString)($data['date_end'] ?? null);
        // $data['agreement_uuid'] = (new ArrayToString)($data['recipient'] ?? null);
        $data['segment_nomenclature_uuid'] = (new ArrayToString)($data['segment_product'] ?? null);
        $data['value'] = (float)$data['discount'];
        $data['is_hide'] = 0;

        return $data;
    }
}
