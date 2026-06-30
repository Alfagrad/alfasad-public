<?php

namespace App\Actions;

use App\Models\Item;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SyncGuides extends FilesBase
{

    public function copy(array $guides): self
    {
        if (!$this->model) {
            return $this;
        }

        foreach ($guides as $from => $to) {
            $pathFrom = path()->input($from);
            if (!$this->storage->exists($pathFrom)) {
                return $this;
            }

            $pathTo = path()->guides($this->model->id_1c, $to);

            $this->makeDirectory->fromFile($pathTo);

            if ($this->copyFile($pathFrom, $pathTo)) {
                $this->storage->delete($pathFrom);
                $this->handled[] = ['file' => $to];
                continue;
            }

            return $this;
        }
        $this->status = true;
        return $this;
    }



    public function __invoke(Item $item, string $disk = 'ut'): void
    {
        // $this->storage = Storage::disk($disk);

        // $files = $this->storage->files(path()->input);
        // $files = array_filter($files, fn (string $file): bool => str($file)->contains(sprintf('guide_%s_', $item->id_1c)));

        // foreach ($files as $key => $file) {
        //     $from = path()->input($file);
        //     $to = path()->guides($item->id_1c, str_replace('guide_', '', $file));

        //     $this->storage->makeDirectory(path()->guides($item->id_1c));

        //     if (!$this->copy($from, $to)) {
        //         unset($files[$key]);
        //     }
        // }

        // $this->sync($item, $files);



        // $guides = $this->organize($files);

        // foreach ($items as $item) {
        //     if (empty($guides[$item->id_1c])) {
        //         continue;
        //     }

        //     // Копируем гайды отличающиеся от существующих. Еслий гайд не скопирован, то удаляем его из массива для БД
        //     $this->storage->makeDirectory(path()->guides($item->id_1c));
        //     foreach ($guides[$item->id_1c] as $from => $to) {
        //         if (!$this->copy(path()->input($from), path()->guides($item->id_1c, $to))) {
        //             unset($guides[$item->id_1c][$from]);
        //         }
        //     }

        //     // Если массив с гайдами отличается от гайдов в БД, то обновляем
        //     if ($item->guides->pluck('file')->all() !== array_values($guides[$item->id_1c])) {
        //         $this->sync($item, $guides[$item->id_1c]);
        //     }

        //     // Подгружаем новые гайды из БД и удаляем те, которых нет в БД
        //     $item->load('guides');
        //     $itemCreatedGuides = $item->guides->pluck('file')->all();
        //     $existedFiles = $this->storage->files(path()->guides($item->id_1c));
        //     foreach ($existedFiles as $existedFile) {
        //         if (!in_array(basename($existedFile), $itemCreatedGuides)) {
        //             $this->storage->delete($existedFile);
        //         }
        //     }
        // }
    }

    /**
     * Приводит к виду [Код][Cтарое название => Новое название]
     */
    // private function organize(array $files): array
    // {
    //     $guides = [];
    //     foreach ($files as $file) {
    //         $oldName = basename($file);
    //         if (!str($oldName)->startsWith('guide_')) {
    //             continue;
    //         }
    //         $newName = explode('guide_', $file)[1] ?? '';
    //         $code = explode('_', $newName)[0];
    //         $guides[$code][$oldName] = $newName;
    //     }
    //     return $guides;
    // }



    /**
     * Синхронизирует в БД
     */
    public function sync(): void
    {
        if (!$this->status) {
            return;
        }
        DB::beginTransaction();
        $this->model->guides()->delete();
        $this->model->guides()->createMany($this->handled);
        // $this->item->guides()->createMany(array_map(fn (string $guide): array => ['file' => $guide], array_values($guides)));
        DB::commit();
    }
}
