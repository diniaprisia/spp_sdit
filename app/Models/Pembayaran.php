<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
   protected $fillable = [
    'nama_siswa',
    'kelas',
    'bulan',
    'jumlah_bayar',
    'bukti_transfer',
         'status'];
}
