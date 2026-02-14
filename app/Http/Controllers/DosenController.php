<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DosenController extends Controller
{
    public function index()
    {
        $data_dosen = Dosen::all();
        return view('dosen.index', compact('data_dosen'));
    }

    public function create()
    {
        return view('dosen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:users,nim|unique:dosen,nip',
            'nama' => 'required',
            'password' => 'required|min:6',
            'alamat' => 'required',
            'nohp' => 'required',
        ]);

        DB::transaction(function () use ($request) {
            // 1. Simpan Akun User (NIP sebagai username login)
            User::create([
                'name' => $request->nama,
                'nim' => $request->nip,
                'password' => Hash::make($request->password),
                'role' => 'dosen',
            ]);

            // 2. Simpan Profil Dosen
            Dosen::create([
                'nip' => $request->nip,
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'nohp' => $request->nohp,
            ]);
        });

        return redirect()->route('dosen.index')->with('success', 'Dosen berhasil ditambahkan!');
    }

    public function edit($nip)
    {
        $dosen = Dosen::where('nip', $nip)->firstOrFail();
        return view('dosen.edit', compact('dosen'));
    }

    public function update(Request $request, $nip)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'nohp' => 'required',
        ]);

        DB::transaction(function () use ($request, $nip) {
            Dosen::where('nip', $nip)->update([
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'nohp' => $request->nohp,
            ]);

            User::where('nim', $nip)->update(['name' => $request->nama]);
        });

        return redirect()->route('dosen.index')->with('success', 'Data dosen diperbarui!');
    }

    public function destroy($nip)
    {
        // Menghapus User otomatis menghapus Dosen karena relasi cascade
        User::where('nim', $nip)->delete();
        return redirect()->route('dosen.index')->with('success', 'Dosen berhasil dihapus!');
    }
    public function myCourses() {
        $user = Auth::user();
        $matakuliah_diampu = \App\Models\Pengampu::where('NIP', $user->nim)->with('matakuliah')->get();
        
        return view('dosen.courses', compact('matakuliah_diampu'));
    }
}