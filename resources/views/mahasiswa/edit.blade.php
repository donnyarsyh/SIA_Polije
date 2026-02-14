@extends('layouts.app')
@section('title', 'Edit Profil Saya')
@section('content')
<div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 600px;">
    <form action="{{ route('mahasiswa.update_self') }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #555;">NIM</label>
            <input type="text" value="{{ $mhs->nim }}" disabled style="width: 100%; padding: 10px; background: #f8f9fc; border: 1px solid #ddd; border-radius: 8px; color: #888;">
            <small style="color: #e74a3b;">NIM tidak dapat diubah (Kontrol Integritas Data).</small>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #555;">Nama Lengkap</label>
            <input type="text" value="{{ $mhs->nama }}" disabled style="width: 100%; padding: 10px; background: #f8f9fc; border: 1px solid #ddd; border-radius: 8px; color: #888;">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #555;">No. Handphone</label>
            <input type="text" name="nohp" value="{{ $mhs->nohp }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #555;">Alamat</label>
            <textarea name="alamat" rows="3" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">{{ $mhs->alamat }}</textarea>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" style="background: #4e73df; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold;">
                Simpan Perubahan
            </button>
            <a href="{{ route('mahasiswa.profile') }}" style="background: #858796; color: white; padding: 10px 20px; border: none; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: bold;">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection