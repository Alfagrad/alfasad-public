<?php

namespace App\Console\Commands;

use App\Models\Item;
use App\Models\Profile;
use Illuminate\Console\Command;
use App\Models\Repair;

class RepairsSync extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'repairs:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Синхронизация ремонтов со старым сервером';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $lastRepairDate = Repair::select('updated_at')->orderBy('updated_at', 'desc')->first()?->updated_at ?? '0000-00-00 00:00:00';

        $cursor = (new Repair)->setConnection('mysql2');
        $cursor = $cursor->newQuery()->from('profile_repairs')->where('updated_at', '>', $lastRepairDate);
        $count = $cursor->count();
        if ($count <= 0) {
            return;
        }

        $progressbar = $this->output->createProgressBar($count);
        $progressbar->start();

        $profiles = Profile::select('id', 'unp')->get()->pluck('id', 'unp')->toArray();
        $updated = 0;
        foreach ($cursor->cursor() as $repair) {
            if (!($profiles[$repair->profile_unp] ?? false)) {
                continue;
            }
            $model = Repair::where('id_1c', $repair->{'1c_id'})->first() ?? new Repair;
            $attributes = $repair->getAttributes();
            unset($attributes['created_at']);
            unset($attributes['updated_at']);
            $model->fill($attributes);
            $model->id_1c = $repair->{'1c_id'};
            $model->state = $attributes['state'];
            $model->profile_id = $profiles[$repair->profile_unp];

            if ($model->receipt_date == '0000-00-00') {
                $model->receipt_date = null;
            }

            if ($model->shipment_date == '0000-00-00') {
                $model->shipment_date = null;
            }

            if ($model->check_date == '0000-00-00') {
                $model->check_date = null;
            }

            if ($model->state_id === '') {
                $model->state_id = 0;
            }

            if ($model->isDirty()) {
                $model->save();
                $updated++;
            }

            $progressbar->advance();
        }
        $progressbar->finish();
        $this->info('Ремортов получено: ' . $count . ' Ремортов синхронизировано: ' . $updated);
    }
}
