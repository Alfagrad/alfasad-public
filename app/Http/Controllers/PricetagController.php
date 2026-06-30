<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use PDF;


class PricetagController extends Controller
{
    public function create(Item $item)
    {
        $characteristics = $item->render->characteristics();

        return view('pricetag.create', compact(
            'item',
            'characteristics',
        ));
    }

    public function download(Request $request, Item $item)
    {
        // определяем картинку логотипа брэнда
        $brand_pic = !empty($request->brand_logo) ? sprintf('%s.jpg', $request->brand_logo) : '';

        // определяем путь к изображению
        $item_pic_path = $item->images->first()->image;

        // получаем баркод
        $barcode = $item->barcode;

        // определяем тип ценника
        $type = !empty($request->type_string) ? $request->type_string : '';

        // меняем перенос строк на <br>
        $advantages = str_replace("\r\n", "<br>", $request->advantages);
        $characteristics = mb_substr(str_replace("\r\n", "<br>", $request->characteristics), 0, 600);
        $complect = mb_substr(str_replace("\r\n", "<br>", $request->complect), 0, 600);

        $output = [
            'name' => $request->name,
            'brand_pic' => $brand_pic,
            'item_pic_path' => $item_pic_path,
            'type' => $type,
            'type_price' => $request->type_price,
            'price_old' => $request->price_old,
            'price_new' => $request->price_new,
            'advantages' => $advantages,
            'characteristics' => $characteristics,
            'complect' => $complect,
            'country' => $request->country,
            'line_checker' => $request->line_checker,
            'red_string' => $request->red_string,
            'barcode' => $barcode,
            'item' => $item
        ];

        // определяем имя pdf странички
        $pdf_page = $request->type_list;

        $pdf = PDF::loadView("pdf." . $pdf_page, compact('output'));

        if ($pdf_page == 'a5') {
            $pdf->setPaper('a4', 'landscape');
        }

        return $pdf->download("table_" . $pdf_page . "_" . $item->id_1c . ".pdf");
    }
}
