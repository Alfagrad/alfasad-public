<?php

namespace App\Support\ValueObjects;

use App\Support\DTOs\ServicePhotoDTO;
use Illuminate\Support\Facades\Storage;

class OrderServicePhotosValueObject
{
    public function __construct(public readonly int $id) {}

    public function photos(): array
    {
        $photos = Storage::disk('service')->files($this->id);
        $handled = [];
        foreach ($photos as $photo) {
            $dto = new ServicePhotoDTO;
            $dto->content = base64_encode(Storage::disk('service')->get($photo));
            $dto->name = basename($photo);
            $dto->extension = pathinfo($dto->name, PATHINFO_EXTENSION);

            $handled[] = $dto;
        }
        unset($photo);

        return $handled;
    }
}
