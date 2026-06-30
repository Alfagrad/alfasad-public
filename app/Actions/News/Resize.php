<?php

namespace App\Actions\News;

use App\Actions\Resize as BaseResize;
use App\Models\News;
use Illuminate\Support\Facades\Storage;

class Resize
{
    public function __invoke(News $news): array
    {
        $return = [];

        $name = fn(string $name, string $size): string  => str_replace('.', $size . '.', $name);

        $resize = fn(string $from, string $to, int $width): bool  => app(BaseResize::class)(
            Storage::disk('marketing')->path('news/' . $from),
            Storage::disk('marketing')->path('news/' . $to),
            $width
        );

        $sm = $name($news->path_image, '_sm');
        if ($resize($news->path_image, $sm, 111)) {
            $return['path_image_sm'] = $sm;
        }

        $md = $name($news->path_image, '_md');
        if ($resize($news->path_image, $md, 709)) {
            $return['path_image_md'] = $md;
        }

        return $return;
    }
}
