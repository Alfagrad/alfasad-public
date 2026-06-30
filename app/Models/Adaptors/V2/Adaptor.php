<?php

namespace App\Models\Adaptors\V2;

use App\Models\Adaptors\Values\Value;

class Adaptor
{

    protected Value $value;

    public function __construct()
    {
        $this->value = new Value;
    }

    protected function required(array $data, array $keys): bool
    {
        foreach ($keys as $key) {
            if (empty($data[$key])) {
                return false;
            }
        }
        return true;
    }



    // public function __invoke(Adaptorable $adaptor): array
    // {
    //     return $adaptor();
    // }
}
