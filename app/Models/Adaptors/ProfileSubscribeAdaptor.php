<?php

namespace App\Models\Adaptors;

class ProfileSubscribeAdaptor extends Adaptor
{


    public function __construct(array $data)
    {
        parent::__construct($data);
    }

    protected function modify(array $profile): array
    {
        $profile['xls_weekly'] = $profile['price'] ?? null;
        $profile['new_items'] = $profile['receipt'] ?? null;
        $profile['copy_order'] = $profile['order'] ?? null;
        return $profile;
    }
}
