
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SiMartabak') - Martabak Pecenongan 78</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f6f1eb;
            color: #302015;
        }

        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            background: #28170d;
            color: #fff;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand {
            padding: 0 12px 28px;
            border-bottom: 1px solid rgba(255,255,255,.15);
            margin-bottom: 25px;
        }

        .brand h2 {
            font-size: 23px;
            color: #e8a334;
            margin-bottom: 7px;
        }

        .brand p {
            font-size: 11px;
            color: #d6c8bc;
            line-height: 1.5;
        }

        .nav-title {
            color: #a99483;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .sidebar nav a {
            display: block;
            text-decoration: none;
            color: #e8ded5;
            padding: 13px 14px;
            border-radius: 9px;
            margin-bottom: 6px;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar nav a:hover {
            background: rgba(232,163,52,.15);
            color: #e8a334;
        }

        .sidebar nav a.active {
            background: #e8a334;
            color: #28170d;
            font-weight: bold;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
            border-top: 1px solid rgba(255,255,255,.15);
        }

        .user-info {
            padding: 0 10px 17px;
            color: #e8ded5;
            font-size: 13px;
            line-height: 1.6;
        }

        .user-info small {
            color: #b9a797;
        }

        .logout-button {
            width: 100%;
            border: 1px solid #a95c42;
            background: transparent;
            color: #f0b5a2;
            padding: 11px;
            border-radius: 9px;
            cursor: pointer;
            font-size: 13px;
            text-align: left;
        }

        .logout-button:hover {
            background: #a95c42;
            color: white;
        }

        /* MAIN CONTENT */
        .main-area {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            background: #fff;
            padding: 20px 32px;
            border-bottom: 1px solid #eadfd4;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h3 {
            font-size: 18px;
            color: #302015;
        }

        .topbar span {
            font-size: 12px;
            color: #88786b;
        }

        .content {
            padding: 30px 32px;
        }

        /* PESAN NOTIFIKASI */
        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #e5f3e8;
            color: #28643a;
            border: 1px solid #c6e4cd;
        }

        .alert-danger {
            background: #fbe8e5;
            color: #963d32;
            border: 1px solid #efc8c1;
        }

        /* KOMPONEN DASAR */
        .card {
            background: #fff;
            border-radius: 16px;
            padding: 23px;
            border: 1px solid #eee5dc;
            box-shadow: 0 3px 12px rgba(40,23,13,.04);
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 9px;
            padding: 11px 17px;
            background: #e8a334;
            color: #28170d;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
        }

        .btn:hover {
            background: #d8911e;
        }

        .btn-secondary {
            background: #eee5dc;
            color: #302015;
        }

        .btn-danger {
            background: #a94335;
            color: white;
        }

        input, select, textarea {
            font-family: Arial, sans-serif;
        }

        @media (max-width: 800px) {
            .app-container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .brand {
                padding-bottom: 15px;
                margin-bottom: 15px;
            }

            .sidebar nav {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .sidebar nav a {
                margin: 0;
                padding: 10px;
            }

            .sidebar-bottom {
                margin-top: 15px;
            }

            .content {
                padding: 20px 15px;
            }

            .topbar {
                padding: 16px;
            }
        }
    </style>
</head>

<body>
<div class="app-container">

    @auth
    <aside class="sidebar">

        <div class="brand">
            <h2>SiMartabak</h2>
            <p>Martabak Pecenongan 78<br>Cabang Tebet</p>
        </div>

        <div class="nav-title">MENU UTAMA</div>

        <nav>
            @if(Route::has('dashboard'))
                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
            @endif

            @if(Route::has('menus.index'))
                <a href="{{ route('menus.index') }}"
                   class="{{ request()->routeIs('menus.*') ? 'active' : '' }}">
                    Menu Martabak
                </a>
            @endif

            @if(Route::has('bahan-baku.index'))
                <a href="{{ route('bahan-baku.index') }}"
                   class="{{ request()->routeIs('bahan-baku.*') ? 'active' : '' }}">
                    Bahan Baku
                </a>
            @endif

            @if(Route::has('transaksi.index'))
                <a href="{{ route('transaksi.index') }}"
                   class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                    Transaksi
                </a>
            @endif

            @if(Route::has('catatan-stok.index'))
                <a href="{{ route('catatan-stok.index') }}"
                   class="{{ request()->routeIs('catatan-stok.*') ? 'active' : '' }}">
                    Catatan Stok
                </a>
            @endif

            @if(Route::has('laporan.index'))
                <a href="{{ route('laporan.index') }}"
                   class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                    Laporan
                </a>
            @endif

            @if(auth()->user()->role === 'pemilik' && Route::has('users.index'))
                <a href="{{ route('users.index') }}"
                   class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                    Pengguna
                </a>
            @endif
        </nav>

        <div class="sidebar-bottom">
            <div class="user-info">
                <strong>{{ auth()->user()->name }}</strong><br>
                <small>{{ ucfirst(auth()->user()->role) }}</small>
            </div>

            @if(Route::has('logout'))
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-button">
                        Keluar dari Sistem
                    </button>
                </form>
            @endif
        </div>

    </aside>
    @endauth

    <main class="main-area">

        @auth
        <header class="topbar">
            <h3>@yield('page-heading', 'SiMartabak')</h3>
            <span>Sistem Manajemen Martabak Pecenongan 78</span>
        </header>
        @endauth

        <section class="content">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>
                    <ul style="margin: 8px 0 0 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </section>
    </main>

</div>
</body>
</html>
