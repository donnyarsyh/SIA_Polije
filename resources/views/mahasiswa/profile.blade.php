@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')

<div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 700px; position: relative;">
    <div style="position: absolute; top: 30px; right: 30px;">
        <a href="{{ route('mahasiswa.edit_self') }}" class="bg-blue-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-blue-700 transition shadow-sm flex items-center gap-2">
            <span>✏️</span> Edit Profil
        </a>
    </div>

    <div style="display: flex; align-items: center; gap: 30px; border-bottom: 2px solid #f8f9fc; padding-bottom: 20px; margin-bottom: 20px;">
        <div style="width: 100px; height: 100px; background: #4e73df; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 40px; font-weight: bold; box-shadow: 0 4px 10px rgba(78, 115, 223, 0.3);">
            {{ substr($mhs->nama, 0, 1) }}
        </div>
        <div>
            <h2 style="margin: 0; color: #333; font-size: 24px;">{{ $mhs->nama }}</h2>
            <p style="margin: 5px 0; color: #4e73df; font-weight: bold; font-size: 16px;">{{ $mhs->nim }}</p>
        </div>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <tr style="border-bottom: 1px solid #eee;">
            <td style="padding: 15px 0; color: #888; width: 35%;">Semester</td>
            <td style="padding: 15px 0; font-weight: 600; color: #444;">{{ $mhs->semester }}</td>
        </tr>
        <tr style="border-bottom: 1px solid #eee;">
            <td style="padding: 15px 0; color: #888;">Golongan</td>
            <td style="padding: 15px 0; font-weight: 600; color: #444;">{{ $mhs->golongan->nama_gol ?? 'N/A' }}</td>
        </tr>
        <tr style="border-bottom: 1px solid #eee;">
            <td style="padding: 15px 0; color: #888;">No. Handphone</td>
            <td style="padding: 15px 0; font-weight: 600; color: #444;">{{ $mhs->nohp }}</td>
        </tr>
        <tr>
            <td style="padding: 15px 0; color: #888;">Alamat</td>
            <td style="padding: 15px 0; font-weight: 600; color: #444;">{{ $mhs->alamat }}</td>
        </tr>
    </table>
</div>

@endsection