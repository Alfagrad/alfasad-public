<?php

namespace App\Jobs;

use App\Actions\Resize\Resize;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class FileResize implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // public ResizeImage $resizeImage;

    /**
     * Create a new job instance.
     * $files = ['from' => 'to']
     */
    public function __construct(public Model $model, public array $files, public ?string $resize = null)
    {}

    /**
     * Execute the job.
     */
    public function handle(Resize $resize): void
    {
        ($this->resize ? app($this->resize) : $resize)->model($this->model)->resize($this->files)->sync();
    }
}
