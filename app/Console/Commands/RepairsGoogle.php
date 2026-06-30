<?php

namespace App\Console\Commands;

use App\Models\Item;
use App\Models\Profile;
use Illuminate\Console\Command;
use App\Models\Repair;
use App\Services\GoogleService;

class RepairsGoogle extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'repairs:google';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Выгрузка ремонтов в Google';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $headers = ['id', '1c_id', 'serial', 'receipt_date', 'shipment_date', 'check_date', 'return_item', 'repair_type', 'repair_sum', 'paid', 'name', 'state', 'comment', 'works', 'created_at', 'updated_at', 'company_name'];
        $select = ['repairs.id', 'id_1c', 'serial', 'receipt_date', 'shipment_date', 'check_date', 'return_item', 'repair_type', 'repair_sum', 'paid', 'repairs.name as item_name', 'state_name', 'comment', 'works', 'repairs.created_at', 'repairs.updated_at', 'partners.name'];
        $repairs = Repair::select($select)
            ->leftJoin('partners', 'partners.uuid', '=', 'partner_uuid')
            ->orderByDesc('repairs.id')
            ->get()
            ->toArray();

        $repairs = array_map(fn($repair) => array_map('strval', $repair), $repairs);
        $repairs = array_map('array_values', $repairs);

        $client = new GoogleService();
        $listName = $client->getListName();
        $client->createSheet($listName);

        // собираем все листы
        $sheets = $client->getSheets();
        $lastSheetIndex = count($sheets) - 1;

        $client->setSettings();
        $client->insertRow($listName . "!A1", [$headers]);

        $numRow = 2;
        $client->insertRow($listName . "!A" . $numRow, $repairs);

        $numRow += count($repairs);
        // обнуляем массив
        $repairs = [];

        for ($i = 0; $i < $lastSheetIndex; $i++) {
            // узнаем индекс листа
            $listId = $sheets[$i]->getProperties()['sheetId'];

            $client->deleteList($listId);
        }

        $client->renameList($sheets[$lastSheetIndex]->getProperties()['sheetId'], 'Repairs');

        $spreadsheet = $client->client->spreadsheets->get($client->spreadsheetId);
        $sheetProperties = $spreadsheet->getSheets()[0]->getProperties();
        $sheetId = $sheetProperties->sheetId;

        dd('ok');










        $lastRepairDate = Repair::select('updated_at')->orderBy('updated_at', 'desc')->first()?->updated_at ?? '0000-00-00 00:00:00';

        $cursor = (new Repair)->setConnection('mysql2');
        $cursor = $cursor->newQuery()->from('profile_repairs')->where('updated_at', '>', $lastRepairDate);
        $count = $cursor->count();
        if ($count <= 0) {
            return;
        }

        $progressbar = $this->output->createProgressBar($count);
        $progressbar->start();

        // $items = $cursor->select('id_1c')->get()->pluck('id_1c')->toArray();
        // $items = Item::select('uuid', 'id_1c')->whereIn('id_1c', $items)->get()->pluck('uuid', 'id_1c')->toArray();

        $profiles = Profile::select('id', 'unp')->get()->pluck('id', 'unp')->toArray();
        foreach ($cursor->cursor() as $repair) {
            if (!$profiles[$repair->profile_unp]) {
                continue;
            }
            $model = Repair::where('id_1c', $repair->id_1c)->first() ?? new Repair;
            $model->fill($repair->toArray());
            $model->id_1c = $repair->{'1c_id'};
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
            // dd($model);
            $model->save();
            $progressbar->advance();
        }
        $progressbar->finish();
        $this->info('Ремортов синхронизировано: ' . $count);
    }
}
