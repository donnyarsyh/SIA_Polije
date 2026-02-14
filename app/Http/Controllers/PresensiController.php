<?php

namespace App\Http\Controllers;

use App\Models\PresensiAkademik;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresensiController extends Controller
{
    /**
     * HAK AKSES: ADMIN & DOSEN
     * Menampilkan daftar semua presensi yang telah dibuat.
     */
    public function index()
    {
        // Mengambil data presensi beserta relasi mahasiswa dan matakuliah
        $presensi = PresensiAkademik::with(['mahasiswa', 'matakuliah'])->get();
        return view('presensi.index', compact('presensi'));
    }

    /**
     * HAK AKSES: ADMIN
     * Menampilkan form untuk membuat "Sesi Presensi" bagi mahasiswa tertentu.
     */
    public function create()
    {
        // Mengambil data master untuk dropdown sesuai ERD
        $mahasiswas = Mahasiswa::all();
        $matakuliahs = Matakuliah::all();
        return view('presensi.admin.create', compact('mahasiswas', 'matakuliahs'));
    }

    /**
     * HAK AKSES: ADMIN
     * Menyimpan sesi presensi baru dengan status awal 'Belum Absen'.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|exists:mahasiswa,nim',
            'kode_mk' => 'required|exists:matakuliah,kode_mk',
            'tanggal' => 'required|date',
        ]);

        PresensiAkademik::create([
            'nim' => $request->nim,
            'kode_mk' => $request->kode_mk,
            'tanggal' => $request->tanggal,
            'hari' => date('l', strtotime($request->tanggal)),
            'status_kehadiran' => 'Alpa',
        ]);

        return redirect()->route('presensi.index')->with('success', 'Sesi presensi berhasil dibuka.');
    }

    /**
     * HAK AKSES: MAHASISWA
     * Menampilkan daftar presensi yang khusus ditujukan untuk mahasiswa yang login.
     */
    public function myPresensi()
    {
        // Pastikan field 'nim' di table users digunakan sebagai referensi
        $nim = Auth::user()->nim; 
        
        $presensi_saya = PresensiAkademik::with('matakuliah')
            ->where('NIM', $nim)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('mahasiswa.presensi', compact('presensi_saya'));
    }

    /**
     * HAK AKSES: MAHASISWA
     * Memproses pengisian status (Masuk/Izin/Sakit) oleh mahasiswa.
     */
    public function submitPresensi(Request $request, $id)
    {
        $request->validate([
            'status_kehadiran' => 'required|in:Hadir,Izin,Sakit'
        ]);

        $presensi = PresensiAkademik::findOrFail($id);
        if (strtolower($presensi->nim) !== strtolower(Auth::user()->nim)) {
            return back()->with('error', 'Akses ditolak. NIM Anda tidak cocok dengan jadwal ini.');
        }

        $presensi->update([
            'status_kehadiran' => $request->status_kehadiran,
        ]);

        return back()->with('success', 'Status kehadiran berhasil dikirim.');
    }
}