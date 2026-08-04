<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
   protected $fillable = [
    'siswa_id',
    'nama_siswa',
    'kelas',
    'bulan',
    'tahun',
    'jumlah_bayar',
    'bukti_transfer',
    'status',
    ];
}
