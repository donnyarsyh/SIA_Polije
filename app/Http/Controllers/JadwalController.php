<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;      
use App\Models\Matakuliah;  
use App\Models\Ruang;  
use App\Models\Golongan;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwal = Jadwal::with(['matakuliah', 'ruang', 'golongan'])->get();
        return view('jadwal.index', compact('jadwal'));
    }

    public function create()
    {
        $data_mk = Matakuliah::all();
        $data_ruang = Ruang::all();
        $data_gol = Golongan::all();

        return view('jadwal.create', compact('data_mk', 'data_ruang', 'data_gol'));
    }
    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id); 
        $data_mk = Matakuliah::all();
        $data_ruang = Ruang::all();
        $data_gol = Golongan::all();

        return view('jadwal.edit', compact('jadwal', 'data_mk', 'data_ruang', 'data_gol'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'hari' => 'required',
            'kode_mk' => 'required',
            'id_ruang' => 'required',
            'id_gol' => 'required',
        ]);

        // Cari data berdasarkan ID
        $jadwal = Jadwal::findOrFail($id); 
        
        // Gunakan fill() dan save() untuk memastikan data tertimpa, bukan menambah baru
        $jadwal->fill($request->all());
        $jadwal->save();

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function destroy($id)
    {
        // Mencari data jadwal berdasarkan ID, jika tidak ada akan error 404
        $jadwal = Jadwal::findOrFail($id);

        // Melakukan penghapusan data dari tabel jadwal_akademik
        $jadwal->delete();

        // Kembali ke halaman index dengan pesan sukses
        return redirect()->route('jadwal.index')->with('success', 'Jadwal kuliah berhasil dihapus!');
    }
    public function store(Request $request) {
        $request->validate([
            'hari' => 'required',
            'kode_mk' => 'required',
            'id_ruang' => 'required',
            'id_gol' => 'required',
        ]);
        Jadwal::create($request->all());
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan');
    }
}
