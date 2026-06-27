<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemasukanKas extends Model
{
    use HasFactory;

    protected $table = 'pemasukan_kas';
    protected $primaryKey = 'pemasukan_kas_id';
    protected $fillable = [
        'bayar_kas_id',
        'jenis_pemasukan',
        'jumlah_pemasukan',
        'tanggal_pemasukan',
    ];
}
