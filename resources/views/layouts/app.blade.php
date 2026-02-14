<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIA Polije - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <div class="sidebar-brand">SIA Polije</div>
            <nav class="nav-menu">
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">📊</span> Dashboard
                </a>

                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('mahasiswa.index') }}" class="nav-item {{ request()->is('mahasiswa*') ? 'active' : '' }}">
                        <span class="nav-icon">🎓</span> Mahasiswa
                    </a>
                    <a href="{{ route('dosen.index') }}" class="nav-item {{ request()->is('dosen*') ? 'active' : '' }}">
                        <span class="nav-icon">👨‍🏫</span> Dosen
                    </a>
                    <a href="{{ route('matakuliah.index') }}" class="nav-item {{ request()->is('matakuliah*') ? 'active' : '' }}">
                        <span class="nav-icon">📚</span> Mata Kuliah
                    </a>
                @endif

                @if(in_array(Auth::user()->role, ['admin', 'dosen']))
                    <a href="{{ route('jadwal.index') }}" class="nav-item {{ request()->is('jadwal*') ? 'active' : '' }}">
                        <span class="nav-icon">📅</span> Jadwal Akademik
                    </a>
                    <a href="{{ route('presensi.index') }}" class="nav-item {{ request()->is('presensi*') ? 'active' : '' }}">
                        <span class="nav-icon">📝</span> Presensi Akademik
                    </a>
                @endif

                @if(Auth::user()->role === 'dosen')
                    <a href="{{ route('dosen.profile') }}" class="nav-item {{ request()->is('dosen-profile*') ? 'active' : '' }}">
                        <span class="nav-icon">👤</span> Profil Dosen
                    </a>
                @endif

                @if(Auth::user()->role === 'mahasiswa')
                    <a href="{{ route('mahasiswa.profile') }}" class="nav-item {{ request()->is('my-profile*') ? 'active' : '' }}">
                        <span class="nav-icon">👤</span> Profil Saya
                    </a>
                    <a href="{{ route('krs.index') }}" class="nav-item {{ request()->is('krs*') ? 'active' : '' }}">
                        <span class="nav-icon">📄</span> Nilai KRS
                    </a>
                    <a href="{{ route('presensi.milikku') }}" class="nav-item {{ request()->is('my-presensi*') ? 'active' : '' }}">
                        <span class="nav-icon">✅</span> Presensi Saya
                    </a>
                @endif
            </nav>
        </aside>

        <main class="main-content">
            <header class="content-header" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 30px; background: white; border-bottom: 1px solid #eee;">
                <h1 style="font-size: 1.5rem; font-weight: bold; color: #333;">@yield('title')</h1>
                
                <div class="user-area" style="display: flex; align-items: center; gap: 20px;">
                    <div class="user-info" style="text-align: right;">
                        <p style="margin: 0; font-weight: bold; color: #4e73df;">{{ Auth::user()->name }}</p>
                        <span style="font-size: 11px; color: #888; background: #f8f9fc; padding: 2px 8px; border-radius: 10px; border: 1px solid #e3e6f0;">
                            {{ Auth::user()->nim }} | {{ strtoupper(Auth::user()->role) }}
                        </span>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" style="padding: 7px 15px; background: #e74a3b; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 12px; font-weight: 600; transition: 0.3s;">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            <div class="p-8">
                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                        {{ session('error') }}
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>