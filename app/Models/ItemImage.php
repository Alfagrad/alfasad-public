<?php

namespace App\Models;

use App\Models\Mutators\Item\ImageMutator;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class ItemImage extends Model
{
    protected $guarded = [];

    protected $fillable = ['item_uuid', 'image', 'image_mid', 'image_sm'];

    public function image(): Attribute
    {
        return Attribute::make(fn (?string $value, array $attributes): ImageMutator => new ImageMutator($attributes, $this));
    }
}
