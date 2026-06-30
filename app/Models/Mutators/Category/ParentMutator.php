<?php

namespace App\Models\Mutators\Category;

use App\Enums\Categories;
use App\Models\Category;

class ParentMutator
{

    public function __construct(private Category $category) {}

    public function isSpare(): bool
    {
        $isSpare = false;

        $category = $this->category;

        while ($category) {
            if (in_array($category->uuid, config('ut.categories_spares'))) {
                $isSpare = true;
                break;
            }
            $category = $category->parents;
        }

        return $isSpare;
    }

    public function isHide(): bool
    {
        $isHide = false;

        $category = $this->category;

        while ($category) {
            if ($category->is_hide) {
                $isHide = true;
                break;
            }
            $category = $category->parents;
        }

        return $isHide;
    }

    public function isWork(): bool
    {
        $isWork = false;
        $uuid = Categories::Works->value;

        $category = $this->category;

        while ($category) {
            if ($category->uuid == $uuid) {
                $isWork = true;
                break;
            }
            $category = $category->parents;
        }

        return $isWork;
    }
}
