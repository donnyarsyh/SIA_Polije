<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruang extends Model
{
    protected $table = 'ruang';
    protected $primaryKey = 'id_ruang'; // Sesuai gambar ERD
    public $incrementing = false; // Karena ID ruang biasanya kode string
    protected $keyType = 'string';
    
    protected $fillable = ['id_ruang', 'nama_ruang'];
}