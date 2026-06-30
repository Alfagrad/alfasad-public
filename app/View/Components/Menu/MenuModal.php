<?php

namespace App\View\Components\Menu;

use App\Models\Category;
use Closure;
use Illuminate\Contracts\View\View;

class MenuModal extends LeftBase
{
    public function __construct() {
    }

    public function isActive(Category $category): bool
    {
        $categoryId = request()->route()->id ?? session('last_category', 7024);
        return $category->id_1c  == $categoryId;
    }

    public function isActiveOrHasActiveChild(Category $category): bool
    {
        // Проверяем текущую категорию
        if ($this->isActive($category)) {
            return true;
        }
        
        // Рекурсивно проверяем всех потомков
        return $this->hasActiveDescendant($category);
    }

     private function hasActiveDescendant(Category $category): bool
    {
        foreach ($category->childs as $child) {
            if ($this->isActive($child) || $this->hasActiveDescendant($child)) {
                return true;
            }
        }
        
        return false;
    }

    public function render(): View|Closure|string
    {
        return view('components.menu.menu-modal');
    }

    public function linkSubAttributes(Category $category): array
    {
        return array_merge(
            $this->linkAttributes($category),
            [
                'class' => 'subcategory-link',
            ]
        );
    }
}
