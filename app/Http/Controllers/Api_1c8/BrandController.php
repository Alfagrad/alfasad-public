<?php

namespace App\Http\Controllers\Api_1c8;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Helpers\XMLHelper;
use App\Jobs\FileCopy;
use Illuminate\Support\Facades\Log;

use App\Models\Brand;

class BrandController extends BaseController
{
    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function postCreateOrUpdate(XMLHelper $XMLHelper, Request $request, Brand $brandModel)
    {
        $xml = $XMLHelper->get_xml($request, true);

        $xml = $this->getBrandData($xml, $brandModel);

        $image = $xml['image'] ?? '';

        $brandModel->updateOrCreate(['uuid' => $xml['uuid']], $xml);

        FileCopy::dispatch(path()->common($image), path()->brands($image));

        return response('Бренд обновлен');
    }

    public function firstUpload(XMLHelper $XMLHelper, Request $request, Brand $brandModel)
    {
        $xml = $XMLHelper->get_xml($request, true);

        abort_if(count($xml['brand']) <= 0, 400, "Нет брендов для загрузки!");

        //        $brandModel->query()->whereNotIn('uuid', data_get($xmlBrands, '*.uuid', []))->delete();
        // $this->clearFolder(config('filesystems.paths.brands'));

        $brands = [];
        foreach ($xml['brand'] as $xmlBrand) {
            $brand = $this->getBrandData($xmlBrand, $brandModel);
            $brands[] = $brand;
            FileCopy::dispatch(path()->common($brand['image']), path()->brands($brand['image']));
        }

        try {
            $brandModel->upsert($brands, ['uuid']);
        } catch (\Exception $e) {
            logger()->error($e->getMessage());
            abort(500, $e->getMessage());
        }
        return response("Бренды загружены!");
    }

    private function upsertBrands(array $brands, Brand $brandModel): Response
    {
        try {
            $brandModel->upsert($brands, ['uuid']);
        } catch (\Exception $e) {
            Log::info($e->getMessage());
            return new Response($e->getMessage(), 500);
        }
        return new Response("Бренды загружены!", 200);
    }

    private function getBrandData(array $xmlBrand, Brand $brandModel): array
    {
        if (empty($xmlBrand['uuid'])) {
            return [];
        }
        $xmlBrand = $this->arrayFillModelData($xmlBrand, $brandModel);

        // if (!empty($xmlBrand['image'])) {
        //     @rename(config('filesystems.paths.input') . $xmlBrand['image'], config('filesystems.paths.brands') . $xmlBrand['image']);
        // }

        return $xmlBrand;
    }
}
