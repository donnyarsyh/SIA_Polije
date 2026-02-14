@extends('layouts.app')
@section('title', 'Tambah Mata Kuliah')
@section('content')
<div class="stat-card" style="background: white; padding: 30px; border-radius: 12px; max-width: 600px;">
    <form action="{{ route('matakuliah.store') }}" method="POST">
        @csrf
        <div style="margin-bottom: 15px;">
            <label>Nama Mata Kuliah</label>
            <input type="text" name="nama_mk" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label>Kode Mata Kuliah</label>
            <input type="text" name="kode_mk" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label>Jumlah SKS</label>
            <input type="number" name="sks" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
        </div>
        <div style="margin-bottom: 20px;">
            <label>Dosen Pengampu</label>
            <select name="nip_dosen" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                <option value="">-- Pilih Dosen --</option>
                @foreach($data_dosen as $dosen)
                    <option value="{{ $dosen->nip }}">{{ $dosen->nama }} ({{ $dosen->nip }})</option>
                @endforeach
            </select>
        </div>
        <button type="submit" style="width: 100%; padding: 12px; background: #1cc88a; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;">Simpan Mata Kuliah</button>
    </form>
</div>
@endsection