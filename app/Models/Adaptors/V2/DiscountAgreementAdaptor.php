<?php

namespace App\Models\Adaptors\V2;

use App\Models\Adaptors\Values\ArrayToString;
use App\Models\Adaptors\Values\Override;

class DiscountAgreementAdaptor extends Adaptor implements Adaptorable
{

    public function __invoke(array $data): array
    {
        $return = [];

        $return['agreement_uuid'] = app(ArrayToString::class)($data['agreement']);
        $return['date_start'] = app(ArrayToString::class)($data['date']);
        unset($return['date']);
        unset($return['uuid']);
        unset($return['agreement']);
        $return['date_end'] = app(ArrayToString::class)($data['date_end']);

        return $return;
    }
}
