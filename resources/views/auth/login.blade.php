<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SiMartabak</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <style>
        * { 
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #2c1e16;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow-x: hidden;
            background-color: #2b180e;
            background-image: url("{{ asset('images/martabak.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .bg-overlay {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background: linear-gradient(
                135deg,
                rgba(28, 14, 7, 0.56) 0%,
                rgba(43, 22, 10, 0.44) 50%,
                rgba(24, 12, 6, 0.60) 100%
            );
        }

        .login-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            background: #fdf9f3;
            border: 1px solid rgba(223, 157, 54, 0.35);
            border-radius: 22px;
            padding: 30px 30px 34px;
            box-shadow: 0 24px 55px rgba(0, 0, 0, 0.36);
        }

        .logo-box {
            margin-bottom: 12px;
        }

        .logo-box img {
            max-height: 78px;
            width: auto;
            max-width: 100%;
            object-fit: contain;
            display: block;
        }

        .brand-title {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 0.4px;
            color: #23160e;
            margin-bottom: 4px;
        }

        .branch-sub {
            font-size: 13px;
            color: #6f5b4e;
            margin-bottom: 22px;
        }

        .alert-error {
            background: #fff1f0;
            border: 1px solid #ffa39e;
            color: #cf1322;
            padding: 11px 14px;
            border-radius: 10px;
            font-size: 13.5px;
            margin-bottom: 16px;
            line-height: 1.45;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: #2c1c12;
            margin-bottom: 6px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 11px 14px;
            border-radius: 10px;
            border: 1px solid #d8cfc4;
            background: #ffffff;
            font-size: 14px;
            color: #23160e;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input[type="email"]::placeholder,
        input[type="password"]::placeholder {
            color: #a3978e;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #c97c1e;
            box-shadow: 0 0 0 3px rgba(201, 124, 30, 0.18);
        }

        .btn-submit {
            width: 100%;
            margin-top: 6px;
            padding: 12px 16px;
            border: none;
            border-radius: 10px;
            background: #e3a038;
            color: #23160e;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
        }

        .btn-submit:hover {
            background: #d28d24;
            transform: translateY(-1px);
        }

        .helper-text {
            margin-top: 16px;
            font-size: 12.5px;
            color: #776458;
            text-align: center;
            line-height: 1.45;
        }
    </style>
</head>
<body>
    <div class="bg-overlay"></div>

    <div class="login-card">
        <div class="logo-box">
            <img src="{{ asset('images/logo.png') }}" alt="Logo SiMartabak">
        </div>
        <div class="brand-title">SIMARTABAK</div>
        <div class="branch-sub">Martabak Pecenongan 78 • Cabang Tebet</div>

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Kata sandi</label>
                <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" required>
            </div>

            <button type="submit" class="btn-submit">Masuk</button>
        </form>

        <div class="helper-text">
            Pemilik dan Staf 
        </div>
    </div>
</body>
</html>