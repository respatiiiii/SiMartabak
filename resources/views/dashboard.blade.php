<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SiMartabak</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f6f1ea;
            color: #24160d;
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar Kiri */
        .sidebar {
            width: 245px;
            background: #24150c;
            color: #f5ece2;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px 16px;
            flex-shrink: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 8px 22px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            margin-bottom: 18px;
        }

        .brand-logo {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #e3a038;
            color: #24150c;
            font-weight: 800;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-name {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #ffffff;
        }

        .menu-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .menu-item a,
        .menu-item span {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            color: #cbbba9;
            transition: background 0.18s, color 0.18s;
        }

        .menu-item a:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }

        .menu-item.active a {
            background: #e3a038;
            color: #24150c;
            font-weight: 700;
        }

        .menu-item.soon span {
            opacity: 0.58;
            cursor: default;
        }

        .tag-soon {
            font-size: 10px;
            background: rgba(255, 255, 255, 0.1);
            padding: 2px 6px;
            border-radius: 6px;
            color: #e6d5c3;
        }

        .sidebar-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 16px;
        }

        .user-box {
            padding: 0 8px 12px;
        }

        .user-name {
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
        }

        .user-role {
            display: inline-block;
            margin-top: 4px;
            font-size: 11.5px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            background: rgba(227, 160, 56, 0.2);
            color: #f3bd63;
        }

        .btn-logout {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.06);
            color: #f8ece0;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-logout:hover {
            background: #b91c1c;
            border-color: #b91c1c;
            color: #ffffff;
        }

        /* Konten Utama */
        .main {
            flex: 1;
            padding: 28px 32px;
            overflow-y: auto;
        }

        .page-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 800;
            color: #24160d;
        }

        .page-subtitle {
            font-size: 13.5px;
            color: #776457;
            margin-top: 3px;
        }

        .btn-outline {
            padding: 9px 15px;
            border-radius: 10px;
            border: 1px solid #d5c7b8;
            background: #ffffff;
            color: #2c1c12;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-primary {
            padding: 9px 16px;
            border-radius: 10px;
            border: none;
            background: #e3a038;
            color: #24150c;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        /* 4 Kartu Ringkasan */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: #ffffff;
            border: 1px solid #eadfd2;
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: 0 4px 14px rgba(36, 22, 13, 0.04);
        }

        .stat-label {
            font-size: 13px;
            color: #7a685b;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 22px;
            font-weight: 800;
            color: #24160d;
        }

        .stat-value.warn {
            color: #c2410c;
        }

        /* Grid Bawah: Grafik & Peringatan Stok */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 18px;
        }

        @media (max-width: 900px) {
            body {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
            }
            .bottom-grid {
                grid-template-columns: 1fr;
            }
        }

        .panel {
            background: #ffffff;
            border: 1px solid #eadfd2;
            border-radius: 16px;
            padding: 20px 22px;
            box-shadow: 0 4px 14px rgba(36, 22, 13, 0.04);
        }

        .panel-title {
            font-size: 16px;
            font-weight: 700;
            color: #24160d;
            margin-bottom: 16px;
        }

        .bar-chart {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 10px;
            height: 170px;
            padding-top: 12px;
            border-bottom: 1px solid #efe6db;
        }

        .bar-col {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            height: 100%;
            justify-content: flex-end;
        }

        .bar-fill {
            width: 100%;
            max-width: 36px;
            background: linear-gradient(180deg, #e3a038 0%, #c87b1a 100%);
            border-radius: 8px 8px 0 0;
        }

        .bar-day {
            font-size: 12px;
            color: #776457;
            font-weight: 600;
        }

        .stock-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .stock-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 11px 14px;
            border-radius: 12px;
            background: #fff9f2;
            border: 1px solid #f2dec4;
            font-size: 14px;
        }

        .stock-badge {
            background: #ffedd5;
            color: #9a3412;
            font-weight: 700;
            font-size: 12.5px;
            padding: 4px 10px;
            border-radius: 999px;
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div>
            <div class="brand">
                 <img src="{{ asset('images/logo.png') }}" alt="Logo SiMartabak" style="height: 36px; width: auto; max-width: 140px; object-fit: contain; border-radius: 8px;">
                 <div class="brand-name">SIMARTABAK</div>
            </div>

            <ul class="menu-list">
                <li class="menu-item active">
                    <a href="{{ route('dashboard') }}">• Dashboard</a>
                </li>

                @if (auth()->user()->role === 'pemilik')
                    <li class="menu-item"><a href="{{ route('menus.index') }}">• Menu Martabak</a></li>
                    <li class="menu-item"><a href="{{ route('bahan-baku.index') }}">• Bahan Baku</a></li>
                    <li class="menu-item soon"><span>• Transaksi <small class="tag-soon">Tim</small></span></li>
                    <li class="menu-item soon"><span>• Catatan Stok <small class="tag-soon">Tim</small></span></li>
                    <li class="menu-item soon"><span>• Laporan <small class="tag-soon">Tim</small></span></li>
                    <li class="menu-item">
                        <a href="{{ route('users.index') }}">• Pengguna</a>
                    </li>
                @else
                    <li class="menu-item soon"><span>• Kasir <small class="tag-soon">Tim</small></span></li>
                    <li class="menu-item soon"><span>• Riwayat Transaksi <small class="tag-soon">Tim</small></span></li>
                    <li class="menu-item"><a href="{{ route('menus.index') }}">• Menu Martabak</a></li>
                    <li class="menu-item"><a href="{{ route('bahan-baku.index') }}">• Bahan Baku</a></li>
                    <li class="menu-item soon"><span>• Catatan Stok <small class="tag-soon">Tim</small></span></li>
                @endif
            </ul>
        </div>

        <div class="sidebar-footer">
            <div class="user-box">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->role === 'pemilik' ? 'Pemilik' : 'Staf' }}</div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <div class="page-header">
            <div>
                <h1 class="page-title">Dashboard</h1>
                <p class="page-subtitle">Ringkasan operasional hari ini (data contoh) — Halo, {{ auth()->user()->name }}</p>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                @if (auth()->user()->role === 'pemilik')
                    <a href="{{ route('users.index') }}" class="btn-primary">Kelola Pengguna</a>
                @endif
                <button type="button" class="btn-outline" onclick="alert('')">Unduh laporan</button>
            </div>
        </div>

        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Penjualan hari ini</div>
                <div class="stat-value">Rp 0</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Jumlah transaksi</div>
                <div class="stat-value">0</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Menu terlaris</div>
                <div class="stat-value" style="font-size:18px;">-</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Bahan hampir habis</div>
                <div class="stat-value warn">? bahan</div>
            </div>
        </section>

        <section class="bottom-grid">
            <div class="panel">
                <div class="panel-title">contoh grafik Penjualan 7 hari terakhir</div>
                <div class="bar-chart">
                    <div class="bar-col"><div class="bar-fill" style="height: 58%;"></div><span class="bar-day">Sen</span></div>
                    <div class="bar-col"><div class="bar-fill" style="height: 72%;"></div><span class="bar-day">Sel</span></div>
                    <div class="bar-col"><div class="bar-fill" style="height: 64%;"></div><span class="bar-day">Rab</span></div>
                    <div class="bar-col"><div class="bar-fill" style="height: 82%;"></div><span class="bar-day">Kam</span></div>
                    <div class="bar-col"><div class="bar-fill" style="height: 90%;"></div><span class="bar-day">Jum</span></div>
                    <div class="bar-col"><div class="bar-fill" style="height: 100%;"></div><span class="bar-day">Sab</span></div>
                    <div class="bar-col"><div class="bar-fill" style="height: 86%;"></div><span class="bar-day">Min</span></div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-title">Peringatan stok minimum</div>
                <ul class="stock-list">
                    <li class="stock-item">
                        <span>Tepung terigu</span>
                        <span class="stock-badge">4 kg</span>
                    </li>
                    <li class="stock-item">
                        <span>Telur</span>
                        <span class="stock-badge">2 tray</span>
                    </li>
                    <li class="stock-item">
                        <span>Coklat meses</span>
                        <span class="stock-badge">1 kg</span>
                    </li>
                </ul>
            </div>
        </section>
    </main>
</body>
</html>