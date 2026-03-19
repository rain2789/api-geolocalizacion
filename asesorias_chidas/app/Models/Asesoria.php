<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asesoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'teacher_id',
        'career_id',
        'topic',
        'status',
        'scheduled_date',
        'scheduled_time',
        'geo_label',
        'geo_lat',
        'geo_lng',
        'student_notes',
        'teacher_notes',
        'streaming_link',
        'teacher_links',
    ];

    protected $casts = [
        'teacher_links' => 'array',
        'scheduled_date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function career()
    {
        return $this->belongsTo(Career::class);
    }

    public function files()
    {
        return $this->hasMany(AsesoriaFile::class);
    }

    public function links()
    {
        return $this->hasMany(AsesoriaLink::class);
    }

    public function comments()
    {
        return $this->hasMany(AsesoriaComment::class);
    }

    public function evidences()
    {
        return $this->hasMany(AsesoriaEvidence::class);
    }

    public function messages()
    {
        return $this->hasMany(AsesoriaMessage::class)->orderBy('created_at');
    }
}
