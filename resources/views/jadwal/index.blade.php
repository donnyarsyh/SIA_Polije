@extends('layouts.app')

@section('title', 'Data Jadwal Kuliah')

@section('content')
<div class="action-header" style="display: flex; justify-content: flex-end; margin-bottom: 20px;">
    <a href="{{ route('jadwal.create') }}" style="padding: 8px 16px; background: #4e73df; color: white; border-radius: 6px; text-decoration: none;">
        + Tambah Jadwal
    </a>
</div>

<div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; border-bottom: 2px solid #eee;">
                <th style="padding: 12px;">Hari</th>
                <th style="padding: 12px;">Mata Kuliah</th>
                <th style="padding: 12px;">Ruang</th>
                <th style="padding: 12px;">Golongan</th>
                <th style="padding: 12px; text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jadwal as $j)
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 12px;">{{ $j->hari }}</td>
                <td style="padding: 12px; font-weight: 600;">{{ $j->matakuliah->nama_mk ?? 'N/A' }}</td>
                <td style="padding: 12px;">{{ $j->ruang->nama_ruang ?? 'N/A' }}</td>
                <td style="padding: 12px;">{{ $j->golongan->nama_gol ?? 'N/A' }}</td>
                <td style="padding: 12px; text-align: center; display: flex; gap: 10px; justify-content: center;">
                    <a href="{{ route('jadwal.edit', $j->id) }}" style="color: #4e73df; text-decoration: none;">Edit</a>
                    <form action="{{ route('jadwal.destroy', $j->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?')">
                        @csrf
                        @method('DELETE') <button type="submit" style="background: none; border: none; color: #e74a3b; cursor: pointer; font-weight: bold;">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection