<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    // Nama tabel jika berbeda dengan jamak (plural)
    protected $table = 'matakuliah';

    // Kolom yang boleh diisi massal
    protected $fillable = [
        'nama_mk',
        'sks',
        'nip_dosen'
    ];

    // Definisi Relasi ke Dosen
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'nip_dosen', 'nip');
    }
}