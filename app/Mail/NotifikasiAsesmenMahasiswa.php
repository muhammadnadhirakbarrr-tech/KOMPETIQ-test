<?php

namespace App\Mail;

use App\Models\Mahasiswa;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotifikasiAsesmenMahasiswa extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Mahasiswa $mahasiswa,
        public ?string $minatTerpilih,
        public ?string $skillUtama,
        public ?string $skillTambahan = null,
        public ?string $peluangTerpilih = null,
        public ?string $tglPengisian = null
    ) {
        $this->tglPengisian = $this->tglPengisian ?? now()->translatedFormat('l, d F Y');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Konfirmasi Pengisian Asesmen Minat & Bakat — KOMPETIQ Politala',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.notifikasi_asesmen',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
