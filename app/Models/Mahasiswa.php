<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'nim'; // Sesuai ERD Anda
    public $incrementing = false;
    protected $keyType = 'string';

    // TAMBAHKAN INI: Agar data bisa masuk saat registrasi
    protected $fillable = [
        'nim', 
        'nama', 
        'alamat', 
        'nohp', 
        'semester', 
        'id_gol'
    ];

    public function user() {
        return $this->belongsTo(User::class, 'nim', 'nim');
    }
}