@extends('layouts.app')
@section('title', 'Buat Sesi Presensi')
@section('content')
<div style="background: white; padding: 25px; border-radius: 12px; max-width: 600px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <form action="{{ route('presensi.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block font-bold">Nama Mahasiswa</label>
            <select name="nim" class="w-full p-2 border rounded" required>
                <option value="">-- Pilih Mahasiswa --</option>
                @foreach($mahasiswas as $mhs)
                    {{-- PERBAIKAN: Gunakan huruf kecil sesuai ERD sia_polije --}}
                    <option value="{{ $mhs->nim }}">{{ $mhs->nama }} ({{ $mhs->nim }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-bold">Mata Kuliah</label>
            <select name="kode_mk" class="w-full p-2 border rounded" required>
                <option value="">-- Pilih Matakuliah --</option>
                @foreach($matakuliahs as $mk)
                    {{-- PERBAIKAN: Gunakan huruf kecil sesuai ERD sia_polije --}}
                    <option value="{{ $mk->kode_mk }}">{{ $mk->nama_mk }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-bold">Tanggal</label>
            <input type="date" name="tanggal" class="w-full p-2 border rounded" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">Buka Sesi Presensi</button>
    </form>
</div>
@endsection