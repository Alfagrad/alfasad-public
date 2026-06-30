<?php

namespace App\Services;

use Google_Client;
use Google_Service_Sheets;
use Google_Service_Sheets_BatchUpdateSpreadsheetRequest;
use Google_Service_Sheets_Request;
use Google_Service_Sheets_SheetProperties;
use Google_Service_Sheets_UpdateSheetPropertiesRequest;
use Google_Service_Sheets_ValueRange;

class GoogleService
{

    public readonly Google_Service_Sheets $client;
    public readonly string $spreadsheetId;

    public function __construct()
    {
        $this->spreadsheetId = config('google_sheet.google_sheet_repairs');
        $this->client = $this->createService();
    }

    /** Создание сервиса */
    private function createService(): Google_Service_Sheets
    {
        $client = new Google_Client();
        $client->setAuthConfig(storage_path('chat-bot.json'));
        $client->addScope("https://www.googleapis.com/auth/spreadsheets");

        return new Google_Service_Sheets($client);
    }

    /** Созадание листа */
    public function createSheet(string $title): void
    {
        $body = new Google_Service_Sheets_BatchUpdateSpreadsheetRequest(array(
            'requests' => [
                'addSheet' => [
                    'properties' => [
                        'title' => $title
                    ]
                ],
            ]
        ));
        $this->client->spreadsheets->batchUpdate($this->spreadsheetId, $body);
    }

    /** Удалить лист */
    public function deleteList(int $listId): void
    {
        $body = new Google_Service_Sheets_BatchUpdateSpreadsheetRequest(array(
            'requests' => array('deleteSheet' => array('sheetId' => $listId))
        ));
        $this->client->spreadsheets->batchUpdate($this->spreadsheetId, $body);
    }

    /** Вставить строку */
    public function insertRow(string $range, array $values): void
    {
        $body = new Google_Service_Sheets_ValueRange(['values' => $values,]);
        $params = ['valueInputOption' => 'USER_ENTERED',];
        try {
            $this->client->spreadsheets_values->update($this->spreadsheetId, $range, $body, $params);
        } catch (\Exception $th) {
            dd($th->getMessage(), $values[count($values) - 1]);
            abort(500);
        }
    }

    /** Переименовать лист */
    public function renameList(int $index, string $title): void
    {
        $titleProp = new Google_Service_Sheets_SheetProperties();
        $titleProp->setSheetId($index);
        $titleProp->setTitle($title);

        $renameReq = new Google_Service_Sheets_UpdateSheetPropertiesRequest();
        $renameReq->setProperties($titleProp);
        $renameReq->setFields('title');
        $request = new Google_Service_Sheets_Request();
        $request->setUpdateSheetProperties($renameReq);

        $batchUpdateRequest = new Google_Service_Sheets_BatchUpdateSpreadsheetRequest();
        $batchUpdateRequest->setRequests([$request]);
        $this->client->spreadsheets->batchUpdate($this->spreadsheetId, $batchUpdateRequest);
    }

    /** Установить настройки */
    public function setSettings(array $settings = []): void
    {
        $settings = array_merge([
            'requests' => [
                [
                    'updateSpreadsheetProperties' => [
                        'properties' => ['locale' => 'en_US'], // Установите локаль США (точка как разделитель)
                        'fields' => 'locale'
                    ]
                ]
            ]
        ], $settings);
        $request = new Google_Service_Sheets_BatchUpdateSpreadsheetRequest($settings);

        $this->client->spreadsheets->batchUpdate($this->spreadsheetId, $request);
    }

    /** Получить листы */
    public function getSheets(): array
    {
        return $this->client->spreadsheets->get($this->spreadsheetId)->getSheets();
    }

    public function getListName(): string
    {
        return  "temp_list_" . rand(1000, 9999);
    }
}
