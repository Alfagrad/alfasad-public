<?php

namespace App\Models\Adaptors\V2;

use App\Models\Adaptors\Values\ArrayToString;

class PriceGroupAdaptor extends Adaptor implements Adaptorable
{

    public function __invoke(array $data): array
    {
        $data['description'] = $this->value->__invoke(new ArrayToString(), $data['description'], '');
        return $data;
    }
}
