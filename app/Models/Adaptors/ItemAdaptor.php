<?php

namespace App\Models\Adaptors;

class ItemAdaptor extends Adaptor
{

    protected function modify(array $data): array
    {
        if (empty($data['name']) || empty($data['id_1c'])) {
            return [];
        }
        $data = array_filter($data);
        $data['id_1c'] = $this->clearDash($data['id_1c']);
        $data['analogue_container_uuid'] = $data['analogs'] ?? null;
        $data['brand_uuid'] = $data['brand'] ?? null;
        $data['category_id_1c'] = $this->clearDash($data['category_id_1c'] ?? '');
        return $data;
    }

    private function clearDash(string $data): int
    {
        return (int)str_replace('-', '', $data);
    }
}
