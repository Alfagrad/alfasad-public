<?php

namespace App\Http\Controllers\Price;

use App\Http\Controllers\Price\Base;
use App\Models\Item;
use App\Exports\PriceExcel;
use Generator;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel as ExcelFacade;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class Excel extends Base
{
    protected ?string $priceAppend = null;
    protected string $exportClass = PriceExcel::class;

    public function download(array|null|Collection|Generator $items = null): BinaryFileResponse
    {
        $items ??= $this->items();
        $price = collect();
        $currentCategory = null;

        if ($items instanceof Generator) {
            $items = collect(iterator_to_array($items));
        }

        $items = $items->sortBy('category_name');

        foreach ($items as $item) {
            $categoryName = $item->category_name ?? 'Без категории';

            if ($currentCategory !== $categoryName && $this->priceAppend === 'brief') {
                $currentCategory = $categoryName;

                if (!$price->isEmpty()) {
                    $price->push($this->emptyRow());
                }

                $price->push($this->categoryHeader($currentCategory));
            }

            $price->push($this->itemToPrice($item));
        }

        $price = $price->toArray();
        $price = new $this->exportClass($price);

        return ExcelFacade::download($price, $price->name($this->priceAppend));
    }

    /**
     * Создает заголовок категории
     */
    protected function categoryHeader(string $categoryName): Collection
    {
        return collect([
            'Код' => 'CATEGORY_HEADER',
            'Категория' => $categoryName,
            'Наименование товара' => '',
            'Цена BYN' => '',
            'Розн BYN' => '',
            'Наличие' => '',
            'Дата поступления' => '',
            'Сообщение i' => '',
            'Сообщение %' => '',
            'Комплектация' => '',
            'Характеристики' => '',
            'Преимущества' => '',
            'Производитель' => '',
            'Назначение' => '',
            'Срок годности' => '',
            'Страна изготовления' => '',
            'Бренд' => '',
            'Штрих-код' => '',
            'Сертификат' => '',
            'Габариты' => '',
            'Вес с упаковкой' => '',
            'Артикул' => '',
            'Гарантийный срок (месяцев)' => '',
            'Новинка' => '',
            'Код ТН ВЭД' => '',
        ]);
    }

    public function itemsToPrice(array|Collection|Generator $items): array
    {
        $price = collect();
        $currentCategory = null;

        if ($items instanceof Generator) {
            $items = collect(iterator_to_array($items));
        }

        $items = $items->sortBy('category_name');

        foreach ($items as $item) {
            $categoryName = $item->category_name ?? 'Без категории';

            if ($currentCategory !== $categoryName) {
                $currentCategory = $categoryName;
                $price->push($this->categoryHeader($currentCategory));
                $price->push($this->emptyRow());
            }

            $price->push($this->itemToPrice($item));
        }

        return $price->toArray();
    }

    public function itemToPrice(Item $item): Collection
    {
        return collect([
            'Код' => (string)$item->id_1c,
            'Категория' => (string)$item->category_name,
            'Наименование товара' => (string)$item->name,
            'Цена BYN' => (string)$item->price_opt->price(),
            'Розн BYN' => (string)$item->price_mr->price(),
            'Наличие' => (string)$item->amount->short($this->minAmount ?? null) ?: '0',
            'Дата поступления' => (string)$item->expected_date,
            'Сообщение i' => (string)$item->more_about,
            'Сообщение %' => (string)$item->render->discounts(),
            'Комплектация' => (string)$item->equipment,
            'Характеристики' => (string)$item->render->characteristics(),
            'Преимущества' => (string)$item->content,
            'Производитель' => (string)$item->factory,
            'Назначение' => (string)$item->apply,
            'Срок годности' => (string)$item->life_time,
            'Страна изготовления' => (string)$item->country,
            'Бренд' => (string)$item->brand_name,
            'Штрих-код' => (string)sprintf('%s ', $item->barcode),
            'Сертификат' => (string)$item->cert_name,
            'Габариты' => (string)$item->dimension,
            'Вес с упаковкой' => (string)$item->weight,
            'Артикул' => (string)$item->vendor_code,
            'Гарантийный срок (месяцев)' => (string)$item->guarantee_period,
            'Новинка' => $item->is_new_item ? 'Да' : '',
            'Код ТН ВЭД' => (string)sprintf('%s ', $item->codeTNVD),
        ]);
    }

    /**
     * Создает пустую строку
     */
    protected function emptyRow(): Collection
    {
        return collect(array_fill(0, 30, ''));
    }
}
