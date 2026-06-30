<?php

namespace App\Exceptions;

use Exception;

class AgreementException extends Exception
{
    public static function notFound(): self
    {
        return new self('Соглашение не найдено');
    }
}
