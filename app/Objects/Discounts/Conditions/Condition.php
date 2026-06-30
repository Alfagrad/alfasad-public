<?php

namespace App\Objects\Discounts\Conditions;

use App\Objects\Discounts\Conditions\Handlers\Handlable;
use App\Objects\Discounts\Conditions\Handlers\Simple;

class Condition
{

    private Handlable $handler;

    public function __construct(?Handlable $handler = null)
    {
        $this->setHandler($handler ?? new Simple());
    }

    public function setHandler(Handlable $handler): self
    {
        $this->handler = $handler;
        return $this;
    }

    public function getHandler(): Handlable
    {
        return $this->handler;
    }

    public function prepareToDb(array $condition): array
    {
        return [$this->dbKey() => $condition['value']];
    }
}
