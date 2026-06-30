<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class ShtampController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('query');

        $products = Item::where('id_1c', 'LIKE', "%{$query}%")
            ->with('images') // Загружаем связанные изображения
            ->get();

        // Формируем URL изображения для каждого товара
        $products->each(function ($product) {
            $firstImage = $product->images->first(); // Берём первое изображение

            if ($firstImage && isset($firstImage->image)) {
                $product->image_url = 'https://alfastok.by/' . ltrim($firstImage->image, '/');
            } else {
                $product->image_url = 'https://alfastok.by/no-image.png';
            }
        });

        return view('shtamp.index', compact('products', 'query'));
    }



}
