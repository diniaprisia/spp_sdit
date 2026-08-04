<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'gurus';

    protected $fillable = [
        'nama',
        'nip',
        'jabatan',
        'unit',
        'jenis_kelamin',
        'no_hp',
        'alamat',
        'pendidikan_terakhir',
        'tanggal_masuk',
        'status',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
    ];
}
