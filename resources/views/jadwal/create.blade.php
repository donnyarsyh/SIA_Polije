@extends('layouts.app')
@section('title', 'Tambah Jadwal Kuliah')
@section('content')
<div class="stat-card" style="background: white; padding: 25px; border-radius: 12px; max-width: 600px;">
    <form action="{{ route('jadwal.store') }}" method="POST">
        @csrf
        <div style="margin-bottom: 15px;">
            <label>Hari</label>
            <select name="hari" class="form-control" required style="width: 100%; padding: 8px; shadow: 0 2px 4px rgba(0,0,0,0.1); border: 1px solid #ddd; border-radius: 6px;">
                <option value="Senin">Senin</option>
                <option value="Selasa">Selasa</option>
                <option value="Rabu">Rabu</option>
                <option value="Kamis">Kamis</option>
                <option value="Jumat">Jumat</option>
            </select>
        </div>
        <div style="margin-bottom: 15px;">
            <label>Mata Kuliah</label>
            <select name="kode_mk" required style="width: 100%; padding: 8px; shadow: 0 2px 4px rgba(0,0,0,0.1); border: 1px solid #ddd; border-radius: 6px;">
                @foreach($data_mk as $mk)
                <option value="{{ $mk->kode_mk }}">{{ $mk->nama_mk }}</option>
                @endforeach
            </select>
        </div>
        <div style="margin-bottom: 15px;">
            <label>Ruangan</label>
            <select name="id_ruang" required style="width: 100%; padding: 8px; shadow: 0 2px 4px rgba(0,0,0,0.1); border: 1px solid #ddd; border-radius: 6px;">
                @foreach($data_ruang as $r)
                <option value="{{ $r->id_ruang }}">{{ $r->nama_ruang }}</option>
                @endforeach
            </select>
        </div>
        <div style="margin-bottom: 20px;">
            <label>Golongan</label>
            <select name="id_gol" required style="width: 100%; padding: 8px; shadow: 0 2px 4px rgba(0,0,0,0.1); border: 1px solid #ddd; border-radius: 6px;" >
                @foreach($data_gol as $g)
                <option value="{{ $g->id_gol }}">{{ $g->nama_gol }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" style="background: #1cc88a; color: white; padding: 10px 20px; border: none; border-radius: 5px;">Simpan Jadwal</button>
    </form>
</div>
@endsection