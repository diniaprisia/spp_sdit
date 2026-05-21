<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EkskulBill extends Model
{
    protected $fillable = [
        'student_id', 'extracurricular_id', 'month', 'year',
        'amount', 'due_date', 'status',
    ];

    protected $casts = [
        'due_date' => 'date',
        'amount'   => 'decimal:2',
    ];

    public function student()
    {
        return $this->belongsToMany(Student::class, 'student_extracurriculars')
                    ->withPivot('enrolled_at', 'status')
                    ->withTimestamps();
    }

    public function extracurricular()
    {
        return $this->belongsTo(Extracurricular::class);
    }

    public function payments()
    {
        return $this->belongsToMany(Payment::class, 'payment_ekskul_bills');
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
}
