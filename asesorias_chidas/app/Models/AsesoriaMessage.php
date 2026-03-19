<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsesoriaMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'asesoria_id',
        'sender_id',
        'body',
    ];

    public function asesoria()
    {
        return $this->belongsTo(Asesoria::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
