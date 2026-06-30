<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;

class Review extends BaseMarketing
{

    protected $fillable = ['title', 'alias', 'description', 'content', 'path_image', 'is_active'];

    public function image(): Attribute
    {
        return Attribute::make(fn () => $this->marketingBuilder->storage()->url($this->marketingBuilder->reviews($this->path_image)));
    }
}
