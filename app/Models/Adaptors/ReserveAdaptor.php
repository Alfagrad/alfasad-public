<?php

namespace App\Models\Adaptors;

class ReserveAdaptor extends Adaptor
{
    public function __construct(array $data)
    {
        parent::__construct($data);
    }

    protected function modify(array $data): array
    {
        $reservesToUpdate = [];

        foreach ($data as $value) {

            if (is_array($value) && isset($value['reserves'])) {

                foreach ($value['reserves'] as $reserveItem) {

                    if (isset($reserveItem['partner'])) {
                        $reservesToUpdate[] = [
                            'item_uuid' => $value['uuid'],
                            'partner_uuid'   => $reserveItem['partner'],
                            'reserve_amount'    => $reserveItem['amount'],
                        ];
                    } else {
                        for ($i = 0; $i < count($reserveItem); $i++) {
                            $reservesToUpdate[] = [
                                'item_uuid' =>  $value['uuid'],
                                'partner_uuid'   => $reserveItem[$i]['partner'],
                                'reserve_amount'    => $reserveItem[$i]['amount'],
                            ];
                        }
                    }
                }
            }
        }

        return $reservesToUpdate;
    }
}
