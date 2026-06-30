<?php

namespace App\Models\Adaptors\V3;

use App\Models\Adaptors\Values\ArrayToString;

class RepairAdaptor
{
    public static function repair(array $data): array
    {
        $data['document_name'] = $data['name'];
        unset($data['name']);

        $data['name'] = $data['item_name'];
        unset($data['item_name']);

        if(!isset($data['profile_id']) || !$data['profile_id']) {
            $data['profile_id'] = null;
        }

        if(!isset($data['state']) || !$data['state']) {
            $data['state'] = $data['state_id'];
        }

        if(!isset($data['serial']) || !$data['serial']) {
            $data['serial'] = '';
        }

        if(!isset($data['comment']) || !$data['comment']) {
            $data['comment'] = null;
        }

        if(!isset($data['works']) || !$data['works']) {
            $data['works'] = '';
        }

        $data['works'] = app(ArrayToString::class)($data['works'], '');

        return $data;
    }
}
