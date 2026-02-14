<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Admin default
        User::create([
            'name' => 'Administrator',
            'nim' => 'admin',
            'email' => 'admin@polije.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }
}