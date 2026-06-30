<?php

namespace App\Models\Adaptors\V2;

use App\Models\Adaptors\Values\ArrayToString;
use App\Models\Adaptors\Values\Boolean;
use App\Models\Adaptors\Values\ClearFloat;

class AgreementAdaptor extends Adaptor implements Adaptorable
{

    public function __invoke(array $data): array
    {
        $data['formula'] = (new ClearFloat)($data['formula']);
        $data['unp'] = (new ArrayToString)($data['unp']);
        $data['partner_uuid'] = (new ArrayToString)($data['partner']);
        $data['date'] = (new ArrayToString)($data['date']);
        $data['price_type_uuid'] = (new ArrayToString)($data['uuid_type_price']);
        $data['date_end'] = (new ArrayToString)($data['date_end']);
        $data['segment_partner_uuid'] = (new ArrayToString)($data['segment_partners']);
        $data['is_hide'] = (new Boolean)($data['is_hide']);
        // $data['formula'] = intval(str_replace("ДилерBYN", "", $data['formula']));

        return $data;
    }
}
