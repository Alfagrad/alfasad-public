<?php

namespace App\Actions;

use Intervention\Image\Constraint;
use Intervention\Image\Facades\Image;

class Resize
{
    public function __invoke(string $from, string $to, ?int $width = null, ?int $height = null, int $quality = 80): bool
    {
        try {
            Image::make($from)
                ->resize($width, $height, function (Constraint $constraint) {
                    $constraint->aspectRatio(); // Сохраняем пропорции
                    $constraint->upsize(); // Запрещаем увеличение, если изображение меньше
                })
                ->save($to, $quality);
        } catch (\Exception $e) {
            logger(sprintf('%d - %s', $e->getCode(), $e->getMessage()));
            return false;
        }

        return true;
    }
}
