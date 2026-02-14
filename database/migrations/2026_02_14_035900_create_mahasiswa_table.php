<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // File: database/migrations/xxxx_create_mahasiswa_table.php

    public function up(): void {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->string('nim')->primary();
            $table->string('nama');
            $table->text('alamat');
            $table->string('nohp');
            $table->integer('semester');
            $table->string('id_gol'); 
            $table->timestamps();

            // Relasi ke Users & Golongan
            $table->foreign('nim')->references('nim')->on('users')->onDelete('cascade');
            $table->foreign('id_gol')->references('id_gol')->on('golongan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};
