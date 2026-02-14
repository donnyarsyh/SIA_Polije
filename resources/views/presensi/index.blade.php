@extends('layouts.app')
@section('content')
<div class="mb-4 flex justify-between items-center">
    <h1 class="text-2xl font-bold">Data Presensi Akademik</h1>
    <a href="{{ route('presensi.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        + Buat Presensi Baru
    </a>
</div>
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