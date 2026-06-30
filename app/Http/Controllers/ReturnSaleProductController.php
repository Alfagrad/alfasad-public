<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Repositories\Interfaces\ReturnItemsRepositoryInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ReturnSaleProductController extends Controller
{
    public function __construct(
        private readonly ReturnItemsRepositoryInterface $saleRepository,
        Request $request
    ) {
        parent::__construct($request);
    }

    public function index(): View {
        $profileUnp = profile()->unp;
        $partners = [];
        $returnProducts = [];
        $manager = null;
        $assistant = null;

        if(app('isManager')) {
            $manager = Staff::where('email', auth()->user()->profile->email)->first();

            $manager 
                ? $assistant = Staff::where('assistant_uuid', $manager->uuid)->first()
                : null;

            if($manager != null) {
                $partners = $manager->partners()
                    ->orderBy('working_name', 'asc')
                    ->pluck('customers.working_name', 'customers.uuid')
                    ->toArray();
                    
                $staff_uuid = $manager->uuid;

                if($partners == [] && $assistant != null) {
                    $managerUuid = Staff::where('assistant_uuid', $manager->uuid)->first()->uuid;
                    
                    $partners = $manager->assistantPartners($managerUuid)
                        ->orderBy('working_name', 'asc')
                        ->pluck('customers.working_name', 'customers.uuid')
                        ->toArray();
                    $staff_uuid = Staff::where('assistant_uuid', $manager->uuid)->first()->uuid;
                }

                $returnProducts = $this->saleRepository->getManagerReturnItemsToConfirm($staff_uuid);
            }

        } else {
            $returnProducts = $profileUnp ? $this->saleRepository->returnedItemsQuery() : null;
        }
        
        return view('profile.return', ['returnProducts' => $returnProducts, 'partners' => $partners]);
    }

    public function makeReturn(): View {
        return view('profile.return-blocks.return-for-client');
    }

    public function admitReturn(): View {
        return view('profile.return-blocks.admit-return');
    }
}
