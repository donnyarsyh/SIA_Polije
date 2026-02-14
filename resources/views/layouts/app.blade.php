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
                <a href="{{ route('mahasiswa.index') }}" class="nav-item {{ request()->is('mahasiswa*') ? 'active' : '' }}">
                    <span class="nav-icon">🎓</span> Mahasiswa
                </a>
                <a href="{{ route('dosen.index') }}" class="nav-item {{ request()->is('dosen*') ? 'active' : '' }}">
                    <span class="nav-icon">👨‍🏫</span> Dosen
                </a>
                <a href="{{ route('matakuliah.index') }}" class="nav-item {{ request()->is('matakuliah*') ? 'active' : '' }}">
                    <span class="nav-icon">📚</span> Mata Kuliah
                </a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="content-header" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 30px; background: white; border-bottom: 1px solid #eee;">
                <h1 style="font-size: 1.5rem; font-weight: bold; color: #333;">@yield('title')</h1>
                
                <div class="user-area" style="display: flex; align-items: center; gap: 20px;">
                    <div class="user-info" style="text-align: right;">
                        <p style="margin: 0; font-weight: bold; color: #4e73df;">{{ Auth::user()->name }}</p>
                        <span style="font-size: 12px; color: #888;">{{ Auth::user()->nim }} ({{ ucfirst(Auth::user()->role) }})</span>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" style="padding: 5px 12px; background: #e74a3b; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 12px; font-weight: 600;">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            @yield('content')
        </main>
    </div>
</body>
</html>