<?php

namespace App\Support\DTOs;

class AuthPayloadDTO
{
    public function __construct(
        public readonly ?int $profileId = null,
        public readonly ?string $spId = null,
        public readonly ?string $flowId = null,
        public readonly ?string $tgBotApiKey = null,
    ) {}
}