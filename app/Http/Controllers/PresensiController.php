<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public function index()
    {
        $presensi = Presensi::with(['mahasiswa', 'matakuliah'])->get();
        return view('presensi.index', compact('presensi'));
    }

    public function create() {
        $data_mhs = Mahasiswa::all();
        $data_mk = Matakuliah::all();
        return view('presensi.create', compact('data_mhs', 'data_mk'));
    }

    public function store(Request $request) {
        $request->validate(['hari'=>'required', 'tanggal'=>'required', 'status_kehadiran'=>'required', 'nim'=>'required', 'kode_mk'=>'required']);
        Presensi::create($request->all());
        return redirect()->route('presensi.index')->with('success', 'Presensi berhasil dicatat');
    }
}