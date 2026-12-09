<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'product_title',
    'product_description',
    'review_avg',
    'review_count',
    'product_price',
    'product_varian',
    'product_sizes',
    'product_picts'
])]
class Produk extends Model
{
    protected function casts(): array
    {
        return [
            'product_varian' => 'array',
            'product_sizes' => 'array',
            'product_picts' => 'array',
        ];
    }
}
