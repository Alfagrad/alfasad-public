<?php

namespace App\Http\Controllers\Catalogue;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Catalogue\Queries\CatalogueQuery;
use App\Models\Category;
use App\Models\Item;
use App\Repositories\CategoryRepository;
use App\Repositories\ItemRepository;
use App\Support\Sorts\Sort;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use App\Http\Controllers\Catalogue\Queries\Catalogue;
use App\Http\Controllers\Catalogue\Queries\Filters\Filter;

class CatalogController extends Controller
{
    public function index()
    {
        $lazyOffset = 0;

        $categoryId = request()->route('id')
            ? request()->route('id')
            : session()->get('last_category', '7024');

        session()->put('last_category', $categoryId);

        $data = (new CatalogueQuery())->run($categoryId, $lazyOffset);

        if ($data['getNextProducts']) {
            $data['href'] = route('catalogue.get-products', [
                'id' => $categoryId,
                'lazyOffset' => $data['lazyOffset']
            ]);
        }

        return view('catalogue.full-width.index', $data);
    }

    public function getItemsByAjaxRequest($id, $lazyOffset = 0)
    {        
        $data = (new CatalogueQuery())->run($id, $lazyOffset);

        if ($data['getNextProducts']) {
            $data['href'] = route('catalogue.get-products', [
                'id' => $id,
                'lazyOffset' => $data['lazyOffset']
            ]);
        }

        return view('components.catalogue.items.products', $data)->render();
    }
}