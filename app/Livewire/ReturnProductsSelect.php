<?php

namespace App\Livewire;

use App\Models\Customer;
use App\Models\SaleProduct;
use App\Repositories\Interfaces\SaleRepositoryInterface;
use App\Repositories\Interfaces\ReturnItemsRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Illuminate\View\View;
use App\Models\Partner;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;

class ReturnProductsSelect extends Component
{

    public  $returnProducts = [];
    public $selectedSale = [];

    public $selectedSaleComment = null;

    public $uuid;

    public Collection $partners;

    public $unp;

    public string $status = 'обработана';

    private SaleRepositoryInterface $saleRepository;
    private ReturnItemsRepositoryInterface $returnItemsRepository;

    public function boot(SaleRepositoryInterface $saleRepository, ReturnItemsRepositoryInterface $returnItemsRepository): void
    {
        $this->saleRepository = $saleRepository;
        $this->returnItemsRepository = $returnItemsRepository;
    }

    public function mount(Request $request): void
    {
        $this->uuid = $request->input('partner');

        $partnerUuid = Customer::where('uuid', $this->uuid)->first()->partner;


        $this->partners = Partner::where('parent_uuid', $request->input('partner'))
            ->orWhere('uuid', $request->input('partner'))
            ->get();

        $this->returnProducts = $this->saleRepository
            ->getCustomerSaleProductsByManager($this->uuid);
        
        if(count($this->returnProducts) > 0) {
            $saleId = SaleProduct::where('id', $this->returnProducts[0]?->sale_product_id)
                ->first()
                ->sale_id;
        
            $this->unp = Sale::where('id', $saleId)
                ->first()
                ->unp_contractor;
        }
    }

    public function store()
    {
        try {
            $partnerUuid = Customer::where('uuid', $this->uuid)->first()->partner;

            $this->returnItemsRepository->createReturnSale(
                $partnerUuid, 
                $this->selectedSale, 
                $this->unp,
                $this->selectedSaleComment,
                $this->status
            );

            $this->selectedSale = [];
            session()->flash('note', 'Заявка успешно отправлена');

            return redirect()->route('profile.return');
        } catch (\Throwable $th) {
            Log::error('Не удалось отправить заявку на возврат', [
                'profile' => profile()->id,
                'error' => $th->getMessage()
            ]);

            session()->flash('note', 'Во время отправки заявки произошла ошибка');
            return redirect()->route('profile.return');
        }
    }

    public function render(): View
    {
        $clientName = $this->partners->first()->name ?? '';

        return view('livewire.return-products-select', [
            'clientName' => $clientName
        ]);
    }
}
