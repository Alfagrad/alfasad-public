<?php

namespace App\Http\Controllers\Price;

use App\Http\Requests\PriceRequest;
use Illuminate\Support\Collection;

class Download extends Base
{

    public function __invoke(PriceRequest $request)
    {
        $categories = $request->validated()['categories'];

        if (!$categories) {
            return back();
        }

        $items = $this->items($categories);

        if (isset($request->price_excel)) {
            return app(HeaderExcel::class)->download($items);
        }

        if (isset($request->price_brief)) {
            return app(BriefExcel::class)->download($items);
        }

        if (isset($request->price_yml)) {
            return app(DownloadableYml::class)->download($items);
        }
    }

    public function getRetailYMLPrice(): string
    {
        app(PermanentYml::class)->downloadRetail();
        return redirect()->to(env('APP_URL') . '7150.yml');
    }

    public function generateExcelPrice(Collection $items): array
    {

        if (count($items) <= 0) {
            return [];
        }

        $price = [];

        foreach ($items as $item) {
            $price[] = [
                'Код' => $item->id_1c,
                'Категория' => $item->category->name,
                'Наименование товара' => $item->name,
                'Цена BYN' => $item->price_opt,
                'Розн BYN' => $item->price_mr,
                'Наличие' => $item->render->amount(),
                'Дата поступления' => $item->render->expectedDate(),
                'Сообщение i' => $item->render->about(),
                'Сообщение %' => $item->render->discounts(),
                'Комплектация' => $item->render->equipment(),
                'Характеристики' => $item->render->characteristics(),
                'Преимущества' => $item->content,
                'Производитель' => $item->factory,
                'Назначение' => $item->apply,
                'Срок годности' => $item->shelf_life,
                'Страна изготовления' => $item->country,
                'Бренд' => $item->brand?->name ?? '',
                'Штрих-код' => $item->barcode,
                'Сертификат' => $item->cert_name,
                'Габариты' => $item->render->dimension(),
                'Вес с упаковкой' => $item->render->weight(),
                'Артикул' => (string)$item->vendor_code,
                'Гарантийный срок (месяцев)' => $item->guarantee_period ?? '',
                'Новинка' => $item->render->is_new_item ? 'Да' : '',
                'Код ТН ВЭД' => $item->codeTNVD,
                'Поставщик' => $item->render->importer(),
                'Оптовая надбавка' => $item->render->adjustableMarkup(),
            ];
        }
        return $price;
    }
}
