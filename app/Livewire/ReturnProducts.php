<?php

namespace App\Livewire;

use App\Models\SaleProduct;
use App\Models\ReturnSaleProductSelected;
use App\Repositories\Interfaces\SaleRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\View\View;

class ReturnProducts extends Component
{
    public  $returnProducts = [];
    public $selectedSale = [];

    public int|null $count;
    private SaleRepositoryInterface $saleRepository;

    public function boot(SaleRepositoryInterface $saleRepository): void
    {
        $this->saleRepository = $saleRepository;
    }

    #[On('refreshProducts')]
    public function loadProducts(): void
    {
        $profile = profile();
        $this->returnProducts = $this->saleRepository->getProfileSaleProducts($profile);
    }
    public function mount(): void
    {
        $profile = profile();
        $this->returnProducts = $this->saleRepository->getProfileSaleProducts($profile);
    }

    public function addReturnProduct(SaleProduct $saleProduct, int|null $count): void
    {
        $this->count = $count;

        try {
            $exists = ReturnSaleProductSelected::where([
                'partner_unp' => profile()->unp,
                'sale_product_id' => $saleProduct->id,
                'profile_id' => profile()->id
            ])->exists();

            if($exists && $this->count === 0) {
                ReturnSaleProductSelected::where('sale_product_id', $saleProduct->id)->where('profile_id', profile()->id)->delete();
                $this->dispatch('messages-success', 'Товар удален из заявки на возврат');
            } else {
                ReturnSaleProductSelected::updateOrCreate([
                    'partner_unp' => profile()->unp,
                    'sale_product_id' => $saleProduct->id,
                    'profile_id' => profile()->id,
                ], [
                    'count' => $this->count
                ]);
                if(!$exists) {
                    $this->dispatch('messages-success', 'Товар добавлен в заявку на возврат');
                }
            }

            $this->loadProducts();
            $this->dispatch('return-updated');

        } catch (\Throwable $th) {
            Log::error('Не удалось добавить продукт в заявку на возврат', [
                'sale_product' => $saleProduct->id,
                'profile' => profile()->id,
                'error' => $th->getMessage()
            ]);
            $this->dispatch('messages-error', 'Произошла ошибка во время добавления товара');
        }
    }

    public function render(): View
    {
        return view('livewire.return-products');
    }
}
