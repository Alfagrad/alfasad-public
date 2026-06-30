<?php

namespace App\Http\Controllers\Api_1c8;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

use App\Http\Controllers\Controller;

use App\Http\Requests;
use App\Helpers\XMLHelper;
use App\Jobs\SchemesResize;
use App\Models\Adaptors\FileAdaptor;
use App\Models\Adaptors\SchemeSpareAdaptor;
use Illuminate\Filesystem\Filesystem;

use App\Models\AnalogueContainer;
use App\Models\ItemAnalogue;
use App\Models\Scheme;
use App\Models\SchemeItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SparePartController extends BaseController
{
    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function postAnalogueCreateOrUpdate(XMLHelper $XMLHelper, Request $request)
    {
        // получаем xml данные
        $this->xml_data = $XMLHelper->get_xml($request);

        // авторизация
        if ($response = $this->xml_auth($request)) {
            return $response;
        }

        // поля в XML, которые должны быть заполнены
        $requared_fields = [
            'uuid',
            'name',
        ];

        // проверка на пустоту
        if ($response = $this->valid_empty($requared_fields)) {
            return $response;
        }

        // записываем данные из xml в data
        $data = array(
            'uuid' => trim($this->xml_data->uuid),
            'name' => trim($this->xml_data->name),
        );

        $uuid = trim($this->xml_data->uuid);

        if ($this->xml_data->analogs && $this->xml_data->analogs->analog->count()) {

            // удаляем имеющиеся аналоги
            ItemAnalogue::where('container_uuid', $uuid)->delete();

            // переписываем заново
            foreach ($this->xml_data->analogs->analog as $analog) {

                $data_an = array(
                    'container_uuid' => $uuid,
                    'analog_uuid' => trim($analog),
                );

                ItemAnalogue::insert($data_an);
            }
        } else {
            $response = new Response("Ошибка! Список аналогов в контейнере {$uuid} пуст! Повторите отправку!", 200);
            return $response;
        }

        $result = AnalogueContainer::updateOrCreate(['uuid' => $uuid], $data);

        if ($result) {
            $response = new Response("Контейнер аналогов {$uuid} добавлен(обновлен) успешно!", 200);
        } else {
            $response = new Response("Ошибка! Контейнер аналогов {$uuid} НЕ добавлен! Повторите отправку!", 200);
        }

        return $response;
    }

    public function postSchemeCreateOrUpdate(Request $request, Item $itemModel, Scheme $schemeModel)
    {
        $xml = $request->xml;

        if (empty($xml['image'])) {
            $xml['image'] = 'no-image.jpg';
            $dbSpares = $itemModel->pluck('uuid')->all();

            $scheme = $schemeModel->updateOrCreate(['uuid' => $xml['uuid']], arr()->only($xml, $schemeModel->getFillable()));

            // Обновляем запчасти
            $spares = arrayHelper($xml['spares']['item'] ?? [])
                ->wrapIfSingle()
                ->map('array_filter')
                ->keyBy('product')
                ->mapIntoInvoke(SchemeSpareAdaptor::class)
                ->intersectKey(array_flip($dbSpares)) // Отсеиваем несуществующие в БД запчасти
                ->all();

            $scheme->spares()->sync($spares);

            return response('Схема добавлена(обновлена) успешно!');
        }

        // Существующие в БД товары
        $dbSpares = $itemModel->pluck('uuid')->all();

        // Форматируем название картинки
        $image = (new FileAdaptor($xml['image'] ?? ''))();
        $resizeImage = [$xml['image'] => $image];

        // Обновляем
        $xml['image'] = $image;
        $scheme = $schemeModel->updateOrCreate(['uuid' => $xml['uuid']], arr()->only($xml, $schemeModel->getFillable()));

        // Джоб на ресайз картинки
        SchemesResize::dispatch($scheme, $resizeImage);

        // Обновляем запчасти
        $spares = arrayHelper($xml['spares']['item'] ?? [])
            ->wrapIfSingle()
            ->map('array_filter')
            ->keyBy('product')
            ->mapIntoInvoke(SchemeSpareAdaptor::class)
            ->intersectKey(array_flip($dbSpares)) // Отсеиваем несуществующие в БД запчасти
            ->all();

        $scheme->spares()->sync($spares);

        return response('Схема добавлена(обновлена) успешно!');
    }

    public function schemesFirstUpload(Request $request, Item $itemModel, Scheme $schemeModel)
    {
        $schemesToUpsert = [];
        $schemeSpareToUpsert = [];

        $sparesUuids = array_filter(data_get($request->xml, '*.spares.item.*.product', []));

        $dbSpares = $itemModel->whereIn('uuid', $sparesUuids)->get()->keyBy('uuid');

        $schemes = collect($request->xml)->filter(fn (array $scheme): bool => !empty($scheme['image']));

        foreach ($schemes as $scheme) {

            $scheme = $this->resizeImage($scheme);
            $schemesToUpsert[] = $this->arrayFillModelData($scheme, $schemeModel);


            // $this->imageHandler($scheme['image'], $scheme['image'], config('filesystems.paths.input'), config('filesystems.paths.schemes'), '2000', '');
            // @unlink(config('filesystems.paths.input') . $scheme['image']);

            $spares = data_get($scheme, 'spares.item', []);
            $spares = array_wrap_if_single($spares);
            foreach ($spares as $spare) {
                if (empty($spare['product']) || !$dbSpares->has($spare['product'])) {
                    continue;
                }
                $spare = array_filter($spare);
                $schemeSpareToUpsert[] = withTimestamps([
                    'scheme_uuid' => $scheme['uuid'],
                    'name' => trim($spare['spare'] ?? ''),
                    'position' => intval($spare['position'] ?? 0),
                    'spare_uuid' => trim($spare['product'] ?? ''),
                    'amount' => intval($spare['amount'] ?? 0),
                ]);
            }
        }

        $this->upsertSchemes($schemesToUpsert, $schemeSpareToUpsert, $schemeModel);

        return response('Схемы синхронизированы');
    }

    private function upsertSchemes(array $schemes, array $schemeSpares, Scheme $schemeModel): void
    {
        try {
            DB::beginTransaction();
            $schemeModel->upsert($schemes, ['uuid']);
            $schemeModel->spares()->newPivotStatement()->upsert($schemeSpares, ['scheme_uuid', 'item_uuid']);
            DB::commit();
        } catch (\Exception $e) {
            logger()->error($e->getMessage());
            abort(500, "Произошла ошибка во время загрузки схем!");
        }
    }

    private function resizeImage(array $data): array
    {
        if (empty($data['image'])) {
            return $data;
        }

        $img_input_name = $data['image'];
        $img_output_name = str_replace('scheme_', '', $img_input_name);
        $data['image'] = trim(explode('.', $img_output_name)[0]) . '.jpg';

        $this->imageHandler($img_input_name, $data['image'], config('filesystems.paths.input'), config('filesystems.paths.schemes'), '2000', '');

        // @unlink(public_path(config('filesystems.paths.input') . $img_input_name));

        return $data;
    }

    public function analogsFirstUpload(XMLHelper $XMLHelper, Request $request)
    {

        // получаем xml данные
        $this->xml_data = $XMLHelper->get_xml($request);

        // авторизация
        if ($response = $this->xml_auth($request)) {
            return $response;
        }

        // если в запросе есть аналоги
        if ($this->xml_data->analog->count()) {

            // очищаем таблицы в БД
            ItemAnalogue::truncate();
            AnalogueContainer::truncate();

            // обрабатываем
            foreach ($this->xml_data->analog as $container) {

                // берем код контейнера
                $uuid = trim($container->uuid);

                // записываем данные из xml в data
                $data = array(
                    'uuid' => $uuid,
                    'name' => trim($container->name),
                );

                // записываем
                AnalogueContainer::create($data);

                // если есть в контейнере аналоги
                if ($container->analogs && $container->analogs->analog->count()) {

                    // добавляем
                    foreach ($container->analogs->analog as $analog) {

                        $data_con = array(
                            'container_uuid' => $uuid,
                            'analog_uuid' => trim($analog),
                        );

                        ItemAnalogue::insert($data_con);
                    }
                }
            }

            $response = new Response("Контейнеры с аналогами загружены!", 200);
        } else {
            $response = new Response("Нет контейнеров с аналогами для загрузки!", 200);
        }

        return $response;
    }
}
