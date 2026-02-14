@extends('layouts.app') 

@section('title', 'Data Mahasiswa') 

@section('content')
<div class="action-header" style="display: flex; justify-content: flex-end; margin-bottom: 20px;">
    <a href="{{ route('mahasiswa.create') }}" style="padding: 6px 12px; background-color: #4e73df; color: white; border-radius: 6px; text-decoration: none; font-weight: 500; font-size: 13px;">
        + Tambah
    </a>
</div>

<div class="stat-card" style="width: 100%; overflow-x: auto; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 2px solid #eee; text-align: left; color: #555; font-size: 14px;">
                <th style="padding: 12px;">NIM</th>
                <th style="padding: 12px;">Nama</th>
                <th style="padding: 12px;">Alamat</th>
                <th style="padding: 12px;">No. HP</th>
                <th style="padding: 12px;">Semester</th>
                <th style="padding: 12px;">Golongan</th>
                <th style="padding: 12px; text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data_mahasiswa as $mhs)
            <tr style="border-bottom: 1px solid #eee; color: #333; font-size: 14px;">
                <td style="padding: 12px; font-family: monospace;">{{ $mhs->nim }}</td>
                <td style="padding: 12px; font-weight: 600;">{{ $mhs->nama }}</td>
                <td style="padding: 12px;">{{ $mhs->alamat }}</td>
                <td style="padding: 12px;">{{ $mhs->nohp }}</td>
                <td style="padding: 12px; text-align: center;">{{ $mhs->semester }}</td>
                <td style="padding: 12px; text-align: center;">{{ $mhs->id_gol }}</td>
                <td style="padding: 12px; display: flex; gap: 8px; justify-content: center;">
                    <a href="{{ route('mahasiswa.edit', $mhs->nim) }}" style="color: #4e73df; text-decoration: none; font-size: 12px; font-weight: bold;">Edit</a>
                    
                    <form action="{{ route('mahasiswa.destroy', $mhs->nim) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: none; border: none; color: #e74a3b; cursor: pointer; font-size: 12px; font-weight: bold; padding: 0;">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection