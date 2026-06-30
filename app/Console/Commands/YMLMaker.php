<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\MakePriceController;
use App\Http\Controllers\Price\PermanentYml;
use App\Http\Controllers\Price\Yml;
use Illuminate\Support\Facades\Storage;

class YMLMaker extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'yml:make';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Генерация файла YML';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        app(PermanentYml::class)->download();
    }
}
