<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TagihanDetail extends Model
{
    protected $table = 'tagihan_detail';

    protected $fillable = [
        'tagihan_spp_id',
        'nama_item',
        'jumlah',
    ];

    public function tagihan()
    {
        return $this->belongsTo(TagihanSpp::class, 'tagihan_spp_id');
    }
}
