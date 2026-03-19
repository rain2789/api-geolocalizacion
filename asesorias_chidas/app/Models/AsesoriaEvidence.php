<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsesoriaEvidence extends Model
{
    use HasFactory;

    protected $table = 'asesoria_evidences';

    protected $fillable = [
        'asesoria_id',
        'teacher_id',
        'file_path',
        'original_name',
        'notes',
    ];

    public function asesoria()
    {
        return $this->belongsTo(Asesoria::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
