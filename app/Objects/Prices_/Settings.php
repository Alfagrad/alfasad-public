<?php

namespace App\Objects\Prices;

use App\Enums\Currencies;
use App\Enums\PriceSegmentPartner;
use App\Enums\PriceTypes;
use App\Models\Item;
use ReflectionClass;
use ReflectionProperty;

class Settings
{
    public ?PriceSegmentPartner $priceSegmentPartner = PriceSegmentPartner::DEFAULT;
    public ?PriceTypes $priceType = null;
    public ?Currencies $currency = null;
    public ?SettingsDiscount $discount = null;
    public ?SettingsAgreement $agreement = null;
    public ?SettingsNds $nds = null;
    public ?Item $item = null;

    public function __construct(...$args)
    {
        $this->priceSegmentPartner = profile()?->price_segment ?? PriceSegmentPartner::DEFAULT;
        $this->priceType = PriceTypes::default();
        $this->discount = new SettingsDiscount;
        // $this->agreement = new SettingsAgreement(item: $this->item);
        $this->nds = new SettingsNds;
        $this->set(...$args);
    }

    // public function item(Item $item): self
    // {
    //     $this->item = $item;
    //     return $this;
    // }

    /**
     * Метод установки свойств класса
     *
     * @param [type] ...$args
     * @return void
     */
    public function set(...$args): void
    {
        /** Получаем класс */
        $class = new ReflectionClass($this);

        /** Получаем свойства */
        $properties = $class->getProperties();

        /** Приводим к виду [Тип => Имя] */
        $properties = array_map(fn(ReflectionProperty $property): array => [$property->getName() => $property->getType()->getName()], $properties);
        $properties = array_flip(array_merge(...$properties));

        /** Устанавливаем полученные аргументы */
        foreach ($args as $arg) {
            $this->{$properties[get_class($arg)]} = $arg;
        }
    }

    public function all(): array
    {
        return get_object_vars($this);
    }
}
