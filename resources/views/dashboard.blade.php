@extends('layouts.app')

@section('title', 'Ringkasan Akademik')

@section('content')
<div class="stats-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px;">
    <div class="stat-card" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <span class="stat-label" style="color: #888; font-size: 14px;">Total Mahasiswa</span>
        <div class="stat-value" style="font-size: 24px; font-weight: bold; color: #4e73df;">{{ $total_mahasiswa }}</div>
    </div>

    <div class="stat-card" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <span class="stat-label" style="color: #888; font-size: 14px;">Total Dosen</span>
        <div class="stat-value" style="font-size: 24px; font-weight: bold; color: #1cc88a;">{{ $total_dosen }}</div>
    </div>

    <div class="stat-card" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <span class="stat-label" style="color: #888; font-size: 14px;">Mata Kuliah</span>
        <div class="stat-value" style="font-size: 24px; font-weight: bold; color: #f6c23e;">{{ $total_matakuliah }}</div>
    </div>
</div>
@endsection