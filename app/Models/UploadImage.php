<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'file_image',
])]
class UploadImage extends Model
{
    protected function casts(): array
    {
        return [
            'file_image' => 'array',
        ];
    }
}
