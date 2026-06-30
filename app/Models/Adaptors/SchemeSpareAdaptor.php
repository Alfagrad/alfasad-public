<?php

namespace App\Models\Adaptors;

class SchemeSpareAdaptor extends Adaptor
{

    public function modify(array $data): array
    {
        return [
            'name' => $data['spare'] ?? null,
            'position' => $data['position'] ?? 0,
            'amount' => $data['amount'] ?? 1,
        ];
    }
}
