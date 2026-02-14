<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Matakuliah;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function dashboard()
    {
        $total_mahasiswa = Mahasiswa::count();
        $total_dosen = Dosen::count();
        $total_matakuliah = Matakuliah::count();

        return view('dashboard', compact('total_mahasiswa', 'total_dosen', 'total_matakuliah'));
    }

    // Proses Registrasi 2 User (Mahasiswa & Dosen)
    public function registerPost(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|string|unique:users,nim', // NIM atau NIP
            'password' => 'required|min:6',
            'role' => 'required|in:mahasiswa,dosen',
        ]);

        try {
            DB::transaction(function () use ($request) {
                // 1. Simpan ke tabel users untuk akun login
                User::create([
                    'name' => $request->name,
                    'nim' => $request->nim,
                    'password' => Hash::make($request->password),
                    'role' => $request->role,
                ]);

                // 2. Simpan ke tabel detail sesuai role
                if ($request->role === 'mahasiswa') {
                    Mahasiswa::create([
                        'nim' => $request->nim,
                        'nama' => $request->name,
                        'alamat' => '-', // Data default, bisa diupdate nanti
                        'nohp' => '-',
                        'semester' => 1,
                        'id_gol' => 'GOL01', // Pastikan ID ini ada di tabel golongan
                    ]);
                } else {
                    Dosen::create([
                        'nip' => $request->nim,
                        'nama' => $request->name,
                        'alamat' => '-',
                        'nohp' => '-',
                    ]);
                }
            });

            return redirect()->route('login')->with('success', 'Registrasi Berhasil! Silakan Login.');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat registrasi: ' . $e->getMessage());
        }
    }

    // Proses Login
    public function loginPost(Request $request)
    {
        $credentials = $request->validate([
            'nim' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Opsional: Redirect berbeda berdasarkan role
            if (Auth::user()->role === 'dosen') {
                return redirect()->intended('/dashboard')->with('success', 'Selamat datang, Dosen!');
            }

            return redirect()->intended('/dashboard')->with('success', 'Selamat datang, Mahasiswa!');
        }

        return back()->with('error', 'NIM/NIP atau Password salah!');
    }

    // Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda telah logout.');
    }
    
}