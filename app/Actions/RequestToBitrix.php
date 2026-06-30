<?php

namespace App\Actions;

use App\Jobs\LogJob;
use App\Logging\SlowLogger;

class RequestToBitrix
{

    public function __invoke(array $bitrixIds, array|string $message = ''): void
    {
        $message = implode(PHP_EOL, (array)$message);

        foreach ($bitrixIds as $bitrixId) {
            $queryUrl = 'https://alfastok.bitrix24.by/rest/386/r7el2b50ll7no1qg//im.message.add.json';
            $queryData = http_build_query([
                'USER_ID' => $bitrixId,
                'MESSAGE' => $message,
            ]);

            $curl = curl_init();

            curl_setopt_array($curl, [
                CURLOPT_SSL_VERIFYPEER => 0,
                CURLOPT_POST => 1,
                CURLOPT_HEADER => 0,
                CURLOPT_RETURNTRANSFER => 1,
                CURLOPT_URL => $queryUrl,
                CURLOPT_POSTFIELDS => $queryData,
            ]);

            $result = curl_exec($curl);
            curl_close($curl);

            // (по желанию) логируем каждого получателя
            LogJob::dispatch((new SlowLogger)->channel('bitrix')->info("Отправлено сообщение в Bitrix ID {$bitrixId}:\n{$message}\nОтвет: {$result}"));
        }
    }


}
