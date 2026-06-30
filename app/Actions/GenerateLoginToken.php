<?php

namespace App\Actions;

class GenerateLoginToken
{

    /**
     * Генерация логин токена
     *
     * @param array $existed
     * @return string
     */
    public function __invoke(array $existed = []): string
    {
        do {
            $token = str()->uuid();
        } while (in_array($token, $existed));

        return $token;
    }
}
