@extends('layouts.app')
@section('title', 'Tambah Dosen')
@section('content')
<div class="stat-card" style="background: white; padding: 30px; border-radius: 12px; max-width: 600px;">
    <form action="{{ route('dosen.store') }}" method="POST">
        @csrf
        <div style="margin-bottom: 15px;">
            <label>NIP</label>
            <input type="text" name="nip" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label>Nama Dosen</label>
            <input type="text" name="nama" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
        </div>
        <div style="margin-bottom: 15px; background: #f8f9fc; padding: 15px; border-radius: 8px;">
            <label>Password Login</label>
            <input type="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #4e73df; border-radius: 6px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label>Alamat</label>
            <textarea name="alamat" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"></textarea>
        </div>
        <div style="margin-bottom: 15px;">
            <label>No. HP</label>
            <input type="text" name="nohp" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
        </div>
        <button type="submit" style="width: 100%; padding: 12px; background: #4e73df; color: white; border: none; border-radius: 8px; font-weight: bold;">Simpan Dosen</button>
    </form>
</div>
@endsection