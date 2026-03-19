<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Geocalizacion extends Model
{
    protected $table = 'geolocations';

    protected $fillable = [
        'name',
        'description',
        'latitude',
        'longitude',
        'recorded_at',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'recorded_at' => 'datetime',
    ];
}
