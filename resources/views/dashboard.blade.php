<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SiMartabak</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #faf6f0;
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

        .brand-name { font-size: 17px; font-weight: 800; letter-spacing: 0.5px; color: #ffffff; }

        .menu-list { list-style: none; display: flex; flex-direction: column; gap: 6px; }

        .menu-item a {
            display: flex; align-items: center; justify-content: space-between;
            padding: 10px 12px; border-radius: 10px; text-decoration: none;
            font-size: 14px; font-weight: 500; color: #cbbba9;
            transition: background 0.18s, color 0.18s;
        }

        .menu-item a:hover { background: rgba(255, 255, 255, 0.08); color: #ffffff; }
        .menu-item.active a { background: #e3a038; color: #24150c; font-weight: 700; }

        .sidebar-footer { border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 16px; }
        .user-box { padding: 0 4px 12px; }
        .user-name { font-size: 14px; font-weight: 700; color: #ffffff; }

        .btn-logout {
            width: 100%; padding: 10px 12px; border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 10px; background: rgba(255, 255, 255, 0.06); color: #f8ece0;
            font-size: 13.5px; font-weight: 600; cursor: pointer; transition: background 0.2s;
        }
        .btn-logout:hover { background: #b91c1c; border-color: #b91c1c; color: #ffffff; }

        /* Konten Utama */
        .main { flex: 1; padding: 28px 34px; overflow-y: auto; }

        .top-header {
            display: flex; justify-content: space-between; align-items: flex-start;
            gap: 16px; margin-bottom: 20px;
        }
        .role-eyebrow {
            font-size: 11px; font-weight: 700; letter-spacing: 0.12em;
            text-transform: uppercase; color: #9a5b13; margin-bottom: 4px;
        }
        .page-title { font-size: 30px; font-weight: 800; color: #2c140d; line-height: 1.15; }
        .date-subtitle { font-size: 13px; color: #8b7769; margin-top: 5px; }

        .header-right { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
        .role-pill {
            display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px;
            border-radius: 999px; background: rgba(154, 91, 19, 0.08);
            border: 1px solid rgba(154, 91, 19, 0.18); color: #6b3b12;
            font-size: 12.5px; font-weight: 700;
        }
        .avatar-circle {
            width: 38px; height: 38px; border-radius: 999px;
            background: rgba(154, 91, 19, 0.12); border: 1px solid rgba(154, 91, 19, 0.22);
            color: #5a2e0e; font-weight: 800; font-size: 14px;
            display: flex; align-items: center; justify-content: center;
        }

        /* Hero Banner */
        .hero-banner {
            position: relative; overflow: hidden; border-radius: 22px;
            padding: 28px 32px; margin-bottom: 24px;
            background: linear-gradient(112deg, rgba(46, 23, 12, 0.90) 0%, rgba(116, 48, 28, 0.80) 58%, rgba(182, 108, 42, 0.65) 100%);
            border: 1px solid rgba(227, 160, 56, 0.28); color: #ffffff;
            backdrop-filter: blur(8px); box-shadow: 0 14px 32px rgba(46, 23, 12, 0.14);
        }
        .hero-banner::before {
            content: ""; position: absolute; right: -52px; top: -54px;
            width: 220px; height: 220px; border-radius: 999px;
            border: 34px solid rgba(255, 255, 255, 0.08); pointer-events: none;
        }
        .hero-banner::after {
            content: ""; position: absolute; right: 82px; bottom: -115px;
            width: 210px; height: 210px; border-radius: 999px;
            border: 1.5px solid rgba(255, 255, 255, 0.14); pointer-events: none;
        }
        .hero-kicker { position: relative; z-index: 1; font-size: 11px; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: rgba(255, 235, 200, 0.85); margin-bottom: 8px; }
        .hero-title { position: relative; z-index: 1; font-size: 28px; font-weight: 800; line-height: 1.2; color: #ffffff; }
        .hero-desc { position: relative; z-index: 1; margin-top: 8px; font-size: 14px; color: rgba(255, 255, 255, 0.88); max-width: 720px; }
        .hero-actions { position: relative; z-index: 1; display: flex; flex-wrap: wrap; gap: 12px; margin-top: 20px; }
        .hero-btn-gold { display: inline-flex; align-items: center; gap: 7px; padding: 10px 18px; border-radius: 999px; background: #f3c869; color: #2c1609; font-size: 13.5px; font-weight: 700; text-decoration: none; }
        .hero-btn-ghost { display: inline-flex; align-items: center; gap: 7px; padding: 10px 18px; border-radius: 999px; background: rgba(255, 255, 255, 0.10); border: 1px solid rgba(255, 255, 255, 0.25); color: #ffffff; font-size: 13.5px; font-weight: 600; text-decoration: none; }

        /* Range Switcher */
        .summary-head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 14px; }
        .summary-title { font-size: 17px; font-weight: 800; color: #24160d; }
        .summary-sub { font-size: 12.5px; color: #8b7769; margin-top: 2px; }
        .range-tabs { display: inline-flex; align-items: center; gap: 4px; padding: 4px; border-radius: 12px; background: #f0e8de; border: 1px solid #e6dacb; }
        .range-tab { padding: 6px 12px; border-radius: 9px; font-size: 12.5px; font-weight: 700; color: #776457; text-decoration: none; transition: all 0.15s; }
        .range-tab.active { background: #ffffff; color: #24160d; box-shadow: 0 2px 6px rgba(36, 22, 13, 0.08); }

        /* 4 Kartu Ringkasan */
        .stats-grid { display: grid; grid-template-columns: repeat(4, minmax(190px, 1fr)); gap: 16px; margin-bottom: 24px; }
        @media (max-width: 1180px) { .stats-grid { grid-template-columns: repeat(2, minmax(190px, 1fr)); } }
        @media (max-width: 640px) { .stats-grid { grid-template-columns: 1fr; } }

        .stat-card {
            position: relative; overflow: hidden; background: #ffffff;
            border: 1px solid #efe5d8; border-radius: 18px; padding: 20px;
            box-shadow: 0 6px 18px rgba(36, 22, 13, 0.04);
        }
        .stat-card::after {
            content: ""; position: absolute; right: -28px; bottom: -36px;
            width: 110px; height: 110px; border-radius: 999px; background: #faf3ea; pointer-events: none;
        }
        .stat-top { position: relative; z-index: 1; display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; margin-bottom: 14px; }
        .stat-label { font-size: 13px; font-weight: 600; color: #6f5d50; }
        .stat-icon { width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; }
        .icon-amber { background: #fef3c7; color: #b45309; }
        .icon-green { background: #dcfce7; color: #15803d; }
        .icon-brown { background: #f5e6d8; color: #7c3a0d; }
        .icon-red   { background: #fee2e2; color: #b91c1c; }
        .stat-value { position: relative; z-index: 1; font-size: 24px; font-weight: 800; color: #24160d; line-height: 1.15; }
        .stat-value.warn { color: #c2410c; }
        .stat-meta { position: relative; z-index: 1; margin-top: 8px; font-size: 12px; color: #8b7769; }

        /* Grid Bawah */
        .bottom-grid { display: grid; grid-template-columns: 1.5fr 1fr; gap: 18px; margin-bottom: 18px; }
        .bottom-grid-2 { display: grid; grid-template-columns: 1.1fr 1fr 0.9fr; gap: 18px; }
        @media (max-width: 1120px) { .bottom-grid-2 { grid-template-columns: 1fr; } }
        @media (max-width: 900px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; }
            .top-header { flex-direction: column; }
            .bottom-grid { grid-template-columns: 1fr; }
        }

        .panel {
            background: #ffffff; border: 1px solid #eadfd2; border-radius: 16px;
            padding: 20px 22px; box-shadow: 0 4px 14px rgba(36, 22, 13, 0.04);
        }
        .panel-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 14px; }
        .panel-title { font-size: 16px; font-weight: 700; color: #24160d; }
        .panel-sub { font-size: 12px; color: #8b7769; margin-top: -10px; margin-bottom: 12px; }
        .panel-tag { font-size: 11.5px; font-weight: 700; padding: 4px 10px; border-radius: 999px; background: #fff4e5; color: #8c4a12; }

        .chart-wrap { position: relative; height: 220px; }
        .donut-wrap { position: relative; height: 180px; display: flex; align-items: center; justify-content: center; margin-bottom: 14px; }
        .donut-center { position: absolute; text-align: center; pointer-events: none; }
        .donut-center-label { font-size: 11px; color: #8b7769; font-weight: 600; }
        .donut-center-val { font-size: 16px; font-weight: 800; color: #24160d; }

        .cat-legend { list-style: none; display: flex; flex-direction: column; gap: 8px; }
        .cat-row { display: flex; justify-content: space-between; align-items: center; font-size: 13px; gap: 10px; }
        .cat-left { display: flex; align-items: center; gap: 8px; color: #3d2a1d; font-weight: 600; }
        .cat-dot { width: 10px; height: 10px; border-radius: 999px; flex-shrink: 0; }
        .cat-right { color: #7a685b; font-size: 12px; white-space: nowrap; }

        .list-stack { list-style: none; display: flex; flex-direction: column; gap: 10px; }
        .list-row {
            display: flex; justify-content: space-between; align-items: center; gap: 12px;
            padding: 11px 14px; border-radius: 12px; background: #fff9f2; border: 1px solid #f2dec4; font-size: 14px;
        }
        .item-sub { font-size: 11.5px; color: #8b7769; margin-top: 2px; }
        .pill-warn { background: #ffedd5; color: #9a3412; font-weight: 700; font-size: 12px; padding: 4px 10px; border-radius: 999px; white-space: nowrap; }
        .pill-exp { background: #fee2e2; color: #991b1b; font-weight: 700; font-size: 12px; padding: 4px 10px; border-radius: 999px; white-space: nowrap; }
        .pill-gold { background: #fef3c7; color: #92400e; font-weight: 700; font-size: 12px; padding: 4px 10px; border-radius: 999px; white-space: nowrap; }
    </style>
</head>
<body>
    @php
        $user = auth()->user();
        $isOwner = $user->role === 'pemilik';
        $roleLabel = $isOwner ? 'Pemilik' : 'Karyawan (Staf)';
        $sidebarRoleText = $isOwner ? 'Pemilik Martabak' : 'Karyawan Martabak';
        $initial = strtoupper(mb_substr($user->name ?? 'U', 0, 1));
        $tanggalIndo = \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y');

        $range = (int) ($range ?? request('range', 7));
        if (!in_array($range, [7, 30, 365], true)) {
            $range = 7;
        }
        $rangeText = $range === 365 ? '1 Tahun' : $range . ' Hari';

        $transaksiPending = $transaksiPending ?? 0;
        $menuTerlarisList = $menuTerlarisList ?? collect();
        $bahanDekatExpired = $bahanDekatExpired ?? collect();
        $totalSku = $totalSku ?? max($bahanHampirHabis->count(), 1);
        $skuPerluPerhatianCount = $skuPerluPerhatianCount ?? $bahanHampirHabis->merge($bahanDekatExpired)->unique('id')->count();

        $labelsJs = $grafikLabels ?? collect($grafikPenjualan ?? [])->pluck('hari')->values()->all();
        $valuesJs = $grafikValues ?? collect($grafikPenjualan ?? [])->pluck('total')->values()->all();

        $penjualanPerKategori = collect($penjualanPerKategori ?? []);
        $totalKategori = (float) $penjualanPerKategori->sum('total');
        $kategoriColors = ['#24150c', '#e3a038', '#9a3412', '#c87b1a', '#776457'];
        $kategoriColorsJs = array_slice($kategoriColors, 0, max($penjualanPerKategori->count(), 1));
        $kategoriLabelsJs = $penjualanPerKategori->pluck('nama')->values()->all();
        $kategoriValuesJs = $penjualanPerKategori->pluck('total')->map(fn($v) => (float) $v)->values()->all();
        $hasKategoriData = $totalKategori > 0;
    @endphp

    <aside class="sidebar">
        <div>
            <div class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SiMartabak" style="height: 36px; width: auto; max-width: 140px; object-fit: contain; border-radius: 8px;">
                <div class="brand-name">SIMARTABAK</div>
            </div>

            <ul class="menu-list">
                <li class="menu-item active"><a href="{{ route('dashboard') }}">• Dashboard</a></li>
                @if ($isOwner)
                    <li class="menu-item"><a href="{{ route('menus.index') }}">• Menu Martabak</a></li>
                    <li class="menu-item"><a href="{{ route('bahan-baku.index') }}">• Bahan Baku</a></li>
                    @if (Route::has('produksi-batch.index'))
                        <li class="menu-item"><a href="{{ route('produksi-batch.index') }}">• Produksi Batch</a></li>
                    @endif
                    <li class="menu-item"><a href="{{ route('transaksi.index') }}">• Transaksi</a></li>
                    <li class="menu-item"><a href="{{ route('catatan-stok.index') }}">• Catatan Stok</a></li>
                    <li class="menu-item"><a href="{{ route('laporan.index') }}">• Laporan</a></li>
                    <li class="menu-item"><a href="{{ route('users.index') }}">• Pengguna</a></li>
                @else
                    <li class="menu-item"><a href="{{ route('transaksi.create') }}">• Kasir</a></li>
                    <li class="menu-item"><a href="{{ route('transaksi.index') }}">• Riwayat Transaksi</a></li>
                    <li class="menu-item"><a href="{{ route('menus.index') }}">• Menu Martabak</a></li>
                    <li class="menu-item"><a href="{{ route('bahan-baku.index') }}">• Bahan Baku</a></li>
                    @if (Route::has('produksi-batch.index'))
                        <li class="menu-item"><a href="{{ route('produksi-batch.index') }}">• Produksi Batch</a></li>
                    @endif
                    <li class="menu-item"><a href="{{ route('catatan-stok.index') }}">• Catatan Stok</a></li>
                @endif
            </ul>
        </div>

        <div class="sidebar-footer">
            <div class="user-box">
                <div class="user-name">{{ $sidebarRoleText }}</div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="top-header">
            <div>
                <div class="role-eyebrow">OVERVIEW / {{ strtoupper($isOwner ? 'OWNER' : 'STAFF') }}</div>
                <h1 class="page-title">Dashboard {{ $isOwner ? 'Pemilik' : 'Karyawan' }}</h1>
                <p class="date-subtitle">{{ $tanggalIndo }}</p>
            </div>

            <div class="header-right">
                <span class="role-pill">&#128737; {{ $isOwner ? 'Owner' : 'Staff' }}</span>
                <div class="avatar-circle" title="{{ $user->name }}">{{ $initial }}</div>
            </div>
        </header>

        <section class="hero-banner">
            <div class="hero-kicker">SIMARTABAK &bull; {{ strtoupper($roleLabel) }}</div>
            <div class="hero-title">Halo, {{ $user->name }}! &#128075;</div>
            <p class="hero-desc">
                Pantau performa penjualan, kondisi stok bahan baku, serta aktivitas transaksi outlet dalam satu tampilan.
            </p>
            <div class="hero-actions">
                <a href="{{ route('bahan-baku.index') }}" class="hero-btn-gold">&#128230; Lihat Bahan Baku</a>
                @if ($isOwner)
                    <a href="{{ route('users.index') }}" class="hero-btn-ghost">&#128100; Kelola Pengguna</a>
                @else
                    <a href="{{ route('transaksi.create') }}" class="hero-btn-ghost">&#129534; Buka Kasir</a>
                @endif
            </div>
        </section>

        <div class="summary-head">
            <div>
                <div class="summary-title">Ringkasan {{ $rangeText }} Terakhir</div>
                <div class="summary-sub">Seluruh transaksi outlet &middot; Data langsung dari database</div>
            </div>

            <div class="range-tabs">
                <a href="{{ route('dashboard', ['range' => 7]) }}" class="range-tab {{ $range === 7 ? 'active' : '' }}">7 hari</a>
                <a href="{{ route('dashboard', ['range' => 30]) }}" class="range-tab {{ $range === 30 ? 'active' : '' }}">30 hari</a>
                <a href="{{ route('dashboard', ['range' => 365]) }}" class="range-tab {{ $range === 365 ? 'active' : '' }}">1 tahun</a>
            </div>
        </div>

        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Omzet Penjualan</div>
                    <div class="stat-icon icon-amber">&#128179;</div>
                </div>
                <div class="stat-value">Rp {{ number_format($penjualanHariIni, 0, ',', '.') }}</div>
                <div class="stat-meta">Transaksi selesai</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Transaksi Selesai</div>
                    <div class="stat-icon icon-green">&#9989;</div>
                </div>
                <div class="stat-value">{{ $jumlahTransaksi }}</div>
                <div class="stat-meta">Dalam periode terpilih</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Menunggu Proses</div>
                    <div class="stat-icon icon-brown">&#9203;</div>
                </div>
                <div class="stat-value">{{ $transaksiPending }}</div>
                <div class="stat-meta">Transaksi pending</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">Perlu Perhatian</div>
                    <div class="stat-icon icon-red">&#9888;</div>
                </div>
                <div class="stat-value warn">{{ $skuPerluPerhatianCount }} / {{ $totalSku }} SKU</div>
                <div class="stat-meta">
                    {{ $bahanHampirHabis->count() }} stok menipis &middot; {{ $bahanDekatExpired->count() }} dekat expired
                </div>
            </div>
        </section>

        <section class="bottom-grid">
            <div class="panel">
                <div class="panel-head">
                    <div class="panel-title">Grafik Penjualan {{ $rangeText }} Terakhir</div>
                    <span class="panel-tag">{{ $range === 365 ? 'Bulanan' : 'Harian' }}</span>
                </div>
                <div class="chart-wrap">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <div class="panel-title">Peringatan Stok &amp; Expired</div>
                    <span class="panel-tag">{{ $skuPerluPerhatianCount }} item</span>
                </div>
                <ul class="list-stack">
                    @foreach ($bahanDekatExpired as $bahan)
                        @php
                            $expDate = \Carbon\Carbon::parse($bahan->tanggal_expired);
                            $sisaHari = \Carbon\Carbon::today()->diffInDays($expDate, false);
                        @endphp
                        <li class="list-row">
                            <div>
                                <div>{{ $bahan->nama }}</div>
                                <div class="item-sub">
                                    Exp: {{ $expDate->format('d/m/Y') }}
                                    ({{ $sisaHari < 0 ? 'Sudah lewat' : $sisaHari . ' hari lagi' }})
                                </div>
                            </div>
                            <span class="pill-exp">Expired</span>
                        </li>
                    @endforeach

                    @forelse ($bahanHampirHabis as $bahan)
                        <li class="list-row">
                            <div>
                                <div>{{ $bahan->nama }}</div>
                                <div class="item-sub">Stok menipis</div>
                            </div>
                            <span class="pill-warn">
                                {{ number_format($bahan->stok, 2, ',', '.') }} {{ $bahan->satuan }}
                            </span>
                        </li>
                    @empty
                        @if ($bahanDekatExpired->isEmpty())
                            <li class="list-row"><span>Semua stok &amp; tanggal expired aman</span></li>
                        @endif
                    @endforelse
                </ul>
            </div>
        </section>

        <section class="bottom-grid-2">
            <div class="panel">
                <div class="panel-head">
                    <div class="panel-title">Penjualan per Kategori</div>
                    <span class="panel-tag">{{ $rangeText }}</span>
                </div>
                <div class="panel-sub">Kontribusi omzet ({{ $rangeText }})</div>

                @if ($hasKategoriData)
                    <div class="donut-wrap">
                        <canvas id="categoryChart"></canvas>
                        <div class="donut-center">
                            <div class="donut-center-label">Total</div>
                            <div class="donut-center-val">Rp {{ number_format($totalKategori, 0, ',', '.') }}</div>
                        </div>
                    </div>
                    <ul class="cat-legend">
                        @foreach ($penjualanPerKategori as $i => $kat)
                            @php
                                $pct = round(((float) $kat['total'] / $totalKategori) * 100);
                                $color = $kategoriColors[$i % count($kategoriColors)];
                            @endphp
                            <li class="cat-row">
                                <span class="cat-left">
                                    <span class="cat-dot" style="background: {{ $color }};"></span>
                                    {{ $kat['nama'] }}
                                </span>
                                <span class="cat-right">{{ $pct }}% &middot; Rp {{ number_format((float) $kat['total'], 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <ul class="list-stack">
                        <li class="list-row"><span>Belum ada data kategori penjualan pada periode ini</span></li>
                    </ul>
                @endif
            </div>

            <div class="panel">
                <div class="panel-head">
                    <div class="panel-title">Menu Terlaris ({{ $rangeText }})</div>
                    <span class="panel-tag">Top 5</span>
                </div>
                <ul class="list-stack">
                    @forelse ($menuTerlarisList as $idx => $menu)
                        <li class="list-row">
                            <span><strong>#{{ $idx + 1 }}</strong> {{ $menu->nama }}</span>
                            <span class="pill-gold">{{ $menu->total_qty }} porsi</span>
                        </li>
                    @empty
                        <li class="list-row"><span>Belum ada transaksi pada periode ini</span></li>
                    @endforelse
                </ul>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <div class="panel-title">Status Transaksi</div>
                    <span class="panel-tag">{{ $rangeText }}</span>
                </div>
                <ul class="list-stack">
                    <li class="list-row">
                        <span>Transaksi Selesai</span>
                        <span class="pill-gold">{{ $jumlahTransaksi }} transaksi</span>
                    </li>
                    <li class="list-row">
                        <span>Menunggu Proses (Pending)</span>
                        <span class="pill-warn">{{ $transaksiPending }} pending</span>
                    </li>
                </ul>
            </div>
        </section>
    </main>

    <script>
        const ctx = document.getElementById('salesChart');
        if (ctx && window.Chart) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($labelsJs),
                    datasets: [{
                        label: 'Penjualan (Rp)',
                        data: @json($valuesJs),
                        backgroundColor: 'rgba(227, 160, 56, 0.85)',
                        borderColor: '#b45309',
                        borderWidth: 1,
                        borderRadius: 8,
                        maxBarThickness: 36,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (c) => 'Rp ' + Number(c.parsed.y || 0).toLocaleString('id-ID')
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { maxTicksLimit: {{ $range === 30 ? 10 : 12 }} }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: (v) => 'Rp ' + Number(v).toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });
        }

        const catCtx = document.getElementById('categoryChart');
        const hasKategoriData = @json($hasKategoriData);
        if (catCtx && window.Chart && hasKategoriData) {
            new Chart(catCtx, {
                type: 'doughnut',
                data: {
                    labels: @json($kategoriLabelsJs),
                    datasets: [{
                        data: @json($kategoriValuesJs),
                        backgroundColor: @json($kategoriColorsJs),
                        borderWidth: 0,
                        cutout: '72%',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (c) => c.label + ': Rp ' + Number(c.parsed || 0).toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });
        }
    </script>
</body>
</html>
