<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    protected $table = 'matakuliah';
    
    // Beritahu Laravel bahwa primary key-nya adalah kode_mk
    protected $primaryKey = 'kode_mk'; 

    // Beritahu Laravel bahwa primary key-nya bukan angka (integer) otomatis
    public $incrementing = false; 
    protected $keyType = 'string';

    protected $fillable = [
        'kode_mk', 
        'nama_mk',
        'sks',
        'nip_dosen'
    ];

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'nip_dosen', 'nip');
    }
}