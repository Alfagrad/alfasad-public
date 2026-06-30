<?php

namespace App\Http\Controllers\Api_1c8;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Helpers\XMLHelper;
use Illuminate\Filesystem\Filesystem;

use App\Models\Partner;

class PartnerController extends BaseController
{

    public function postCreateOrUpdate(Request $request, Partner $partnerModel)
    {
        $xml = $request->xml;

        $partner =  $this->partnersPrepare([$xml], $partnerModel)[0];


        $partner['staff_uuid'] = $xml['manager'] ?? null;

        $partnerModel->updateOrCreate(['uuid' => $partner['uuid']], $partner);

        if (!empty($partner['staff_uuid']) && ! Staff::where('uuid', $partner['staff_uuid'])->exists()) {
            $partner['staff_uuid'] = null;
        }

        return response('Партнер обновлен');


        // путь где лежит изображение
        $input_puth = config('filesystems.paths.input');
        // путь куда положим полученный файл
        $output_puth = config('filesystems.paths.partners_logos');

        // если есть изображение, обрабатываем
        if (!empty($image)) {

            // проверяем, есть ли изображение в хранилище
            // если нет
            if (!file_exists($input_puth . $image)) {

                // добавляем в дату пустое имя файла
                $data['logo'] = "";
            } else {

                // переносим изображение
                rename($input_puth . $image, $output_puth . $image);

                // добавляем в дату имя файла
                $data['logo'] = $image;
            }
        } else { // если в xml нет имени картинки

            // добавляем в дату пустое имя файла
            $data['logo'] = "";
        }

        // добавляем или обновляем
        $result = Partner::updateOrCreate(['uuid' => $uuid], $data);

        if ($result) {
            $response = new Response("Партнер {$uuid} добавлен(обновлен) успешно!", 200);
        } else {
            $response = new Response("Ошибка! Партнер {$uuid} НЕ добавлен! Повторите отправку!", 400);
        }

        return $response;
    }

    public function postDelete(Request $request, Partner $partnerModel)
    {
        $xml = $request->xml;

        // tryCatch(fn () => $partnerModel->findOrFail($xml['uuid'])->setDeleted());

        return response("Партнер {$xml['uuid']} помечен как удаленный!");
    }

    public function syncPartners(XMLHelper $XMLHelper, Request $request, Partner $partnerModel)
    {
        $xml = $XMLHelper->get_xml($request, true);

        $partnerModel->query()->setDeleted();

        $partnersUpsert = $this->partnersPrepare($xml['partner'], $partnerModel);

        // Разбиваем на чанки по 1000 для эффективной работы
        $chunks = array_chunk($partnersUpsert, 1000);
        foreach ($chunks as $chunk) {
            foreach ($chunk as &$partner) {
                if (!empty($partner['staff_uuid']) && ! Staff::where('uuid', $partner['staff_uuid'])->exists()) {
                    $partner['staff_uuid'] = null;
                }
            }

            // Обновляем или добавляем партнеров
            $partnerModel->upsert($chunk, ['uuid']);
        }

        return response('Партнеры синхронизированы');
    }


    private function partnersPrepare(array $partners, Partner $partnerModel): array
    {
        abort_if(count($partners) <= 0, 400, "Нет партнеров");
        $partnersUpsert = [];
        foreach ($partners as $partner) {
            $partner['longitude'] = null;
            $partner['latitude'] = null;
            $partner['staff_uuid'] = $partner['manager'] ?? null;
            unset($partner['manager']);
            $partnersUpsert[] = $this->withTimestamps($this->arrayFillModelData($partner, $partnerModel));
        }

        logger($partnersUpsert);

        return $partnersUpsert;
    }
}
