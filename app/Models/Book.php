<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'isbn',
        'published_year',
        'available',
    ];

    protected function casts(): array
    {
        return [
            'available' => 'boolean',
            'published_year' => 'integer',
        ];
    }
}
