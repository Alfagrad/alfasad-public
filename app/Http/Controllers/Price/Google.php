<?php

namespace App\Http\Controllers\Price;

use App\Http\Controllers\Price\HeaderExcel;
use Google_Client;
use Google_Service_Sheets;
use Google_Service_Sheets_BatchUpdateSpreadsheetRequest;
use Google_Service_Sheets_Request;
use Google_Service_Sheets_SheetProperties;
use Google_Service_Sheets_UpdateSheetPropertiesRequest;
use Google_Service_Sheets_ValueRange;

class Google extends HeaderExcel
{

    public function __invoke()
    {
        $items = $this->items();
        $items = $this->itemsToPrice($items);
        $this->send($items);
    }

    public function send($price): void
    {
        $price = array_map('array_values', $price);
        // $price = [$price[0]];
        // dd($price);

        $googleSheetService = $this->createService();

        $temp_title = "temp_list_" . rand(1000, 9999);

        $this->createList($googleSheetService, $temp_title);

        // собираем все листы
        $sheets = $googleSheetService->spreadsheets->get($this->getSpreadSheetId())->getSheets();

        // узнаем индекс последнего листа
        $last_sheet_index = count($sheets) - 1;

        //Устанавливаем значения столбцов D-F в значение Текст
        // Цена менялась на дату, несмотря на форматирование
        // Изменил на усановку локали 19,12,2024
        // В случае необходимости можно попробовать изменить type на currency и прописать паттерн
        // $request = new Google_Service_Sheets_Request([
        //     'repeatCell' => [
        //         'range' => [
        //             'sheetId' => $sheets[$last_sheet_index]->getProperties()['sheetId'],
        //             'startRowIndex' => 0,
        //             'startColumnIndex' => 3,
        //             'endColumnIndex' => 6
        //         ],
        //         'cell' => [
        //             'userEnteredFormat' => [
        //                 'numberFormat' => [
        //                     'type' => 'TEXT', 
        //                 ]
        //             ]
        //         ],
        //         'fields' => 'userEnteredFormat.numberFormat'
        //     ]
        // ]);

        // $batchUpdateRequest = new Google_Service_Sheets_BatchUpdateSpreadsheetRequest([
        //     'requests' => [$request]
        // ]);
        // $response = $googleSheetService->spreadsheets->batchUpdate($this->getSpreadSheetId(), $batchUpdateRequest);

        $request = new Google_Service_Sheets_BatchUpdateSpreadsheetRequest([
            'requests' => [
                [
                    'updateSpreadsheetProperties' => [
                        'properties' => [
                            'locale' => 'en_US' // Установите локаль США (точка как разделитель)
                        ],
                        'fields' => 'locale'
                    ]
                ]
            ]
        ]);

        $response = $googleSheetService->spreadsheets->batchUpdate($this->getSpreadSheetId(), $request);



        // // создаем новый лист, в котором будем формировать новый прайс
        // $temp_title = "temp_list_" . rand(1000, 9999);
        // $body = new \Google_Service_Sheets_BatchUpdateSpreadsheetRequest(array(
        //     'requests' => array('addSheet' => array('properties' => array('title' => $temp_title)))
        // ));
        // $googleSheetService->spreadsheets->batchUpdate($spreadSheetId, $body);

        // вставим пустые значения размером 28 на 3000

        // $values = [];
        // for ($i = 0; $i < 3000; $i++) {
        //     $values[] = [
        //         '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''
        //     ];
        // }

        // $values = array_fill(0, 28, '');
        // $values = array_fill(0, 3000, $values);

        // $body = new \Google_Service_Sheets_ValueRange(['values' => $values,]);
        // $params = ['valueInputOption' => 'USER_ENTERED',];
        // $range = $temp_title . "!A1";
        // $googleSheetService->spreadsheets_values->update($spreadSheetId, $range, $body, $params);

        $this->insertRow($googleSheetService, $temp_title . "!A1", $this->getHeader());

        // $body = new \Google_Service_Sheets_ValueRange(['values' => $values,]);
        // $params = ['valueInputOption' => 'USER_ENTERED',];
        // $range = $temp_title . "!A1";
        // $googleSheetService->spreadsheets_values->update($this->spreadSheetId, $range, $body, $params);

        $num_row = 2;

        $this->insertRow($googleSheetService, $temp_title . "!A" . $num_row, $price);


        // добавим пустую строку
        // $price[] = [''];
        // отправляем в Гугл таблицу
        // $body = new \Google_Service_Sheets_ValueRange(['values' => $price,]);
        // $params = ['valueInputOption' => 'USER_ENTERED',];
        // $range = $temp_title . "!A" . $num_row;
        // $googleSheetService->spreadsheets_values->update($this->spreadSheetId, $range, $body, $params);
        // обновляем номер начальной строки
        $num_row += count($price);
        // обнуляем массив
        $price = [];





        // // собираем все листы
        // $sheets = $googleSheetService->spreadsheets->get($this->getSpreadSheetId())->getSheets();

        // // узнаем индекс последнего листа
        // $last_sheet_index = count($sheets) - 1;



        $this->renameList($googleSheetService, $sheets[$last_sheet_index]->getProperties()['sheetId'], date('d.m.Y H:i'));

        // переименовываем последний лист
        // $title = date('d.m.Y H:i');
        // $titleProp = new \Google_Service_Sheets_SheetProperties();
        // $titleProp->setSheetId($sheets[$last_sheet_index]->getProperties()['sheetId']);
        // $titleProp->setTitle($title);
        // $renameReq = new \Google_Service_Sheets_UpdateSheetPropertiesRequest();
        // $renameReq->setProperties($titleProp);
        // $renameReq->setFields('title');
        // $request = new \Google_Service_Sheets_Request();
        // $request->setUpdateSheetProperties($renameReq);
        // $batchUpdateRequest = new \Google_Service_Sheets_BatchUpdateSpreadsheetRequest();
        // $batchUpdateRequest->setRequests([$request]);
        // $googleSheetService->spreadsheets->batchUpdate($this->spreadSheetId, $batchUpdateRequest);

        // удаляем все листы кроме последнего
        for ($i = 0; $i < $last_sheet_index; $i++) {
            // узнаем индекс листа
            $list_id = $sheets[$i]->getProperties()['sheetId'];

            $this->deleteList($googleSheetService, $list_id);
        }

        $spreadsheet = $googleSheetService->spreadsheets->get($this->getSpreadSheetId());
        $sheetProperties = $spreadsheet->getSheets()[0]->getProperties();
        $sheetId = $sheetProperties->sheetId;
        // dd($sheetId);

        // $request = new Google_Service_Sheets_Request([
        //     'repeatCell' => [
        //         'range' => [
        //             'sheetId' => $sheetId,
        //             'startRowIndex' => 0,
        //             'startColumnIndex' => 3,
        //             'endColumnIndex' => 4
        //         ],
        //         'cell' => [
        //             'userEnteredFormat' => [
        //                 'numberFormat' => [
        //                     'type' => 'TEXT'
        //                 ]
        //             ]
        //         ],
        //         'fields' => 'userEnteredFormat.numberFormat'
        //     ]
        // ]);

        // $batchUpdateRequest = new Google_Service_Sheets_BatchUpdateSpreadsheetRequest([
        //     'requests' => [$request]
        // ]);
        // $response = $googleSheetService->spreadsheets->batchUpdate($this->getSpreadSheetId(), $batchUpdateRequest);

        dd('Прайс сформирован');
    }

    protected function deleteList(Google_Service_Sheets $googleSheetService, int $list_id): void
    {
        $body = new Google_Service_Sheets_BatchUpdateSpreadsheetRequest(array(
            'requests' => array('deleteSheet' => array('sheetId' => $list_id))
        ));
        $googleSheetService->spreadsheets->batchUpdate($this->getSpreadSheetId(), $body);
    }

    protected function createList(Google_Service_Sheets $googleSheetService, string $title): void
    {
        // создаем новый лист, в котором будем формировать новый прайс
        $body = new Google_Service_Sheets_BatchUpdateSpreadsheetRequest(array(
            'requests' => [
                'addSheet' => [
                    'properties' => [
                        'title' => $title
                    ]
                ],
            ]
        ));
        $googleSheetService->spreadsheets->batchUpdate($this->getSpreadSheetId(), $body);
    }


    protected function createService(): Google_Service_Sheets
    {
        $client = new Google_Client();
        $client->setAuthConfig(storage_path('credentials.json'));
        $client->addScope("https://www.googleapis.com/auth/spreadsheets");

        return new Google_Service_Sheets($client);
    }
    protected function insertRow(Google_Service_Sheets $googleSheetService, string $range, array $values): void
    {
        $body = new Google_Service_Sheets_ValueRange(['values' => $values,]);
        $params = ['valueInputOption' => 'USER_ENTERED',];
        try {
            $googleSheetService->spreadsheets_values->update($this->getSpreadSheetId(), $range, $body, $params);
        } catch (\Exception $th) {
            dd($th->getMessage(), $values[count($values) - 1]);
        }
    }

    protected function renameList(Google_Service_Sheets $googleSheetService, int $index, string $title): void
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
        $googleSheetService->spreadsheets->batchUpdate($this->getSpreadSheetId(), $batchUpdateRequest);
    }

    protected function getHeader(): array
    {
        return [
            [
                "Код",
                "Категория",
                "Наименование товара",
                "Цена BYN",
                "Розн BYN",
                "Наличие",
                "Дата поступления",
                "Сообщение i",
                "Сообщение %",
                "Комплектация",
                "Характеристики",
                "Преимущества",
                "Производитель",
                "Назначение",
                "Срок годности",
                "Страна изготовления",
                "Бренд",
                "Штрих-код",
                "Сертификат",
                "Габариты",
                "Вес с упаковкой",
                "Артикул",
                "Гарантийный срок (месяцев)",
                "Новинка",
                "Код ТН ВЭД",
                "Поставщик",
                "Оптовая надбавка",
            ],
        ];
    }

    protected function getSpreadSheetId(): string
    {
        // Test key
        return '1UoZCG3wFQ9tJKtnZn2N_Kqjs5B8XR8hkVYscz-u5bcw';
    }
}
