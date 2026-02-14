<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    // Gunakan Huruf Kapital sesuai ERD
    protected $primaryKey = 'nim'; 
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nim', 
        'nama', 
        'alamat', 
        'nohp', 
        'semester', 
        'id_Gol'
    ];

    public function user() {
        return $this->belongsTo(User::class, 'nim', 'nim');
    }

    public function golongan()
    {
        return $this->belongsTo(Golongan::class, 'id_Gol', 'id_Gol');
    }

    public function presensi()
    {
        return $this->hasMany(PresensiAkademik::class, 'nim', 'nim');
    }
}