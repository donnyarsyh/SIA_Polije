<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use App\Models\Dosen;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index()
    {
        // Menggunakan 'with' untuk memanggil relasi dosen agar lebih ringan (Eager Loading)
        $data_mk = Matakuliah::with('dosen')->get();
        return view('matakuliah.index', compact('data_mk'));
    }

    public function create()
    {
        $data_dosen = Dosen::all();
        return view('matakuliah.create', compact('data_dosen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_mk' => 'required|unique:matakuliah,kode_mk',
            'nama_mk' => 'required',
            'sks' => 'required|numeric',
            'nip_dosen' => 'required',
        ]);

        // Pastikan kode_mk masuk ke dalam array yang disimpan
        Matakuliah::create($request->only(['kode_mk', 'nama_mk', 'sks', 'nip_dosen']));

        return redirect()->route('matakuliah.index')->with('success', 'Mata Kuliah berhasil ditambah!');
    }
    public function edit($kode_mk)
    {
        $mk = Matakuliah::where('kode_mk', $kode_mk)->firstOrFail();
        $data_dosen = Dosen::all();
        return view('matakuliah.edit', compact('mk', 'data_dosen'));
    }

    public function update(Request $request, $kode_mk)
    {
        $request->validate([
            'nama_mk' => 'required',
            'sks' => 'required|numeric',
            'nip_dosen' => 'required',
        ]);

        Matakuliah::where('kode_mk', $kode_mk)->update($request->only(['nama_mk', 'sks', 'nip_dosen']));
        return redirect()->route('matakuliah.index')->with('success', 'Mata Kuliah diperbarui!');
    }

    public function destroy($kode_mk)
    {
        Matakuliah::where('kode_mk', $kode_mk)->delete();
        return redirect()->route('matakuliah.index')->with('success', 'Mata Kuliah dihapus!');
    }
}