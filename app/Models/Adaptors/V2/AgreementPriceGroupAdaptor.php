<?php

namespace App\Models\Adaptors\V2;

use App\Models\Adaptors\Values\ClearFloat;

class AgreementPriceGroupAdaptor extends Adaptor implements Adaptorable
{

    public function __invoke(array $data): array
    {
        $xml['formula'] = (new ClearFloat)($data['formula']);
        $xml['price_type_uuid'] = $data['uuid_type_price'];


        return $xml;
    }
}
