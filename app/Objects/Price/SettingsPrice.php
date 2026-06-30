<?php

namespace App\Objects\Price;

use App\Enums\Currencies;
use App\Enums\PriceSegmentPartner;
use App\Enums\PriceTypes;
use App\Models\Item;
use ReflectionClass;
use ReflectionProperty;

class SettingsPrice
{
    public ?PriceSegmentPartner $priceSegmentPartner = null;
    public ?PriceTypes $priceType = null;
    public ?Currencies $currency = null;
    public ?SettingsDiscount $discount = null;
    public ?SettingsAgreement $agreement = null;
    public ?SettingsNds $nds = null;

    public function __construct(...$args)
    {
        $this->set(...$args);
        $this->priceSegmentPartner ??= profile()?->price_segment ?? PriceSegmentPartner::DEFAULT;
        $this->priceType ??= PriceTypes::default();
        $this->discount ??= new SettingsDiscount;
        $this->nds ??= new SettingsNds;
    }

    /**
     * Метод установки свойств класса
     *
     * @param [type] ...$args
     * @return void
     */
    public function set(...$args): void
    {
        $args = array_filter($args);
        $this->reset(
            fn(array $properties, mixed $arg): mixed => $this->{$properties[get_class($arg)]} = $arg,
            ...$args
        );

        // /** Получаем класс */
        // $class = new ReflectionClass($this);

        // /** Получаем свойства */
        // $properties = $class->getProperties();

        // /** Приводим к виду [Тип => Имя] */
        // $properties = array_map(fn(ReflectionProperty $property): array => [$property->getName() => $property->getType()->getName()], $properties);
        // $properties = array_flip(array_merge(...$properties));

        // /** Устанавливаем полученные аргументы */
        // foreach ($args as $arg) {
        //     $this->{$properties[get_class($arg)]} = $arg;
        // }
    }

    /**
     * Инициализация настройки, если она не установлена
     *
     * @param [type] ...$args
     * @return void
     */
    public function init(...$args): void
    {
        $this->reset(
            function (array $properties, mixed $arg): void {
                if (!$this->{$properties[get_class($arg)]}) {
                    $this->{$properties[get_class($arg)]} = $arg;
                }
            },
            ...$args
        );
    }

    private function reset(callable $handler, ...$args): void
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
            $handler($properties, $arg);
        }
    }

    public function all(): array
    {
        return get_object_vars($this);
    }
}
