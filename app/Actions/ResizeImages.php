<?php

namespace App\Actions;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ResizeImages extends FilesBase
{

    private array $sizes = [
        'image' => [1600, null, ''],
        'image_mid' => [null, 300, '_mid'],
        'image_sm' => [null, 70, '_sm']
    ];

    /**
     * ['from' => 'to']
     */
    public function resize(array $files): self
    {
        foreach ($files as $from => $to) {
            $pathFrom = path()->input($from);
            if (!$this->storage->exists($pathFrom)) {
                return $this;
            }

            // $this->makeDirectory->fromFile($pathTo);

            $image = Image::make($this->storage->get($pathFrom));

            $handled = [];

            foreach ($this->sizes as $column => $size) {
                $resizedImage = $image->resize(min($size[0], $image->width()), min($size[1], $image->height()), function ($constraint) {
                    $constraint->aspectRatio();
                });

                $imageStream = $resizedImage->stream(); // Сохранение измененного изображения в строку

                $fileName = sprintf('%s%s.%s', explode('.', $to)[0], $size[2], pathinfo($to, PATHINFO_EXTENSION));
                $pathTo = path()->items($fileName);
                if (!$this->storage->put($pathTo, $imageStream->__toString())) {
                    // if ($this->storage->put(implode('/', [$path, $fileName]), $imageStream->__toString())) {
                    return $this;
                }
                $handled[$column] = $fileName;
            }

            $this->storage->delete($pathFrom);
            $this->handled[] = $handled;
        }
        $this->status = true;
        return $this;
    }

    /**
     * [...['width', 'height', 'append_name']...]
     */
    public function sizes(array $sizes): self
    {
        $this->sizes = $sizes;
        return $this;
    }

    public function sync(): self
    {
        if (!$this->status || !$this->model?->exists) {
            return $this;
        }
        DB::beginTransaction();
        $this->model->images()->delete();
        $this->model->images()->createMany($this->handled);
        DB::commit();
        return $this;
    }
}
