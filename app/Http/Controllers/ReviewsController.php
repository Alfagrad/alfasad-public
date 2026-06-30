<?php

namespace App\Http\Controllers;

use App\Helpers\ImageResize;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewsController extends Controller
{
    public function index(Request $request)
    {
        // $data = $this->getUserData($request);

        $data = ['imageResize' => new ImageResize];

        return view('reviews.index', [
            'reviews' => Review::where('is_active', 1)->orderBy('created_at', 'DESC')->paginate(15),
            'pageName' => 'Обзоры',
            'breadcrumbs' => [
                'Обзоры' => '',
            ],
        ])->with($data);
    }

    public function show(Request $request, $alias)
    {
        // $data = $this->getUserData($request);
        $data = [];
        $reviews = Review::where('alias', $alias)->first();

        if ($reviews->is_active != 1) {
            return redirect(route('reviews.index'), 301);
        }

        return view('reviews.show', [
            'article' => $reviews,
            'pageName' => $reviews->title,
            'breadcrumbs' => [
                'Обзоры' => route('reviews.index'),
                $reviews->title => '',
            ],

        ])->with($data);
    }
}
