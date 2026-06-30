<?php

namespace App\Http\Controllers\Api_1c8;

use App\Models\Adaptors\V2\SegmentAdaptor;
use App\Models\Partner;
use App\Models\SegmentPartner;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SegmentPartnersController extends BaseController
{
    public function createOrUpdate(Request $request, SegmentAdaptor $adaptor, SegmentPartner $segmentPartner, Partner $partner): Response
    {
        $xml = $request->xml;
        $xml = $adaptor->__invoke($xml);

        $partners = data_get($xml, 'partners.partner.*.uuid', []);
        $existedPartners = $partner->select('uuid')->whereIn('uuid', $partners)->pluck('uuid');

        $segmentPartner = $segmentPartner->updateOrCreate(['uuid' => $xml['uuid']], $xml);
        $segmentPartner->partners()->sync($existedPartners);

        return response('Сегмент партнеров обновлен');
    }
}
