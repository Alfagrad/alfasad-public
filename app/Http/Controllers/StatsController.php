<?php

namespace App\Http\Controllers;

use App\Services\StatsService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class StatsController extends Controller
{
    public function index()
    {
        return view('stats.index')->with([
            'categories' => StatsService::getCategoriesTree(),
        ]);
    }

    public function getData(Request $request)
    {
        return response()->json([
            'draw' => $request->input('draw', 1),
            ...StatsService::filterItemViews(
                $request->input('start', 0),
                $request->input('length', 10),
                Carbon::parse($request->input('dateFrom')),
                Carbon::parse($request->input('dateTo')),
                $request->input('categories'),
                $request->input('columns')[$request->input('order.0.column')]['data'],
                $request->input('order.0.dir')
            ),
        ]);
    }
}
