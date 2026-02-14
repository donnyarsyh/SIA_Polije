<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal_akademik';

    // Pastikan ini sesuai dengan kolom 'id' di migrasi Anda
    protected $primaryKey = 'id'; 
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'hari', 
        'kode_mk', 
        'id_ruang', 
        'id_gol'
    ];

    public function matakuliah() {
        return $this->belongsTo(Matakuliah::class, 'kode_mk', 'kode_mk');
    }

    public function ruang() {
        return $this->belongsTo(Ruang::class, 'id_ruang', 'id_ruang');
    }

    public function golongan() {
        return $this->belongsTo(Golongan::class, 'id_gol', 'id_gol');
    }
}