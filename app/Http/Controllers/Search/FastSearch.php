<?php

namespace App\Http\Controllers\Search;

use App\Models\Item;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;

class FastSearch extends Base
{

    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function index(): View
    {
        return view("search.fast_search");
    }

    public function search(Request $request): JsonResponse
    {
        $searchTerm = $request->input('search', '');
    
        if (empty($searchTerm) || strlen($searchTerm) < 2) {
            return response()->json([]);
        }
        
        // Разбиваем строку на отдельные слова
        $words = explode(' ', $searchTerm);
        // Удаляем пустые слова и слишком короткие (меньше 2 символов)
        $words = array_filter($words, function($word) {
            return strlen(trim($word)) >= 2;
        });
        
        if (empty($words)) {
            return response()->json([]);
        }
        
        // Начинаем построение запроса
        $query = Item::where("name", "LIKE", "%" . reset($words) . "%")
            ->available()
            ->limit(5);
        
        // Добавляем условия для остальных слов (AND - должны быть все слова)
        array_shift($words); // Убираем первое слово (уже использовали)
        foreach ($words as $word) {
            $query->where("name", "LIKE", "%" . $word . "%");
        }
        
        $items = $query->notCheap()
            ->get(['id', 'id_1c', 'name', 'uuid']);

         // Добавляем MR цену через мутатор
        $formattedItems = $items->map(function($item) {
            return [
                'id' => $item->id,
                'id_1c' => $item->id_1c,
                'uuid' => $item->uuid,
                'name' => $item->name,
                'price_mr' => $item->price->mr(), // Получаем MR цену через мутатор
            ];
        });
        
        return response()->json($formattedItems);
    }
}
