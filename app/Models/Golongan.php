<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Golongan extends Model
{
    protected $table = 'golongan';
    protected $primaryKey = 'id_gol';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id_gol', 'nama_gol'];
}