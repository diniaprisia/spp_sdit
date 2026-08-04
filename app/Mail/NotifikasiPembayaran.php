<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;

class NotifikasiPembayaran extends Mailable
{
    use Queueable, SerializesModels;

    public array $data;

    public function __construct($pembayaran, $siswa, $tagihan)
    {
        $this->data = [
            'nama_siswa'     => $siswa->nama,
            'jenjang'        => $siswa->jenjang,
            'kelas'          => $siswa->kelas,
            'bulan'          => $tagihan->bulan . ' ' . $tagihan->tahun,
            'nama_wali'      => Auth::user()->name ?? '-',
            'waktu'          => now()->format('d M Y, H:i'),
            'jumlah'         => $pembayaran->jumlah_bayar,
            'url_verifikasi' => url('/admin/verifikasi'),
        ];
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🔔 Konfirmasi Pembayaran SPP - ' . $this->data['nama_siswa'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.notifikasi_pembayaran',
        );
    }
}
