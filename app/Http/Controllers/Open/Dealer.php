<?php

namespace App\Http\Controllers\Open;

use App\Events\GetUniqueOfferRequest;
use App\Events\DealersCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\DealerStoreRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\Page;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Http\RedirectResponse;


class Dealer extends Controller
{
    public function index()
    {
        $pages = Page::whereIn('id', [28])->where('is_active', 1)->get();
        return view('open.dealers.index')->with(compact('pages'));
    }

    public function create()
    {
        return view('open.dealers.create');
    }

    public function store(DealerStoreRequest $request)
    {
        event(new DealersCreated($request));

        return back()->with('provider-success', 'Ваша заявка принята');
    }

    public function getUniqueOffer(HttpRequest $request): RedirectResponse
    {
        event(new GetUniqueOfferRequest($request));

        return back();
    }

    public function indexNasosy()
    {
        $categories = Category::where('parent_uuid', '60a20e36-681c-11ea-a6af-005056a09eb1')->pluck('uuid');
        $items = Item::whereIn('category_uuid', $categories)
            ->with(['images'])
            ->whereNotIn('uuid', [
                '40f004bd-99af-11ee-b4fe-000c2964dab3',
                'f2b36268-81f0-11ed-9afb-000c290cff57',
                '28df88c9-81f1-11ed-9afb-000c290cff57',
                '231e8886-81f2-11ed-9afb-000c290cff57',
                '4c7ebf74-81f1-11ed-9afb-000c290cff57',
                '5df9cebc-81f1-11ed-9afb-000c290cff57'
            ])
            ->paginate(20);
        return view('open.dealers.nasosy-dealers')->with('items', $items);
    }
}
