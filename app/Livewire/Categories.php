<?php

namespace App\Livewire;

use App\Repositories\CategoryRepository;
use Illuminate\Support\{Collection};
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Categories extends Component
{

    public bool $prevent = false;

    #[Computed]
    public function categories(): Collection
    {
        return app(CategoryRepository::class)->leftMenu();
    }

    public function link(string $uuidOrHandler): void
    {
        $this->dispatch('category-changed', $uuidOrHandler, to: 'items');
    }

    public function render(): View
    {
        return view('livewire.categories');
    }
}
