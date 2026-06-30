<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CleanOldLogs extends Command
{
    protected $signature = 'clean:old-logs';
    protected $description = 'Deletes logs older than 10 days';

    public function handle(): void
    {
        $basePath = '../alfastok_private/storage/logs_ut/requests';
        $dateThreshold = now()->subDays(10)->format('Y-m-d');

        if (!is_dir($basePath)) {
            $this->error("❌ Ошибка: Папка '$basePath' не найдена!");
            return;
        }

        $folders = scandir($basePath);

        foreach ($folders as $folder) {
            if ($folder === '.' || $folder === '..') continue;

            $folderPath = "$basePath/$folder";

            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $folder) && $folder < $dateThreshold) {
                exec("rm -rf $folderPath", $output, $status);

                if ($status === 0) {
                    $this->info("Удалена папка: $folderPath");
                } else {
                    $this->error("Ошибка при удалении $folderPath: " . implode("\n", $output));
                }
            }
        }

        $this->info("✅ Очистка завершена!");
    }
}
