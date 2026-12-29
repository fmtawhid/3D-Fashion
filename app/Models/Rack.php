<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $product_id
 * @property string $name
 * @property string|null $image_one
 * @property string|null $image_two
 * @property-read Product $product
 */
#[Fillable([
    'product_id',
    'name',
    'image_one',
    'image_two',
])]
class Rack extends Model
{
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
