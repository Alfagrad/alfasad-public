<?php

namespace App\Jobs;

use App\Actions\Resize\ResizeSchemes;
use App\Models\Scheme;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SchemesResize implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // public ResizeImage $resizeImage;

    /**
     * Create a new job instance.
     * $files = ['from' => 'to']
     */
    public function __construct(public Scheme $scheme, public array $files)
    {
        // $this->resizeImage = app(ResizeImage::class);
    }

    /**
     * Execute the job.
     */
    public function handle(ResizeSchemes $resizeSchemes): void
    {
        $resizeSchemes->sizes([[2000, null, '']])->model($this->scheme)->resize($this->files);
    }
}
