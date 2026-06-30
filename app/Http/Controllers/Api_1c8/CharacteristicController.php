<?php

namespace App\Http\Controllers\Api_1c8;

use App\Http\Controllers\Api_1c8\Traits\Delete;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

use App\Models\Characteristic;
use App\Models\Scopes\NotHiddenScope;

class CharacteristicController extends Controller
{

    use Delete;

    protected string $model = Characteristic::class;

    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function postCreateOrUpdate(Request $request, Characteristic $characteristicModel)
    {
        $characteristic = Characteristic::withoutGlobalScope(NotHiddenScope::class)
            ->where('uuid', $request->xml['uuid'])
            ->first();

        if ($characteristic) {
            $characteristic->update([
                'name' => $request->xml['name'],
            ]);
        } else {
            Characteristic::create([
                'uuid' => $request->xml['uuid'],
                'name' => $request->xml['name'],
            ]);
        }

        return response("Характеристика добавлена(обновлена) успешно (Механизм не проверялся)!");

        // получаем xml данные
        // $this->xml_data = $XMLHelper->get_xml($request);

        // // поля в XML, которые должны быть заполнены
        // $requared_fields = [
        //     'uuid',
        //     'name',
        // ];

        // // проверка на пустоту
        // if ($response = $this->valid_empty($requared_fields)) {
        //     return $response;
        // }

        // $uuid = trim($this->xml_data->uuid);

        // $result = Characteristic::updateOrCreate(['uuid' => $uuid], $this->getCharacteristicData($this->xml_data));

        // if($result) {
        //     $response = new Response("Характеристика {$uuid} добавлена(обновлена) успешно!", 200);
        // } else {
        //     $response = new Response("Ошибка! Характеристика {$uuid} НЕ добавлена! Повторите отправку!", 400);
        // }

        // return $response;
    }

    public function firstUpload(Request $request, Characteristic $characteristicModel)
    {
        $characteristics = collect($request->xml)->filter(fn(array $characteristic): bool => !empty($characteristic['uuid'] && !empty($characteristic['name'])));
        $characteristicModel->upsert($characteristics->all(), ['uuid']);
        return response("Характеристики загружены!");
    }

    // public function getCharacteristicData(mixed $characteristic): array
    // {
    //     $data = array(
    //         'uuid' => trim($characteristic->uuid),
    //         'name' => trim($characteristic->name),
    //     );
    //     return $data;
    // }
}
