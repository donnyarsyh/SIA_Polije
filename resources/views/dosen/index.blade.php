@extends('layouts.app') 

@section('title', 'Data Dosen') 

@section('content')
<div class="action-header" style="display: flex; justify-content: flex-end; margin-bottom: 20px;">
    <a href="{{ route('dosen.create') }}" style="padding: 6px 12px; background: #4e73df; color: white; border-radius: 6px; text-decoration: none; font-size: 13px;">+ Tambah</a>
</div>

<div class="stat-card" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 2px solid #eee; text-align: left; font-size: 14px;">
                <th style="padding: 12px;">NIP</th>
                <th style="padding: 12px;">Nama</th>
                <th style="padding: 12px;">Alamat</th>
                <th style="padding: 12px; text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data_dosen as $dsn)
            <tr style="border-bottom: 1px solid #eee; font-size: 14px;">
                <td style="padding: 12px;">{{ $dsn->nip }}</td>
                <td style="padding: 12px; font-weight: 600;">{{ $dsn->nama }}</td>
                <td style="padding: 12px;">{{ $dsn->alamat }}</td>
                <td style="padding: 12px; display: flex; gap: 10px; justify-content: center;">
                    <a href="{{ route('dosen.edit', $dsn->nip) }}" style="color: #4e73df; font-weight: bold; text-decoration: none;">Edit</a>
                    <form action="{{ route('dosen.destroy', $dsn->nip) }}" method="POST" onsubmit="return confirm('Yakin hapus dosen?')">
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