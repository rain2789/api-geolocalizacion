<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsesoriaLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'asesoria_id',
        'user_id',
        'url',
        'is_teacher_only',
    ];

    protected $casts = [
        'is_teacher_only' => 'bool',
    ];

    public function asesoria()
    {
        return $this->belongsTo(Asesoria::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
