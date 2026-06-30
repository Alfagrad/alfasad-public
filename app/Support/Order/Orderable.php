<?php

namespace App\Support\Order;

interface Orderable
{
    public function commit(): mixed;
    public function rollback(): mixed;
}
