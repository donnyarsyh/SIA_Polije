<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GolonganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Golongan::insert([
            ['id_gol' => 'GOL01', 'nama_gol' => 'Golongan A'],
            ['id_gol' => 'GOL02', 'nama_gol' => 'Golongan B'],
            ['id_gol' => 'GOL03', 'nama_gol' => 'Golongan C'],
        ]);
    }
}
