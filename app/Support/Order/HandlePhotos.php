<?php

namespace App\Support\Order;

use App\Models\Order;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class HandlePhotos implements Orderable
{

    private FilesystemAdapter $storage;
    private string $path;

    public function __construct(private readonly array $validated, private readonly Order $order)
    {
        $this->storage = Storage::disk('service');
        $this->path = $this->order->id;
    }

    public function commit(): array
    {
        $this->storage->makeDirectory($this->path);

        $uploadedFiles = [];

        foreach ($this->validated['photos'] as $key => $photo) {
            $filename = sprintf('%s_%s.%s', $this->order->id, $key, $photo->extension());

            $image = Image::make($photo);

            $image->resize(1600, null, function ($constraint) {
                $constraint->aspectRatio();  // Сохраняем пропорции
                $constraint->upsize();       // Не увеличиваем, если фото меньше 1600px
            });

            // Сохраняем уменьшенное изображение
            $imageStream = $image->stream()->__toString();
            $this->storage->put($this->path . '/' . $filename, $imageStream);
            
            $uploadedFiles[] = [
                'content' => base64_encode($imageStream),
                'name' => $filename,
                'extension' => $photo->extension(),
            ];
        }

        return $uploadedFiles;
    }

    public function rollback(): bool
    {
        $this->storage->deleteDirectory($this->path);

        return true;
    }
}
