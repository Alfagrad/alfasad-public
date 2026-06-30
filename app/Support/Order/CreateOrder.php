<?php

namespace App\Support\Order;

use App\Enums\Agreements;
use App\Exceptions\AgreementException;
use App\Models\Order;
use App\Repositories\AgreementRepository;
use Illuminate\Support\Arr;

class CreateOrder implements Orderable
{

    private Order $order;

    public function __construct(public readonly array $validated)
    {
        $this->order = new Order();
    }

    public function commit(...$args): Order
    {
        $profile = profile();

        /** Соглашение */
        $agreement = app(AgreementRepository::class)->find(profile()->agreement_uuid);
        if (!$agreement) {
            throw AgreementException::notFound();
        }

        $this->order->fill(Arr::only($this->validated, $this->order->getFillable()));
        $this->order->agreement_uuid = $agreement->uuid;
        $this->order->calculation = $agreement->name;
        $this->order->profile_id = $profile->id;
        $this->order->save();
        return $this->order;
    }

    public function rollback(): bool
    {
        $this->order->delete();
        return true;
    }
}
