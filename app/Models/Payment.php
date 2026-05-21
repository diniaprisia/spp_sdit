<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Payment extends Model
{
    protected $fillable = [
        'student_id', 'payment_code', 'payment_type', 'total_amount',
        'bank', 'account_number', 'transfer_proof', 'sender_name',
        'transfer_date', 'notes', 'status',
        'verified_by', 'verified_at', 'rejection_reason',
    ];

    protected $casts = [
        'total_amount'  => 'decimal:2',
        'transfer_date' => 'date',
        'verified_at'   => 'datetime',
    ];

    // Bank accounts sekolah
    public static array $bankAccounts = [
        'BNI'     => ['number' => '1234567890',  'name' => 'Yayasan Juara Padang Panjang'],
        'BRI'     => ['number' => '98765432101', 'name' => 'Yayasan Juara Padang Panjang'],
        'Mandiri' => ['number' => '1122334455',  'name' => 'Yayasan Juara Padang Panjang'],
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($payment) {
            if (empty($payment->payment_code)) {
                $payment->payment_code = 'PAY-' . strtoupper(Str::random(8));
            }
        });
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function sppBills()
    {
        return $this->belongsToMany(SppBill::class, 'payment_spp_bills');
    }

    public function ekskulBills()
    {
        return $this->belongsToMany(EkskulBill::class, 'payment_ekskul_bills');
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'menunggu'     => 'Menunggu Verifikasi',
            'diverifikasi' => 'Diverifikasi',
            'ditolak'      => 'Ditolak',
            default        => $this->status,
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'menunggu'     => 'warning',
            'diverifikasi' => 'success',
            'ditolak'      => 'danger',
            default        => 'secondary',
        };
    }

    public function getFormattedAmountAttribute()
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }
}
