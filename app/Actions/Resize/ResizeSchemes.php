<?php

namespace App\Actions\Resize;

class ResizeSchemes extends Resize
{

    public function outputPath(string ...$paths): string
    {
        return path()->schemes(...$paths);
    }
}
