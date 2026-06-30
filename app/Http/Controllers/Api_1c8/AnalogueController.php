<?php

namespace App\Http\Controllers\Api_1c8;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\AnalogueContainer;

class AnalogueController extends BaseController
{
    public function createOrUpdate(Request $request): Response
    {
        $xml = $request->xml;

        $this->update($xml);

        return response("Аналоги обновлены");
    }

    public function sync(Request $request): Response
    {
        $xml = $request->xml;

        foreach ($xml as $container) {
            $this->update($container);
        }

        $uuids = array_column($xml, 'uuid');
        app(AnalogueContainer::class)->items()->newPivotStatement()->whereNotIn('analogue_container_uuid', $uuids)->delete();

        return response("Аналоги синхронизированы");
    }

    private function update(array $xml): AnalogueContainer
    {
        $analogueContainer = AnalogueContainer::updateOrCreate(['uuid' => $xml['uuid']], $xml);
        $items = data_get($xml, 'analogs.analog', []);
        $analogueContainer->items()->sync($items);
        return $analogueContainer;
    }
}
