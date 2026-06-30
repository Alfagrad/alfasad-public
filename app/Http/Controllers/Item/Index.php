<?php

namespace App\Http\Controllers\Item;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemViewStat;
use App\Repositories\ItemRepository;
use App\Traits\CategoryItemsTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class Index extends Controller
{

    use CategoryItemsTrait;

    public function __invoke(int $itemId, Request $request)
    {
        /** @var Item $item */
        $item = app(ItemRepository::class)->getItem(Item::where('items.id_1c', $itemId))->first();

        if (!$item) {
            abort(404);
        }

        ItemViewStat::incrementView($item->uuid, auth()->check());

        $data['item'] = $item;

        // собираем "Преимущества" *****************************************************
        $data['advantages'] = explode("\n", trim($item->content));

        // собираем "Краткое описание" **************************************************
        $data['more_about'] = explode("\n", trim($item->more_about));

        // берем категорию товара *******************************************************
        $subCategory = $item->category;
        //        $subCategory = (new Category)->where('id_1c', $item->{'category_id_1c'})->first();

        if ($subCategory) {
            $breadcrumbs = (new Category)->getBreadcrumbs($subCategory);
            $data['breadcrumbs'] = $breadcrumbs;
        }


        // если с переходом на запчасти **********************************************
        $data['spares_link'] = (int)$request->spares;

        // определяем тип юзера
        $client_type = profile()->role;

        // собираем - С этим товаром покупают *********************

        // собираем данные
        $buy_with = new Collection;
        $buy_with_count = 0;

        $data['buy_with'] = $buy_with;
        $data['buy_with_count'] = $buy_with_count;


        // собираем услуги для Сервиса

        // собираем данные
        $services = new Collection;

        // если Cервис
        if ($client_type == 'Сервис') {

            // берем категорию для вывода
            $service_cat = 7214;

            // если есть
            if ($service_cat) {

                // берем категорию
                $category = Category::where('id_1c', $service_cat)->first(['id_1c', 'name']);

                // если есть
                if ($category) {

                    // берем товары категории
                    $cat_items = Item::where('category_id_1c', $category->id_1c)
                        ->orderBy('name')
                        ->get();

                    // если есть
                    if ($cat_items->count()) {

                        // добавляем в коллекцию
                        $services->push([
                            'name' => $category->name,
                            'items' => $cat_items,
                        ]);
                    }
                }
            }
        }
        $data['services'] = $services;

        return view('item.index')->with($data);
    }
}
