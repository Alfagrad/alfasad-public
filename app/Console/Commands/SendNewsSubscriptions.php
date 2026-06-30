<?php

namespace App\Console\Commands;

use App\Mail\NewsSubscriptionMail;
use App\Models\News;
use App\Models\Profile;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendNewsSubscriptions extends Command
{


    protected $signature = 'send:news-subscriptions';
    protected $description = 'Send news subscription emails to users based on their selected subscriptions.';

    public function handle(): void
    {
        $profiles = Profile::availableForPrice('news')->get();

        $news = News::where('created_at', '>=', now()->subWeeks(2))
            ->latest()
            ->get();

        if ($news->isEmpty()) {
            $this->info('No new news found. Skipping mailing.');
            logger()->channel('subscriptions')->info('No new news found. Mailing skipped.');
            return;
        }

        logger()->channel('subscriptions')->info('Total for news: ' . $profiles->count());

        $chunked = $profiles->chunk(10);

        $progressbar = $this->output->createProgressBar($chunked->count());

        $progressbar->start();

        $i = 0;
        foreach ($chunked as $chunk) {
            foreach ($chunk as $profile) {
                // Пропускаем email'ы с доменом tut.by
                if (str_ends_with($profile->email, '@tut.by')) {
                    logger()->channel('subscriptions')->warning('Skipped tut.by email: ' . $profile->email);
                    continue;
                }
                
                if ($profile->subscribe->news && filter_var($profile->email, FILTER_VALIDATE_EMAIL)) {
                    logger()->channel('subscriptions')->info($i++ . '. ' . $profile->email);
                    Mail::to($profile->email)->send(new NewsSubscriptionMail($profile, $news));
                    sleep(2);
                }
            }
            
            sleep(60);
            $progressbar->advance();
        }

        $progressbar->finish();

        $this->info('Weekly news emails sent successfully!');
    }
}
