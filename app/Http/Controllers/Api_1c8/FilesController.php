<?php

namespace App\Http\Controllers\Api_1c8;

use App\Actions\Resize\ResizeImages;
use App\Helpers\FileHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

use App\Helpers\XMLHelper;
use App\Jobs\FileGuide;
use App\Jobs\FileResize;
use App\Models\Adaptors\FileAdaptor;
use Illuminate\Support\Facades\Log;

use App\Models\Item;
use App\Models\ItemImage;
use App\Models\ItemGuide;
use Illuminate\Database\Eloquent\Collection;

class FilesController extends BaseController
{

    public function upload(Request $request, Item $itemModel)
    {
        // получаем xml данные
        $xml = $request->xml;

        $item = $itemModel->whereUuid($xml['uuid'])->first();
        if (!$item) {
            return response('Товар не найден');
        }

        // var_dump($xml);

        $images = arrayHelper($xml)
            ->get('images.image', [])
            ->wrapIfSingle()
            ->mapWithKeys(fn(string $image): array => [$image => (new FileAdaptor($image))()])
            ->all();
        logger($images);

        FileResize::dispatch($item, $images, ResizeImages::class);

        $guides = arrayHelper($xml)
            ->get('guides.guide', [])
            ->wrapIfSingle()
            ->mapWithKeys(fn(string $guide): array => [$guide => (new FileAdaptor($guide))()])
            ->all();

        FileGuide::dispatch($item, $guides);


        // $images = data_get($xml, 'images.image', []);

        // $images = array_wrap_if_single($images);

        // $this->deleteOldImages($item->images);

        // $imagesToCreate = [];

        // foreach ($images as $image) {
        //     $data = compact('image');
        //     $imagesToCreate[] = $fileHelper->resizeImages($data);
        // }

        // DB::transaction(function () use ($item, $imagesToCreate) {
        //     $item->images()->delete();
        //     $item->images()->createMany($imagesToCreate);
        // });

        // if (isset($this->xml_data->images->image) && $this->xml_data->images->image->count()) {

        //     $this->deleteOldImages($item_uuid);

        //     ItemImage::where('item_uuid', $item_uuid)->delete();

        //     foreach ($this->xml_data->images->image as $image) {
        //         $img_input_name = trim($image);
        //         if (!file_exists(config('filesystems.paths.input') . $img_input_name)) {
        //             $answer .= "Изображение {$img_input_name} для товара {$item_uuid} в хранилище отсутствует!\n";
        //             continue;
        //         }
        //         ItemImage::insert(array_merge(compact('item_uuid'), $this->resizeImages($img_input_name, [])));

        //         $answer .= "Изображение {$img_input_name} к товару {$item_uuid} добавлено успешно!\n";
        //     }
        // }

        // if (isset($this->xml_data->guides->guide) && $this->xml_data->guides->guide->count()) {
        //     ItemGuide::where('item_uuid', $item_uuid)->delete();

        //     foreach ($this->xml_data->guides->guide as $guide) {
        //         $answer .= $this->storeGuide($item_uuid, $guide)
        //             ? "Инструкция {$guide} к товару {$item_uuid} добавлена успешно!\n"
        //             : "Инструкция {$guide} для товара {$item_uuid} в хранилище отсутствует!\n";
        //     }
        // }

        return response('Фотографии обновлены');
    }

    public function syncFiles(XMLHelper $XMLHelper, Request $request)
    {
        return response('OK');
        // logger('syncfiles');
        // abort(305);
        $xml = $XMLHelper->get_xml($request, true);

        if ($response = $this->xml_auth($request)) {
            return $response;
        }

        if (count(data_get($xml, 'file', [])) <= 0) {
            return new Response("Ошибка! Нет данных в xml.", 400);
        }

        $uuids = collect($xml['file'])->map->uuid->toArray();
        $items = Item::whereIn('uuid', $uuids)->get()->keyBy('uuid');

        $error_uuid = array();
        $imagesToDb = [];
        $guidesToDb = [];
        $xml['file'] = array_wrap_if_single($xml['file']);
        foreach ($xml['file'] as $file) {
            if (!$items->has($file['uuid'])) {
                array_push($error_uuid, $file['uuid']);
                continue;
            }

            $item = $items->get($file['uuid']);

            $images = data_get($file, 'images.image', []);
            $images = array_wrap_if_single($images);
            foreach ($images as $image) {
                @unlink(config('filesystems.paths.input') . $image);
                if (file_exists(config('filesystems.paths.input') . $image)) {
                    $imagesToDb[] = array_merge(['item_uuid' => $item->uuid], $this->resizeImages($image, []));
                }
            }

            $guides = data_get($file, 'guides.guide', []);
            $guides = array_wrap_if_single($guides);
            foreach ($guides as $guide) {
                @unlink(config('filesystems.paths.input') . $guide);
                $guidesToDb[] = $this->storeGuide($item->uuid, $guide);
            }

            //            if (isset($file->images->image) && $file->images->image->count()) {
            //                foreach ($file->images->image as $image) {
            //                    $img_input_name = trim($image);
            //                    if (file_exists(config('filesystems.paths.input') . $img_input_name)) {
            //                        ItemImage::insert(array_merge(['item_uuid' => $item->uuid], $this->resizeImages($img_input_name, [])));
            //                    }
            //                }
            //            }

            // обрабатываем инструкции, если имеются
            //            if (isset($file->guides->guide) && $file->guides->guide->count()) {
            //                foreach ($file->guides->guide as $guide) {
            //                    $guidesToDb[] = $this->storeGuide($item->uuid, $guide);
            //                }
            //            }
        }

        try {
            ItemImage::insert($imagesToDb);
            ItemGuide::insert($guidesToDb);
        } catch (\Exception $e) {
            Log::info($e->getMessage());
            return new Response($e->getMessage(), 500);
        }

        return new Response($this->makeAnswerWithErrorItems($error_uuid), 200);
    }

    private function deleteOldImages(Collection $images): void
    {
        foreach ($images as $image) {
            @unlink(config('filesystems.paths.items') . $image->image);
            @unlink(config('filesystems.paths.items') . $image->image_mid);
            @unlink(config('filesystems.paths.items') . $image->image_sm);
        }
    }
}
