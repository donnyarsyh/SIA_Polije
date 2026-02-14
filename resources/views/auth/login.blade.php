<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - SIA Polije</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body class="login-page">
    <div class="main-wrapper">
        <div class="left-panel">
            <div class="header-logo">
                <img src="{{ asset('images/polije.png') }}" alt="Logo">
                <span>SIA Polije</span>
            </div>
            
            <div class="content-welcome">
                <h1>Selamat Datang!</h1>
                <p>Sistem Informasi Akademik<br>Politeknik Negeri Jember</p>
                <a href="{{ url('/register') }}" class="outline-btn">Sign Up</a>
            </div>
        </div>

        <div class="right-panel">
            <div class="form-wrapper">
                <h2 class="form-title">Sign In</h2>
                <p class="form-desc">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="input-field">
                        <img src="{{ asset('images/logo-nim.png') }}" class="icon" alt="">
                        <input type="text" name="nim" placeholder="NIM/NIP" required>
                    </div>

                    <div class="input-field">
                        <img src="{{ asset('images/logo-pass.png') }}" class="icon" alt="">
                        <input type="password" name="password" placeholder="Password" required>
                    </div>

                    <div class="forgot-link-container">
                        <a href="#" class="forgot-link">Lupa Password?</a>
                    </div>

                    <div class="action-container">
                        <button type="submit" class="solid-btn">Sign In</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>