<?php

namespace App\Livewire;

use App\Http\Controllers\Catalogue\Queries\Catalogue;
use App\Models\Category;
use App\Repositories\CategoryRepository;
use Illuminate\Support\{Collection, Str};
use Illuminate\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class Items extends Component
{

    public string $uuidOrHandler = '';

    #[On('category-changed')]
    public function change(string $uuidOrHadler): void
    {
        // logger('category-changed');
        $this->uuidOrHandler = $uuidOrHadler;
        // logger($this->uuidOrHandler);
    }

    private function handler(): string
    {
        return Str::isUuid($this->uuidOrHandler) ? Catalogue::class : $this->uuidOrHandler;
    }

    private function find(Collection $categories, string $uuid): Category
    {
        foreach ($categories as $category) {
            if ($category->exists && $category->uuid == $uuid) {
                return $category;
            }

            if ($category->childs->isNotEmpty()) {
                $found = $this->find($category->childs, $uuid);
                if ($found && $found->exists) {
                    return $found;
                }
            }
        }

        return new Category;
    }

    #[On('agreement-updated')]
    public function render(): View
    {
        // logger('agreement-updated');
        $category = $this->find(app(CategoryRepository::class)->leftMenu(), $this->uuidOrHandler);
        if ($category->exists) {
            session()->put(['current_cat' => $category->id_1c]);
        }
        // logger('handler');
        $handler = app()->makeWith($this->handler(), compact('category'));
        $categories = $handler();
        // logger('render');
        return view('livewire.items', compact('categories'));
    }
}
