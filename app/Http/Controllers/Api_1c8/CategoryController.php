<?php

namespace App\Http\Controllers\Api_1c8;

use App\Actions\Resize\ResizeCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

use App\Http\Controllers\Controller;

use App\Http\Requests;
use App\Helpers\XMLHelper;
use App\Jobs\FileResize;
use App\Models\Adaptors\CategoryAdaptor;
use App\Models\Adaptors\CategoryImageAdaptor;
use App\Models\Adaptors\FileAdaptor;
use Illuminate\Filesystem\Filesystem;

use App\Models\Category;
use App\Models\Item;
use App\Models\CharacteristicItem;
use App\Models\ItemImage;
use App\Models\ItemGuide;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class CategoryController extends BaseController
{

    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function postCreateOrUpdate(XMLHelper $XMLHelper, Request $request, Category $categoryModel)
    {
        $xml = $XMLHelper->get_xml($request, true);

        $data = $this->getCategoryData($xml, $categoryModel);

        $category = $categoryModel->updateOrCreate(['uuid' => $data['uuid']], $data);
        $images = (new CategoryImageAdaptor($xml))()[$category->uuid] ?? [];

        FileResize::dispatch($category, $images, ResizeCategory::class);

        return response("Категория {$data['uuid']} добавлена(обновлена) успешно!");
    }

    public function postDelete(XMLHelper $XMLHelper, Request $request, Category $categoryModel)
    {
        $xml = $XMLHelper->get_xml($request, true);

        $this->delete($XMLHelper, $request, $categoryModel);

        return new Response("Категория удалена!", 200);


        $uuid = intval(trim($this->xml_data->id_1c));

        $cat = Category::where('uuid', $uuid)->first(['id_1c']);
        if ($cat) {
            $cat->delete();
            // путь где лежат файлы категорий
            $cat_image_puth = config('filesystems.paths.categories');

            // удаляем файлы
            @unlink($cat_image_puth . $cat->image);
            @unlink($cat_image_puth . $cat->image_sm);

            $response = new Response("Категория {$uuid} удалена!", 200);
        } else {
            $response = new Response("Ошибка! Категории {$uuid} НЕ существует!", 200);
        }

        return $response;

        // if (Category::where('1c_id', $uid)->count() == 1) {
        //     $category = Category::with('subCategory.subCategory')->where('1c_id', $uid)->first();
        //     foreach ($category->subCategory as $sc) {
        //         foreach ($sc->subCategory as $ssc) {
        //             $this->deleteItems($ssc->items);
        //             Characteristic::where('category_1c_id', $ssc->{'1c_id'})->delete();
        //         }
        //         $sc->subCategory()->delete();
        //         $this->deleteItems($sc->items);
        //         Characteristic::where('category_1c_id', $sc->{'1c_id'})->delete();
        //     }
        //     $category->subCategory()->delete();
        //     $this->deleteItems($category->items);
        //     $category->delete();
        //     Characteristic::where('category_1c_id', $uid)->delete();

        // } else {
        //     $this->xml->addChild('error', "Record with category {$uid} not exists!");
        //     $this->has_error = true;
        // }

        // if (!$this->has_error) {
        //     $this->xml->addChild('success', "Record with category {$uid} with characteristics successfully deleted!");
        // }

        // $response = new Response($this->xml->asXML(), 200);

    }

    public function deleteItems(XMLHelper $XMLHelper, Request $request, Category $categoryModel)
    {

        return response('Пока не нужен');

        // получаем xml данные
        $this->xml_data = $XMLHelper->get_xml($request);

        // авторизация
        if ($response = $this->xml_auth($request)) {
            return $response;
        }

        // поля в XML, которые должны быть заполнены
        $requared_fields = ['delete',];

        // проверка на пустоту
        //        if ($response = $this->valid_empty($requared_fields)) {
        //            return $response;
        //        }

        if (trim($this->xml_data->delete) == "all") {
            DB::table('characteristic_item')->delete();
            ItemImage::query()->delete();
            ItemGuide::query()->delete();
            DB::table('item_price')->delete();
            DB::table('attribute_item')->delete();
            Item::query()->delete();
            Category::query()->delete();

            $file = new Filesystem;
            $file->cleanDirectory(config('filesystems.paths.categories'));
            $file->cleanDirectory(config('filesystems.paths.items'));
            $file->cleanDirectory(config('filesystems.paths.guides'));

            return response("Таблицы (категорий, номенклатуры, характеристик товаров, изображений, инструкций) - очищены, файлы удалены.");
        }

        $categoryModel->where('id_1c', intval(trim($this->xml_data->delete)))->delete();

        return response('Категория удалена');






        $uuid = intval(trim($this->xml_data->delete));

        // собираем коды категорий
        $cat_codes = array();

        // берем категорию
        $cat_1 = Category::where('id_1c', $uuid)->first(['id_1c']);

        // если пусто
        if (!$cat_1) {
            // отдаем ошибку
            $response = new Response("Ошибка! Категории {$uuid} не существует.", 200);
            return $response;
        }

        // добавляем код категории в массив
        array_push($cat_codes, $cat_1->id_1c);

        // берем категории 2 уровня
        $cats_2 = Category::where('parent_id_1c', $cat_1->id_1c)->get(['id_1c']);

        // если не пусто
        if ($cats_2->count()) {

            // добавляем коды категории в массив
            foreach ($cats_2 as $cat_2) {

                // добавляем коды категории в массив
                array_push($cat_codes, $cat_2->id_1c);

                // берем категории 3 уровня
                $cats_3 = Category::where('parent_id_1c', $cat_2->id_1c)->get(['id_1c']);

                // если не пусто
                if ($cats_3->count()) {

                    // добавляем коды категории в массив
                    foreach ($cats_3 as $cat_3) {

                        // добавляем коды категории в массив
                        array_push($cat_codes, $cat_3->id_1c);

                        // берем категории 4 уровня
                        $cats_4 = Category::where('parent_id_1c', $cat_3->id_1c)->get(['id_1c']);

                        // если не пусто
                        if ($cats_4->count()) {
                            // добавляем коды категории в массив
                            foreach ($cats_4 as $cat_4) {
                                // добавляем коды категории в массив
                                array_push($cat_codes, $cat_4->id_1c);
                            }
                        }
                    }
                }
            }
        }


        // собираем товары
        $items = Item::whereIn('category_id_1c', $cat_codes)->get();

        // если не пусто
        if ($items->count()) {

            foreach ($items as $item) {

                // берем инструкции
                $guides = ItemGuide::where('item_uuid', $item->uuid)->get();

                // если не пусто
                if ($guides->count()) {
                    foreach ($guides as $guide) {
                        @unlink(config('filesystems.paths.guides') . $guide->file);
                    }

                    ItemGuide::where('item_uuid', $item->uuid)->delete();
                }

                // удаляем характеристики
                CharacteristicItem::where('item_id_1c', $item->id_1c)->delete();

                // берем изображения
                $images = ItemImage::where('item_uuid', $item->uuid)->get();

                if ($images->count()) {
                    foreach ($images as $image) {
                        @unlink(config('filesystems.paths.items') . $image->image);
                        @unlink(config('filesystems.paths.items') . $image->image_mid);
                        @unlink(config('filesystems.paths.items') . $image->image_sm);
                    }

                    ItemImage::where('item_uuid', $item->uuid)->delete();
                }

                @unlink(config('filesystems.paths.items') . $item->image);
                @unlink(config('filesystems.paths.items') . $item->image_mid);
                @unlink(config('filesystems.paths.items') . $item->image_sm);

                // удаляем товар
                Item::where('id_1c', $item->id_1c)->delete();
            }
        }

        // собираем категории
        $cats = Category::whereIn('id_1c', $cat_codes)->get();

        foreach ($cats as $cat) {
            // удаляем файлы
            @unlink(config('filesystems.paths.categories') . $cat->image);
            @unlink(config('filesystems.paths.categories') . $cat->image_sm);
        }

        // удаляем категории
        Category::whereIn('id_1c', $cat_codes)->delete();

        return new Response("Категория {$uuid}, дочерние категории, товары - удалены", 200);
    }

    public function syncCategories(XMLHelper $XMLHelper, Request $request, Category $categoryModel)
    {
        $xml = $XMLHelper->get_xml($request, true);

        abort_if(count($xml['category']) <= 0, 400, "Нет категорий для загрузки!");

        $xml['category'] = array_wrap_if_single($xml['category']);

        $categories = [];
        $images = [];
        foreach ($xml['category'] as $category) {
            $categories[] = $this->getCategoryData($category, $categoryModel);
            $images = array_merge($images, (new CategoryImageAdaptor($category))());
        }

        $response = $this->upsertCategories($categories, $categoryModel);

        /**
         * Ресайзинг и Синхронизация фото
         */
        $images = array_filter($images);
        $categories = $categoryModel->whereIn('uuid', array_keys($images))->get();
        foreach ($categories as $category) {
            FileResize::dispatch($category, $images[$category->uuid], ResizeCategory::class);
        }

        return $response;
    }

    private function getCategoryData(array $category, Category $categoryModel): array
    {
        $category = $this->arrayFillModelData($category, $categoryModel);
        if (!empty($category['image_path'])) {
            $this->syncImages($category['image_path']);
        }
        return $category;
    }

    private function upsertCategories(array $categories, Category $categoryModel)
    {
        try {
            DB::beginTransaction();
            $categoryModel->upsert($categories, ['uuid'], app(Category::class)->getFillable());
            DB::commit();
        } catch (\Exception $e) {
            logger($e->getMessage());
            return new Response($e->getMessage(), 500);
        }

        return new Response("Категории загружены. ", 200);
    }

    private function getImageName(string $img_input_name, bool $isBig = true): string
    {
        $size = '_' . $isBig ?: 'sm_';
        return explode('.', $img_input_name)[0] . $size . time() . '.jpg';
    }

    private function deleteOldImages(int $id_c): void
    {
        $old_images = Category::where('id_1c', $id_c)->first(['image', 'image_sm']);
        if ($old_images) {
            @unlink(config('filesystems.paths.categories') . $old_images->image);
            @unlink(config('filesystems.paths.categories') . $old_images->image_sm);
        }
    }

    private function syncImages(string $img_input_name): bool
    {
        $isExists = file_exists(config('filesystems.paths.input') . $img_input_name);
        if ($isExists) {
            $data['image'] = $this->getImageName($img_input_name);
            $data['image_sm'] = $this->getImageName($img_input_name, false);

            $this->imageHandler($img_input_name, $data['image'], config('filesystems.paths.input'), config('filesystems.paths.categories'), '250', '');
            $this->imageHandler($img_input_name, $data['image_sm'], config('filesystems.paths.input'), config('filesystems.paths.categories'), '', '40');

            @unlink(config('filesystems.paths.input') . $img_input_name);
        }
        return $isExists;
    }
}
