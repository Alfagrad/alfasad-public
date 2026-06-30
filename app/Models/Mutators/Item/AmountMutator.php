<?php

namespace App\Models\Mutators\Item;

use App\Models\Item;

class AmountMutator
{

    private bool $isDealer = true;
    private bool $canSeeFullAmount = false;
    private int $amount = 0;
    private int $status;

    public function __construct(private array $attributes, private Item $item)
    {

        $this->isDealer = profile()?->isDealer() ?? $this->isDealer;
        // $this->canSeeFullAmount = false;
        // $this->canSeeFullAmount = false auth()->check();
        $this->canSeeFullAmount = user()?->isCan('viewAmount', $this->item) ?? $this->canSeeFullAmount;
        $this->amount = $this->attributes['amount'] ?? 0;
        // $this->status();
    }

    // public function __construct(private array $attributes, private Item $item)
    // {
    //     $this->isDealer = profile()?->isDealer() ?? $this->isDealer;
    //     // $this->canSeeFullAmount = auth()->check;
    //     $this->canSeeFullAmount = user()?->isCan('viewAmount', $this->item) ?? $this->canSeeFullAmount;
    //     $this->amount = $this->attributes['amount'] ?? 0;
    //     // $this->status();
    // }


    public function amount(?int $min = 0): string
    {
        return match ($this->status($min)) {
            // 4 => sprintf('>%d', config('settings.amount.max')),
            4 => $this->canSeeFullAmount ? $this->amount : sprintf('>%d', config('settings.amount.max')),
            1, 5 => 'Нет',
            default => $this->amount
        };
    }

    public function availabilityTitle(): string
    {
        return match ($this->status()) {
            5 => 'Ожидаем поступление',
            1 => 'Ожидаем поступление',
            default => 'Доступно'
        };
    }

    public function exists(): bool
    {
        return $this->amount > 0;
    }

    public function isExpected(): bool
    {
        return $this->status() === 5;
    }

    public function withUnits(): string
    {
        return match ($this->status()) {
            2, 3, 4 => sprintf('%s шт.', $this->amount()),
            5 => date_formated($this->attributes['expected_date'] ?? ''),
            default => ''
        };
    }

    public function sort(): int
    {
        return match ($this->status()) {
            1 => 2,
            5 => 1,
            default => 0
        };
    }

    public function status(?int $min = 0): int
    {
        return $this->status = $this->status ?? match (true) {
            $this->amount <= 0 && ($this->attributes['expected'] ?? 0) > 0 => 5, // expected
            $this->amount > config('settings.amount.max') => 4, // > 10
            $this->amount >= config('settings.amount.mid') => 3, // 5-10
            $this->amount <= $min => 1, // 0
            default => 2
        };
    }

    public function styles(): string
    {
        return match ($this->status()) {
            4 => 'icon-yes verylot',
            3 => 'icon-yes lot',
            2 => 'icon-yes',
            default => ''
        };
    }

    public function title(): string
    {
        return match ($this->status()) {
            5 => sprintf('%s %s', $this->availabilityTitle(), date_formated($this->attributes['expected_date'] ?? 0)),
            1 => $this->availabilityTitle(),
            default => sprintf('%s %s', $this->availabilityTitle(), $this->withUnits())
        };
    }

    public function __get(string $key): mixed
    {
        return $this->attributes[$key] ?? '';
    }
}
