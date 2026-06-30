<?php

namespace App\View\Components\Menu;

use App\Models\Category;
use Closure;
use Illuminate\Contracts\View\View;

class FullMenu extends LeftBase
{
    public function __construct() {
    }

    public function linkAttributes(Category $category): array
    {
        return [
            'data-id' => $category->id_1c,
            'href' => route('catalogue.products', $category->id_1c),
            'title' => $category->name
        ];
    }

    public function render(): View|Closure|string
    {
        return view('components.menu.full-menu');
    }
}
