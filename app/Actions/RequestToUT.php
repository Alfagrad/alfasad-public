<?php

namespace App\Actions;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

class RequestToUT
{

    private $response;

    public function __invoke(string $xml, null|string $ip = null): int
    {

        $ip ??= config('ut.ip');

        // отправка заказа в 1с8
        $client = new GuzzleClient();
        $credentials = base64_encode(config('ut.login') . ':' . config('ut.password'));
        $status_code = 500;

        $ips = config('ut.ips');

        foreach ($ips as $ip) {
            $status_code = $this->send($client, $ip, $xml);
            if ($status_code === 200) {
                break;
            }
        }

        // try {

        //     $this->response = $client->post('http://' . $ip . '/UT/hs/site.exchange/updInf', [
        //         'connect_timeout' => 10,
        //         'headers' => [
        //             'objectType' => 'request',
        //             'Authorization' => 'Basic ' . $credentials,
        //             'Content-Type' => 'application/xml',
        //         ],
        //         'body' => $xml,
        //     ]);

        //     $status_code = $this->response->getStatusCode();
        // } catch (GuzzleException $e) {

        //     Log::error('RequestToUT - GuzzleException', ['message' => $e->getMessage(), 'body' => $xml, 'credentials' => config('ut.login') . ':' . config('ut.password')]);
        //     return 500;
        // }

        return $status_code;
    }

    private function send(GuzzleClient $client, string $ip, string $xml): int
    {
        try {
            Log::debug("📂 Делаем запрос на: {$ip}");
            $this->response = $client->post('http://' . $ip . '/UT/hs/site.exchange/updInf', [
                'connect_timeout' => 10,
                'headers' => [
                    'objectType' => 'request',
                    'Authorization' => 'Basic ' . $this->credentials(),
                    'Content-Type' => 'application/xml',
                ],
                'body' => $xml,
            ]);

            $status_code = $this->response->getStatusCode();
            Log::debug("📂 Статус код ответа: {$status_code}");

            // Логируем тело ответа сервера
            Log::debug('📂 Тело ответа от сервера: ' . $this->response->getBody()->getContents());

            if ($status_code === 200) {
                Log::debug('📂 Ответ успешен');
            } else {
                Log::debug("📂 Ответ от сервера не успешен, статус код: {$status_code}");
            }
        } catch (GuzzleException $e) {
            $xmlBody = null;

            if ($xml['type'] == 'service') {
                $xmlBody = 'Ошибка в заявке с id: ' . $xml['id'];
            } else {
                $xmlBody = $xml;
            }

            Log::error('RequestToUT - GuzzleException', [
                'message' => $e->getMessage(),
                'body' => $xmlBody,
                'credentials' => config('ut.login') . ':' . config('ut.password')
            ]);
            die();
        } finally {
            // Логируем XML независимо от того, произошла ли ошибка или нет
            $this->logXml($xml);
        }

        return $status_code;
    }


    private function logXml(string $xml): void
    {
        Log::debug('лог сохранен');
        // Папка response теперь будет внутри logs_ut
        app(\App\Logging\UtFileLogger::class)
            ->folder('response')  // response в logs_ut
            ->save($xml);
    }



    private function credentials(): string
    {
        return base64_encode(config('ut.login') . ':' . config('ut.password'));
    }
}
