<?php

namespace App\Models\Adaptors;

class AmountAdaptor extends Adaptor
{

    public function __construct(array $data, protected array $types)
    {
        parent::__construct($data);
    }

    protected function modify(array $data): array
    {
        $arr = ['item_uuid' => $data['uuid']];

        $data = collect($data)
            ->forget('uuid')
            ->forget('reserves')
            ->map(
                fn (array|string $value, string $type): array => withTimestamps(array_merge($arr, [
                    'amount_id' => $this->types[$type],
                    'value' => is_array($value) ? 0 : $value
                ]))
            )
            ->values()
            ->all();

        return $data;
    }
}
