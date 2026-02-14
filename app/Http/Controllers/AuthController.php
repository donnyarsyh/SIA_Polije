<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Matakuliah;
use App\Models\Jadwal;
use App\Models\Presensi;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // Menampilkan Halaman Login
    public function login()
    {
        // Sesuaikan path view jika file login.blade.php Anda ada di folder 'auth'
        return view('auth.login'); 
    }

    // Menampilkan Halaman Register
    public function register()
    {
        return view('auth.register'); 
    }

    public function dashboard()
    {
        $total_mahasiswa = Mahasiswa::count();
        $total_dosen = Dosen::count();
        $total_matakuliah = Matakuliah::count();
        $total_jadwal = Jadwal::count();

        $jadwal = Jadwal::with(['matakuliah', 'ruang', 'golongan'])->get();

        return view('dashboard', compact(
            'total_mahasiswa', 
            'total_dosen', 
            'total_matakuliah', 
            'total_jadwal', 
            'jadwal'
        ));
    }

    public function registerPost(Request $request) 
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|string|unique:users,nim', // NIM/NIP sebagai identitas unik
            'password' => 'required|min:6',
            'role' => 'required|in:admin,mahasiswa,dosen',
        ]);

        try {
            DB::transaction(function () use ($request) {
                // 1. Simpan Akun Login ke tabel users
                User::create([
                    'name' => $request->name,
                    'nim' => $request->nim,
                    'password' => Hash::make($request->password),
                    'role' => $request->role,
                ]);

                // 2. Simpan Detail Profil sesuai ERD (Perhatikan Case-Sensitive Kolom)
                if ($request->role === 'mahasiswa') {
                    Mahasiswa::create([
                        'nim' => $request->nim,    // Gunakan huruf kecil jika di Model $fillable pakai kecil
                        'nama' => $request->name,
                        'id_gol' => 'GOL01',       // Pastikan record GOL01 ada di tabel golongan
                        'alamat' => '-',
                        'nohp' => '-',
                        'semester' => 1
                    ]);
                } elseif ($request->role === 'dosen') {
                    Dosen::create([
                        'nip' => $request->nim,
                        'nama' => $request->name,
                        'alamat' => '-',
                        'nohp' => '-'
                    ]);
                }
            });

            return redirect()->route('login')->with('success', 'Registrasi Berhasil sebagai ' . $request->role);
            
        } catch (\Exception $e) {
            // Rollback otomatis terjadi jika ada error di dalam transaction
            return back()->with('error', 'Gagal mendaftar: ' . $e->getMessage());
        }
    }

    public function loginPost(Request $request)
    {
        $credentials = $request->validate([
            'nim' => 'required|string', // Login menggunakan NIM/NIP
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $role = Auth::user()->role;

            // Redirect berdasarkan Role
            if ($role === 'admin') {
                return redirect()->intended('/dashboard')->with('success', 'Halo Admin, semua fitur terbuka.');
            } elseif ($role === 'dosen') {
                return redirect()->intended('/dashboard')->with('success', 'Selamat datang, Bapak/Ibu Dosen.');
            }

            return redirect()->intended('/dashboard')->with('success', 'Selamat datang, Mahasiswa.');
        }

        return back()->with('error', 'NIM/NIP atau Password salah!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Anda telah logout.');
    }
}