<?php

namespace App\Enums;

use App\Enums\Interfaces\HasTableMetas;
use App\Models\SegmentNomenclature;
use Illuminate\Database\Eloquent\Model;

enum SegmentsNomenclature: string implements HasTableMetas
{

    case HDLine = '1450fc21-abd3-11ef-bd41-000c29350c64';
    case Liquidation = '8649e2c7-ffe8-11ef-bdbd-000c29350c64';
    case ProductOfTheYear = 'b04c58e2-bc3f-11ef-bd5b-000c29350c64';
    case Spares = 'a181f656-0f8a-11f0-bdd3-000c29350c64';
    case Battery = '5fa12883-7c39-11f0-be6b-000c29350c64';
    case CoreShield = '3df9ca87-13b9-11f1-87cc-005056988a54';

    public function model(): ?Model
    {
        return SegmentNomenclature::whereUuid($this->value)->first();
    }

    public static function foreignPivotField(): string
    {
        return 'segment_nomenclature_uuid';
    }

    public static function pivotField(): string
    {
        return 'segment_nomenclature_uuid';
    }

    public static function pivotTable(): string
    {
        return 'item_segment_nomenclature';
    }
}
