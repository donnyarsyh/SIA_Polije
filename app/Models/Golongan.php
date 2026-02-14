<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Golongan extends Model
{
    // Nama tabel di database
    protected $table = 'golongan';

    // Primary Key bukan 'id' tapi 'id_gol'
    protected $primaryKey = 'id_gol';

    // Karena id_gol bukan angka (integer) yang otomatis bertambah
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id_gol', 'nama_gol'];
}