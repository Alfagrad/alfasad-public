<?php

namespace App\Http\Controllers\Open;
use App\Events\WishedNotFoundCreated;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WishedNotFound extends Controller
{
    public function store(Request $request)
    {
        // Извлекаем только необходимые параметры из запроса
        $data = $request->only(['name', 'phone']);

        // Генерируем событие, передавая извлеченные данные
        event(new WishedNotFoundCreated($data));

        // Возвращаем ответ
        return back()->with('provider-success', 'Ваша заявка принята');
    }
}


