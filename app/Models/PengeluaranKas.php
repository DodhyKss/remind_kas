<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengeluaranKas extends Model
{
    use HasFactory;

    protected $table = 'pengeluaran_kas';
    protected $primaryKey = 'pengeluaran_kas_id';
    protected $fillable = [
        'jenis_pengeluaran',
        'jumlah_pengeluaran',
        'tanggal_pengeluaran',
    ];
}
