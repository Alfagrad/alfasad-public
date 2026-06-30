<?php

namespace App\Models\Adaptors;

use Illuminate\Support\Facades\Log;

class PriceAdaptor extends Adaptor
{
    protected ?array $types;

    public function __construct(array $data, private bool $old, ?array $types = null)
    {
        $this->types = $types;
        parent::__construct($data);
    }

    protected function modify(array $data): array
    {
        $results = [];

        if ($this->old) {
            // if (isset($data['type_price']) && array_key_exists($data['type_price'], $this->types)) {
            // $results[]  withTimestamps([
            $data = withTimestamps([
                'item_uuid' => $data['uuid'],
                'price_id' => $this->types[$data['type_price']],
                'value' => $data['price'],
            ]);
        }

        if (!$this->old) {
            // if (!empty($data['uuid_type_price']) && !empty($data['uuid']) && !empty($data['price'])) {
            // $results[] = withTimestamps([
            $data = withTimestamps([
                'item_uuid' => $data['uuid'],
                'price_type_uuid' => $data['uuid_type_price'],
                'value' => $data['price'],
            ]);
        }

        return $data;
    }
}
