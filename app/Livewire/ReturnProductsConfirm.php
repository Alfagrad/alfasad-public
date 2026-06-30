<?php

namespace App\Livewire;

use App\Events\ReturnItemsProcessed;
use App\Models\ReturnSalesProduct;
use App\Models\ReturnSale;
use App\Models\Staff;
use Illuminate\Support\Facades\Log;
use Livewire\Component;


class ReturnProductsConfirm extends Component
{
    public $selectedSale = [];
    public $staff_uuid = null;
    public $returnProduct;

    public function mount(): void
    {
        if(app('isManager')) {
            $manager = Staff::where('email', auth()->user()->profile->email)->first();

            if($manager != null && $manager->assistant_uuid !== null) {
                $this->staff_uuid = $manager->uuid;
            } else {
                $this->staff_uuid = Staff::where('assistant_uuid', $manager->uuid)->first()->uuid;
            }
        }
    }

    public function store()
    {
        $profile = profile();
        $returnRequests = [];
        
        foreach ($this->selectedSale as $item) {
            if($item['status'] === 'Обрабатывается' && $item['return_sale_product_amount'] > 0) {
                $returnRequests[] = $item;
            }
        }
        
        $result = [];
        
        foreach ($returnRequests as $item) {
            $item['comment'] = $this->returnProduct->comment;
            $id = $item['return_sale_id'];
            
            unset($item['return_sale_id']);
            
            $result[$id][] = $item;
        }
        
        try {
            ReturnSalesProduct::upsert($this->selectedSale, 'id');
            ReturnSale::where('id', $this->selectedSale[0]['return_sale_id'])->update([
                'status' => 'обработана',
            ]);

            $this->selectedSale = [];
            session()->flash('note', 'Заявка обработана успешно');

            if(count($result) > 0) {
                event(new ReturnItemsProcessed($result, $profile));
            }

            return redirect()->route('profile.return');
        } catch (\Throwable $th) {
            Log::error('Не удалось обработать заявку на возврат', [
                'profile' => $profile->id,
                'error' => $th->getMessage()
            ]);

            session()->flash('note', 'Во время обработки заявки произошла ошибка');
            return redirect()->route('profile.return');
        }
    }

    public function render()
    {
        return view('livewire.return-products-confirm');
    }
}
