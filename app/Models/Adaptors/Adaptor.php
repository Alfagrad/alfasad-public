<?php

namespace App\Models\Adaptors;

class Adaptor
{

    protected array|string $data = [];

    public function __construct(array|string $data)
    {
        $this->data = $this->modify($data);
    }

    public function __invoke(): array|string
    {
        return $this->data;
    }

    public function __toString(): string
    {
        return json_encode($this->data);
    }
}
