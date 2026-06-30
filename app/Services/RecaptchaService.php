<?php

namespace App\Services;

class RecaptchaService
{
    public function __invoke(string $response): bool
    {
        $url = $this->url($response);
        return $this->success($this->send($url));
    }

    public function send(string $url): object
    {
        return json_decode(file_get_contents($url));
    }

    public function success(object $request): bool
    {
        return $request->success;
    }

    public function url(string $response): string
    {
        return sprintf("https://www.google.com/recaptcha/api/siteverify?secret=%s&response=%s", config('recaptcha.secret_key'), $response);
    }
}
