<?php

namespace App\Http\Controllers\Price;

use App\Exports\PriceExcel;
use App\Models\Category;
use App\Models\Item;
use Generator;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel as ExcelFacade;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class Yml extends Base
{
    protected function createFile(string $price, string $name): string
    {
        $file = public_path($name);
        $yml_file = fopen($file, 'w');
        fwrite($yml_file, $price);
        fclose($yml_file);
        return $file;
    }

    public function generate(Collection|Generator $items): string
    {
        $text = '<?xml version="1.0" encoding="UTF-8"?>
<!DOCTYPE yml_catalog SYSTEM "shops.dtd">
<yml_catalog date="' . date('Y-m-d H:i') . '">
    <shop>
        <name>Общество с ограниченной ответственностью «Альфасад»</name>
        <company>Общество с ограниченной ответственностью «Альфасад»</company>
        <url>https://alfastok.by/</url>
        <currencies>
            <currency id="BYN" rate="1" />
        </currencies>
        <categories>';

        $categories = Category::select(['name', 'id_1c', 'uuid', 'parent_id_1c', 'parent_uuid'])->root()->notHidden()->with('childs.childs.childs')->get();

        foreach ($categories as $category) {
            // главные категории
            $text .= '
            <category id="' . $category->id_1c . '">' . $category->name . '</category>';

            foreach ($category->childs as $sub_category) {
                $text .= '
                <category id="' . $sub_category->id_1c . '" parentId="' . $sub_category->parent_id_1c . '">' . $sub_category->name . '</category>';

                foreach ($sub_category->childs as $sub_sub_category) {
                    $text .= '
                    <category id="' . $sub_sub_category->id_1c . '" parentId="' . $sub_sub_category->parent_id_1c . '">' . $sub_sub_category->name . '</category>';

                    foreach ($sub_sub_category->childs as $sub_sub_sub_category) {
                        $text .= '
                        <category id="' . $sub_sub_sub_category->id_1c . '" parentId="' . $sub_sub_sub_category->parent_id_1c . '">' . $sub_sub_sub_category->name . '</category>';
                    }
                }
            }
        }

        $text .= '
        </categories>
        <offers>';

        // блок товаров
        foreach ($items as $item) {

            $text .= '
            <offer available="' . (($item->amount->exists()) ? "true" : "false") . '" id="' . $item->id_1c . '">';

            if ($item->images->count()) {
                foreach ($item->images as $img) {
                    $text .= sprintf('
                    <picture>%s</picture>', $img->image);
                }
            }

            $text .= '
                <name>' . htmlspecialchars($item->name) . '</name>
                <price>' . $item->price_mr . '</price>
                <currencyId>BYN</currencyId>
                <categoryId>' . $item->category_id_1c . '</categoryId>
                <description>' . htmlspecialchars($item->more_about) . '</description>
                <announce>' . htmlspecialchars($item->content) . '</announce>
                <barcode>' . $item->barcode . '</barcode>
                <tn-ved-code>' . $item->codeTNVD . '</tn-ved-code>
                <vendorCode>' . $item->vendor_code . '</vendorCode>
                <vendor>' . htmlspecialchars($item->factory) . '</vendor>
                <brand>' . ($item->brand_name ?? '') . '</brand>
                <dimensions>' . ($item->width / 10) . '/' . ($item->depth / 10) . '/' . ($item->height / 10) . '</dimensions>
                <weight>' . $item->weight->value . '</weight>
                <country_of_origin>' . $item->country . '</country_of_origin>';


            if ($item->characteristics->count()) {
                foreach ($item->characteristics as $characteristic) {
                    $text .= sprintf('
                    <param name="%s">%s</param>', $characteristic->name, htmlspecialchars($characteristic->pivot->value));
                }
            }

            $text .= '
            </offer>';
        }

        $text .= '
        </offers>
        </shop>
        </yml_catalog>';

        return $text;
    }

    public function generateRetail(Collection|Generator $items): string
    {
        $text = '<?xml version="1.0" encoding="UTF-8"?>
<!DOCTYPE yml_catalog SYSTEM "shops.dtd">
<yml_catalog date="' . date('Y-m-d H:i') . '">
    <shop>
        <name>Общество с ограниченной ответственностью «Альфасад»</name>
        <company>Общество с ограниченной ответственностью «Альфасад»</company>
        <url>https://7150.by/</url>
        <currencies>
            <currency id="BYN" rate="1" />
        </currencies>
        <categories>';

        $categories = Category::select(['name', 'id_1c', 'uuid', 'parent_id_1c', 'parent_uuid'])->root()->notHidden()->with('childs.childs.childs')->get();

        foreach ($categories as $category) {
            // главные категории
            $text .= '
            <category id="' . $category->id_1c . '">' . $category->name . '</category>';

            foreach ($category->childs as $sub_category) {
                $text .= '
                <category id="' . $sub_category->id_1c . '" parentId="' . $sub_category->parent_id_1c . '">' . $sub_category->name . '</category>';

                foreach ($sub_category->childs as $sub_sub_category) {
                    $text .= '
                    <category id="' . $sub_sub_category->id_1c . '" parentId="' . $sub_sub_category->parent_id_1c . '">' . $sub_sub_category->name . '</category>';

                    foreach ($sub_sub_category->childs as $sub_sub_sub_category) {
                        $text .= '
                        <category id="' . $sub_sub_sub_category->id_1c . '" parentId="' . $sub_sub_sub_category->parent_id_1c . '">' . $sub_sub_sub_category->name . '</category>';
                    }
                }
            }
        }

        $text .= '
        </categories>
        <offers>';

        // блок товаров
        foreach ($items as $item) {

            $text .= '
            <offer available="' . (($item->amount->exists()) ? "true" : "false") . '" id="' . $item->id_1c . '">';

            if ($item->images->count()) {
                $text .= sprintf('<picture>%s</picture>', $item->images[0]->image);
            }

            $text .= '
                <price>' . $item->price_mr . '</price>
                <name>' . htmlspecialchars($item->name) . '</name>
                <currencyId>BYN</currencyId>
                <categoryId>' . $item->category_id_1c . '</categoryId>
                <description>' . htmlspecialchars($item->more_about) . '</description>
                <vendor>' . htmlspecialchars($item->factory) . '</vendor>';
            $text .= '
            </offer>';
        }

        $text .= '
        </offers>
        </shop>
        </yml_catalog>';

        return $text;
    }
}
