<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ekskul extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_ekskul',
        'biaya',
        'deskripsi',
        'jadwal',
        'pelatih',
    ];

    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_extracurriculars', 'extracurricular_id', 'student_id')
                    ->withPivot('status')
                    ->withTimestamps();
    }
}
