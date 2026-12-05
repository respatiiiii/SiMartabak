<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SiMartabak')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #1f2937;
        }
        .wrapper {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 240px;
            background: #111827;
            color: #f9fafb;
            padding: 20px 16px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .brand {
            font-size: 18px;
            font-weight: bold;
            padding-bottom: 12px;
            border-bottom: 1px solid #374151;
        }
        .nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .nav a {
            color: #d1d5db;
            text-decoration: none;
            padding: 8px 10px;
            border-radius: 6px;
            font-size: 14px;
        }
        .nav a:hover, .nav a.active {
            background: #2563eb;
            color: #ffffff;
        }
        .nav-section {
            font-size: 11px;
            text-transform: uppercase;
            color: #9ca3af;
            margin-top: 10px;
            padding: 0 10px;
        }
        .content {
            flex: 1;
            padding: 24px;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #ffffff;
            padding: 12px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #e5e7eb;
        }
        .card {
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        .alert-success {
            background: #ecfdf5;
            border: 1px solid #10b981;
            color: #065f46;
            padding: 12px 14px;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        .alert-error {
            background: #fef2f2;
            border: 1px solid #ef4444;
            color: #991b1b;
            padding: 12px 14px;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        .btn {
            padding: 7px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-danger {
            background: #dc2626;
            color: #fff;
        }
    </style>
    @stack('styles')
</head>
<body>
@auth
<div class="wrapper">
    <aside class="sidebar">
        <div class="brand">SiMartabak POS</div>

        <nav class="nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('transaksi.index') }}" class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                Transaksi Penjualan
            </a>
            <a href="{{ route('bahan-baku.index') }}" class="{{ request()->routeIs('bahan-baku.index') ? 'active' : '' }}">
                Stok Bahan Baku
            </a>
            <a href="{{ route('menus.index') }}" class="{{ request()->routeIs('menus.index') ? 'active' : '' }}">
                Daftar Menu
            </a>
            <a href="{{ route('catatan-stok.index') }}" class="{{ request()->routeIs('catatan-stok.*') ? 'active' : '' }}">
                Catatan Stok Harian
            </a>

            @if(auth()->user()->role === 'pemilik')
                <div class="nav-section">Kelola Pemilik</div>
                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                    Pengguna
                </a>
                <a href="{{ route('bahan-baku.create') }}" class="{{ request()->routeIs('bahan-baku.create') ? 'active' : '' }}">
                    + Bahan Baku
                </a>
                <a href="{{ route('menus.create') }}" class="{{ request()->routeIs('menus.create') ? 'active' : '' }}">
                    + Menu & Komposisi
                </a>
                <a href="{{ route('laporan.penjualan') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                    Laporan Penjualan
                </a>
            @endif
        </nav>
    </aside>

    <main class="content">
        <div class="topbar">
            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <span style="color:#6b7280; font-size: 13px;">({{ ucfirst(auth()->user()->role) }})</span>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                <ul style="margin:0; padding-left:18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            @yield('content')
        </div>
    </main>
</div>
@else
    <main class="content">
        @yield('content')
    </main>
@endauth

@stack('scripts')
</body>
</html>