<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SlipGaji extends Model
{
    use SoftDeletes;

    protected $table = 'slip_gaji';

    protected $fillable = [
        'nama_pegawai',
        'jabatan',
        'unit',
        'no_rekening',
        'id_pegawai',
        'bulan',
        'tahun',
        'gaji_pokok',
        'total_pendapatan',
        'total_potongan',
        'gaji_bersih',
    ];

    public function details()
    {
        return $this->hasMany(SlipGajiDetail::class, 'id_slip_gaji');
    }
}
