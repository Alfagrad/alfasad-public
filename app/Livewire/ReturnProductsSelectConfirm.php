<?php

namespace App\Livewire;

use App\Jobs\BitrixJobReurnProductsManagers;
use App\Models\Partner;
use App\Models\User;
use App\Models\ReturnSaleProductSelected;
use App\Repositories\Interfaces\ReturnItemsRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;

class ReturnProductsSelectConfirm extends Component
{

    public  $returnProducts = [];
    public $selectedSale = [];

    public $selectedSaleComment = '';
    public $selectedPartner;

    public string $status = 'не обработана';

    public Collection $partners;

    private ReturnItemsRepositoryInterface $returnItemsRepository;

    public function boot(ReturnItemsRepositoryInterface $returnItemsRepository): void
    {
        $this->returnItemsRepository = $returnItemsRepository;
    }

    public function mount(Request $request): void
    {
        $this->partners = Partner::where('parent_uuid', $request->input('partner'))
            ->orWhere('uuid', $request->input('partner'))
            ->get();

        if(profile()->unp !== null) {
            $this->returnProducts = $this->returnItemsRepository->getReturnClientItemsToConfirm(profile()->unp);
        } else {
            $this->returnProducts = [];
        }
    }

    public function removeItem($id)
    {
        ReturnSaleProductSelected::find($id)?->delete();

        $this->dispatch('return-updated');

        $this->returnProducts = $this->returnItemsRepository->getReturnClientItemsToConfirm(profile()->unp);
    }

    public function store()
    {
        $profile = profile();

        try {
            $this->returnItemsRepository->createReturnSale(
                $profile->partner->uuid,
                $this->selectedSale,
                $profile->unp,
                $this->selectedSaleComment,
                $this->status
            );

            $idsToDelete = collect($this->selectedSale)
                ->pluck('id')
                ->filter()
                ->toArray();

            if (!empty($idsToDelete)) {
                ReturnSaleProductSelected::whereIn('id', $idsToDelete)->delete();
            }

            /** Send message to Bitrix Manager via Job */
            BitrixJobReurnProductsManagers::dispatch($profile->partner);

            $this->selectedSale = [];

            session()->flash('note', 'Заявка успешно отправлена');

            return redirect()->route('profile.return');
        } catch (\Throwable $th) {
            Log::error('Не удалось отправить заявку на возврат', [
                'profile' => $profile->id,
                'error' => $th->getMessage()
            ]);

            session()->flash('note', 'Во время отправки заявки произошла ошибка');
            return redirect()->route('profile.return');
        }
    }

    public function render(): View
    {

        return view('livewire.return-products-select-confirm');
    }
}
