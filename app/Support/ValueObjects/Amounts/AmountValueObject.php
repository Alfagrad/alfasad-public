<?php

namespace App\Support\ValueObjects\Amounts;

use App\Enums\AmountStatuses;
use App\Models\Item;
use Stringable;

class AmountValueObject implements Stringable
{

    private ?bool $canSeeFullAmount = null;

    public function __construct(
        public readonly int $value,
        public readonly AmountStatuses $status,
        public readonly string $unit = 'шт'
    ) {}

    public function exists(): bool
    {
        return in_array($this->status, [AmountStatuses::Few, AmountStatuses::Mid, AmountStatuses::Lot]);
    }

    public function short(): string
    {
        return match ($this->status) {
            AmountStatuses::Lot => $this->canSeeFullAmount() ? $this->value : '>10',
            AmountStatuses::None,
            AmountStatuses::Expected => '',
            default => $this->value
        };
    }

    public function styles(): string
    {
        return $this->status->styles();
    }

    public function title(): string
    {
        return $this->status->title();
    }

    public function withUnits(): string
    {
        return $this->value . ' ' . $this->unit;
    }

    public function canSeeFullAmount(): bool
    {
        $this->canSeeFullAmount ??= user()?->isCan('viewAmount', new Item) ?? false;
        return $this->canSeeFullAmount;
    }

    public function __toString(): string
    {
        return $this->short();
    }
}
