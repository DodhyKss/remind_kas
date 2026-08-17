<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotifikasiMail extends Mailable
{
    use Queueable, SerializesModels;

    public $jenisNotif;
    public $isiNotif;
    public $tanggalNotif;

    public function __construct($jenisNotif, $isiNotif, $tanggalNotif)
    {
        $this->jenisNotif = $jenisNotif;
        $this->isiNotif = $isiNotif;
        $this->tanggalNotif = $tanggalNotif;
    }

    public function envelope()
    {
        return new Envelope(
            subject: 'Notifikasi Kelas - ' . $this->jenisNotif,
        );
    }

    public function content()
    {
        return new Content(
            view: 'emails.notifikasi',
        );
    }

    public function attachments()
    {
        return [];
    }
}
