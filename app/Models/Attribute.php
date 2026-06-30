<?php

namespace App\Models;


class Attribute extends AdditionalItemData
{

    public function getIsHide(): self
    {
        return $this->select('id')->where(['slug' => 'is_hide'])->first();
    }
}
