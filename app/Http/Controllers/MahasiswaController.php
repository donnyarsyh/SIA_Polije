<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Golongan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class MahasiswaController extends Controller
{
    // Fungsi untuk menampilkan daftar mahasiswa (Yang tadi error)
    public function index()
    {
        $data_mahasiswa = Mahasiswa::all();
        return view('mahasiswa.index', compact('data_mahasiswa'));
    }

    // Fungsi untuk menampilkan form tambah mahasiswa
    public function create()
    {
        $golongan = Golongan::all();
        return view('mahasiswa.create', compact('golongan'));
    }

    // Fungsi untuk menyimpan data mahasiswa & akun login (Sesuai Rencana Baru)
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:users,nim|unique:mahasiswa,nim',
            'nama' => 'required',
            'password' => 'required|min:6',
            'alamat' => 'required',
            'nohp' => 'required',
            'semester' => 'required|integer',
            'id_gol' => 'required'
        ]);

        try {
            DB::transaction(function () use ($request) {
                // 1. Simpan ke tabel users (untuk Login)
                User::create([
                    'name' => $request->nama,
                    'nim' => $request->nim,
                    'password' => Hash::make($request->password), // Password dari input form
                    'role' => 'mahasiswa',
                ]);

                // 2. Simpan ke tabel mahasiswa (untuk Data Profil)
                Mahasiswa::create([
                    'nim' => $request->nim,
                    'nama' => $request->nama,
                    'alamat' => $request->alamat,
                    'nohp' => $request->nohp,
                    'semester' => $request->semester,
                    'id_gol' => $request->id_gol,
                ]);
            });

            return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa & Akun berhasil dibuat!');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }
    public function edit($nim)
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->firstOrFail();
        $golongan = Golongan::all();
        return view('mahasiswa.edit', compact('mahasiswa', 'golongan'));
    }

    public function update(Request $request, $nim)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'nohp' => 'required',
            'semester' => 'required|integer',
            'id_gol' => 'required'
        ]);

        DB::transaction(function () use ($request, $nim) {
            // Update di tabel mahasiswa
            Mahasiswa::where('nim', $nim)->update([
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'nohp' => $request->nohp,
                'semester' => $request->semester,
                'id_gol' => $request->id_gol,
            ]);

            // Update nama di tabel users (jika diperlukan sinkronisasi nama)
            User::where('nim', $nim)->update([
                'name' => $request->nama
            ]);
        });

        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($nim)
    {
        // Karena onDelete('cascade'), menghapus User otomatis menghapus Mahasiswa
        User::where('nim', $nim)->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa dan Akun berhasil dihapus!');
    }

    // =========PROFILE=========
    public function editProfile()
    {
        $nim = Auth::user()->nim;
        $mhs = Mahasiswa::where('nim', $nim)->firstOrFail();
        return view('mahasiswa.edit', compact('mhs'));
    }

    // TAMBAHKAN INI: Fungsi untuk memproses update data
    public function updateProfile(Request $request)
    {
        $nim = Auth::user()->nim;
        $mhs = Mahasiswa::where('nim', $nim)->firstOrFail();

        // Validasi input sesuai kebutuhan audit data
        $request->validate([
            'alamat' => 'required|string|max:255',
            'nohp'   => 'required|string|max:15',
        ]);

        // Update data ke database
        $mhs->update([
            'alamat' => $request->alamat,
            'nohp'   => $request->nohp,
        ]);

        return redirect()->route('mahasiswa.profile')->with('success', 'Profil berhasil diperbarui!');
    }
    public function myKrs() {
        $user = Auth::user();
        $data_krs = \App\Models\Krs::where('NIM', $user->nim)->with('matakuliah')->get();
        
        return view('mahasiswa.krs', compact('data_krs'));
    }
    public function showProfile()
    {
        $nim = Auth::user()->nim; 
        $mhs = Mahasiswa::with('golongan')->where('nim', $nim)->firstOrFail();

        return view('mahasiswa.profile', compact('mhs'));
    }
}