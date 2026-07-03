<?php

namespace App\Objects;

use App\Enums\CookieConsents;
use App\Models\CookieConsent;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class CookieConsentManager
{

    public readonly CookieConsent $consent;
    public readonly bool $exists;
    public readonly string $token;

    public function __construct()
    {
        $this->token = $this->token();
        $this->consent = $this->consent();
        $this->exists = $this->exists();
    }

    /** Согласие */
    public function accept(): CookieConsent
    {
        return $this->create(CookieConsents::Accepted);
    }

    /** Согласен ли */
    public function accepted(?CookieConsent $consent = null): bool
    {
        $consent ??= $this->consent;
        return $consent->status === CookieConsents::Accepted;
    }

    /** Модель */
    public function consent(): CookieConsent
    {
        $consent = $this->consent ?? CookieConsent::firstOrCreate(
            ['token' => $this->token],
            [
                'profile_id' => profile()->id,
                'ip' => request()->ip(),
                'session_id' => request()->session()->getId(),
                'status' => CookieConsents::Pending->value,
                'date' => now(),
            ]
        );

        if (auth()->check() && !$consent->profile_id) {
            $consent->update(['profile_id' => profile()->id]);
        }

        return $consent;
    }

    /** Существует ли модель */
    public function exists(?CookieConsent $consent = null): bool
    {
        return ($this->consent ?? $consent)->exists;
    }

    /** Сообщение о статусе */
    public function message(?CookieConsent $consent = null): string
    {
        $consent ??= $this->consent;
        return match (true) {
            $consent->exists => sprintf('Ваш текущий статус: %s (%s)', $consent->status->translate(), $consent->date),
            default => ''
        };
    }

    /** Отказ */
    public function reject(): CookieConsent
    {
        return $this->create(CookieConsents::Rejected);
    }

    /** Отказано */
    public function rejected(?CookieConsent $consent = null): bool
    {
        $consent ??= $this->consent;
        return $consent->status === CookieConsents::Rejected;
    }

    /** Ошидание */
    public function pending(): CookieConsent
    {
        return $this->create(CookieConsents::Pending);
    }

    /** Нужен ли показ */
    public function show(?CookieConsent $consent = null): bool
    {
        $consent ??= $this->consent;

        /**
         * Не существует
         * В ожидании
         * Не подтвержден и позже вчерашнего дня
         */
        return !$this->exists($consent)
            || $consent->status->pending()
            || (
                !$consent->status->accepted()
                && $consent->date->lte(Carbon::yesterday()->endOfDay())
            );
    }

    public function status(?CookieConsent $consent = null): CookieConsents
    {
        $consent ??= $this->consent;
        return $consent->status;
    }

    /** Запрос */
    private function create(CookieConsents $status, ?string $token = null): CookieConsent
    {
        $token ??= $this->token;

        $consent = CookieConsent::updateOrCreate(
            ['token' => $token],
            [
                'profile_id' => profile()->id,
                'ip' => request()->ip(),
                'session_id' => request()->session()->getId(),
                'status' => $status->value,
                'date' => now()
            ]
        );

        return $consent;
    }

    /** Токен */
    private function token(?CookieConsent $consent = null): string
    {
        $token = match (true) {
            Cookie::has('cookie_consent_token') => Cookie::get('cookie_consent_token'),
            (bool)($consent?->token) => $consent->token,
            default => Str::ulid()
        };
        // $token = 134;
        if (!Cookie::has('cookie_consent_token')) {
            Cookie::queue(
                name: 'cookie_consent_token',
                value: $token,
                minutes: 525600, // 1 год в минутах
                path: '/',
                domain: null, // текущий домен
                secure: true, // HTTPS-only
                httpOnly: true, // защита от XSS
                sameSite: 'lax' // защита от CSRF
            );
        }
        return $token;
    }
}
