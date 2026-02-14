@extends('layouts.app')
@section('title', 'Edit Jadwal Kuliah')
@section('content')
<div style="background: white; padding: 25px; border-radius: 12px; max-width: 600px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST">
        @csrf 
        @method('PUT')
        
        <div style="margin-bottom: 15px;">
            <label>Hari</label>
            <select name="hari" class="form-control" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $h)
                    <option value="{{ $h }}" {{ $jadwal->hari == $h ? 'selected' : '' }}>{{ $h }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Mata Kuliah</label>
            <select name="kode_mk" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
                @foreach($data_mk as $mk)
                    <option value="{{ $mk->kode_mk }}" {{ $jadwal->kode_mk == $mk->kode_mk ? 'selected' : '' }}>{{ $mk->nama_mk }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Ruangan</label>
            <select name="id_ruang" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
                @foreach($data_ruang as $r)
                    <option value="{{ $r->id_ruang }}" {{ $jadwal->id_ruang == $r->id_ruang ? 'selected' : '' }}>
                        {{ $r->nama_ruang }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 20px;">
            <label>Golongan</label>
            <select name="id_gol" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
                @foreach($data_gol as $g)
                    <option value="{{ $g->id_gol }}" {{ $jadwal->id_gol == $g->id_gol ? 'selected' : '' }}>
                        {{ $g->nama_gol }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div style="display: flex; gap: 10px;">
            <button type="submit" style="background: #4e73df; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">Update Jadwal</button>
            <a href="{{ route('jadwal.index') }}" style="background: #858796; color: white; padding: 10px 20px; border: none; border-radius: 5px; text-decoration: none;">Batal</a>
        </div>
    </form>
</div>
@endsection