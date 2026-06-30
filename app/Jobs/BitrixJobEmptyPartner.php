<?php

namespace App\Jobs;

use App\Actions\RequestToBitrix;
use App\Objects\Bitrix\Interfaces\Bitrixable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class BitrixJobEmptyPartner implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    private Bitrixable $bitrixable;

    public function __construct(Bitrixable $bitrixable)
    {
        $this->bitrixable = $bitrixable;
    }

    public function handle(): void
    {
        app(RequestToBitrix::class)(
            $this->bitrixable->ids(),
            $this->bitrixable->content()
        );
    }
}
