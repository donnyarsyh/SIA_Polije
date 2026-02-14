<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('matakuliah', function (Blueprint $table) {
            // Pastikan kode_mk didefinisikan sebagai primary key
            $table->string('kode_mk')->primary(); 
            $table->string('nama_mk');
            $table->integer('sks');
            $table->string('nip_dosen'); 
            $table->timestamps();

            $table->foreign('nip_dosen')->references('nip')->on('dosen')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matakuliah');
    }
};
