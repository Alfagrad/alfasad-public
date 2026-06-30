<?php

namespace App\Models\Adaptors\Values;


class Override
{

    /**
     * Добавляет в массив данные, только если они есть в XML
     *
     * @param array $data
     * @param string $utKey
     * @param string|null $dbKey
     * @return array
     */
    public function __invoke(array $data, string $utKey, ?string $dbKey = null): array
    {
        $dbKey ??= $utKey;
        $value = (new ArrayToString)($data[$utKey]);
        if ($value) {
            $data[$dbKey] = $value;
            unset($data[$utKey]);
        }
        return $data;
    }
}
