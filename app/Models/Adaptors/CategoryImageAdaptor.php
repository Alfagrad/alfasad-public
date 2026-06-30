<?php

namespace App\Models\Adaptors;

class CategoryImageAdaptor extends Adaptor
{

    protected function modify(array $data): array
    {
        $image = $data['image_path'] ?? '';
        $image = is_array($image) ? null : $image;
        return $image ? [$data['uuid'] => [$image => (new FileAdaptor($image))()]] : [];
    }
}
