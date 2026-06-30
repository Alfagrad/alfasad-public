<?php

namespace App\Exceptions;

use Symfony\Component\HttpKernel\Exception\HttpException;

class BaseException extends HttpException
{

    protected function baseStatusCode(): int
    {
        return 418;
    }
}
