<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('presensi_akademik', function (Blueprint $table) {
            $table->id();
            $table->string('hari');
            $table->date('tanggal');
            $table->enum('status_kehadiran', ['Hadir', 'Ijin', 'Alpa']);
            $table->string('nim'); 
            $table->string('kode_mk');

            // Relasi ke Mahasiswa
            $table->foreign('nim')->references('nim')->on('mahasiswa')->onDelete('cascade');
            // Relasi ke Matakuliah
            $table->foreign('kode_mk')->references('kode_mk')->on('matakuliah')->onDelete('cascade');
            
            $table->timestamps();
        });
    }   

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presensi_akademik');
    }
};
