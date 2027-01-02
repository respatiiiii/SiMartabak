<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi - SiMartabak</title>
    <link rel="stylesheet" href="{{ asset('css/simartabak.css') }}">
</head>
<body>
    <aside class="sidebar">
        <div>
            <div class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SiMartabak">
                <div class="brand-name">SIMARTABAK</div>
            </div>

            <ul class="menu-list">
                <li class="menu-item">
                    <a href="{{ route('dashboard') }}">• Dashboard</a>
                </li>

                @if (auth()->user()->role === 'pemilik')
                    <li class="menu-item">
                        <a href="{{ route('menus.index') }}">• Menu Martabak</a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('bahan-baku.index') }}">• Bahan Baku</a>
                    </li>
                    <li class="menu-item active">
                        <a href="{{ route('transaksi.index') }}">• Transaksi</a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('users.index') }}">• Pengguna</a>
                    </li>
                @else
                    <li class="menu-item">
                        <a href="{{ route('transaksi.create') }}">• Kasir</a>
                    </li>
                    <li class="menu-item active">
                        <a href="{{ route('transaksi.index') }}">• Riwayat Transaksi</a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('bahan-baku.index') }}">• Bahan Baku</a>
                    </li>
                @endif
            </ul>
        </div>

        <div class="sidebar-footer">
            <div class="user-name">{{ auth()->user()->name ?? 'Pengguna' }}</div>
            <div class="role-badge">{{ ucfirst(auth()->user()->role ?? 'Staf') }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <div class="page-header">
            <div>
                <h1 class="page-title">Detail {{ $transaksi->kode_transaksi }}</h1>
                <p class="page-subtitle">
                    Tanggal: <strong>{{ $transaksi->tanggal }}</strong> •
                    Kasir: <strong>{{ $transaksi->user->name ?? '-' }}</strong> •
                    Status: <span class="badge-status status-{{ $transaksi->status }}">{{ $transaksi->status }}</span>
                </p>
            </div>
            <div>
                <a href="{{ route('transaksi.index') }}" class="btn-outline">← Kembali ke Riwayat</a>
            </div>
        </div>

        @if ($transaksi->alasan_batal)
            <div class="alert-error">
                <strong>Alasan Pembatalan:</strong> {{ $transaksi->alasan_batal }}
            </div>
        @endif

        <div class="card">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Harga Satuan</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksi->details as $d)
                            <tr>
                                <td><strong>{{ $d->menu->nama ?? '-' }}</strong> ({{ ucfirst($d->ukuran) }})</td>
                                <td>Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                                <td>{{ $d->qty }}</td>
                                <td><strong>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</strong></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center; padding:20px; color:#7c6d63;">
                                    Tidak ada item pada transaksi ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="total-box">
                <span>Total Pembayaran</span>
                <span class="total-amount">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
            </div>
        </div>
    </main>
</body>
</html>