<?php

namespace App\Console\Commands;

use App\Actions\Reviews\Resize;
use App\Models\Review;
use Illuminate\Console\Command;

class ReviewsImagesResize extends Command
{
    protected $signature = 'app:reviews-images-resize';

    protected $description = 'Resize review images and move originals to the correct directory';

    public function handle()
    {
        $reviews = Review::get();

        foreach ($reviews as $review) {
            $names = app(Resize::class)($review);

            $review->fill($names);
            $review->save();
        }

        $this->info('Resized');
    }
}
