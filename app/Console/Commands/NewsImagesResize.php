<?php

namespace App\Console\Commands;

use App\Actions\News\Resize;
use App\Models\News;
use Illuminate\Console\Command;

class NewsImagesResize extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:news-images-resize';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $news = News::get();

        foreach ($news as $new) {
            $names = app(Resize::class)($new);

            $new->fill($names);

            $new->save();
        }

        dd('Resized');
    }
}
