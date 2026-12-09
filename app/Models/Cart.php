<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['products'])]
class Cart extends Model
{
    protected function casts(): array
    {
        return ['products' => 'array'];
    }

    protected $appends = [
        'total_price',
        'items',
    ];

    public function getItemsAttribute()
    {
        $items = [];

        foreach ($this->products as $item) {
            $produk = Produk::find($item['product_id']);

            $items[] = [
                'product_id' => $item['product_id'],
                'product_qty' => $item['product_qty'],
                'title' => $produk->product_title,
                'pict' => $produk->product_picts[0] ?? null, // gambar pertama
                'price' => $produk->product_price,
            ];
        }

        return $items;
    }

    public function getTotalPriceAttribute()
    {
        $total = 0;

        foreach ($this->products as $item) {
            $produk = Produk::find($item['product_id']);
            $total += $produk->product_price * $item['product_qty'];
        }

        return $total;
    }
}
