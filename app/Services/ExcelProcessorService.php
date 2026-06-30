<?php

namespace App\Services;

use App\Enums\Quality;
use App\Models\Item;
use Exception;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\DB;
use Google_Client;
use Google_Service_Sheets;
use Google_Service_Sheets_ValueRange;


class ExcelProcessorService
{
    public function processGoogleSheet($spreadsheetId): string
    {
        $jsonKeyFilePath = storage_path('peaceful-tide-445213-h6-f64b54c1ff6b.json');

        $client = new Google_Client();
        $client->setAuthConfig($jsonKeyFilePath);
        $client->addScope(Google_Service_Sheets::SPREADSHEETS);

        $service = new Google_Service_Sheets($client);

        $range = 'Лист1!A2:E';
        $response = $service->spreadsheets_values->get($spreadsheetId, $range);
        $values = $response->getValues();

        if (empty($values)) {
            return "Таблица пуста.";
        }

        $updatedValues = [];
        $maxColumns = 5; // Количество столбцов в таблице

        foreach ($values as $index => $row) {
            $row = array_values($row); // Убираем ассоциативные ключи, если они есть
            $row = array_pad($row, $maxColumns, ''); // Гарантируем нужное количество столбцов

            if ($index === 0) {
                $updatedValues[] = $row;
                continue;
            }

            $title = trim($row[1]) ?? null;
            if (!$title) {
                $updatedValues[] = $row;
                continue;
            }

            $productData = Item::whereRaw("REPLACE(name, ' ', '') LIKE ?", ['%' . str_replace(' ', '', $title) . '%'])
                ->with('images')
                ->whereHasPivot('attributes', 'quality', Quality::New->value)
                ->first();

            if ($productData) {
                $image = $productData->images->isNotEmpty() ? $productData->images->first()->image : null;
                $row[2] = (string) $productData->more_about; // Явно преобразуем в строку

                if ($image) {
                    // Проверяем, если это уже полный URL
                    if (preg_match('/^https?:\/\//', $image)) {
                        $row[4] = (string) $image; // Если это полный URL, используем его как строку
                    } else {
                        $row[4] = "https://alfastok.by/storage/ut_1c8/item-images/{$image}"; // Иначе добавляем домен
                    }
                } else {
                    $row[4] = ''; // Если изображения нет, оставляем пустую строку
                }
            } else {
                $row[2] = '';
                $row[4] = ''; // Если продукт не найден, оставляем пустые значения
            }

            $updatedValues[] = $row;
        }

        // Оборачиваем данные в массив, чтобы передать правильный JSON
        $body = new Google_Service_Sheets_ValueRange([
            'values' => array_map(function ($row) {
                return array_map('strval', $row); // Преобразуем все ячейки в строки
            }, $updatedValues)
        ]);
        $params = ['valueInputOption' => 'RAW'];

        try {
            $service->spreadsheets_values->update($spreadsheetId, $range, $body, $params);
        } catch (Exception $e) {
            return "Ошибка обновления таблицы: " . $e->getMessage();
        }

        return "Google Таблица успешно обновлена.";
    }





}
