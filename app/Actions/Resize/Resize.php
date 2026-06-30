<?php

namespace App\Actions\Resize;

use App\Actions\FilesBase;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Log;


class Resize extends FilesBase
{
    protected array $sizes = [
        'image' => [1600, null, ''],
        'image_mid' => [null, 300, '_mid'],
        'image_sm' => [null, 70, '_sm']
    ];

    protected int $retryDelay = 2;
    protected int $maxRetries = 1;

    /**
     * ['from' => 'to']
     */
    public function resize(array $files): self
    {
        // Log::info('Метод resize начат', ['files' => $files]);

        foreach ($files as $from => $to) {
            $pathFrom = path()->input($from);
            Log::info('Проверка существования файла изображения', ['pathFrom' => $pathFrom]);

            if (!$this->checkFileWithRetry($pathFrom)) {
                return $this;
            }

            $image = Image::make($this->storage->get($pathFrom));
            // Log::info('Изображение загружено', ['pathFrom' => $pathFrom]);

            $handled = [];

            foreach ($this->sizes as $column => $size) {
                // Log::info('Обработка изображения', ['column' => $column, 'size' => $size]);

                $resizedImage = $image->resize(min($size[0], $image->width()), min($size[1], $image->height()), function ($constraint) {
                    $constraint->aspectRatio();
                });

                $fileName = $this->name($to, $size[2]);
                // Log::info('Формирование имени файла', ['fileName' => $fileName]);

                $pathTo = $this->outputPath($fileName);
                // Log::info('Формирование пути для сохранения', ['pathTo' => $pathTo]);

                $imageStream = $resizedImage->stream(); // Сохранение измененного изображения в строку
                if (!$this->storage->put($pathTo, $imageStream->__toString())) {
                    // Log::error('Ошибка при сохранении изображения', ['pathTo' => $pathTo]);
                    return $this;
                }

                $handled[$column] = $fileName;
                // Log::info('Изображение успешно сохранено', ['column' => $column, 'fileName' => $fileName]);
            }

            $this->storage->delete($pathFrom);
            // Log::info('Оригинальный файл удален', ['pathFrom' => $pathFrom]);

            $this->handled[] = $handled;
        }

        $this->status = true;
        Log::info('Метод resize завершен успешно');
        return $this;
    }

     protected function checkFileWithRetry(string $pathFrom): bool
    {
        for ($attempt = 1; $attempt <= $this->maxRetries + 1; $attempt++) {
            Log::info("Проверка файла (попытка $attempt)", ['pathFrom' => $pathFrom]);

            if ($this->storage->exists($pathFrom)) {
                if ($attempt > 1) {
                    Log::info('Файл появился после повторной проверки', ['pathFrom' => $pathFrom]);
                }
                return true;
            }

            if ($attempt <= $this->maxRetries) {
                Log::warning("Файл не существует (попытка $attempt)", [
                    'pathFrom' => $this->storage->path($pathFrom),
                    'next_attempt_in' => $this->retryDelay . 's'
                ]);
                sleep($this->retryDelay);
            }
        }

        Log::error('Файл не существует после всех попыток', [
            'pathFrom' => $this->storage->path($pathFrom),
            'max_retries' => $this->maxRetries
        ]);
        return false;
    }

    // Методы для настройки повторных попыток
    public function withRetry(int $delay = 2, int $maxRetries = 1): self
    {
        $this->retryDelay = $delay;
        $this->maxRetries = $maxRetries;
        return $this;
    }

    public function outputPath(string ...$paths): string
    {
        // Log::info('Метод outputPath вызван', ['paths' => $paths]);
        return ''; // Возвращайте реальный путь здесь
    }

    /**
     * [...['width', 'height', 'append_name']...]
     */
    public function sizes(array $sizes): self
    {
        // Log::info('Метод sizes вызван', ['sizes' => $sizes]);
        $this->sizes = $sizes;
        return $this;
    }

    public function sync(): self
    {
        // Log::info('Метод sync вызван');
        if ($this->canNotUpdate()) {
            // Log::warning('Не могу обновить. Статус или модель недействительны', ['status' => $this->status]);
            return $this;
        }

        DB::beginTransaction();
        // Log::info('Транзакция начата');

        $this->model->images()->delete();
        // Log::info('Предыдущие изображения удалены');

        $this->model->images()->createMany($this->handled);
        // Log::info('Новые изображения добавлены');

        DB::commit();
        // Log::info('Транзакция завершена успешно');

        return $this;
    }

    protected function canNotUpdate(): bool
    {
        $result = !$this->status || !$this->model?->exists;
        // Log::info('Метод canNotUpdate проверен', ['result' => $result]);
        return $result;
    }

    protected function name(string $name, string $size): string
    {
        // Log::info('Метод name вызван', ['name' => $name, 'size' => $size]);
        $name = explode('.', $name);
        $fileName = sprintf('%s%s.%s', $name[0] ?? '', $size, $name[1] ?? '');
        // Log::info('Имя файла сформировано', ['fileName' => $fileName]);
        return $fileName;
    }
}
