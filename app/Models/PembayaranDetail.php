<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranDetail extends Model
{
    protected $table = 'pembayaran_detail';

    protected $fillable = [
        'pembayaran_id',
        'jenis',
        'tagihan_detail_id',
        'nama_item',
        'jumlah',
    ];

    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class, 'pembayaran_id');
    }
}
