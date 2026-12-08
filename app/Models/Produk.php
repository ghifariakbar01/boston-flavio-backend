<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;

//         $table->id();
//         $table->timestamps();
//         // 
//         $table->string('product_title');
//         $table->string('product_description');
//         $table->float('review_avg');
//         $table->integer('review_count');
//         $table->float('product_price');
//         $table->string('product_varian');
//         $table->integer('product_sizes');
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
// #[Hidden(['password', 'remember_token'])]
class Produk extends Model
{
    protected function casts(): array
    {
        return [
            'product_varian' => 'array',
            'product_picts' => 'array',
        ];
    }
}
