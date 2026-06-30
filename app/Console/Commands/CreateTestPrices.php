<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Item;
use App\Models\PriceType;

class CreateTestPrices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:prices {id_1c?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Создание тестовых цен';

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
        $item = Item::w($this->argument('id_1c') ?? 19493)->first();
        $types = PriceType::all();
        foreach ($types as $type) {
            $item->price_types()->attach($type->uuid, ['value' => rand(10, 100)]);
        }
    }
}
