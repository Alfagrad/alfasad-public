<?php

namespace App\Models\Renders;

use App\Models\Characteristic;
use App\Models\Discount;
use App\Models\DiscountValue;
use App\Models\Item;
use App\Objects\Price\SettingsDiscount;
use App\Objects\Price\SettingsPrice;
use App\Support\DTOs\PriceValueObjectFactoryDTO;
use App\Support\Factories\PriceValueObjectFactory;
use stdClass;

class ItemRender extends Render
{

    public function __construct(private mixed $value, private Item $item) {}

    public function about(): string
    {
        return (string)($this->item->more_about == 'Подробнее о товаре:' ? '' : $this->item->more_about);
    }

    public function adjustableMarkup(): string
    {
        $markup = '0%';
        if (!$this->item->is_importer && !$this->item->is_adjustable) {
            $markup = "Не регулируется";
        }
        if (!$this->item->is_importer && $this->item->is_adjustable) {
            $markup = $this->item->markup . '%';
            // $markup = "Остатки на 26.10.2022";
            // if ($this->price('price_usd') == 0) {
            //     if ($item->cost_rub > 0) {
            //         $markup = number_format((($item->price_bel - $item->cost_rub) / $item->cost_rub) * 100, 2, ',', '') . "%";
            //     } else {
            //         $markup = "";
            //     }
            // }
        }
        return $markup;
    }

    public function amount(?int $min = 0, int $max = 10): string
    {
        return $this->item->amount->amount($min);
        return match (true) {
            $this->item->amount > $max => sprintf('> %d', $max),
            $this->item->amount <= $min => 'Нет',
            default => $this->item->amount
        };
    }

    public function characteristics(string $delimiter = "\n"): string
    {
        return collect($this->item->characteristics_json ?? [])
            ->map(fn(stdClass $characteristic): string => sprintf('%s: %s', $characteristic->name ?? '', $characteristic->value ?? ''))
            ->implode($delimiter);
    }


    public function dimension(): string
    {
        return (($depth = $this->item->depth) && ($width = $this->item->width) && ($height = $this->item->height))
            ? sprintf('%g X %g X %g мм', $depth, $width, $height)
            : '';
    }

    public function discounts(string $delimiter = ', '): string
    {
        return $this->item
            ->discount
            ->available()
            ->map(fn(Discount $discount): string => sprintf('от %d шт %g руб', $discount->volume, PriceValueObjectFactory::byDiscount($this->item, $discount)->price()))
            ->implode($delimiter);
    }

    public function equipment(): string
    {
        return trim(preg_replace('| +|', ' ', $this->item->equipment));
    }

    public function expectedDate(): string
    {
        return !$this->item->amount->exists() && ($expectedDate = $this->item->amount->expected_date) ? date('d.m.Y', strtotime($expectedDate)) : '';
    }

    public function importer(): string
    {
        return $this->item->is_importer ? 'Импортер' : 'Оптовик';
    }

    public function isNewItem(): string
    {
        return $this->item->is_new_item ? 'Да' : '';
    }

    public function price(string $price): string
    {
        return str_replace('.', ',', $price);
    }

    public function weight(): string
    {
        return ($this->item->weight && $this->item->weight > 0) ? str_replace('.', ',', $this->item->weight) . ' кг' : '';
    }

    public function __get(string $name): string
    {
        return (string)$this->item->$name;
    }
}
