<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlipGajiDetail extends Model
{
    protected $table = 'slip_gaji_detail';

    protected $fillable = [
        'id_slip_gaji',
        'id_komponen_gaji',
        'nama_komponen',
        'nominal',
    ];

    public function slipGaji()
    {
        return $this->belongsTo(SlipGaji::class, 'id_slip_gaji');
    }
}
