@extends('layouts.app')

@section('title', 'Edit Data Mahasiswa')

@section('content')
<div class="stat-card" style="background: white; padding: 30px; border-radius: 12px; max-width: 600px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <form action="{{ route('mahasiswa.update', $mahasiswa->nim) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 15px;">
            <label style="font-weight: 600;">NIM</label>
            <input type="text" value="{{ $mahasiswa->nim }}" disabled style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; background: #f4f4f4; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: 600;">Nama Lengkap</label>
            <input type="text" name="nama" value="{{ $mahasiswa->nama }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: 600;">Alamat</label>
            <textarea name="alamat" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; margin-top: 5px;">{{ $mahasiswa->alamat }}</textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
            <div>
                <label style="font-weight: 600;">Nomor HP</label>
                <input type="text" name="nohp" value="{{ $mahasiswa->nohp }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; margin-top: 5px;">
            </div>
            <div>
                <label style="font-weight: 600;">Semester</label>
                <input type="number" name="semester" value="{{ $mahasiswa->semester }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; margin-top: 5px;">
            </div>
        </div>

        <div style="margin-bottom: 25px;">
            <label style="font-weight: 600;">Golongan</label>
            <select name="id_gol" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; margin-top: 5px;">
                @foreach($golongan as $gol)
                    <option value="{{ $gol->id_gol }}" {{ $mahasiswa->id_gol == $gol->id_gol ? 'selected' : '' }}>
                        {{ $gol->nama_gol }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" style="flex: 2; padding: 12px; background: #4e73df; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold;">
                Simpan Perubahan
            </button>
            <a href="{{ route('mahasiswa.index') }}" style="flex: 1; padding: 12px; background: #858796; color: white; border-radius: 8px; text-decoration: none; text-align: center; font-weight: bold; font-size: 14px;">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection