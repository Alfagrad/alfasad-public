<?php

namespace App\Jobs;

use App\Actions\Cheap;
use App\Models\Item;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheapJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    /**
     * Create a new job instance.
     */
    public function __construct(public Item $item, public array|string $uuids)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(Cheap $cheap): void
    {
        $cheap->item($this->item)->sync($this->uuids);
    }
}
