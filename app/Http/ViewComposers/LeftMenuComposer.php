<?php

namespace App\Http\ViewComposers;

use App\Actions\CacheCategories;
use App\Models\Category;
use App\Models\Item;
use App\Repositories\CategoryRepository;
use Illuminate\View\View;

class LeftMenuComposer
{
    private static ?int $newItemsCount = null;

    public function compose(View $view)
    {

        //        $categories = Category::with('childs')
        //            ->where([
        //                ['id_1c', '!=', 7212],
        //                // 7222 - категория сервисных работ
        //                ['parent_uuid', null]
        //            ]);
        //
        //        // если сервис
        //        if (profile()->role == 'Сервис') {
        //            // исключаем Запчасти и Уцененные
        //            $categories = $categories->whereNotIn('id_1c', [7166, 7131]);
        //        }
        //
        //        $categories = $categories
        //            ->orderBy('default_sort')
        //            ->get(['name', 'id_1c', 'image_sm', 'default_sort', 'uuid', 'parent_uuid', 'is_hide']);
        //
        //        $categories = app(CacheCategories::class)();

        $categories = app(CategoryRepository::class)->leftMenu();

        // if (isMe()) {
        //     dd(Category::select('name', 'id_1c', 'image_sm', 'default_sort', 'uuid', 'parent_uuid', 'is_hide')
        //         ->notHidden()->whereNull('parent_uuid')
        //         ->withChilds()
        //         // ->where('uuid', '!=', '6c93028a-681c-11ea-a6af-005056a09eb1')
        //         ->orderBy('default_sort')->get()->get(1)->childs);
        // }

        // Количество новинок в левом верхнем меню
        $new_items_count = self::$newItemsCount ??= Item::whereAttribute('is_new_item')
            ->where(function ($query) {
                $query->whereExistsSomeAmount('amount');
            })
            ->count();

        return $view->with(compact('categories', 'new_items_count'));
    }
}
