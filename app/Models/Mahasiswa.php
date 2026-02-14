<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    // Tambahkan baris ini untuk menentukan nama tabel secara manual
    protected $table = 'mahasiswa';

    // Karena kamu menggunakan NIM sebagai Primary Key (bukan ID)
    protected $primaryKey = 'nim';
    
    // Beritahu Laravel bahwa Primary Key kamu bukan angka otomatis (AI)
    public $incrementing = false;

    // Tentukan tipe data Primary Key kamu (string)
    protected $keyType = 'string';

    protected $fillable = ['nim', 'nama', 'alamat', 'nohp', 'semester', 'id_gol'];
}