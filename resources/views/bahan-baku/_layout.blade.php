<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SiMartabak</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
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
            width: 245px;
            height: 100vh;
            min-height: 100vh;
            background: #24150c;
            color: #f5ece2;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px 16px;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            overflow-y: auto;
        }

        .brand {
            display: flex; align-items: center; gap: 10px;
            padding: 0 8px 22px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            margin-bottom: 18px;
        }
        .brand img { height: 36px; width: auto; max-width: 140px; object-fit: contain; border-radius: 8px; }
        .brand-name { font-size: 17px; font-weight: 800; letter-spacing: 0.5px; color: #ffffff; }
        .menu-list { list-style: none; display: flex; flex-direction: column; gap: 6px; }
        .menu-item a, .menu-item span {
            display: flex; align-items: center; justify-content: space-between;
            padding: 10px 12px; border-radius: 10px; text-decoration: none;
            font-size: 14px; font-weight: 500; color: #cbbba9;
            transition: background 0.18s, color 0.18s;
        }
        .menu-item a:hover { background: rgba(255, 255, 255, 0.08); color: #ffffff; }
        .menu-item.active a { background: #e3a038; color: #24150c; font-weight: 700; }
        .menu-item.soon span { opacity: 0.58; cursor: default; }
        .tag-soon { font-size: 10px; background: rgba(255,255,255,0.1); padding: 2px 6px; border-radius: 6px; color: #e6d5c3; }
        .sidebar-footer {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 16px;
            margin-top: auto;
        }
        .user-box { padding: 0 8px 12px; }
        .user-name { font-size: 14px; font-weight: 700; color: #ffffff; }
        .user-role {
            display: inline-block; margin-top: 4px; font-size: 11.5px; font-weight: 700;
            padding: 3px 9px; border-radius: 999px;
            background: rgba(227,160,56,0.2); color: #f3bd63;
        }
        .btn-logout {
            width: 100%; padding: 10px 12px; border: 1px solid rgba(255,255,255,0.16);
            border-radius: 10px; background: rgba(255,255,255,0.06);
            color: #f8ece0; font-size: 13.5px; font-weight: 600; cursor: pointer; transition: background 0.2s;
        }
        .btn-logout:hover { background: #b91c1c; border-color: #b91c1c; color: #ffffff; }

        /* ===== Konten ===== */
        .main { flex: 1; min-width: 0; padding: 28px 32px; overflow-y: auto; }
        .page-header {
            display: flex; flex-wrap: wrap; justify-content: space-between;
            align-items: center; gap: 14px; margin-bottom: 24px;
        }
        .page-title { font-size: 24px; font-weight: 800; color: #24160d; }
        .page-subtitle { font-size: 13.5px; color: #776457; margin-top: 3px; }

        .btn {
            display: inline-block; padding: 10px 16px; border-radius: 10px;
            border: 1px solid transparent; font: inherit; font-size: 13.5px; font-weight: 700;
            text-decoration: none; text-align: center; cursor: pointer;
        }
        .btn-primary { background: #e3a038; color: #24150c; }
        .btn-primary:hover { background: #d28d24; }
        .btn-outline { background: #ffffff; border-color: #d5c7b8; color: #2c1c12; font-weight: 600; }
        .btn-outline:hover { background: #faf5ee; }

        .alert { padding: 12px 16px; border-radius: 12px; margin-bottom: 18px; font-size: 14px; }
        .alert-success { background: #edfdf2; border: 1px solid #b7ebc6; color: #166534; }
        .alert-danger  { background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; }

        .card {
            background: #ffffff; border: 1px solid #eadfd2; border-radius: 16px;
            padding: 22px; box-shadow: 0 4px 14px rgba(36, 22, 13, 0.04);
        }
        .card.table-wrap { padding: 0; overflow-x: auto; }

        /* Form & filter */
        .field { margin-bottom: 16px; }
        .field label { display: block; font-size: 13.5px; font-weight: 600; color: #2c1c12; margin-bottom: 6px; }
        .input, .select {
            width: 100%; padding: 11px 14px; border-radius: 10px;
            border: 1px solid #d8cfc4; background: #ffffff;
            font: inherit; font-size: 14px; color: #23160e;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .input::placeholder { color: #a3978e; }
        .input:focus, .select:focus { outline: none; border-color: #c97c1e; box-shadow: 0 0 0 3px rgba(201,124,30,0.18); }
        .input.is-invalid { border-color: #b91c1c; }
        .error-text { color: #b91c1c; font-size: 12.5px; margin-top: 5px; }
        .filters { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px; }
        .filters .input { width: 300px; max-width: 100%; }
        .filters .select { width: auto; min-width: 150px; }

        /* Tabel (sama dengan halaman Pengguna) */
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th {
            background: #faf5ee; color: #4a3525; text-align: left;
            padding: 14px 16px; font-weight: 700; border-bottom: 1px solid #eadfd2; white-space: nowrap;
        }
        td { padding: 13px 16px; border-bottom: 1px solid #f3ebe0; color: #2c1e16; }
        tbody tr:last-child td { border-bottom: none; }
        .pill { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        .pill-danger { background: #fee2e2; color: #991b1b; }
        .pill-ok { background: #dcfce7; color: #166534; }
        .actions { display: flex; align-items: center; gap: 6px; }
        .link-action {
            display: inline-block; text-decoration: none; cursor: pointer; font: inherit;
            background: #fff3e4; color: #8e4312; border: 1px solid #e7be8d;
            padding: 6px 12px; border-radius: 8px; font-size: 12.5px; font-weight: 600;
        }
        .link-action.danger { background: #fff1f0; color: #b91c1c; border-color: #fecaca; }
        .empty { text-align: center; color: #776457; padding: 28px 0; }

        /* Paginasi */
        .pager { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 16px; }
        .pager a, .pager span {
            min-width: 36px; height: 36px; padding: 0 12px; display: inline-flex;
            align-items: center; justify-content: center; border-radius: 8px;
            font-size: 13.5px; text-decoration: none; color: #24160d;
            background: #ffffff; border: 1px solid #eadfd2;
        }
        .pager .current { background: #e3a038; border-color: #e3a038; font-weight: 700; }
        .pager .disabled { opacity: .45; }

        @media (max-width: 900px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; }
        }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid #eee5da;
            border-radius: 14px;
        }

        .table-wrap table {
            width: 100%;
            border-collapse: collapse;
        }

        .table-wrap thead th {
            background: #f8f3ed;
            color: #554638;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            padding: 13px 14px;
            border-bottom: 1px solid #e9dfd3;
            text-transform: none;
        }

        .table-wrap tbody td {
            padding: 13px 14px;
            font-size: 13px;
            border-bottom: 1px solid #eee9e2;
            color: #3d332c;
        }

        .table-wrap tbody tr:last-child td {
            border-bottom: none;
        }

        .table-wrap tbody tr:hover {
            background: #fdfaf6;
        }
            
        .card.table-wrap {
            padding: 0;
            overflow: hidden;
        }

        .card.table-wrap table {
            width: 100%;
            border-collapse: collapse;
        }

        .card.table-wrap thead th {
        text-transform: none !important;
        }
    </style>
</head>
<body>
@php
    $isOwner = auth()->user()->role === 'pemilik';

    $nav = $isOwner
        ? [
            ['Dashboard', 'dashboard'],
            ['Menu Martabak', 'menus.index'],
            ['Bahan Baku', 'bahan-baku.index'],
            ['Transaksi', 'transaksi.index'],
            ['Catatan Stok', 'catatan-stok.index'],
            ['Laporan', 'laporan.index'],
            ['Pengguna', 'users.index'],
        ]
        : [
            ['Dashboard', 'dashboard'],
            ['Kasir', 'transaksi.create'],
            ['Riwayat Transaksi', 'transaksi.index'],
            ['Menu Martabak', 'menus.index'],
            ['Bahan Baku', 'bahan-baku.index'],
            ['Catatan Stok', 'catatan-stok.index'],
        ];
@endphp

<aside class="sidebar">
    <div>
        <div class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo SiMartabak">
            <div class="brand-name">SIMARTABAK</div>
        </div>

        <ul class="menu-list">
            @foreach ($nav as [$label, $routeName])
                @if (Route::has($routeName))
                    
                    <li class="menu-item {{ (
                        ($routeName === 'menus.index' && request()->routeIs('menus.*')) ||
                        ($routeName === 'bahan-baku.index' && request()->routeIs('bahan-baku.*')) ||
                        request()->routeIs($routeName)
                    ) ? 'active' : '' }}">

                        <a href="{{ route($routeName) }}">• {{ $label }}</a>
                    </li>
                @else
                    <li class="menu-item soon"><span>• {{ $label }} <small class="tag-soon">Tim</small></span></li>
                @endif
            @endforeach
        </ul>
    </div>

    <div class="sidebar-footer">
        <div class="user-box">
            <div class="user-name">{{ auth()->user()->name }}</div>
            <div class="user-role">{{ $isOwner ? 'Pemilik' : 'Staf' }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</aside>

<main class="main">
    @yield('content')
</main>
</body>
</html>