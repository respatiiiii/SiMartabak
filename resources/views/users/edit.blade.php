<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Pengguna - SiMartabak</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f6f1ea;
            color: #24160d;
            min-height: 100vh;
            display: flex;
        }
        .sidebar {
            width: 245px; background: #24150c; color: #f5ece2;
            display: flex; flex-direction: column; justify-content: space-between;
            padding: 24px 16px; flex-shrink: 0;
        }
        .brand {
            display: flex; align-items: center; gap: 10px;
            padding: 0 8px 22px; border-bottom: 1px solid rgba(255,255,255,0.08); margin-bottom: 18px;
        }
        .brand-logo {
            width: 36px; height: 36px; border-radius: 10px; background: #e3a038; color: #24150c;
            font-weight: 800; font-size: 18px; display: flex; align-items: center; justify-content: center;
        }
        .brand-name { font-size: 17px; font-weight: 800; color: #fff; }
        .menu-list { list-style: none; display: flex; flex-direction: column; gap: 6px; }
        .menu-item a { display: block; padding: 10px 12px; border-radius: 10px; text-decoration: none; font-size: 14px; color: #cbbba9; }
        .menu-item.active a { background: #e3a038; color: #24150c; font-weight: 700; }
        .sidebar-footer { border-top: 1px solid rgba(255,255,255,0.1); padding-top: 16px; }
        .user-box { padding: 0 8px 12px; }
        .user-name { font-size: 14px; font-weight: 700; color: #fff; }
        .user-role {
            display: inline-block; margin-top: 4px; font-size: 11.5px; font-weight: 700;
            padding: 3px 9px; border-radius: 999px; background: rgba(227,160,56,0.2); color: #f3bd63;
        }
        .btn-logout {
            width: 100%; padding: 10px 12px; border: 1px solid rgba(255,255,255,0.16);
            border-radius: 10px; background: rgba(255,255,255,0.06); color: #f8ece0; font-size: 13.5px; font-weight: 600; cursor: pointer;
        }
        .main { flex: 1; padding: 28px 32px; }
        .form-card {
            max-width: 520px; background: #ffffff; border: 1px solid #eadfd2;
            border-radius: 16px; padding: 26px 28px; box-shadow: 0 4px 14px rgba(36,22,13,0.04);
        }
        .back-link { display: inline-block; text-decoration: none; font-size: 13.5px; font-weight: 600; color: #8e4312; margin-bottom: 12px; }
        h2 { font-size: 22px; margin-bottom: 18px; }
        .alert-error { background: #fff1f0; border: 1px solid #ffa39e; color: #cf1322; padding: 11px 14px; border-radius: 10px; font-size: 13.5px; margin-bottom: 16px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-size: 13.5px; font-weight: 600; margin-bottom: 6px; }
        input[type="text"], input[type="email"], input[type="password"], select {
            width: 100%; padding: 10px 13px; border-radius: 10px; border: 1px solid #d8cfc4; font-size: 14px;
        }
        .checkbox-row { display: flex; align-items: center; gap: 8px; margin-bottom: 18px; }
        .checkbox-row label { margin-bottom: 0; }
        .btn-submit {
            padding: 11px 18px; border: none; border-radius: 10px; background: #e3a038;
            color: #24150c; font-size: 14px; font-weight: 700; cursor: pointer;
        }
        @media (max-width: 900px) { body { flex-direction: column; } .sidebar { width: 100%; } }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div>
            <div class="brand">
                <div class="brand-logo">M</div>
                <div class="brand-name">SIMARTABAK</div>
            </div>
            <ul class="menu-list">
                <li class="menu-item"><a href="{{ route('dashboard') }}">• Dashboard</a></li>
                <li class="menu-item active"><a href="{{ route('users.index') }}">• Pengguna</a></li>
            </ul>
        </div>
        <div class="sidebar-footer">
            <div class="user-box">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">Pemilik</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <div class="form-card">
            <a href="{{ route('users.index') }}" class="back-link">← Kembali ke Daftar Pengguna</a>
            <h2>Ubah Pengguna</h2>

            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('users.update', $user) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="form-group">
                    <label for="password">Kata Sandi Baru (kosongkan jika tidak diubah)</label>
                    <input id="password" type="password" name="password">
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role" required>
                        <option value="staf" {{ old('role', $user->role) === 'staf' ? 'selected' : '' }}>Staf</option>
                        <option value="pemilik" {{ old('role', $user->role) === 'pemilik' ? 'selected' : '' }}>Pemilik</option>
                    </select>
                </div>

                <div class="checkbox-row">
                    <input id="is_active" type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                    <label for="is_active">Akun Aktif</label>
                </div>

                <button type="submit" class="btn-submit">Simpan Perubahan</button>
            </form>
        </div>
    </main>
</body>
</html>