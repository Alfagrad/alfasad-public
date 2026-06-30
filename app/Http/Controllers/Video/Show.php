<?php

namespace App\Http\Controllers\Video;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;

class Show extends Controller
{

    public function __invoke(int $barcode, Item $item): RedirectResponse
    {
        $item = $item->where('barcode', $barcode)->first();

        return redirect(
            $item && ($video = $item->getAttributes()['video'] ?? null)
                ? $video
                : 'https://www.youtube.com/channel/UCfknEny_iCcCkTVyNqhvDXA/videos'
        );
    }
}
