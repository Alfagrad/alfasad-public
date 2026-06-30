<?php

namespace App\View\Components\Menu;

use App\Models\Category;
use Illuminate\View\Component;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\ComponentAttributeBag;

class LeftBase extends Component
{

    public function attributesInstance(array $attributes = []): ComponentAttributeBag
    {
        return new ComponentAttributeBag($attributes);
    }

    public function linkAttributes(Category $category): array
    {
        return [
            'data-id' => $category->id_1c,
            'href' => route('catalogue.index', $category->id_1c),
            'title' => $category->name
        ];
    }

    public function linkSubAttributes(Category $category): array
    {
        return array_merge(
            $this->linkAttributes($category),
            [
                'class' => 'p-xs left:p-sm color-main-invert hover block text-inherit mb-2',
            ]
        );
    }

    public function hasChilds(Category $category): bool
    {
        return $category->relationLoaded('childrenWithItems') && $category->childrenWithItems->count() > 0;
    }

    public function render(): View|Closure|string
    {
        return view('components.menu.left-pc');
    }
}
