<?php

namespace App\Actions\Reviews;

use App\Actions\Resize as BaseResize;
use App\Models\Review;
use Illuminate\Support\Facades\Storage;

class Resize
{
    public function __invoke(Review $review): array
    {
        $return = [];

        $originalPath = 'reviews/Originals/' . $review->path_image;
        $sourcePath = 'reviews/' . $review->path_image;

        if (!Storage::disk('marketing')->exists($originalPath)) {
            Storage::disk('marketing')->move($sourcePath, $originalPath);
        }

        $resize = fn(string $from, string $to, int $width): bool => app(BaseResize::class)(
            Storage::disk('marketing')->path('reviews/Originals/' . $from),
            Storage::disk('marketing')->path('reviews/' . $to),
            $width
        );

        $sm = $review->path_image;

        if ($resize($review->path_image, $sm, 111)) {
            $return['path_image_sm'] = $sm;
        }

        return $return;
    }
}
