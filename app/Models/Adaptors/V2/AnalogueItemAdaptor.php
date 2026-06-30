<?php

namespace App\Models\Adaptors\V2;

use App\Models\Adaptors\Values\ArrayToString;
use App\Models\Adaptors\Values\ClearFloat;

class AnalogueItemAdaptor extends Adaptor implements Adaptorable
{

    public function __invoke(array $data): array
    {
        $return = [];

        $analogues = data_get($data, 'analogs.analog', []);
        foreach ($analogues as $analogue) {
            $return[] = [
                'analogue_container_uuid' => $data['uuid'],
                'item_uuid' => $analogue,
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        return $return;
    }
}
