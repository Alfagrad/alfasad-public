<?php

namespace App\Services;

use App\Support\DTOs\AuthPayloadDTO;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Response;

class CheckAuthService
{
    public function verifyRequest(?string $spId = null): ?AuthPayloadDTO
    {
        if (!Auth::check()) {
            logger('Auth check failed: user not authenticated');
            return null;
        }
        
        $user = Auth::user();
        
        $payload = new AuthPayloadDTO(
            profileId: $user->profile->id,
            flowId: config('services.tg-bot.flow_id'),
            tgBotApiKey: config('services.tg-bot.tg_bot_api_key'),
            spId: $spId
        );
        
        return $payload;
    }

    public function sendRequestToTgBot(AuthPayloadDTO $payload): Response
    {
       $requestBody = [
            'contact_id' => $payload->spId, // Уникальный идентификатор из GET-запроса
            'flow_id' => $payload->flowId, // Статический параметр
            'external_data' => [
                'internal_id' => (string) $payload->profileId // id таблицы profile
            ]
        ];

        return Http::withToken($payload->tgBotApiKey)
            ->post(config('services.tg-bot.url'), $requestBody);
    }
}