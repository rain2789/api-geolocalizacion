<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'name',
        'description',
        'order',
        'price',
        'active',
        'available_from',
        'available_until',
        'image',
    ];

    protected $casts = [
        'active' => 'boolean',
        'available_from' => 'date',
        'available_until' => 'string',
        'price' => 'decimal:2',
    ];

}











