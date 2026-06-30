<?php

namespace App\Actions;

use App\Jobs\LogJob;
use App\Logging\SlowLogger;

class Mail
{

    protected string $from;

    public function __construct()
    {
        $this->from = setting('email_from');
    }

    public function __invoke(string $view, array|null|string $to, string $subject, array $data = [], array $attaches = []): bool
    {
        $to = isProd() ? $to : config('settings.mail_developer');
        $to ??= setting('email_to_other');

        $result = \Illuminate\Support\Facades\Mail::send(
            $view,
            $data,
            function ($message) use ($to, $subject, $attaches) {
                $message->from($this->from, 'Alfastok');
                $message->to($to)->subject($subject);
                if (count($attaches) > 0) {
                    foreach ($attaches as $attach) {
                        $message->attach($attach);
                    }
                }
            }
        );

        $message = sprintf('View: %s%s        To: %s%s        From: %s%s        Subject: %s%s        Data: %s%s        Trace: %s:%s%s', $view, PHP_EOL, json_encode($to, JSON_UNESCAPED_UNICODE), PHP_EOL, $this->from, PHP_EOL, $subject, PHP_EOL, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), PHP_EOL, debug_backtrace()[0]['file'] ?? 'not file', debug_backtrace()[0]['line'] ?? 0, PHP_EOL);
        $logger = (new SlowLogger)->channel('mails');
        if ($result instanceof \Illuminate\Mail\SentMessage) {
            $logger->info($message);
            LogJob::dispatch($logger);
            return true;
        } else {
            $logger->error($message);
            LogJob::dispatch($logger);
            return false;
        }
    }
}
