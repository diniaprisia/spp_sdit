<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'nis', 'name', 'class_id', 'parent_name', 'phone', 'email', 'status',
    ];

    public function studentClass()
    {
        return $this->belongsTo(StudentClass::class, 'class_id');
    }

    public function extracurriculars()
    {
        return $this->belongsToMany(Extracurricular::class, 'student_extracurriculars')
            ->withPivot('enrolled_at', 'status')
            ->withTimestamps();
    }

    public function activeExtracurriculars()
    {
        return $this->extracurriculars()->wherePivot('status', 'aktif');
    }

    public function sppBills()
    {
        return $this->hasMany(SppBill::class);
    }

    public function ekskulBills()
    {
        return $this->hasMany(EkskulBill::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getUnpaidSppAttribute()
    {
        return $this->sppBills()->whereIn('status', ['belum_bayar'])->sum('amount');
    }

    public function getUnpaidEkskulAttribute()
    {
        return $this->ekskulBills()->whereIn('status', ['belum_bayar'])->sum('amount');
    }
}
