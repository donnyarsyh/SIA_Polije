@extends('layouts.app')
@section('content')
<div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; border-bottom: 2px solid #eee;">
                <th>Tanggal</th>
                <th>Mahasiswa (NIM)</th>
                <th>Mata Kuliah</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($presensi as $p)
            <tr>
                <td>{{ $p->hari }}, {{ $p->tanggal }}</td>
                <td>{{ $p->mahasiswa->nama }} ({{ $p->nim }})</td>
                <td>{{ $p->matakuliah->nama_mk }}</td>
                <td><strong>{{ $p->status_kehadiran }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection