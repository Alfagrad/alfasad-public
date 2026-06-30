<?php

namespace App\Logging;

use Illuminate\Support\Facades\Log;

use Carbon\Carbon;

class UtFileLogger extends FileLogger
{
    protected string $folder = '';

    public function disk(): string
    {
        return 'storage';
    }

    // Теперь метод folder() возвращает строку с путем
    public function folder(string $folder = ''): self
    {
        $this->folder = sprintf('logs_ut/requests/%s/%s', Carbon::now()->toDateString(), $folder);
        return $this;
    }

    // Геттер для получения папки
    public function getFolder(): string
    {
        return $this->folder;
    }

    public function file(): string
    {
        return Carbon::now()->format('Y-m-d H:i:s.v');
    }

    public function save(string $content): void
    {
        $folderPath = $this->getFolder(); // Получаем папку, например, 'response'

        $path = storage_path("/{$folderPath}"); // Папка 'response' внутри 'logs_ut'

        $logsPath = storage_path('logs_ut'); // Путь к logs_ut
        if (!is_dir($logsPath)) {
            Log::debug('📂 Папка logs_ut не существует, создаем...');
            mkdir($logsPath, 0775, true);
            Log::debug('📂 Папка logs_ut создана');
        }

        if (!is_dir($path)) {
            Log::debug('📂 Папка response не существует, создаем...');
            if (mkdir($path, 0775, true)) {
                Log::debug('📂 Папка response успешно создана');
            } else {
                Log::error("📂 Не удалось создать папку: {$path}");
            }
        } else {
            Log::debug('📂 Папка response существует');
        }
        file_put_contents("{$path}/{$this->file()}.xml", $content);
    }
}
