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
            'nama_mk' => 'required',
            'sks' => 'required|numeric',
            'nip_dosen' => 'required',
        ]);

        // Mengambil hanya data yang dibutuhkan, membuang _token otomatis
        Matakuliah::create($request->only(['nama_mk', 'sks', 'nip_dosen']));

        return redirect()->route('matakuliah.index')->with('success', 'Mata Kuliah berhasil ditambah!');
    }

    public function edit($id)
    {
        $mk = Matakuliah::findOrFail($id);
        $data_dosen = Dosen::all();
        return view('matakuliah.edit', compact('mk', 'data_dosen'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_mk' => 'required',
            'sks' => 'required|numeric',
            'nip_dosen' => 'required',
        ]);

        Matakuliah::findOrFail($id)->update($request->all());
        return redirect()->route('matakuliah.index')->with('success', 'Mata Kuliah berhasil diupdate!');
    }

    public function destroy($id)
    {
        Matakuliah::findOrFail($id)->delete();
        return redirect()->route('matakuliah.index')->with('success', 'Mata Kuliah dihapus!');
    }
}