<?php

namespace App\Livewire;

use App\Enums\Agreements as EnumsAgreements;
use App\Models\Agreement;
use App\Repositories\AgreementRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Features\SupportRedirects\Redirector;

class Agreements extends Component
{

    #[Validate('required|uuid|exists:agreements,uuid')]
    public string $uuid = '';

    private string $event = 'agreement-updated';

    public string $title = 'Выберите соглашение:';

    public string $route;

    public function mount(): void
    {
        $this->route = request()->route()->getName();

        $this->uuid = profile()->agreement_uuid ?? '';
        if (!$this->uuid) {
            $this->addError('uuid', 'Выберите соглашение');
        }

        // Закомментировано, т.к. при инициализации идет дополнительный запрос к серверу от items.js
        // $this->dispatch($this->event, $this->uuid);
    }

    #[Computed]
    public function agreements(): Collection
    {
        $profile = profile();

        $agreements = match (true) {
            $profile->role->isClient() => $profile->agreements->sortBy('name', SORT_NATURAL),
            $profile->role->isClientService() => AgreementRepository::get(EnumsAgreements::clientService()),
            $profile->role->isService() => AgreementRepository::get(EnumsAgreements::service()),
            default => collect(),
        };

        return $agreements;
    }

    public function updatedUuid(): null | Redirector | RedirectResponse
    {
        $validated = $this->validate();
        $updated = profile()->update(['agreement_uuid' => $validated['uuid']]);
        if (!$updated) {
            $this->dispatch('messages-error', 'Произошла ошибка при обновлении сохранения');
            return null;
        }
        $this->dispatch('messages-success', 'Соглашение успешно сохранено');
        $this->dispatch($this->event, $this->uuid, Agreement::whereUuid($this->uuid)->first());

        return $this->route == 'cart.index'
            ? redirect()->route('cart.index')
            : null;
    }

    #[On('partner-segment-selected')]
    public function render(): View
    {
        return view('livewire.agreements');
    }
}
