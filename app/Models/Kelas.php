<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $primaryKey = 'kelas_id';

    protected $fillable = ['nama_kelas'];

    public function siswa()
    {
        return $this->hasMany(\App\Models\User::class, 'kelas_id');
    }
}
