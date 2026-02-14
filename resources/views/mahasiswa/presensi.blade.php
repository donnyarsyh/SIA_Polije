@extends('layouts.app')
@section('title', 'Presensi Saya')
@section('content')
<div class="bg-white p-6 rounded-lg shadow-md">
    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-3">Mata Kuliah</th>
                <th class="p-3">Hari/Tanggal</th>
                <th class="p-3">Status</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($presensi_saya as $p)
            <tr class="border-b border-gray-200">
                {{-- PERBAIKAN: Gunakan nama_mk (huruf kecil sesuai ERD) --}}
                <td class="p-3">{{ $p->matakuliah->nama_mk ?? 'Data MK Tidak Ada' }}</td>
                <td class="p-3">{{ $p->hari }}, {{ $p->tanggal }}</td>
                <td class="p-3">
                    {{-- PERBAIKAN: Cek status 'Alpa' sebagai penanda belum absen --}}
                    <span class="px-2 py-1 rounded text-sm {{ $p->status_kehadiran == 'Alpa' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                        {{ $p->status_kehadiran }}
                    </span>
                </td>
                <td class="p-3">
                    {{-- Form muncul jika status masih 'Alpa' --}}
                    @if($p->status_kehadiran == 'Alpa')
                    <form action="{{ route('presensi.submit', $p->id) }}" method="POST" class="flex gap-2">
                        @csrf
                        @method('PUT')
                        <select name="status_kehadiran" class="border rounded p-1 text-sm" required>
                            <option value="Hadir">Masuk</option>
                            <option value="Izin">Izin</option>
                            <option value="Sakit">Sakit</option>
                        </select>
                        <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">Kirim</button>
                    </form>
                    @else
                    <span class="text-gray-400 text-sm italic">Sudah Melakukan Presensi</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection