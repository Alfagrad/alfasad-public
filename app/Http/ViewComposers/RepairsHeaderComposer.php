<?php

namespace App\Http\ViewComposers;

use Illuminate\View\View;

use App\Models\Repair;
use Illuminate\Support\Facades\Auth;


class RepairsHeaderComposer
{
    public function compose(View $view)
    {
        if (Auth::check()) {
            $partner = Auth::user()->profile->partner;

            if ($partner) {
                $partnerUuids = $partner->partners()
                    ->pluck('uuid')
                    ->push($partner->uuid)
                    ->push($partner->parent_uuid)
                    ->toArray();
            } else {
                $partnerUuids = [];
            }
            
            $data = [];
            $data['repairsCount'] = Repair::whereIn('partner_uuid', $partnerUuids)
                ->count();
            

            $data['repairsCountInWork'] = Repair::whereIn('partner_uuid', $partnerUuids)
                ->whereIn('state', [1, 2, 3, 4, 5, 6])
                ->count();
            
            $data['repairsCountReady'] = Repair::whereIn('partner_uuid', $partnerUuids)
                ->where('state', 7)
                ->count();
            
            return $view->with($data);
        }
    }
}
