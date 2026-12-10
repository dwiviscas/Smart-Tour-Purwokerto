<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Tour</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
            * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            background: #f3f7ff;
        }

        .container {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* BAGIAN KIRI */
        .left {
            width: 50%;
            padding: 65px 9%;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(120deg,
                rgba(5, 30, 72, .96),
                rgba(15, 75, 155, .78)),
                url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=1200')
                center/cover;
        }

        .logo {
            font-size: 25px;
            font-weight: 700; 
            margin-bottom: 75px;
        }

        .logo span {
            color: #70aaff;
        }

        .welcome {
            font-size: 45px;
            font-weight: 500;
        }

        .brand {
            font-size: 64px;
            font-weight: 800;
            line-height: 1.2;
        }

        .description {
            margin-top: 25px;
            max-width: 480px;
            font-size: 16px;
            line-height: 1.8;
            color: #dceaff;
        }

        .features {
            margin-top: 45px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 17px;
            font-size: 15px;
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: rgba(255,255,255,.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        /* BAGIAN KANAN */
        .right {
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            background: #f3f7ff;
        }

        .login-card {
            width: 100%;
            max-width: 520px;
            padding: 50px 45px;
            background: white;
            border-radius: 28px;
            box-shadow: 0 15px 50px rgba(36, 91, 170, .10);

        }

        .icon-user {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #e7efff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            margin-bottom: 15px;
        }

        .login-card h1 {
            color: #142f59;
            font-size: 38px;
            font-weight: 700;
        }

        .subtitle {
            color: #758197;
            margin-top: 8px;
            margin-bottom: 35px;
            font-size: 14px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 23px;
        }

        .form-group label {
            display: block;
            color: #17345e;
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            height: 55px;
            padding: 0 18px;
            border: 1px solid #d6e1f5;
            background: #f5f8ff;
            border-radius: 13px;
            font-size: 14px;
            outline: none;
            transition: .3s;
        }

        .form-group input:focus {
            border-color: #2767e8;
            box-shadow: 0 0 0 4px rgba(39,103,232,.10);
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 5px 0 28px;
            font-size: 13px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #344765;
        }

        .remember input {
            accent-color: #2463e8;
            width: 16px;
            height: 16px;
        }

        .forgot {
            color: #2463e8;
            text-decoration: none;
            font-weight: 500;
        }

        .btn-login {
            width: 100%;
            height: 58px;
            border: none;
            border-radius: 13px;
            background: linear-gradient(110deg, #2875f5, #1555d9);
            color: white;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: .3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 20px rgba(37,99,235,.25);
        }

        .footer { 
            text-align: center;
            margin-top: 30px;
            color: #929db0;
            font-size: 12px;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        /* RESPONSIVE */
        /* @media(max-width: 850px) {
            .container {
                flex-direction: column;
            }

            .left, .right {
                width: 100%;
            }

            .left {
                min-height: 380px;
                padding: 45px 8%;
            }

            .logo {
                margin-bottom: 35px;
            }

            .welcome {
                font-size: 30px;
            }

            .brand {
                font-size: 43px;
            }

            .features {
                margin-top: 25px;
            }

            .right {
                padding: 35px 20px;
            }

            .login-card {
                padding: 35px 25px;
            }
        }

        @media(max-width: 400px) {
            .options {
                align-items: flex-start;
                gap: 10px;
                flex-direction: column;
            }
        } */
</style>
</head>

<body>

<div class="container">

    <!-- PANEL KIRI -->
    <div class="left">

        <div class="logo">
            <img src="logo.jpeg" alt="profil" width="200px" height="230px">
            ✈ Smart <span>Tour</span>
        </div>

        <marquee><div class="welcome">Welcome To</div></marquee>
        <div class="brand">Smart Tour</div>

        <p class="description">
            Sistem Informasi Manajemen Operasional
            Smart Tour Purwokerto.
        </p>

        <div class="features">

            <div class="feature">
                <div class="feature-icon">🧳</div>
                <span>Kelola Perjalanan</span>
            </div>

            <div class="feature">
                <div class="feature-icon">📊</div>
                <span>Pantau Operasional</span>
            </div>

            <div class="feature">
                <div class="feature-icon">🛡️</div>
                <span>Akses Aman & Terpercaya</span>
            </div>

        </div>
    </div>

    <!-- PANEL KANAN -->
    <div class="right">

        <div class="login-card">

            <h1>Masuk</h1>

            <p class="subtitle">
                Untuk Pimpinan, Admin, Tour Leader,
                dan Tim Medis.
            </p>

            @if(session('error'))
                <p class="error">{{ session('error') }}</p>
            @endif

            @if($errors->any())
                <p class="error">{{ $errors->first() }}</p>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Kata Sandi</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        required
                    >
                </div>

                <div class="options">
                    <label class="remember">
                        <input type="checkbox" name="remember">
                        Ingat saya
                    </label>

                    <a href="#" class="forgot">
                        Lupa kata sandi?
                    </a>
                </div>

                <button type="submit" class="btn-login">
                    Masuk →
                </button>

            </form>

            <div class="footer">
                Hubungi admin untuk akses.
            </div>

        </div>

    </div>

</div>

</body>
</html>
