<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\SppBill;
use App\Models\EkskulBill;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class WaliPaymentController extends Controller
{
    // Ambil siswa milik wali murid ini (bisa lebih dari 1 anak)
    private function getStudents()
    {
        return Student::where('email', auth()->user()->email)
            ->orWhere('phone', auth()->user()->phone ?? '')
            ->where('status', 'aktif')
            ->get();
    }

    public function dashboard()
    {
        $students = $this->getStudents();

        $data = $students->map(function ($student) {
            return [
                'student'       => $student->load('studentClass'),
                'unpaid_spp'    => SppBill::where('student_id', $student->id)
                                    ->where('status', 'belum_bayar')->get(),
                'unpaid_ekskul' => EkskulBill::where('student_id', $student->id)
                                    ->where('status', 'belum_bayar')
                                    ->with('extracurricular')->get(),
                'payments'      => Payment::where('student_id', $student->id)
                                    ->latest()->take(5)->get(),
            ];
        });

        return view('wali.dashboard', compact('data'));
    }

    public function createPayment(Request $request, Student $student)
    {
        // Pastikan siswa ini milik wali yang login
        $myStudents = $this->getStudents()->pluck('id');
        if (!$myStudents->contains($student->id)) {
            abort(403);
        }

        $unpaidSpp    = SppBill::where('student_id', $student->id)
                            ->where('status', 'belum_bayar')->get();
        $unpaidEkskul = EkskulBill::where('student_id', $student->id)
                            ->where('status', 'belum_bayar')
                            ->with('extracurricular')->get();

        $bankAccounts = Payment::$bankAccounts;

        return view('wali.payment.create', compact('student', 'unpaidSpp', 'unpaidEkskul', 'bankAccounts'));
    }

    public function storePayment(Request $request, Student $student)
    {
        $myStudents = $this->getStudents()->pluck('id');
        if (!$myStudents->contains($student->id)) {
            abort(403);
        }

        $request->validate([
            'spp_bill_ids'   => 'nullable|array',
            'spp_bill_ids.*' => 'exists:spp_bills,id',
            'ekskul_bill_ids'   => 'nullable|array',
            'ekskul_bill_ids.*' => 'exists:ekskul_bills,id',
            'bank'           => 'required|in:BNI,BRI,Mandiri',
            'transfer_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'sender_name'    => 'required|string|max:100',
            'transfer_date'  => 'required|date|before_or_equal:today',
            'notes'          => 'nullable|string|max:500',
        ], [
            'transfer_proof.required' => 'Bukti transfer wajib diupload.',
            'transfer_proof.image'    => 'File harus berupa gambar.',
            'transfer_proof.max'      => 'Ukuran file maksimal 2MB.',
            'sender_name.required'    => 'Nama pengirim wajib diisi.',
            'transfer_date.required'  => 'Tanggal transfer wajib diisi.',
        ]);

        if (empty($request->spp_bill_ids) && empty($request->ekskul_bill_ids)) {
            return back()->with('error', 'Pilih minimal satu tagihan yang akan dibayar.');
        }

        DB::transaction(function () use ($request, $student) {
            // Hitung total tagihan yang dipilih
            $totalSpp    = 0;
            $totalEkskul = 0;

            if (!empty($request->spp_bill_ids)) {
                $totalSpp = SppBill::whereIn('id', $request->spp_bill_ids)
                    ->where('student_id', $student->id)
                    ->where('status', 'belum_bayar')
                    ->sum('amount');
            }

            if (!empty($request->ekskul_bill_ids)) {
                $totalEkskul = EkskulBill::whereIn('id', $request->ekskul_bill_ids)
                    ->where('student_id', $student->id)
                    ->where('status', 'belum_bayar')
                    ->sum('amount');
            }

            // Tentukan jenis pembayaran
            $type = 'gabungan';
            if (!empty($request->spp_bill_ids) && empty($request->ekskul_bill_ids)) {
                $type = 'spp';
            } elseif (empty($request->spp_bill_ids) && !empty($request->ekskul_bill_ids)) {
                $type = 'ekskul';
            }

            // Upload bukti transfer
            $proofPath = $request->file('transfer_proof')->store('bukti-transfer', 'public');

            // Buat record pembayaran
            $payment = Payment::create([
                'student_id'     => $student->id,
                'payment_type'   => $type,
                'total_amount'   => $totalSpp + $totalEkskul,
                'bank'           => $request->bank,
                'account_number' => Payment::$bankAccounts[$request->bank]['number'],
                'transfer_proof' => $proofPath,
                'sender_name'    => $request->sender_name,
                'transfer_date'  => $request->transfer_date,
                'notes'          => $request->notes,
                'status'         => 'menunggu',
            ]);

            // Hubungkan tagihan ke pembayaran & ubah status jadi menunggu_verifikasi
            if (!empty($request->spp_bill_ids)) {
                $payment->sppBills()->attach($request->spp_bill_ids);
                SppBill::whereIn('id', $request->spp_bill_ids)
                    ->update(['status' => 'menunggu_verifikasi']);
            }

            if (!empty($request->ekskul_bill_ids)) {
                $payment->ekskulBills()->attach($request->ekskul_bill_ids);
                EkskulBill::whereIn('id', $request->ekskul_bill_ids)
                    ->update(['status' => 'menunggu_verifikasi']);
            }
        });

        return redirect()
            ->route('wali.dashboard')
            ->with('success', 'Bukti transfer berhasil dikirim! Menunggu verifikasi dari admin.');
    }

    public function paymentHistory(Student $student)
    {
        $myStudents = $this->getStudents()->pluck('id');
        if (!$myStudents->contains($student->id)) {
            abort(403);
        }

        $payments = Payment::where('student_id', $student->id)
            ->with(['sppBills', 'ekskulBills.extracurricular'])
            ->latest()
            ->paginate(10);

        return view('wali.payment.history', compact('student', 'payments'));
    }
}
