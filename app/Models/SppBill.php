<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SppBill extends Model
{
    protected $fillable = [
        'student_id', 'month', 'year', 'amount', 'due_date', 'status',
    ];

    protected $casts = [
        'due_date' => 'date',
        'amount'   => 'decimal:2',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function payments()
    {
        return $this->belongsToMany(Payment::class, 'payment_spp_bills');
    }

    public function getMonthNameAttribute()
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        return $months[$this->month] ?? '';
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'belum_bayar'          => 'Belum Bayar',
            'menunggu_verifikasi'  => 'Menunggu Verifikasi',
            'lunas'                => 'Lunas',
            default                => $this->status,
        };
    }
}
