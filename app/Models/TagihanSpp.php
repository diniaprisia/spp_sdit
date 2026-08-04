<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class TagihanSpp extends Model
{
    protected $table = 'tagihan_spp';

    protected $fillable = [
        'siswa_id',
        'bulan',
        'tahun',
        'jumlah',
        'status',
        'pembayaran_id',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class, 'pembayaran_id');
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'belum_bayar'         => 'Belum Bayar',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'lunas'               => 'Lunas',
            default               => $this->status,
        };
    }

    public function getFormattedJumlahAttribute()
    {
        return 'Rp ' . number_format($this->jumlah, 0, ',', '.');
    }

    // Ambil biaya SPP berdasarkan jenjang siswa
    public static function getBiayaByJenjang(string $jenjang): int
    {
        $key = match(strtoupper($jenjang)) {
            'TKIT'  => 'spp_tkit',
            'SDIT'  => 'spp_sdit',
            'SMPIT' => 'spp_smpit',
            default => 'spp_sdit',
        };

        $setting = DB::table('settings')->where('key', $key)->first();
        return $setting ? (int) $setting->value : 0;
    }

    public function details()
    {
        return $this->hasMany(TagihanDetail::class, 'tagihan_spp_id');
    }
}
