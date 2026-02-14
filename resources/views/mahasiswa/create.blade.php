@extends('layouts.app')

@section('title', 'Tambah Mahasiswa & Akun')

@section('content')
<div class="stat-card" style="background: white; padding: 30px; border-radius: 12px; max-width: 600px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf
        
        <div style="margin-bottom: 15px;">
            <label style="font-weight: 600;">NIM (Username Login)</label>
            <input type="text" name="nim" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: 600;">Nama Lengkap</label>
            <input type="text" name="nama" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 15px; padding: 15px; background: #f8f9fc; border-radius: 8px; border: 1px dashed #4e73df;">
            <label style="font-weight: 600; color: #4e73df;">Password Login</label>
            <input type="password" name="password" required placeholder="Minimal 6 karakter" style="width: 100%; padding: 10px; border: 1px solid #4e73df; border-radius: 6px; margin-top: 5px;">
            <small style="color: #666;">Password ini akan digunakan mahasiswa untuk login pertama kali.</small>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: 600;">Alamat</label>
            <textarea name="alamat" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; margin-top: 5px;"></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
            <div>
                <label style="font-weight: 600;">Nomor HP</label>
                <input type="text" name="nohp" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; margin-top: 5px;">
            </div>
            <div>
                <label style="font-weight: 600;">Semester</label>
                <input type="number" name="semester" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; margin-top: 5px;">
            </div>
        </div>

        <div style="margin-bottom: 25px;">
            <label style="font-weight: 600;">Golongan</label>
            <select name="id_gol" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; margin-top: 5px;">
                @foreach($golongan as $gol)
                    <option value="{{ $gol->id_gol }}">{{ $gol->nama_gol }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" style="width: 100%; padding: 12px; background: #4e73df; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 16px;">
            Simpan Mahasiswa & Buat Akun
        </button>
    </form>
</div>
@endsection