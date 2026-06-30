<?php

namespace App\Console\Commands;

use App\Mail\PriceListSubscriptionMail;
use App\Models\Profile;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendPriceListSubscriptions extends Command
{
    protected $signature = 'send:price-subscriptions';
    protected $description = 'Send price subscription emails to users based on their selected subscriptions.';

    public function handle(): void
    {
        $profiles = Profile::availableForPrice('xls_weekly')->get();

        logger()->channel('subscriptions')->info('Total for price: ' . $profiles->count());

        $chunked = $profiles->chunk(10);

        $progressbar = $this->output->createProgressBar($chunked->count());

        $progressbar->start();

        $i = 1;

        foreach ($chunked as $chunk) {
            foreach ($chunk as $profile) {
                if (!$profile->subscribe->xls_weekly || !filter_var($profile->email, FILTER_VALIDATE_EMAIL)) {
                    continue;
                }

                // Пропускаем email'ы с доменом tut.by
                if (str_ends_with($profile->email, '@tut.by')) {
                    logger()->channel('subscriptions')->warning('Skipped tut.by email: ' . $profile->email);
                    continue;
                }
                
                logger()->channel('subscriptions')->info($i++ . '. ' . $profile->email);
                Mail::to($profile->email)->send(new PriceListSubscriptionMail($profile));
                sleep(2);
            }
            sleep(60);
            $progressbar->advance();
        }

        $progressbar->finish();

        $this->info('Weekly price emails sent successfully!');
    }
}
