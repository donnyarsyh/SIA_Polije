<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - SIA Polije</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body class="register-page">
    <div class="main-wrapper">
        <div class="right-panel"> <div class="form-wrapper">
                <h2 class="form-title">Sign Up</h2>
                <p class="form-desc">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                
                <form action="{{ route('register.post')}}" method="POST">
                    @csrf
                    <div class="input-field">
                        <img src="{{ asset('images/logo-student.png') }}" class="icon" alt="student">
                        <select name="role" required style="background: transparent; border: none; outline: none; width: 100%; margin-left: 15px; font-size: 16px; color: var(--text-main); cursor: pointer; -webkit-appearance: none; -moz-appearance: none; appearance: none;">
                            <option value="" disabled selected>Daftar Sebagai</option>
                            <option value="mahasiswa">Mahasiswa (Gunakan NIM)</option>
                            <option value="dosen">Dosen (Gunakan NIP)</option>
                        </select>
                    </div>

                    <div class="input-field">
                        <img src="{{ asset('images/logo-user.png') }}" class="icon" alt="username">
                        <input type="text" name="name" placeholder="Nama Lengkap" required>
                    </div>

                    <div class="input-field">
                        <img src="{{ asset('images/logo-nim.png') }}" class="icon" alt="nim/nip">
                        <input type="text" name="nim" placeholder="NIM/NIP" required>
                    </div>

                    <div class="input-field">
                        <img src="{{ asset('images/logo-pass.png') }}" class="icon" alt="password">
                        <input type="password" name="password" placeholder="Password" required>
                    </div>

                    <div class="action-container" style="margin-top: 30px;">
                        <button type="submit" class="solid-btn">Sign Up</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="left-panel">
            <div class="header-logo" style="justify-content: flex-end;">
                <span>SIA Polije</span>
                <img src="{{ asset('images/polije.png') }}" alt="Logo">
            </div>
            
            <div class="content-welcome">
                <h1>Buat Akun</h1>
                <p>Sistem Informasi Akademik<br>Politeknik Negeri Jember</p>
                <a href="{{ url('/login') }}" class="outline-btn">Sign In</a>
            </div>
        </div>
    </div>
</body>
</html>