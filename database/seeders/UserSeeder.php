<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin SIA',
            'nim' => 'admin123',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'dosen', // atau role lain sesuai keinginanmu
        ]);
    }
}
