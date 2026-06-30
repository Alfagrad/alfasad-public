<?php

namespace App\Helpers;

use Intervention\Image\Facades\Image;

class FileHelper
{

    public function resizeImages(array $data): array
    {
        if (empty($data['image'])) {
            return $data;
        }

        $img_input_name = $data['image'];
        $img_output_name = str_replace('product_', '', $img_input_name);

        $edition_prefix = $data['edition'] ?? false ? '-' . $data['edition'] : '';

        $data['image'] = explode('.', $img_output_name)[0] . $edition_prefix . '.jpg';
        $data['image_mid'] = explode('.', $img_output_name)[0] . $edition_prefix . '_mid.jpg';
        $data['image_sm'] = explode('.', $img_output_name)[0] . $edition_prefix . '_sm.jpg';

        $this->resizeImage($img_input_name, $data['image'], config('filesystems.paths.input'), config('filesystems.paths.items'), '1600', '');
        $this->resizeImage($img_input_name, $data['image_mid'], config('filesystems.paths.input'), config('filesystems.paths.items'), '', '300');
        $this->resizeImage($img_input_name, $data['image_sm'], config('filesystems.paths.input'), config('filesystems.paths.items'), '', '70');

        @unlink(public_path(config('filesystems.paths.input') . $img_input_name));

        return $data;
    }

    public function resizeImage($img_input_name, $img_output_name, $input_path, $output_path, $width, $height): void
    {
        $input_file_path = public_path($input_path . $img_input_name);

        if (!file_exists($input_file_path)) {
            return;
        }

        // $img_input_name - имя исходного файла
        // $img_output_name - имя полученного файла
        // $input_path - путь где брать файл
        // $output_path - путь куда положить
        // $width - ширина для исходящего изобр, или пусто
        // $height - высота для исходящего изобр, или пусто

        // если параметр ширины не пустой
        if ($width) {
            // смотрим ширину входящего файла
            $input_width = Image::make($input_file_path)->width();

            // если меньше, оставляем меньшую
            if ($input_width <= $width) {
                $width = $input_width;
            }
        } else {
            $width = null;
        }

        if (!$height)
            $height = null;

        $img_result = Image::make($input_file_path)
            ->resize($width, $height, function ($constraint) {
                $constraint->aspectRatio();
            })
            ->save(public_path($output_path . $img_output_name));
    }
}
