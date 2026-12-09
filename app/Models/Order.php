<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'transaction_id',
    'order_id',
    'payment_status',
    'payment_method',
    'amount',
    'va_number',
    'payment_instructions',
    'expired_at',
])]
class Order extends Model
{
    protected $table = 'order';

    protected function casts(): array
    {
        return [
            'payment_instructions' => 'array',
        ];
    }
}
