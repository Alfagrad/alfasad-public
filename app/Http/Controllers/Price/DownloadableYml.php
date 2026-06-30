<?php

namespace App\Http\Controllers\Price;

use Generator;
use Illuminate\Support\Collection;

class DownloadableYml extends Yml
{

    public function download(array|null|Collection|Generator $items = null): void
    {
        $items = $items ?? $this->items();

        $price = $this->generate($items);

        $file = $this->createFile($price, sprintf("storage/temp/Alfastok_%s.yml", date('d_m_Y')));

        // скачиваем
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=' . basename($file));
        header('Content-Transfer-Encoding: binary');
        header('Content-Length: ' . filesize($file));
        readfile($file);

        // удаляем
        unlink($file);
    }
}
