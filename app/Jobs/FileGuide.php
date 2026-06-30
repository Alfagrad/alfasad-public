<?php

namespace App\Jobs;

use App\Actions\SyncGuides;
use App\Models\Item;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class FileGuide implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    /**
     * Create a new job instance.
     */
    public function __construct(public Item $item, public array $files)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(SyncGuides $syncGuides): void
    {
        $syncGuides->model($this->item)->copy($this->files)->sync();
    }
}
