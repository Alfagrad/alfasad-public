<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;


class GoogleSheetController extends Controller
{

    static function index()
    {

        $spreadSheetId = config('google_sheet.google_sheet_id_vek');

        $client = new \Google_Client();
        $client->setAuthConfig(storage_path('credentials.json'));
        $client->addScope("https://www.googleapis.com/auth/spreadsheets");

        $googleSheetService = new \Google_Service_Sheets($client);

        // создаем новый лист, в котором будем формировать новый прайс
        $temp_title = "temp_list_" . rand(1000, 9999);
        $body = new \Google_Service_Sheets_BatchUpdateSpreadsheetRequest(array(
            'requests' => array('addSheet' => array('properties' => array('title' => $temp_title)))
        ));
        $googleSheetService->spreadsheets->batchUpdate($spreadSheetId, $body);

        // вставим пустые значения размером 29 на 3000
        // !!! временно убираем цены в $ !!!
        $values = [];
        for ($i = 0; $i < 3000; $i++) {
            $values[] = [
                // '',
                // '',
                '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '',
            ];
        }
        $body = new \Google_Service_Sheets_ValueRange(['values' => $values,]);
        $params = ['valueInputOption' => 'USER_ENTERED',];
        $range = $temp_title . "!A1";
        $googleSheetService->spreadsheets_values->update($spreadSheetId, $range, $body, $params);

        // добавляем заголовки
        $values = [
            [
                "Код",
                "Категория",
                "Наименование товара",
                // "Цена USD",
                "Цена BYN",
                // "Розн USD",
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
                '=hyperlink("http://alfastok.by/shopsvec";"ОБНОВИТЬ КАТАЛОГ")',
            ],
        ];
        $body = new \Google_Service_Sheets_ValueRange(['values' => $values,]);
        $params = ['valueInputOption' => 'USER_ENTERED',];
        $range = $temp_title . "!A1";
        $googleSheetService->spreadsheets_values->update($spreadSheetId, $range, $body, $params);

        // собираем категории
        $categories = Category::where('parent_1c_id', 0)
            ->whereNotIn('1c_id', [193, 20070])
            ->orderBy('default_sort')
            ->get();

        // собираем товары
        $price = [];
        $num_row = 2;
        foreach ($categories as $mc) {

            foreach ($mc->subCategory as $sc) {

                if ($sc->subCategory->count()) {

                    foreach ($sc->items as $item) {

                        // пропускаем архивные, кроме тех у которых in_price = 0
                        if ($item->in_archive == 1 && $item->in_price == 0) {
                            continue;
                        }


                        $price[] = [
                            $item->code,
                            $sc->name,
                            $item->name,
                            // $price_usd,
                            $item->priceRub()->discounted(), //(string)$price_byn,
                            // str_replace('.', ',', $item->price_mr_usd),
                            str_replace('.', ',', $item->price_mr_bel),
                            $item->render->amount(2),
                            $item->count_text,
                            $item->more_about == 'Подробнее о товаре:' ? '' : $item->more_about,
                            $item->render->discounts,
                            $item->render->equipment(),
                            $item->render->characteristics(),
                            $item->content,
                            $item->factory,
                            $item->apply,
                            $item->shelf_life,
                            $item->country,
                            $item->brand?->name ?? '',
                            "'" . $item->barcode,
                            $item->certificate,
                            $item->render->dimensions(),
                            $item->render->weight(),
                            "'" . $item->vendor_code,
                            $item->guarantee_period ?? '',
                            $item->render->isNewItem(),
                            $item->codeTNVD,
                            $item->render->importer(),
                            $item->render->adjustableMarkup(),
                        ];
                    }

                    foreach ($sc->subCategory as $scc) {

                        foreach ($scc->items as $item) {

                            // пропускаем архивные, кроме тех у которых in_price = 0
                            if ($item->in_archive == 1 && $item->in_price == 0) {
                                continue;
                            }

                            $price[] = [
                                $item->code,
                                $sc->name,
                                $item->name,
                                // $price_usd,
                                $item->priceRub()->discounted(),
                                // str_replace('.', ',', $item->price_mr_usd),
                                str_replace('.', ',', $item->price_mr_bel),
                                $item->render->amount(2),
                                $item->count_text,
                                $item->more_about == 'Подробнее о товаре:' ? '' : $item->more_about,
                                $item->render->discounts,
                                $item->render->equipment(),
                                $item->render->characteristics(),
                                $item->content,
                                $item->factory,
                                $item->apply,
                                $item->shelf_life,
                                $item->country,
                                $item->brand?->name ?? '',
                                "'" . $item->barcode,
                                $item->certificate,
                                $item->render->dimensions(),
                                $item->render->weight(),
                                "'" . $item->vendor_code,
                                $item->guarantee_period ?? '',
                                $item->render->isNewItem(),
                                $item->codeTNVD,
                                $item->render->importer(),
                                $item->render->adjustableMarkup(),
                            ];
                        }
                    }
                } else {

                    foreach ($sc->items as $item) {

                        // пропускаем архивные, кроме тех у которых in_price = 0
                        if ($item->in_archive == 1 && $item->in_price == 0) {
                            continue;
                        }

                        $price[] = [
                            $item->code,
                            $sc->name,
                            $item->name,
                            // $price_usd,
                            $item->priceRub()->discounted(),
                            // str_replace('.', ',', $item->price_mr_usd),
                            str_replace('.', ',', $item->price_mr_bel),
                            $item->render->amount(2),
                            $item->count_text,
                            $item->more_about == 'Подробнее о товаре:' ? '' : $item->more_about,
                            $item->render->discounts,
                            $item->render->equipment(),
                            $item->render->characteristics(),
                            $item->content,
                            $item->factory,
                            $item->apply,
                            $item->shelf_life,
                            $item->country,
                            $item->brand?->name ?? '',
                            "'" . $item->barcode,
                            $item->certificate,
                            $item->render->dimensions(),
                            $item->render->weight(),
                            "'" . $item->vendor_code,
                            $item->guarantee_period ?? '',
                            $item->render->isNewItem(),
                            $item->codeTNVD,
                            $item->render->importer(),
                            $item->render->adjustableMarkup(),
                        ];
                    }
                }
            }
            // добавим пустую строку
            $price[] = [''];
            // отправляем в Гугл таблицу
            $body = new \Google_Service_Sheets_ValueRange(['values' => $price,]);
            $params = ['valueInputOption' => 'USER_ENTERED',];
            $range = $temp_title . "!A" . $num_row;
            $googleSheetService->spreadsheets_values->update($spreadSheetId, $range, $body, $params);
            // обновляем номер начальной строки
            $num_row += count($price);
            // обнуляем массив
            $price = [];
        }

        // собираем все листы
        $sheets = $googleSheetService->spreadsheets->get($spreadSheetId)->getSheets();

        // узнаем индекс последнего листа
        $last_sheet_index = count($sheets) - 1;

        // переименовываем последний лист
        $title = date('d.m.Y H:i');
        $titleProp = new \Google_Service_Sheets_SheetProperties();
        $titleProp->setSheetId($sheets[$last_sheet_index]->getProperties()['sheetId']);
        $titleProp->setTitle($title);
        $renameReq = new \Google_Service_Sheets_UpdateSheetPropertiesRequest();
        $renameReq->setProperties($titleProp);
        $renameReq->setFields('title');
        $request = new \Google_Service_Sheets_Request();
        $request->setUpdateSheetProperties($renameReq);
        $batchUpdateRequest = new \Google_Service_Sheets_BatchUpdateSpreadsheetRequest();
        $batchUpdateRequest->setRequests([$request]);
        $googleSheetService->spreadsheets->batchUpdate($spreadSheetId, $batchUpdateRequest);

        // удаляем все листы кроме последнего
        for ($i = 0; $i < $last_sheet_index; $i++) {
            // узнаем индекс листа
            $list_id = $sheets[$i]->getProperties()['sheetId'];
            // удаляем лист
            $body = new \Google_Service_Sheets_BatchUpdateSpreadsheetRequest(array(
                'requests' => array('deleteSheet' => array('sheetId' => $list_id))
            ));
            $googleSheetService->spreadsheets->batchUpdate($spreadSheetId, $body);
        }

        exit('Прайс 21век сформирован!');
    }



    //*****************************************************************************************************************


    static function shops()
    {

        $spreadSheetId = config('google_sheet.google_sheet_id_dealer');

        $client = new \Google_Client();
        $client->setAuthConfig(storage_path('credentials.json'));
        $client->addScope("https://www.googleapis.com/auth/spreadsheets");

        $googleSheetService = new \Google_Service_Sheets($client);

        // создаем новый лист, в котором будем формировать новый прайс
        $temp_title = "temp_list_" . rand(1000, 9999);
        $body = new \Google_Service_Sheets_BatchUpdateSpreadsheetRequest(array(
            'requests' => array('addSheet' => array('properties' => array('title' => $temp_title)))
        ));
        $googleSheetService->spreadsheets->batchUpdate($spreadSheetId, $body);

        // вставим пустые значения размером 28 на 3000

        $values = [];
        for ($i = 0; $i < 3000; $i++) {
            $values[] = [
                // '',
                // '',
                '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '',
            ];
        }
        $body = new \Google_Service_Sheets_ValueRange(['values' => $values,]);
        $params = ['valueInputOption' => 'USER_ENTERED',];
        $range = $temp_title . "!A1";
        $googleSheetService->spreadsheets_values->update($spreadSheetId, $range, $body, $params);

        // добавляем заголовки
        $values = [
            [
                "Код",
                "Категория",
                "Наименование товара",
                // "Цена USD",
                "Цена BYN",
                // "Розн USD",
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
        $body = new \Google_Service_Sheets_ValueRange(['values' => $values,]);
        $params = ['valueInputOption' => 'USER_ENTERED',];
        $range = $temp_title . "!A1";
        $googleSheetService->spreadsheets_values->update($spreadSheetId, $range, $body, $params);

        // собираем категории
        $categories = Category::where('parent_1c_id', 0)
            ->whereNotIn('1c_id', [193, 20070])
            ->orderBy('default_sort')
            ->get();

        // собираем товары
        $price = [];
        $num_row = 2;
        foreach ($categories as $mc) {

            foreach ($mc->subCategory as $sc) {

                if ($sc->subCategory->count()) {

                    foreach ($sc->items as $item) {

                        // пропускаем архивные, кроме тех у которых in_price = 0
                        if ($item->in_archive == 1 && $item->in_price == 0) {
                            continue;
                        }

                        $price[] = [
                            $item->code,
                            $sc->name,
                            $item->name,
                            // $price_usd,
                            $item->priceRub()->discounted(), //(string)$price_byn,
                            // str_replace('.', ',', $item->price_mr_usd),
                            str_replace('.', ',', $item->price_mr_bel),
                            $item->render->amount(),
                            $item->count_text,
                            $item->more_about == 'Подробнее о товаре:' ? '' : $item->more_about,
                            $item->render->discounts,
                            $item->render->equipment(),
                            $item->render_characteristics->implode("\n"),
                            $item->content,
                            $item->factory,
                            $item->apply,
                            $item->shelf_life,
                            $item->country,
                            $item->brand?->name ?? '',
                            "'" . $item->barcode,
                            $item->certificate,
                            $item->render->dimensions(),
                            $item->render->weight(),
                            "'" . $item->vendor_code,
                            $item->guarantee_period ?? '',
                            $item->render->isNewItem(),
                            $item->codeTNVD,
                            $item->render->importer(),
                            $item->render->adjustableMarkup(),
                        ];
                    }

                    foreach ($sc->subCategory as $scc) {

                        foreach ($scc->items as $item) {

                            // пропускаем архивные, кроме тех у которых in_price = 0
                            if ($item->in_archive == 1 && $item->in_price == 0) {
                                continue;
                            }

                            $price[] = [
                                $item->code,
                                $sc->name,
                                $item->name,
                                // $price_usd,
                                $item->priceRub()->discounted(),
                                // str_replace('.', ',', $item->price_mr_usd),
                                str_replace('.', ',', $item->price_mr_bel),
                                $item->render->amount(),
                                $item->count_text,
                                $item->more_about == 'Подробнее о товаре:' ? '' : $item->more_about,
                                $item->render->discounts,
                                $item->render->equipment(),
                                $item->render_characteristics->implode("\n"),
                                $item->content,
                                $item->factory,
                                $item->apply,
                                $item->shelf_life,
                                $item->country,
                                $item->brand?->name ?? '',
                                "'" . $item->barcode,
                                $item->certificate,
                                $item->render->dimensions(),
                                $item->render->weight(),
                                "'" . $item->vendor_code,
                                $item->guarantee_period ?? '',
                                $item->render->isNewItem(),
                                $item->codeTNVD,
                                $item->render->importer(),
                                $item->render->adjustableMarkup(),
                            ];
                        }
                    }
                } else {

                    foreach ($sc->items as $item) {

                        // пропускаем архивные, кроме тех у которых in_price = 0
                        if ($item->in_archive == 1 && $item->in_price == 0) {
                            continue;
                        }

                        $price[] = [
                            $item->code,
                            $sc->name,
                            $item->name,
                            // $price_usd,
                            $item->priceRub()->discounted(),
                            // str_replace('.', ',', $item->price_mr_usd),
                            str_replace('.', ',', $item->price_mr_bel),
                            $item->render->amount(),
                            $item->count_text,
                            $item->more_about == 'Подробнее о товаре:' ? '' : $item->more_about,
                            $item->render->discounts,
                            $item->render->equipment(),
                            $item->render_characteristics->implode("\n"),
                            $item->content,
                            $item->factory,
                            $item->apply,
                            $item->shelf_life,
                            $item->country,
                            $item->brand?->name ?? '',
                            "'" . $item->barcode,
                            $item->certificate,
                            $item->render->dimensions(),
                            $item->render->weight(),
                            "'" . $item->vendor_code,
                            $item->guarantee_period ?? '',
                            $item->render->isMewItem(),
                            $item->codeTNVD,
                            $item->render->importer(),
                            $item->render->adjustableMarkup(),
                        ];
                    }
                }
            }
            // добавим пустую строку
            $price[] = [''];
            // отправляем в Гугл таблицу
            $body = new \Google_Service_Sheets_ValueRange(['values' => $price,]);
            $params = ['valueInputOption' => 'USER_ENTERED',];
            $range = $temp_title . "!A" . $num_row;
            $googleSheetService->spreadsheets_values->update($spreadSheetId, $range, $body, $params);
            // обновляем номер начальной строки
            $num_row += count($price);
            // обнуляем массив
            $price = [];
        }

        // собираем все листы
        $sheets = $googleSheetService->spreadsheets->get($spreadSheetId)->getSheets();

        // узнаем индекс последнего листа
        $last_sheet_index = count($sheets) - 1;


        // удаляем все листы кроме последнего
        for ($i = 0; $i < $last_sheet_index; $i++) {
            // узнаем индекс листа
            $list_id = $sheets[$i]->getProperties()['sheetId'];
            // удаляем лист
            $body = new \Google_Service_Sheets_BatchUpdateSpreadsheetRequest(array(
                'requests' => array('deleteSheet' => array('sheetId' => $list_id))
            ));
            $googleSheetService->spreadsheets->batchUpdate($spreadSheetId, $body);
        }

        // переименовываем лист
        $title = 'price_alfastok';
        $titleProp = new \Google_Service_Sheets_SheetProperties();
        $titleProp->setSheetId($sheets[$last_sheet_index]->getProperties()['sheetId']);
        $titleProp->setTitle($title);
        $renameReq = new \Google_Service_Sheets_UpdateSheetPropertiesRequest();
        $renameReq->setProperties($titleProp);
        $renameReq->setFields('title');
        $request = new \Google_Service_Sheets_Request();
        $request->setUpdateSheetProperties($renameReq);
        $batchUpdateRequest = new \Google_Service_Sheets_BatchUpdateSpreadsheetRequest();
        $batchUpdateRequest->setRequests([$request]);
        $googleSheetService->spreadsheets->batchUpdate($spreadSheetId, $batchUpdateRequest);

        exit('Прайс для дилеров сформирован!');
    }
}
