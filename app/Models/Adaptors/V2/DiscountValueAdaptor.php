<?php

namespace App\Models\Adaptors\V2;

class DiscountValueAdaptor extends Adaptor implements Adaptorable
{

    public function __construct(private string $uuid)
    {
        parent::__construct();
    }

    public function __invoke(array $data): array
    {
        $data['discount_uuid'] = $this->uuid;
        $data['price_group_uuid'] = $data['price_group'] ?? null;

        return $data;
    }
}
