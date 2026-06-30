<?php

namespace App\Logging;

use Psr\Log\AbstractLogger;
use Psr\Log\LoggerInterface;

class SlowLogger
{

    private string $channel;
    private array $logs = [];

    public function __construct()
    {
        $this->channel(config('logging.default'));
    }

    public function log($level, string|\Stringable $message, array $context = []): void
    {
        $this->logs[] = compact('level', 'message', 'context');
    }

    public function error(string|\Stringable $message, array $context = []): self
    {
        $this->log(__function__, $message, $context);
        return $this;
    }

    public function info(string|\Stringable $message, array $context = []): self
    {
        $this->log(__function__, $message, $context);
        return $this;
    }

    public function channel(string $channel): self
    {
        $this->channel = $channel;
        return $this;
    }

    public function run(): void
    {
        foreach ($this->logs as $log) {
            logger()->channel($this->channel)->log($log['level'], $log['message'], $log['context']);
        }
    }
}
