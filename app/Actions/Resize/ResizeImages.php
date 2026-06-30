<?php

namespace App\Actions\Resize;

class ResizeImages extends Resize
{

    public function outputPath(string ...$paths): string
    {
        return path()->items(...$paths);
    }
}
