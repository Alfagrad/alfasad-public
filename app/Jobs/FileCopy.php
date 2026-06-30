<?php

namespace App\Jobs;

use App\Actions\MakeDirectory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class FileCopy implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public string $from, public string $to)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(MakeDirectory $makeDirectory): void
    {
        $storage = Storage::disk('ut_job');

        $makeDirectory->storage($storage)->fromFile($this->to);

        // $directory = explode('/', $this->to);
        // array_pop($directory);
        // $storage->makeDirectory(implode('/', $directory));

        if ($storage->copy($this->from, $this->to)) {
            FileDelete::dispatch($this->from);
        }
    }
}
