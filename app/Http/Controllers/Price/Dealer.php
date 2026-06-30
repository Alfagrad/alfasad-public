<?php

namespace App\Http\Controllers\Price;

class Dealer extends Google
{
    protected function getSpreadSheetId(): string
    {
        return config('google_sheet.google_sheet_id_dealer');
        // Test key
        return '1UoZCG3wFQ9tJKtnZn2N_Kqjs5B8XR8hkVYscz-u5bcw';
    }
}
