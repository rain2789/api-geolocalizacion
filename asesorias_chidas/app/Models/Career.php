<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
    ];

    public function students()
    {
        return $this->hasMany(StudentProfile::class);
    }

    public function asesorias()
    {
        return $this->hasMany(Asesoria::class);
    }
}
