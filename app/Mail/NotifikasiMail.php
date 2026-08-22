<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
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

    public function build()
    {
        return $this->subject('Notifikasi Kelas - ' . $this->jenisNotif)
                    ->view('emails.notifikasi');
    }
}
