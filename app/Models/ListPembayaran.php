<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListPembayaran extends Model
{
    use HasFactory;

    protected $primaryKey = 'list_pembayaran_id';

    protected $fillable = [
        'user_id',
        'jumlah_bayar',
        'status',
        'tanggal_bayar',
        'minggu',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
