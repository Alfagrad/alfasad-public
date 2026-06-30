<?php

namespace App\Actions\Resize;

use App\Actions\FilesBase;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Facades\Image;

class ResizeCategory extends Resize
{

    protected array $sizes = [
        'image' => [512, null, ''],
        'image_sm' => [null, 30, '_sm']
    ];

    public function outputPath(string ...$paths): string
    {
        return path()->categories(...$paths);
    }

    public function sync(): self
    {
        if ($this->canNotUpdate()) {
            return $this;
        }
        $this->model->update($this->handled[0] ?? []);
        return $this;
    }
}
