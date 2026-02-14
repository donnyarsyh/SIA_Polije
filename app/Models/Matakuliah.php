<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    protected $table = 'matakuliah';
    
    // Sesuaikan dengan Kapital di ERD
    protected $primaryKey = 'kode_mk'; 
    public $incrementing = false; 
    protected $keyType = 'string';

    protected $fillable = [
        'kode_mk', 
        'nama_mk',
        'sks',
        // 'semester',
        'nip_dosen'
    ];

    // Berdasarkan ERD, Matakuliah terhubung ke Dosen melalui tabel Pengampu
    public function pengampu()
    {
        return $this->hasMany(Pengampu::class, 'Kode_mk', 'Kode_mk');
    }
}