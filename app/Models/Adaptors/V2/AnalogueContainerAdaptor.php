<?php

namespace App\Models\Adaptors\V2;

use App\Models\Adaptors\Values\ArrayToString;
use App\Models\Adaptors\Values\ClearFloat;

class AnalogueContainerAdaptor extends Adaptor implements Adaptorable
{

    public function __invoke(array $data): array
    {
        $return = [];

        $return['uuid'] = $data['uuid'];
        $return['name'] = $data['name'] ?? '';

        return $return;
    }
}
