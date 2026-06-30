<?php

namespace App\Models\Adaptors\V2;

use App\Models\Adaptors\Values\ClearDashes;
use App\Models\Adaptors\Values\Required;

class ItemAdaptor extends Adaptor implements Adaptorable
{

    public function __invoke(array $data): array
    {
        if (!$this->value->__invoke(new Required, $data, ['name', 'id_1c'])) {
            return [];
        }
  
        if (isset($data['synonyms'])) {
            if (is_array($data['synonyms'])) {
                $data['synonyms'] = implode(' ', $data['synonyms']);
            }
            
            if (mb_strlen($data['synonyms'], 'utf-8') > 255) {
                $data['synonyms'] = mb_substr($data['synonyms'], 0, 255, 'utf-8');
            }
        }

        $data = array_filter($data);
        $data['id_1c'] = $this->value->__invoke(new ClearDashes(), $data['id_1c']);
        $data['analogue_container_uuid'] = $data['analogs'] ?? null;
        $data['brand_uuid'] = $data['brand'] ?? null;
        $data['category_id_1c'] = $this->value->__invoke(new ClearDashes(), $data['category_id_1c'] ?? '');
        $data['price_group_uuid'] = $data['price_group'] ?? null;
        $data['buy_with'] = $data['buy_with'] ?? '';
        $data['forget_buy'] = $data['forget_buy'] ?? '';

        return $data;
    }
}
