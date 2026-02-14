@extends('layouts.app')
@section('title', 'Data Mata Kuliah')
@section('content')
<div class="action-header" style="display: flex; justify-content: flex-end; margin-bottom: 20px;">
    <a href="{{ route('matakuliah.create') }}" style="padding: 8px 16px; background: #4e73df; color: white; border-radius: 6px; text-decoration: none;">+ Tambah MK</a>
</div>

<div class="stat-card" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 2px solid #eee; text-align: left;">
                <th style="padding: 12px;">Mata Kuliah</th>
                <th style="padding: 12px;">SKS</th>
                <th style="padding: 12px;">Dosen Pengampu</th>
                <th style="padding: 12px; text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data_mk as $mk)
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 12px; font-weight: 600;">{{ $mk->nama_mk }}</td>
                <td style="padding: 12px;">{{ $mk->sks }}</td>
                <td style="padding: 12px;">{{ $mk->dosen->nama ?? 'Dosen Tidak Ditemukan' }}</td>
                <td style="padding: 12px; text-align: center; display: flex; gap: 10px; justify-content: center;">
                    <a href="{{ route('matakuliah.edit', $mk->kode_mk) }}" style="color: #4e73df; text-decoration: none; font-weight: bold;">Edit</a>
                    
                    <form action="{{ route('matakuliah.destroy', $mk->kode_mk) }}" method="POST" onsubmit="return confirm('Hapus Mata Kuliah?')">
                        @csrf @method('DELETE')
                        <button type="submit" style="background: none; border: none; color: #e74a3b; cursor: pointer; font-weight: bold;">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection